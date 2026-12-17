
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FirebaseAuthController;
use App\Http\Controllers\NeocitiesFileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ProductCommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Seller\PaymentVerificationController as SellerPaymentVerificationController;

Route::get('/', [ProductController::class, 'index'])->name('home');

Route::get('/products/{product}', [ProductController::class, 'show'])
    ->name('products.show');

Route::get('/files/public', [NeocitiesFileController::class, 'showPublic'])
    ->name('files.public');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');
    Route::post('/auth/firebase/session', [FirebaseAuthController::class, 'session'])
        ->middleware('throttle:10,1')->name('firebase.session');
    Route::post('/auth/firebase/register', [FirebaseAuthController::class, 'register'])
        ->middleware('throttle:5,1')->name('firebase.register');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->name('password.email');
});

// Logout must still work after the user's session or CSRF token has expired.
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::post('/auth/firebase/link', [FirebaseAuthController::class, 'link'])->name('firebase.link');
    Route::get('/files/view', [NeocitiesFileController::class, 'show'])->name('files.show');
    Route::post('/products/{product}/comments', [
        ProductCommentController::class, 'store'
    ])->name('products.comments.store');

    Route::delete('/comments/{comment}', [
        ProductCommentController::class, 'destroy'
    ])->name('comments.destroy');

    Route::get('/my-information', [
        DashboardController::class, 'profile'
    ])->name('profile.edit');

    Route::put('/my-information', [
        DashboardController::class, 'updateProfile'
    ])->name('profile.update');

    Route::delete('/my-information', [
        DashboardController::class, 'deleteAccount'
    ])->name('profile.destroy');

    Route::middleware('role:buyer')->group(function () {
        Route::get('/buyer/dashboard', [DashboardController::class, 'buyer'])
            ->name('buyer.dashboard');

        Route::get('/checkout/{product}', [CheckoutController::class, 'create'])
            ->name('checkout.create');
        Route::post('/checkout/{product}', [CheckoutController::class, 'store'])
            ->name('checkout.store');

        Route::get('/my-orders', [OrderController::class, 'buyerIndex'])
            ->name('buyer.orders');
        Route::post('/orders/{order}/cancel-request', [OrderController::class, 'requestCancellation'])
            ->name('orders.cancel-request');
        Route::post('/orders/{order}/cancel', [OrderController::class, 'cancelBeforeSellerApproval'])
            ->name('orders.cancel');

        Route::get('/orders/{order}/payment', [
            CheckoutController::class, 'paymentInstructions'
        ])->name('orders.payment');

        Route::post('/orders/{order}/payment-proof', [
            CheckoutController::class, 'uploadPaymentProof'
        ])->name('orders.payment-proof');
    });

    Route::middleware('role:seller')
        ->prefix('seller')->name('seller.')->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'seller'])
                ->name('dashboard');

            Route::get('/products', [ProductController::class, 'sellerIndex'])
                ->name('products.index');
            Route::get('/products/create', [ProductController::class, 'create'])
                ->name('products.create');
            Route::post('/products', [ProductController::class, 'store'])
                ->name('products.store');
            Route::get('/products/{product}/edit', [ProductController::class, 'edit'])
                ->name('products.edit');
            Route::get('/products/{product}/view', [ProductController::class, 'sellerView'])
                ->name('products.view');
            Route::put('/products/{product}', [ProductController::class, 'update'])
                ->name('products.update');
            Route::delete('/products/{product}', [ProductController::class, 'destroy'])
                ->name('products.destroy');

            Route::get('/orders', [OrderController::class, 'sellerIndex'])
                ->name('orders');
            Route::get('/orders/export', [OrderController::class, 'exportSellerOrders'])
                ->name('orders.export');
            Route::get('/reports/orders', [OrderController::class, 'sellerReports'])->name('reports.orders');
            Route::put('/orders/{order}/approve', [OrderController::class, 'approveSellerOrder'])
                ->name('orders.approve');
            Route::put('/orders/{order}/reject', [OrderController::class, 'rejectSellerOrder'])
                ->name('orders.reject');
            Route::put('/orders/{order}/cancellation', [OrderController::class, 'decideCancellation'])
                ->name('orders.cancellation');
            Route::put('/orders/{order}/delivery', [OrderController::class, 'assignDelivery'])
                ->name('orders.delivery');
            Route::get('/payments', [SellerPaymentVerificationController::class, 'index'])
                ->name('payments');
            Route::post('/payments/{payment}/verify', [SellerPaymentVerificationController::class, 'verify'])
                ->name('payments.verify');
        });

    Route::middleware('role:admin')
        ->prefix('admin')->name('admin.')->group(function () {
            Route::get('/', [AdminController::class, 'dashboard'])
                ->name('dashboard');

            Route::get('/orders', [AdminController::class, 'orders'])
                ->name('orders');
            Route::get('/seller-reports', [AdminController::class, 'sellerReports'])->name('seller-reports');
            Route::get('/activity', [AdminController::class, 'activity'])->name('activity');
            Route::get('/users', [AdminController::class, 'users'])->name('users');
            Route::get('/users/{user}/delivery-document/{type}', [AdminController::class, 'deliveryDocument'])->name('users.delivery-document');
            Route::put('/users/{user}/delivery-requirements', [AdminController::class, 'reviewDeliveryRequirements'])->name('users.delivery-requirements');
            Route::put('/users/{user}/password', [AdminController::class, 'updateUserPassword'])
                ->name('users.password');
        });

    Route::middleware('role:delivery')->prefix('delivery')->name('delivery.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'delivery'])->name('dashboard');
        Route::post('/requirements', [DashboardController::class, 'submitDeliveryRequirements'])->name('requirements.submit');
        Route::post('/location', [DashboardController::class, 'updateDeliveryLocation'])->name('location.update');
        Route::post('/orders/{order}/cancel-cod', [OrderController::class, 'cancelCodAtDelivery'])->name('orders.cancel-cod');
        Route::put('/orders/{order}/status', [OrderController::class, 'updateDeliveryStatus'])->name('orders.status');
    });
});
