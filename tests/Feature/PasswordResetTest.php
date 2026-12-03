<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_resets_the_password_from_the_email_link(): void
    {
        // Password::uncompromised() queries an external service.
        Http::fake(['*' => Http::response('')]);
        Notification::fake();
        $user = User::factory()->create();

        $this->post(route('auth.password.send_reset_mail'), ['email' => $user->email])->assertSessionHas('success');

        $url = null;
        $token = null;
        Notification::assertSentTo($user, ResetPassword::class, function (ResetPassword $mail) use ($user, &$url, &$token) {
            $token = $mail->token;
            $url = route('auth.password.new.view', ['token' => $token, 'email' => $user->email]);

            return str_contains(html_entity_decode((string) $mail->toMail($user)->render()), $url);
        });

        $this->get($url)
            ->assertOk()
            ->assertSee('name="email" value="' . e($user->email) . '"', false)
            ->assertSee($token);

        $this->post(route('auth.password.new.set'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'Nouveau#2026',
            'password_confirmation' => 'Nouveau#2026',
        ])->assertRedirect(route('auth.login.view'));

        $this->assertTrue(Hash::check('Nouveau#2026', $user->fresh()->password));
    }

    public function test_an_invalid_password_shows_the_error(): void
    {
        Http::fake(['*' => Http::response('')]);
        $user = User::factory()->create();
        $url = route('auth.password.new.view', ['token' => 'abc', 'email' => $user->email]);

        $this->followingRedirects()->from($url)->post(route('auth.password.new.set'), [
            'token' => 'abc',
            'email' => $user->email,
            'password' => 'court',
            'password_confirmation' => 'court',
        ])->assertOk()->assertSee('text-danger', false)->assertSee($user->email);
    }
}
