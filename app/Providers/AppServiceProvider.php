<?php

namespace App\Providers;

use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductComment;
use App\Models\User;
use App\Observers\FirestoreModelObserver;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (config('firebase.sync_enabled')) {
            foreach ([User::class, Product::class, Order::class, OrderItem::class, Payment::class, ProductComment::class, ActivityLog::class] as $model) {
                $model::observe(FirestoreModelObserver::class);
            }
        }

        // Deployed environments sit behind a TLS-terminating proxy (Render).
        // Force https in generated URLs when the configured app URL is https.
        if (str_starts_with((string) config('app.url'), 'https://')) {
            URL::forceScheme('https');
        }
    }
}
