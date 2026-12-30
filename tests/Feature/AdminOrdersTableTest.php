<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Livewire\Elements\Admin\OrdersTable;
use App\Models\Order;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminOrdersTableTest extends TestCase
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

    public function test_super_admin_can_open_the_orders_page(): void
    {
        Order::factory()->create(['reference' => 'LD-261126-ABCD']);

        $this->actingAs($this->admin())
            ->get(route('orders.index'))
            ->assertOk()
            ->assertSee('LD-261126-ABCD');
    }

    public function test_staff_without_permission_cannot_open_the_orders_page(): void
    {
        $role = Role::findOrCreate('Vendeur', 'web');
        $user = User::factory()->create()->assignRole($role);

        $this->actingAs($user)->get(route('orders.index'))->assertForbidden();
    }

    public function test_search_is_combined_with_the_status_filter(): void
    {
        $this->actingAs($this->admin());

        Order::factory()->create(['reference' => 'LD-261126-AAAA', 'status' => OrderStatus::PAID]);
        Order::factory()->create(['reference' => 'LD-261126-BBBB', 'status' => OrderStatus::PENDING]);
        Order::factory()->create(['reference' => 'LD-261126-CCCC', 'status' => OrderStatus::PAID, 'customer_name' => 'Awa']);

        Livewire::test(OrdersTable::class)
            ->set('status', OrderStatus::PAID->value)
            ->set('search', 'LD-261126')
            ->assertSee('LD-261126-AAAA')
            ->assertSee('LD-261126-CCCC')
            ->assertDontSee('LD-261126-BBBB');
    }

    public function test_admin_moves_an_order_along_the_workflow(): void
    {
        $this->actingAs($this->admin());
        $order = Order::factory()->create(['status' => OrderStatus::PAID]);

        Livewire::test(OrdersTable::class)
            ->call('transition', $order->id, OrderStatus::PREPARING->value)
            ->assertSee('En préparation');

        $this->assertSame(OrderStatus::PREPARING, $order->fresh()->status);
    }

    public function test_invalid_transition_is_refused(): void
    {
        $this->actingAs($this->admin());
        $order = Order::factory()->create(['status' => OrderStatus::PENDING]);

        Livewire::test(OrdersTable::class)
            ->call('transition', $order->id, OrderStatus::COMPLETED->value)
            ->assertSee('ne peut pas passer');

        $this->assertSame(OrderStatus::PENDING, $order->fresh()->status);
    }

    public function test_transition_requires_the_update_permission(): void
    {
        $role = Role::findOrCreate('Lecteur', 'web');
        $role->givePermissionTo('orders.view');
        $this->actingAs(User::factory()->create()->assignRole($role));
        $order = Order::factory()->create(['status' => OrderStatus::PAID]);

        Livewire::test(OrdersTable::class)
            ->call('transition', $order->id, OrderStatus::PREPARING->value)
            ->assertForbidden();

        $this->assertSame(OrderStatus::PAID, $order->fresh()->status);
    }

    public function test_detail_loads_the_selected_order(): void
    {
        $this->actingAs($this->admin());
        $order = Order::factory()->create(['notes' => 'Sans oignons']);

        Livewire::test(OrdersTable::class)
            ->call('showOrder', $order->id)
            ->assertDispatched('order-detail-open')
            ->assertSee('Sans oignons');
    }

    public function test_whatsapp_url_uses_digits_only(): void
    {
        $order = Order::factory()->create(['customer_whatsapp' => '+226 70 12 34 56']);

        $this->assertStringStartsWith('https://wa.me/22670123456?text=', $order->whatsappUrl());
    }

    public function test_whatsapp_message_matches_the_status_and_links_to_the_order(): void
    {
        $expected = [
            [OrderStatus::PENDING, 'en attente de paiement'],
            [OrderStatus::PAID, 'bien reçu le paiement'],
            [OrderStatus::PREPARING, 'en cours de préparation'],
            [OrderStatus::READY, 'venir la retirer'],
            [OrderStatus::COMPLETED, 'est terminée'],
            [OrderStatus::CANCELLED, 'a été annulée'],
        ];

        foreach ($expected as [$status, $text]) {
            $order = Order::factory()->create(['status' => $status]);

            $this->assertStringContainsString($text, $order->whatsappMessage());
            $this->assertStringContainsString($order->reference, $order->whatsappMessage());
            $this->assertStringEndsWith($order->trackingUrl(), $order->whatsappMessage());
        }

        $delivery = Order::factory()->create([
            'status' => OrderStatus::READY,
            'fulfillment' => 'delivery',
            'delivery_address' => 'Ouaga 2000',
        ]);
        $this->assertStringContainsString('va vous être livrée (Ouaga 2000)', $delivery->whatsappMessage());
    }

    public function test_status_change_offers_to_notify_the_customer(): void
    {
        $this->actingAs($this->admin());
        $order = Order::factory()->create(['status' => OrderStatus::PAID]);

        $component = Livewire::test(OrdersTable::class)
            ->assertDontSee('Prévenir sur WhatsApp')
            ->call('transition', $order->id, OrderStatus::PREPARING->value)
            ->assertSee('Prévenir sur WhatsApp');

        $this->assertStringContainsString(e($order->fresh()->whatsappUrl()), $component->html());
    }

    public function test_orders_list_refreshes_itself_periodically(): void
    {
        $this->actingAs($this->admin());

        $component = Livewire::test(OrdersTable::class)
            ->assertDontSee('LD-261126-NEW1');

        Order::factory()->create(['reference' => 'LD-261126-NEW1']);

        $component->assertSeeHtml('wire:poll.15s')
            ->call('$refresh')
            ->assertSee('LD-261126-NEW1');
    }

    public function test_status_change_alert_survives_the_periodic_refresh(): void
    {
        $this->actingAs($this->admin());
        $order = Order::factory()->create(['status' => OrderStatus::PAID]);

        Livewire::test(OrdersTable::class)
            ->call('transition', $order->id, OrderStatus::PREPARING->value)
            ->call('$refresh')
            ->assertSee('Prévenir sur WhatsApp')
            ->call('dismissAlert')
            ->assertDontSee('Prévenir sur WhatsApp');
    }
}
