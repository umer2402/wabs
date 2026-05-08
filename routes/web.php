<?php

use App\Http\Controllers\Admin\BusinessController as AdminBusinessController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PlanController as AdminPlanController;
use App\Http\Controllers\Admin\SubscriptionController as AdminSubscriptionController;
use App\Http\Controllers\Admin\SubscriptionPaymentController as AdminSubscriptionPaymentController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\AutomationRuleController;
use App\Http\Controllers\BusinessProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CourierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InboxController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\StockAdjustmentController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\Webhook\WhatsAppWebhookController;
use App\Http\Controllers\WhatsAppTemplateController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
});

Route::get('/webhooks/whatsapp', [WhatsAppWebhookController::class, 'verify'])->name('webhooks.whatsapp.verify');
Route::post('/webhooks/whatsapp', [WhatsAppWebhookController::class, 'receive'])->name('webhooks.whatsapp.receive');

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('role:super_admin,business_admin')->group(function () {
        Route::get('/business-profile', [BusinessProfileController::class, 'edit'])->name('business-profile.edit');
        Route::put('/business-profile', [BusinessProfileController::class, 'update'])->name('business-profile.update');

        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('products', ProductController::class)->except(['show']);
        Route::resource('couriers', CourierController::class)->except(['show', 'create']);
        Route::resource('staff', StaffController::class)->except(['show', 'create']);
        Route::resource('suppliers', SupplierController::class)->except(['show', 'create']);
        Route::resource('automation-rules', AutomationRuleController::class)->except(['show', 'create']);

        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
        Route::put('/settings/whatsapp-api', [SettingController::class, 'updateApi'])->name('settings.api.update');

        Route::get('/purchases', [PurchaseController::class, 'index'])->name('purchases.index');
        Route::get('/purchases/create', [PurchaseController::class, 'create'])->name('purchases.create');
        Route::post('/purchases', [PurchaseController::class, 'store'])->name('purchases.store');
        Route::get('/purchases/{purchase}', [PurchaseController::class, 'show'])->name('purchases.show');

        Route::get('/stock-adjustments', [StockAdjustmentController::class, 'index'])->name('stock-adjustments.index');
        Route::post('/stock-adjustments', [StockAdjustmentController::class, 'store'])->name('stock-adjustments.store');
    });

    Route::middleware('role:super_admin,business_admin,sales_staff')->group(function () {
        Route::resource('customers', CustomerController::class);
        Route::resource('whatsapp-templates', WhatsAppTemplateController::class)->except(['show']);
    });

    Route::middleware(['role:super_admin,business_admin,sales_staff', 'subscription.orders'])->group(function () {
        Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
        Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    });

    Route::middleware('role:super_admin,business_admin,sales_staff,packing_staff')->group(function () {
        Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
        Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
        Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])->name('orders.edit');
        Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
        Route::get('/orders/{order}/invoice', [OrderController::class, 'invoice'])->name('orders.invoice');
        Route::get('/orders/{order}/invoice/pdf', [OrderController::class, 'invoicePdf'])->name('orders.invoice.pdf');
        Route::get('/orders/{order}/whatsapp', [OrderController::class, 'whatsapp'])->name('orders.whatsapp');
        Route::post('/orders/{order}/payments', [PaymentController::class, 'store'])->name('orders.payments.store');
    });

    Route::middleware('role:super_admin,business_admin,viewer')->group(function () {
        Route::get('/reports/sales', [ReportController::class, 'sales'])->name('reports.sales');
        Route::get('/reports/products', [ReportController::class, 'products'])->name('reports.products');
        Route::get('/reports/customers', [ReportController::class, 'customers'])->name('reports.customers');
        Route::get('/reports/orders', [ReportController::class, 'orders'])->name('reports.orders');
        Route::get('/reports/low-stock', [ReportController::class, 'lowStock'])->name('reports.low-stock');
        Route::get('/reports/{type}/export/csv', [ReportController::class, 'exportCsv'])->name('reports.export.csv');
    });

    Route::middleware('role:super_admin,business_admin,sales_staff')->group(function () {
        Route::get('/inbox', [InboxController::class, 'index'])->name('inbox.index');
        Route::post('/inbox/reply', [InboxController::class, 'reply'])->name('inbox.reply');
        Route::post('/inbox/create-customer', [InboxController::class, 'createCustomer'])->name('inbox.create-customer');
    });

    Route::prefix('admin')
        ->as('admin.')
        ->middleware('role:super_admin')
        ->group(function () {
            Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
            Route::resource('businesses', AdminBusinessController::class)->except(['show', 'create']);
            Route::resource('plans', AdminPlanController::class)->except(['show', 'create']);
            Route::resource('subscriptions', AdminSubscriptionController::class)->except(['show', 'create']);
            Route::get('/subscription-payments', [AdminSubscriptionPaymentController::class, 'index'])->name('subscription-payments.index');
            Route::post('/subscription-payments', [AdminSubscriptionPaymentController::class, 'store'])->name('subscription-payments.store');
            Route::put('/subscription-payments/{subscriptionPayment}', [AdminSubscriptionPaymentController::class, 'update'])->name('subscription-payments.update');
        });
});
