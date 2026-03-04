<?php

use App\Http\Controllers\PaymentWebhookController;
use App\Livewire\Admin\AgentManagement;
use App\Livewire\Admin\BundleManagement;
use App\Livewire\Admin\DashboardStats;
use App\Livewire\Admin\NetworkManagement;
use App\Livewire\Admin\OrderManagement;
use App\Livewire\Admin\SettingsManagement;
use App\Livewire\Agent\BundlePurchase;
use App\Livewire\Agent\Dashboard as AgentDashboard;
use App\Livewire\Agent\WalletFunding;
use App\Livewire\Agent\WalletHistory;
use App\Livewire\Web\AgentRegistration;
use App\Livewire\Web\PublicBundlePurchase;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('bundles.public');
})->name('home');

Route::get('/bundles', PublicBundlePurchase::class)->name('bundles.public');
Route::get('/agents/register', AgentRegistration::class)->name('agents.register');

Route::match(['get', 'post'], '/payments/callback', [PaymentWebhookController::class, 'callback'])->name('payments.callback');
Route::post('/payments/webhook/paystack', [PaymentWebhookController::class, 'webhook'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])
    ->name('payments.webhook.paystack');

Route::middleware(['auth', 'role:agent'])->prefix('agent')->name('agent.')->group(function (): void {
    Route::get('/dashboard', AgentDashboard::class)->name('dashboard');
    Route::get('/wallet/funding', WalletFunding::class)->name('wallet.funding');
    Route::get('/wallet/history', WalletHistory::class)->name('wallet.history');
    Route::get('/purchase', BundlePurchase::class)->name('purchase');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/orders', OrderManagement::class)->name('orders');
    Route::get('/dashboard-stats', DashboardStats::class)->name('dashboard.stats');
    Route::get('/networks', NetworkManagement::class)->name('networks');
    Route::get('/bundles', BundleManagement::class)->name('bundles');
    Route::get('/agents', AgentManagement::class)->name('agents');
    Route::get('/settings', SettingsManagement::class)->name('settings');
});
