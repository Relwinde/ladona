<?php

namespace App\Providers;

use App\Http\Middleware\EnsureUserIsAdmin;
use App\Models\Announcement;
use App\Models\Product;
use App\Services\OrangeMoney\OrangeMoneyClient;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;
use Spatie\Permission\Middleware\PermissionMiddleware;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(OrangeMoneyClient::class, fn () => OrangeMoneyClient::fromConfig());
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });

        // Implicitly grant "Super Admin" role all permissions
        // This works in the app by using gate-related functions like auth()->user->can() and @can()
        Gate::before(function ($user, $ability) {
            return $user->hasRole('Super Admin') ? true : null;
        });

        // Replay the admin access checks on every Livewire request, not only on the first page load:
        // an account whose role or permissions were withdrawn meanwhile can no longer act from an open page.
        Livewire::addPersistentMiddleware([
            EnsureUserIsAdmin::class,
            PermissionMiddleware::class,
        ]);

        // Site-wide promo banner: admin announcements + products currently on promo.
        View::composer('partials.header.promo-bar', function ($view) {
            $view->with([
                'announcements' => Announcement::visible()->latest()->get(),
                'promoProducts' => Product::onPromo()->where('stock', '>', 0)->orderBy('name')->take(10)->get(),
            ]);
        });
    }
}
