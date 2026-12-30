<?php

namespace Tests\Feature;

use App\Livewire\Pages\Dashboard;
use App\Models\Order;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Testing\TestResponse;
use Livewire\Livewire;
use Spatie\Permission\PermissionRegistrar;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    private const SALES_BLOCKS = ['Recettes sur 14 jours', 'Resumé comparatif des récettes'];

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PermissionSeeder::class);
    }

    private function staff(string $role, array $permissions = []): User
    {
        $role = Role::findOrCreate($role, 'web');
        $role->givePermissionTo($permissions);

        return User::factory()->create()->assignRole($role);
    }

    public function test_account_without_role_is_sent_to_its_profile(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('profile.view'));
    }

    public function test_client_is_sent_to_its_profile(): void
    {
        $this->actingAs(User::factory()->create()->assignRole('Client'))
            ->get(route('admin.dashboard'))
            ->assertRedirect(route('profile.view'));
    }

    public function test_staff_without_orders_permission_does_not_see_sales_figures(): void
    {
        $this->actingAs($this->staff('Vendeur'))
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertDontSee(self::SALES_BLOCKS);
    }

    public function test_staff_with_orders_permission_sees_sales_figures(): void
    {
        $this->actingAs($this->staff('Gérant', ['orders.view']))
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee(self::SALES_BLOCKS);
    }

    public function test_sales_chart_cannot_be_reloaded_without_orders_permission(): void
    {
        $this->actingAs($this->staff('Vendeur'));

        Livewire::test(Dashboard::class)
            ->call('reloadBaseChart')
            ->assertForbidden();
    }

    public function test_withdrawn_permission_is_enforced_on_an_open_orders_page(): void
    {
        $user = $this->staff('Préparateur', ['orders.view']);
        $order = Order::factory()->create();
        $this->actingAs($user);

        $snapshot = $this->ordersTableSnapshot();

        // Page still allowed: the action goes through.
        $this->callLivewire($snapshot, 'showOrder', [$order->id])->assertOk();

        Role::findByName('Préparateur', 'web')->revokePermissionTo('orders.view');
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $user->unsetRelations();

        $this->callLivewire($snapshot, 'showOrder', [$order->id])->assertForbidden();

        // sort() has no check of its own: only the replayed route middleware can refuse it.
        $this->callLivewire($snapshot, 'sort', ['reference'])->assertForbidden();
    }

    public function test_account_turned_client_is_sent_away_from_an_open_orders_page(): void
    {
        $user = $this->staff('Préparateur', ['orders.view']);
        $order = Order::factory()->create();
        $this->actingAs($user);

        $snapshot = $this->ordersTableSnapshot();

        $user->syncRoles(['Client']);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $user->unsetRelations();

        $this->callLivewire($snapshot, 'showOrder', [$order->id])->assertRedirect(route('profile.view'));
    }

    /**
     * Snapshot of the orders table as rendered on the real admin page, so that
     * Livewire knows the route (and its middleware) the component comes from.
     */
    private function ordersTableSnapshot(): string
    {
        $html = $this->get(route('orders.index'))->assertOk()->getContent();

        preg_match_all('/wire:snapshot="([^"]+)"/', $html, $matches);

        foreach ($matches[1] as $encoded) {
            $snapshot = html_entity_decode($encoded, ENT_QUOTES);

            if (str_contains(json_decode($snapshot, true)['memo']['name'] ?? '', 'orders-table')) {
                return $snapshot;
            }
        }

        $this->fail('Orders table snapshot not found on the admin orders page.');
    }

    private function callLivewire(string $snapshot, string $method, array $params): TestResponse
    {
        return $this->withHeaders(['X-Livewire' => 'true'])
            ->postJson(app('livewire')->getUpdateUri(), [
                'components' => [[
                    'snapshot' => $snapshot,
                    'updates' => [],
                    'calls' => [['path' => '', 'method' => $method, 'params' => $params]],
                ]],
            ]);
    }
}
