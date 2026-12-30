<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * Staff permissions and phone numbers of the accounts.
 */
class AccountRulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PermissionSeeder::class);
        Notification::fake();
    }

    private function staff(string ...$permissions): User
    {
        $role = Role::findOrCreate('Vendeur', 'web');
        $role->syncPermissions($permissions);

        return User::factory()->create()->assignRole($role);
    }

    private function newUser(): array
    {
        return [
            'role' => Role::findByName('Client', 'web')->id,
            'firstname' => 'Awa', 'lastname' => 'Traoré', 'email' => 'awa@example.com',
        ];
    }

    private function register(string $phone)
    {
        return $this->post(route('auth.register.store'), [
            'firstname' => 'Awa', 'lastname' => 'Traoré', 'email' => 'awa@example.com', 'phone' => $phone,
            'password' => 'secret-password', 'password_confirmation' => 'secret-password',
        ]);
    }

    public function test_staff_with_the_create_permission_can_add_users_and_categories(): void
    {
        $this->actingAs($this->staff('users.create', 'categories.create'));

        $this->post(route('users.store'), $this->newUser())->assertSessionHas('success');
        $this->post(route('categories.store'), ['name' => 'Savons'])->assertSessionHas('success');

        $this->assertTrue(User::where('email', 'awa@example.com')->exists());
        $this->assertTrue(Category::where('name', 'Savons')->exists());
    }

    public function test_staff_without_the_create_permission_cannot(): void
    {
        $this->actingAs($this->staff('users.view', 'categories.view'));

        $this->post(route('users.store'), $this->newUser())->assertForbidden();
        $this->post(route('categories.store'), ['name' => 'Savons'])->assertForbidden();
    }

    public function test_registration_requires_the_country_code(): void
    {
        $this->register('70 00 00 00')->assertSessionHasErrors('phone');
        $this->assertSame(0, User::count());
    }

    public function test_registration_normalizes_the_number(): void
    {
        $this->register('00226 70 00 00 00')->assertSessionHasNoErrors();
        $this->assertSame('+22670000000', User::sole()->phone);
    }

    public function test_profile_phone_is_optional_but_needs_the_country_code(): void
    {
        $user = User::factory()->create()->assignRole('Client');
        $this->actingAs($user);
        $infos = ['firstname' => 'Awa', 'lastname' => 'Traoré', 'email' => $user->email];

        $this->put(route('profile.update'), [...$infos, 'phone' => '70000000'])->assertSessionHasErrors('phone');

        $this->put(route('profile.update'), [...$infos, 'phone' => '+33 6 12 34 56 78'])->assertSessionHasNoErrors();
        $this->assertSame('+33612345678', $user->fresh()->phone);

        $this->put(route('profile.update'), [...$infos, 'phone' => ''])->assertSessionHasNoErrors();
        $this->assertNull($user->fresh()->phone);
    }

    public function test_password_change_is_confirmed_on_the_profile(): void
    {
        $user = User::factory()->create()->assignRole('Client');

        $this->actingAs($user)->followingRedirects()->put(route('profile.password.update'), [
            'current_password' => 'password',
            'password' => 'nouveau-secret', 'password_confirmation' => 'nouveau-secret',
        ])->assertOk()->assertSee('Votre mot de passe a été modifié.');
    }
}
