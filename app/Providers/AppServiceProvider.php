<?php

namespace App\Providers;

use App\Actions\Notifications\Send\NotificationSendAction;
use App\Actions\Notifications\Send\NotificationSendActionInterface;
use App\Repositories\InvoiceProductLines\InvoiceProductLineRepository;
use App\Repositories\InvoiceProductLines\InvoiceProductLineRepositoryInterface;
use App\Repositories\Invoices\InvoiceRepository;
use App\Repositories\Invoices\InvoiceRepositoryInterface;
use App\Services\Notifications\Drivers\DummyDriver;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->scoped(InvoiceRepositoryInterface::class, InvoiceRepository::class);
        $this->app->scoped(InvoiceProductLineRepositoryInterface::class, InvoiceProductLineRepository::class);

        $this->app->scoped(NotificationSendActionInterface::class, NotificationSendAction::class);

        $this->app->singleton(NotificationSendAction::class, static function ($app) {
            return new NotificationSendAction(
                driver: $app->make(DummyDriver::class),
            );
        });

        $this->app->bind('notification.facade', function ($app): NotificationSendActionInterface {
            return $app->make(NotificationSendAction::class);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        ResetPassword::createUrlUsing(function (object $notifiable, string $token) {
            return config('app.frontend_url')."/password-reset/$token?email={$notifiable->getEmailForPasswordReset()}";
        });
    }
}
