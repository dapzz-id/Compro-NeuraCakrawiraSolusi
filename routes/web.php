<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Public\HomeController;
use App\Http\Controllers\Public\CustomPaymentController;
use App\Http\Controllers\Admin\SuperadminController;
use App\Http\Controllers\Admin\CareerController as AdminCareerController;
use App\Http\Controllers\Client\DashboardController;
use App\Http\Controllers\Client\ServiceController;
use App\Http\Controllers\Client\CartController;
use App\Http\Controllers\Client\CheckoutController;
use App\Http\Controllers\Client\BalanceController;
use App\Http\Controllers\Client\TicketController;
use App\Http\Controllers\Client\TransactionController;
use App\Http\Controllers\Client\AffiliateController;
use App\Http\Controllers\Client\NotificationController;
use App\Http\Controllers\Public\CareerController as PublicCareerController;
use App\Http\Controllers\Admin\JobApplicationController;
use App\Http\Controllers\Admin\CareerQuestionController;
use App\Http\Controllers\Client\CareerController as ClientCareerController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\Admin\ServiceController as AdminServiceController;
use App\Http\Controllers\Admin\TransactionController as AdminTransactionController;
use App\Http\Controllers\Admin\CustomTransactionController as AdminCustomTransactionController;
use App\Http\Controllers\Admin\TicketController as AdminTicketController;
use App\Http\Controllers\Admin\ServicePlanController;
use App\Http\Controllers\Admin\PromoCodeController;
use App\Http\Controllers\Admin\NotificationController as AdminNotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/lang/{locale}', [LocaleController::class, 'switch'])->name('locale.switch');

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/career', [PublicCareerController::class, 'index'])->name('careers.index');
Route::get('/career/{career}', [PublicCareerController::class, 'show'])->name('careers.show');
Route::post('/career/{career}/apply', [PublicCareerController::class, 'apply'])->middleware('auth')->name('careers.apply');
Route::view('/terms', 'pages.terms')->name('terms');
Route::view('/privacy', 'pages.privacy')->name('privacy');

// Custom Payment Links (Public or Login-Gated depending on link configuration)
Route::get('/pay/session/{token}', [CustomPaymentController::class, 'checkout'])->name('custom-payment.checkout');
Route::get('/pay/session/{token}/receipt', [CustomPaymentController::class, 'receipt'])->name('custom-payment.receipt');
Route::get('/pay/{code}', [CustomPaymentController::class, 'show'])->name('custom-payment.show');
Route::post('/pay/{code}', [CustomPaymentController::class, 'process'])->name('custom-payment.process');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        if (auth()->user()->role === 'superadmin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('client.dashboard');
    })->name('dashboard');

    Route::prefix('client')->name('client.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
        Route::get('/services/browse', [ServiceController::class, 'browse'])->name('services.browse');
        Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('/cart/add', [CartController::class, 'store'])->name('cart.add');
        Route::delete('/cart/remove/{cart}', [CartController::class, 'destroy'])->name('cart.remove');
        Route::post('/cart/promo', [CartController::class, 'applyPromo'])->name('cart.apply-promo');
        Route::delete('/cart/promo', [CartController::class, 'removePromo'])->name('cart.remove-promo');
        Route::get('/checkout', function() { return redirect()->route('client.cart.index'); });
        Route::post('/checkout', [CheckoutController::class, 'process'])->name('checkout.process');
        Route::get('/checkout/{transaction}', [CheckoutController::class, 'repay'])->name('checkout.repay');
        Route::get('/transactions/{transaction}/receipt', [CheckoutController::class, 'receipt'])->name('transactions.receipt');

        // Billing
        Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');

        // Affiliate
        Route::get('/affiliate', [AffiliateController::class, 'index'])->name('affiliate.index');
        Route::post('/affiliate/convert', [AffiliateController::class, 'convert'])->name('affiliate.convert');
        Route::post('/affiliate/withdraw', [AffiliateController::class, 'withdraw'])->name('affiliate.withdraw');

        // Balance / Top-up
        Route::get('/balance', [BalanceController::class, 'index'])->name('balance.index');
        Route::post('/balance', [BalanceController::class, 'store'])->name('balance.store');

        // Tickets
        Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
        Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
        Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
        Route::post('/tickets/{ticket}/reply', [TicketController::class, 'reply'])->name('tickets.reply');

        // Notifications
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::get('/notifications/{notification}/go', [NotificationController::class, 'readAndRedirect'])->name('notifications.read-and-redirect');
        Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
        Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.mark-all-read');

        // My Applications
        Route::get('/careers', [ClientCareerController::class, 'index'])->name('careers.index');
    });

    Route::prefix('admin')->name('admin.')->middleware(\App\Http\Middleware\IsSuperadmin::class)->group(function () {
        Route::get('/dashboard', [SuperadminController::class, 'index'])->name('dashboard');
        Route::resource('careers', AdminCareerController::class);
        Route::get('/services', [AdminServiceController::class, 'index'])->name('services.index');
        Route::post('/services', [AdminServiceController::class, 'store'])->name('services.store');
        Route::patch('/services/{service}', [AdminServiceController::class, 'update'])->name('services.update');
        Route::delete('/services/{service}', [AdminServiceController::class, 'destroy'])->name('services.destroy');
        Route::get('/services/{service}/plans', [ServicePlanController::class, 'index'])->name('services.plans');
        Route::post('/services/{service}/plans', [ServicePlanController::class, 'store'])->name('services.plans.store');
        Route::patch('/plans/{plan}', [ServicePlanController::class, 'update'])->name('plans.update');
        Route::delete('/plans/{plan}', [ServicePlanController::class, 'destroy'])->name('plans.destroy');

        Route::get('/promo-codes', [PromoCodeController::class, 'index'])->name('promo-codes.index');
        Route::post('/promo-codes', [PromoCodeController::class, 'store'])->name('promo-codes.store');
        Route::patch('/promo-codes/{promoCode}', [PromoCodeController::class, 'update'])->name('promo-codes.update');
        Route::delete('/promo-codes/{promoCode}', [PromoCodeController::class, 'destroy'])->name('promo-codes.destroy');

        Route::get('/notifications', [AdminNotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications', [AdminNotificationController::class, 'send'])->name('notifications.send');

        Route::get('/transactions', [AdminTransactionController::class, 'index'])->name('transactions.index');
        Route::get('/transactions/{transaction}', [AdminTransactionController::class, 'show'])->name('transactions.show');

        // Custom Transactions / Payment Links
        Route::get('/custom-transactions', [AdminCustomTransactionController::class, 'index'])->name('custom-transactions.index');
        Route::post('/custom-transactions', [AdminCustomTransactionController::class, 'store'])->name('custom-transactions.store');
        Route::get('/custom-transactions/{customTransaction}', [AdminCustomTransactionController::class, 'show'])->name('custom-transactions.show');
        Route::patch('/custom-transactions/{customTransaction}', [AdminCustomTransactionController::class, 'update'])->name('custom-transactions.update');
        Route::post('/custom-transactions/{customTransaction}/toggle', [AdminCustomTransactionController::class, 'toggle'])->name('custom-transactions.toggle');
        Route::delete('/custom-transactions/{customTransaction}', [AdminCustomTransactionController::class, 'destroy'])->name('custom-transactions.destroy');

        Route::get('/tickets', [AdminTicketController::class, 'index'])->name('tickets.index');
        Route::get('/tickets/{ticket}', [AdminTicketController::class, 'show'])->name('tickets.show');
        Route::post('/tickets/{ticket}/reply', [AdminTicketController::class, 'reply'])->name('tickets.reply');
        Route::post('/tickets/{ticket}/extend', [AdminTicketController::class, 'extend'])->name('tickets.extend');
        Route::get('careers/{career}/applications', [JobApplicationController::class, 'index'])->name('careers.applications');
        Route::get('applications/{application}', [JobApplicationController::class, 'show'])->name('applications.show');
        Route::patch('applications/{application}/status', [JobApplicationController::class, 'updateStatus'])->name('applications.status');
        Route::post('careers/{career}/questions', [CareerQuestionController::class, 'store'])->name('careers.questions.store');
        Route::delete('questions/{question}', [CareerQuestionController::class, 'destroy'])->name('questions.destroy');

        // Users
        Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
        Route::get('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->name('users.show');
        Route::post('/users', [\App\Http\Controllers\Admin\UserController::class, 'store'])->name('users.store');
        Route::post('/users/{user}/toggle', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('users.toggle');

        // Client Logos
        Route::get('/logos', [\App\Http\Controllers\Admin\ClientLogoController::class, 'index'])->name('logos.index');
        Route::post('/logos', [\App\Http\Controllers\Admin\ClientLogoController::class, 'store'])->name('logos.store');
        Route::delete('/logos/{logo}', [\App\Http\Controllers\Admin\ClientLogoController::class, 'destroy'])->name('logos.destroy');

        // Legal Document Verification Review
        Route::get('/legal-verifications', [\App\Http\Controllers\Admin\LegalVerificationController::class, 'index'])->name('legal-verifications.index');
        Route::post('/legal-verifications/{verificationRequest}/approve', [\App\Http\Controllers\Admin\LegalVerificationController::class, 'approve'])->name('legal-verifications.approve');
        Route::post('/legal-verifications/{verificationRequest}/reject', [\App\Http\Controllers\Admin\LegalVerificationController::class, 'reject'])->name('legal-verifications.reject');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/profile/complete', [ProfileController::class, 'complete'])->name('profile.complete');
    Route::post('/profile/legal-verification', [\App\Http\Controllers\LegalVerificationController::class, 'store'])->name('profile.legal.store');
    Route::post('/profile/legal-verification/change', [\App\Http\Controllers\LegalVerificationController::class, 'changeRequest'])->name('profile.legal.change');
});

require __DIR__.'/auth.php';
