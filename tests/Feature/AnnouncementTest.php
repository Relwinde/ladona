<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Product;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnnouncementTest extends TestCase
{
    use RefreshDatabase;

    public function test_visible_scope_keeps_active_announcements_within_their_period(): void
    {
        $permanent = Announcement::create(['message' => 'Permanente']);
        $current = Announcement::create(['message' => 'En cours', 'starts_at' => now()->subDay(), 'ends_at' => now()->addDay()]);
        Announcement::create(['message' => 'Désactivée', 'is_active' => false]);
        Announcement::create(['message' => 'Terminée', 'ends_at' => now()->subMinute()]);
        Announcement::create(['message' => 'À venir', 'starts_at' => now()->addMinute()]);

        $this->assertEqualsCanonicalizing([$permanent->id, $current->id], Announcement::visible()->pluck('id')->all());
    }

    public function test_banner_shows_announcements_and_promo_products_on_the_site(): void
    {
        Announcement::create(['message' => 'Livraison offerte ce week-end']);
        Announcement::create(['message' => 'Ancienne promo', 'ends_at' => now()->subDay()]);
        Product::factory()->onPromo(3500)->create(['name' => 'Crème éclat', 'price' => 5000]);

        foreach (['/shop', '/'] as $url) {
            $this->get($url)
                ->assertOk()
                ->assertSee('promo-bar--top', false)
                ->assertSee('promo-bar--bottom', false)
                ->assertSee('Livraison offerte ce week-end')
                ->assertSee('Crème éclat')
                ->assertSee('-30%')
                ->assertDontSee('Ancienne promo');
        }
    }

    public function test_no_banner_without_announcements_nor_promos(): void
    {
        Product::factory()->create();

        $this->get('/shop')->assertOk()
            ->assertDontSee('promo-bar promo-bar--top', false)
            ->assertDontSee('promo-bar promo-bar--bottom', false);
    }

    public function test_admin_manages_announcements(): void
    {
        $this->seed(PermissionSeeder::class);
        $this->actingAs(User::factory()->create()->assignRole('Super Admin'));

        $this->get(route('announcements.index'))->assertOk();

        $this->post(route('announcements.store'), ['message' => 'Soldes de Noël', 'is_active' => '1'])
            ->assertSessionHasNoErrors()
            ->assertRedirect();
        $announcement = Announcement::sole();
        $this->assertTrue($announcement->is_active);

        // Unchecked checkbox: not sent, the announcement becomes inactive.
        $this->put(route('announcements.update', $announcement->id), ['message' => 'Soldes de Noël -20%'])
            ->assertSessionHasNoErrors();
        $this->assertFalse($announcement->fresh()->is_active);
        $this->assertSame('Soldes de Noël -20%', $announcement->fresh()->message);

        $this->post(route('announcements.store'), [
            'message' => 'Dates inversées',
            'starts_at' => '2026-12-10T10:00',
            'ends_at' => '2026-12-01T10:00',
        ])->assertSessionHasErrors('ends_at');

        $this->delete(route('announcements.destroy', $announcement->id));
        $this->assertSame(0, Announcement::count());
    }

    public function test_staff_without_permission_cannot_manage_announcements(): void
    {
        $this->seed(PermissionSeeder::class);
        $role = Role::findOrCreate('Vendeur', 'web');
        $this->actingAs(User::factory()->create()->assignRole($role));

        $this->get(route('announcements.index'))->assertForbidden();
        $this->post(route('announcements.store'), ['message' => 'Test'])->assertForbidden();
        $this->assertSame(0, Announcement::count());
    }
}
