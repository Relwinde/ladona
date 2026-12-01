<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class SignupPopupTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_the_signup_popup_on_the_shop(): void
    {
        $this->get('/shop')
            ->assertOk()
            ->assertSee('class="signup-popup"', false)
            ->assertSee('Suivez vos achats')
            ->assertSee(route('auth.register.view'), false)
            ->assertSee(route('auth.login.view'), false);
    }

    public function test_logged_in_customer_does_not_see_the_popup(): void
    {
        $this->seed(PermissionSeeder::class);
        $user = User::factory()->create()->assignRole('Client');

        $this->actingAs($user)
            ->get('/shop')
            ->assertOk()
            ->assertDontSee('class="signup-popup"', false);
    }

    public function test_registration_saves_the_whatsapp_number(): void
    {
        $this->seed(PermissionSeeder::class);
        Notification::fake();

        $this->post(route('auth.register.store'), [
            'firstname' => 'Awa',
            'lastname' => 'Ouédraogo',
            'email' => 'awa@example.com',
            'phone' => '+22670000000',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ])->assertRedirect(route('verification.notice'));

        $user = User::where('email', 'awa@example.com')->sole();
        $this->assertSame('+22670000000', $user->phone);
        $this->assertTrue($user->hasRole('Client'));
    }
}
