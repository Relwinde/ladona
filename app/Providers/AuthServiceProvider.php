<?php
namespace App\Providers;

// use Illuminate\Support\Facades\Gate;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Notifications\Messages\MailMessage;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        VerifyEmail::toMailUsing(function(object $_, string $url) {
            return (new MailMessage)
                ->subject(__('Vérification'))
                ->view('mails.auth.verify', compact('url'));
        });

        ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            $url = route('auth.password.new.view', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ]);

            return (new MailMessage)
                ->subject(__('Réinitialiser votre mot de passe'))
                ->view('mails.auth.reset-password', compact('url'));
        });
    }
}
