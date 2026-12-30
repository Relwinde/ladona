<?php

namespace Tests\Feature;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\Mime\RawMessage;
use Tests\TestCase;
use Throwable;

/**
 * When the SMTP server is down, pages show a message instead of a 500 error.
 */
class MailFailureTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(PermissionSeeder::class);

        // A mailer whose every send fails like an unreachable SMTP host.
        Mail::extend('failing', fn () => new class implements TransportInterface {
            public function send(RawMessage $message, ?Envelope $envelope = null): ?SentMessage
            {
                throw new TransportException('Connection could not be established with host "smtp.test:465"');
            }

            public function __toString(): string
            {
                return 'failing://';
            }
        });
        config([
            'mail.mailers.failing' => ['transport' => 'failing'],
            'mail.default' => 'failing',
        ]);
    }

    public function test_registration_still_succeeds_when_the_verification_email_fails(): void
    {
        $this->post(route('auth.register.store'), [
            'firstname' => 'Awa',
            'lastname' => 'Ouédraogo',
            'email' => 'awa@example.com',
            'phone' => '+22670000000',
            'password' => 'secret-password',
            'password_confirmation' => 'secret-password',
        ])
            ->assertRedirect(route('verification.notice'))
            ->assertSessionHas('error', $this->withDebugError(__('messages.auth.verification.notSentOnRegister')));

        $this->assertAuthenticated();
        $this->assertTrue(User::where('email', 'awa@example.com')->exists());
    }

    public function test_resending_the_verification_link_reports_the_failure(): void
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->from(route('verification.notice'))
            ->post(route('verification.send'))
            ->assertRedirect(route('verification.notice'))
            ->assertSessionHas('error', $this->withDebugError(__('messages.auth.verification.sendFailed')));
    }

    public function test_admin_created_account_is_kept_when_the_credentials_email_fails(): void
    {
        $role = Role::findOrCreate('Vendeur', 'web');
        $role->syncPermissions(['users.create']);
        $admin = User::factory()->create()->assignRole($role);

        $this->actingAs($admin)
            ->post(route('users.store'), [
                'role' => Role::findByName('Client', 'web')->id,
                'firstname' => 'Awa', 'lastname' => 'Traoré', 'email' => 'awa@example.com',
            ])
            ->assertSessionHas('error', $this->withDebugError(__('messages.users.credentialsNotSent')));

        $this->assertTrue(User::where('email', 'awa@example.com')->exists());
    }

    public function test_forgot_password_reports_the_failure(): void
    {
        $user = User::factory()->create();

        $this->from(route('auth.password.forgot'))
            ->post(route('auth.password.send_reset_mail'), ['email' => $user->email])
            ->assertRedirect(route('auth.password.forgot'))
            ->assertSessionHas('error', $this->withDebugError(__('messages.auth.password.sendFailed')));
    }

    public function test_production_hides_the_smtp_error(): void
    {
        // Called directly: switching a whole HTTP request to production re-enables CSRF and more.
        $controller = new class extends Controller {
            public function message(Throwable $e): string
            {
                return $this->mailFailure($e, 'Email non envoyé.');
            }
        };
        $error = new TransportException('Connection could not be established with host "smtp.test:465"');

        $this->assertSame('Email non envoyé. (Erreur : Connection could not be established with host "smtp.test:465")', $controller->message($error));

        $this->app['env'] = 'production';
        $this->assertSame('Email non envoyé.', $controller->message($error));
    }

    /** Outside production, the friendly message is followed by the real SMTP error. */
    private function withDebugError(string $message): string
    {
        return $message.' (Erreur : Connection could not be established with host "smtp.test:465")';
    }
}
