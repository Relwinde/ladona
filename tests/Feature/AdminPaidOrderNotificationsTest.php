<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Livewire\Elements\Admin\OrdersTable;
use App\Livewire\Elements\Admin\PaidOrdersNotifications;
use App\Models\Order;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Notifications\OrderPaidNotification;
use Database\Seeders\PermissionSeeder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class AdminPaidOrderNotificationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PermissionSeeder::class);
    }

    private function admin(): User
    {
        return User::factory()->create()->assignRole('Super Admin');
    }

    private function staff(string ...$permissions): User
    {
        $role = Role::findOrCreate('Vendeur ' . uniqid(), 'web');
        $role->syncPermissions(array_map(fn($p) => Permission::findByName($p, 'web'), $permissions));

        return User::factory()->create()->assignRole($role);
    }

    private function paidOrder(array $attributes = []): Order
    {
        $order = Order::factory()->create($attributes);
        $order->markAsPaid();

        return $order;
    }

    public function test_paid_order_notifies_the_staff_allowed_to_see_orders(): void
    {
        Notification::fake();

        $admin = $this->admin();
        $seller = $this->staff('orders.view');
        $direct = User::factory()->create()->givePermissionTo('orders.view');
        $stranger = $this->staff('products.view');
        $client = User::factory()->create()->assignRole('Client');

        $order = $this->paidOrder();

        foreach ([$admin, $seller, $direct] as $user) {
            Notification::assertSentTo($user, OrderPaidNotification::class,
                fn(OrderPaidNotification $n) => $n->order->is($order));
        }
        Notification::assertNotSentTo([$stranger, $client], OrderPaidNotification::class);
    }

    public function test_an_order_is_announced_only_once(): void
    {
        Notification::fake();
        $admin = $this->admin();

        $order = $this->paidOrder();
        $order->markAsPaid();

        Notification::assertSentToTimes($admin, OrderPaidNotification::class, 1);
    }

    public function test_notification_keeps_a_snapshot_of_the_order(): void
    {
        $admin = $this->admin();
        $order = $this->paidOrder(['reference' => 'LD-261206-ABCD', 'customer_name' => 'Awa', 'total' => 12500]);

        $notification = $admin->notifications()->sole();

        $this->assertSame(OrderPaidNotification::class, $notification->type);
        $this->assertSame($order->id, $notification->data['order_id']);
        $this->assertSame('LD-261206-ABCD', $notification->data['reference']);
        $this->assertSame('Awa', $notification->data['customer_name']);
        $this->assertSame(12500, $notification->data['total']);
        $this->assertNull($notification->read_at);
        $this->assertSame(OrderStatus::PAID, $order->fresh()->status);
    }

    public function test_bell_lists_the_paid_orders_with_the_unread_count(): void
    {
        $admin = $this->admin();
        $this->paidOrder(['reference' => 'LD-261206-AAAA', 'total' => 12500]);
        $this->paidOrder(['reference' => 'LD-261206-BBBB']);
        $admin->notifications()->first()->markAsRead();

        Livewire::actingAs($admin)
            ->test(PaidOrdersNotifications::class)
            ->assertViewHas('unreadCount', 1)
            ->assertSee('LD-261206-AAAA')
            ->assertSee('12 500 FCFA')
            ->assertSee('LD-261206-BBBB');
    }

    public function test_the_header_shows_the_bell_only_to_staff_seeing_orders(): void
    {
        $this->actingAs($this->admin())->get(route('admin.dashboard'))
            ->assertSeeLivewire(PaidOrdersNotifications::class);

        $this->actingAs($this->staff('products.view'))->get(route('products.index'))
            ->assertOk()
            ->assertDontSeeLivewire(PaidOrdersNotifications::class);
    }

    public function test_opening_a_notification_marks_it_read_and_shows_the_order(): void
    {
        $admin = $this->admin();
        $order = $this->paidOrder();
        $notification = $admin->notifications()->sole();

        Livewire::actingAs($admin)
            ->test(PaidOrdersNotifications::class)
            ->call('open', $notification->id)
            ->assertRedirect(route('orders.index', ['order' => $order->id]));

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_an_admin_cannot_open_the_notification_of_another(): void
    {
        $admin = $this->admin();
        $other = $this->admin();
        $this->paidOrder();

        $this->assertThrows(fn() => Livewire::actingAs($admin)
            ->test(PaidOrdersNotifications::class)
            ->call('open', $other->notifications()->sole()->id), ModelNotFoundException::class);

        $this->assertNull($other->notifications()->sole()->read_at);
    }

    public function test_mark_all_as_read_only_touches_the_signed_in_admin(): void
    {
        $admin = $this->admin();
        $other = $this->admin();
        $this->paidOrder();
        $this->paidOrder();

        Livewire::actingAs($admin)
            ->test(PaidOrdersNotifications::class)
            ->call('markAllAsRead')
            ->assertViewHas('unreadCount', 0);

        $this->assertSame(0, $admin->unreadNotifications()->count());
        $this->assertSame(2, $other->unreadNotifications()->count());
    }

    public function test_staff_without_permission_cannot_use_the_bell(): void
    {
        Livewire::actingAs($this->staff('products.view'))
            ->test(PaidOrdersNotifications::class)
            ->assertForbidden();
    }

    public function test_poll_announces_a_new_paid_order_once(): void
    {
        $admin = $this->admin();
        $this->paidOrder(['reference' => 'LD-261206-OLD1']);

        $bell = Livewire::actingAs($admin)->test(PaidOrdersNotifications::class);

        // Already there when the page was opened: in the bell, but no toast.
        $bell->call('poll')->assertNotDispatched('paid-orders-received');

        $this->travel(5)->seconds();
        $order = $this->paidOrder(['reference' => 'LD-261206-NEW1', 'customer_name' => 'Awa', 'total' => 12500]);

        $bell->call('poll')
            ->assertDispatched('paid-orders-received', fn(string $name, array $params) => count($params['orders']) === 1
                && $params['orders'][0]['reference'] === 'LD-261206-NEW1'
                && $params['orders'][0]['customer_name'] === 'Awa'
                && $params['orders'][0]['total'] === '12 500 FCFA'
                && $params['orders'][0]['url'] === route('orders.index', ['order' => $order->id]))
            ->assertViewHas('unreadCount', 2);

        $bell->call('poll')->assertNotDispatched('paid-orders-received');
    }

    public function test_orders_paid_in_the_same_second_are_all_announced(): void
    {
        $admin = $this->admin();
        $this->freezeSecond();

        $bell = Livewire::actingAs($admin)->test(PaidOrdersNotifications::class);

        $this->paidOrder(['reference' => 'LD-261206-SAM1']);
        $bell->call('poll')->assertDispatched('paid-orders-received',
            fn($name, $params) => array_column($params['orders'], 'reference') === ['LD-261206-SAM1']);

        $this->paidOrder(['reference' => 'LD-261206-SAM2']);
        $bell->call('poll')->assertDispatched('paid-orders-received',
            fn($name, $params) => array_column($params['orders'], 'reference') === ['LD-261206-SAM2']);
    }

    public function test_an_order_paid_while_changing_page_is_announced_on_the_next_page(): void
    {
        $admin = $this->admin();
        Livewire::actingAs($admin)->test(PaidOrdersNotifications::class);

        $this->travel(5)->seconds();
        $this->paidOrder(['reference' => 'LD-261206-NAV1']);

        Livewire::actingAs($admin)
            ->test(PaidOrdersNotifications::class)
            ->call('poll')
            ->assertDispatched('paid-orders-received',
                fn($name, $params) => array_column($params['orders'], 'reference') === ['LD-261206-NAV1']);
    }

    public function test_a_long_quiet_page_still_announces_an_order_paid_while_changing_page(): void
    {
        $admin = $this->admin();
        $bell = Livewire::actingAs($admin)->test(PaidOrdersNotifications::class);

        // Ten quiet minutes on the same page, polled all along.
        foreach (range(1, 40) as $_) {
            $this->travel(15)->seconds();
            $bell->call('poll')->assertNotDispatched('paid-orders-received');
        }

        $this->travel(5)->seconds();
        $this->paidOrder(['reference' => 'LD-261206-LATE']);

        Livewire::actingAs($admin)
            ->test(PaidOrdersNotifications::class)
            ->call('poll')
            ->assertDispatched('paid-orders-received',
                fn($name, $params) => array_column($params['orders'], 'reference') === ['LD-261206-LATE']);
    }

    public function test_back_after_a_while_the_missed_orders_are_not_all_toasted(): void
    {
        $admin = $this->admin();
        Livewire::actingAs($admin)->test(PaidOrdersNotifications::class);

        $this->travel(1)->hour();
        $this->paidOrder();
        $this->travel(5)->seconds();

        Livewire::actingAs($admin)
            ->test(PaidOrdersNotifications::class)
            ->assertViewHas('unreadCount', 1)
            ->call('poll')
            ->assertNotDispatched('paid-orders-received');
    }

    public function test_order_link_opens_its_detail_and_marks_its_notification_read(): void
    {
        $admin = $this->admin();
        $order = $this->paidOrder(['reference' => 'LD-261206-OPEN']);
        $other = $this->paidOrder();

        Livewire::actingAs($admin)
            ->withQueryParams(['order' => $order->id])
            ->test(OrdersTable::class)
            ->assertSet('selectedOrderId', $order->id)
            ->assertDispatched('order-detail-open');

        $this->assertSame(
            [$other->id],
            $admin->unreadNotifications()->get()->pluck('data.order_id')->all(),
        );
    }

    public function test_unknown_order_link_opens_nothing(): void
    {
        Livewire::actingAs($this->admin())
            ->withQueryParams(['order' => 'nope'])
            ->test(OrdersTable::class)
            ->assertSet('selectedOrderId', null)
            ->assertNotDispatched('order-detail-open');
    }
}
