<?php

namespace Tests\Feature;

use App\Enums\Fulfillment;
use App\Enums\OrderStatus;
use App\Livewire\Elements\Admin\OrdersTable;
use App\Models\Order;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class DeliverySlipTest extends TestCase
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

    private function order(OrderStatus $status = OrderStatus::READY, Fulfillment $fulfillment = Fulfillment::DELIVERY, array $attributes = []): Order
    {
        $order = Order::factory()->withStatus($status)->create([
            'fulfillment' => $fulfillment,
            'delivery_address' => $fulfillment === Fulfillment::DELIVERY ? 'Ouaga 2000' : null,
            'customer_name' => 'Awa Ouédraogo',
            'customer_whatsapp' => '+22670112233',
            ...$attributes,
        ]);

        $order->items()->create(['product_name' => 'Pagne wax', 'unit_price' => 5000, 'quantity' => 2, 'line_total' => 10000]);
        $order->items()->create(['product_name' => 'Sac à main', 'unit_price' => 15000, 'quantity' => 1, 'line_total' => 15000]);

        return $order;
    }

    public function test_admin_gets_the_pdf_of_a_ready_delivery_order(): void
    {
        $order = $this->order(attributes: ['notes' => "Appeler avant d'arriver", 'customer_phone' => '+22625000000']);

        $response = $this->actingAs($this->admin())->get(route('orders.delivery-slip', $order));

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/pdf')
            ->assertHeader('Content-Disposition', 'inline; filename="bordereau-' . $order->reference . '.pdf"');
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_slip_can_be_reprinted_once_the_order_is_completed(): void
    {
        $order = $this->order(OrderStatus::COMPLETED);

        $this->actingAs($this->admin())->get(route('orders.delivery-slip', $order))->assertOk();
    }

    public function test_no_slip_for_a_pickup_order(): void
    {
        $order = $this->order(OrderStatus::READY, Fulfillment::PICKUP);

        $this->actingAs($this->admin())->get(route('orders.delivery-slip', $order))->assertNotFound();
    }

    public function test_no_slip_before_the_order_is_ready(): void
    {
        $order = $this->order(OrderStatus::PREPARING);

        $this->actingAs($this->admin())->get(route('orders.delivery-slip', $order))->assertNotFound();
    }

    public function test_staff_without_permission_cannot_print_the_slip(): void
    {
        $user = User::factory()->create()->assignRole(Role::findOrCreate('Vendeur', 'web'));

        $this->actingAs($user)->get(route('orders.delivery-slip', $this->order()))->assertForbidden();
    }

    public function test_staff_with_only_orders_view_can_print_but_not_move_the_order(): void
    {
        $role = Role::findOrCreate('Préparateur', 'web');
        $role->givePermissionTo('orders.view');
        $this->actingAs(User::factory()->create()->assignRole($role));

        $order = $this->order();

        $this->get(route('orders.delivery-slip', $order))->assertOk();

        Livewire::test(OrdersTable::class)
            ->assertSee(route('orders.delivery-slip', $order))
            ->assertDontSee(OrderStatus::COMPLETED->actionLabel());
    }

    public function test_client_is_sent_to_its_profile(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Client'))
            ->get(route('orders.delivery-slip', $this->order()))
            ->assertRedirect(route('profile.view'));
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('orders.delivery-slip', $this->order()))->assertRedirect(route('auth.login.view'));
    }

    public function test_orders_table_shows_the_button_only_for_ready_delivery_orders(): void
    {
        $this->actingAs($this->admin());

        $delivery = $this->order();
        $pickup = $this->order(OrderStatus::READY, Fulfillment::PICKUP);

        Livewire::test(OrdersTable::class)
            ->assertSee(route('orders.delivery-slip', $delivery))
            ->assertDontSee(route('orders.delivery-slip', $pickup));
    }
}
