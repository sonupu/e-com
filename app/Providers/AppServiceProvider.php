<?php

namespace App\Providers;

use App\Contracts\InvoiceGenerator;
use App\Contracts\NotificationChannel;
use App\Contracts\PaymentGateway;
use App\Contracts\ShippingProvider;
use App\Services\Cart;
use App\Services\Integrations\FakePaymentGateway;
use App\Services\Integrations\FakeShippingProvider;
use App\Services\Integrations\GstInvoiceGenerator;
use App\Services\Integrations\LogNotificationChannel;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * Integration contracts are bound to stub drivers. To go live, point these
     * bindings at SDK-backed implementations and supply credentials via config.
     */
    public function register(): void
    {
        $this->app->singleton(Cart::class);

        $this->app->bind(PaymentGateway::class, fn () => new FakePaymentGateway(config('services.payments.default', 'razorpay')));
        $this->app->bind(ShippingProvider::class, fn () => new FakeShippingProvider(config('services.shipping.default', 'Shiprocket')));
        $this->app->bind(NotificationChannel::class, fn () => new LogNotificationChannel(config('services.messaging.default', 'whatsapp')));
        $this->app->bind(InvoiceGenerator::class, GstInvoiceGenerator::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Vite::prefetch(concurrency: 3);
    }
}
