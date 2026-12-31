<?php

use App\Http\Controllers\AdminAccountsController;
use App\Http\Controllers\AdminBackupController;
use App\Http\Controllers\AdminBeneficiaryExcelController;
use App\Http\Controllers\AdminIncompleteOrdersController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CustomerDashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\PreferencesController;
use App\Http\Controllers\SitemapController;
use App\Livewire\AdminAccounts;
use App\Livewire\AdminBeneficiaryCreate;
use App\Livewire\AdminCampaignShow;
use App\Livewire\AdminDashboard;
use App\Livewire\AdminOrderShow;
use App\Livewire\AdminUserForm;
use App\Livewire\ContactPage;
use App\Livewire\DistributorAccount;
use App\Livewire\DistributorCampaigns;
use App\Livewire\DistributorCampaignShow;
use App\Livewire\DistributorPortal;
use App\Livewire\DistributorSmsPage;
use App\Livewire\GiftCheckout;
use App\Livewire\GiftsCatalog;
use App\Livewire\HomePage;
use App\Livewire\OrganizationCampaignCreate;
use App\Livewire\OrganizationCandidateCreate;
use App\Livewire\TrackOrderPage;
use App\Livewire\UserProfile;
use Illuminate\Support\Facades\Route;

// Public Bilingual Storefront & Individual Gifting
Route::get('/sitemap.xml', [SitemapController::class, 'index'])->name('sitemap');
Route::get('/', HomePage::class)->name('home');
Route::get('/gifts', GiftsCatalog::class)->name('gifts.index');
Route::get('/gift', GiftCheckout::class)->name('gift.checkout');
Route::get('/orders/{orderNumber}/invoice', [InvoiceController::class, 'show'])
    ->name('orders.invoice')
    ->middleware('signed');
Route::get('/orders/{orderNumber}/invoice/download', [InvoiceController::class, 'download'])
    ->name('orders.invoice.download')
    ->middleware('signed');
Route::get('/contact', ContactPage::class)->name('contact');
Route::get('/track', TrackOrderPage::class)->name('orders.track');
Route::view('/for-organizations', 'services.organizations')->name('services.organizations');
Route::view('/for-distributors', 'services.distributors')->name('services.distributors');

// Locale (AR/EN) & Currency (USD/EUR/JOD/ILS) Preferences
Route::get('/locale/{locale}', [PreferencesController::class, 'setLocale'])->name('preferences.locale');
Route::post('/currency', [PreferencesController::class, 'setCurrency'])->name('preferences.currency');

// Authentication (Rate-Limited)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware(['guest', 'throttle:6,1']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register')->middleware('guest');
Route::post('/register', [AuthController::class, 'register'])->name('register.post')->middleware(['guest', 'throttle:5,1']);
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request')->middleware('guest');
Route::post('/forgot-password', [AuthController::class, 'sendResetLinkEmail'])->name('password.email')->middleware(['guest', 'throttle:5,1']);
Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])->name('password.reset')->middleware('guest');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update')->middleware(['guest', 'throttle:5,1']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/profile', UserProfile::class)->name('profile.edit')->middleware('auth');

// Logged-in User Shopping Cart (Unpaid Abandoned Carts & Remarketing)
Route::middleware('auth')->group(function () {
    Route::get('/my-cart', [CartController::class, 'index'])->name('cart.index');
    Route::delete('/my-cart/{cartItem}', [CartController::class, 'destroy'])
        ->whereNumber('cartItem')
        ->name('cart.destroy');
});

// Customer / Buyer Optional Dashboard (Purchase Tracking & Beneficiaries History)
Route::middleware(['auth', 'role:customer,admin'])->group(function () {
    Route::get('/my-gifts', [CustomerDashboardController::class, 'index'])->name('customer.dashboard');
    Route::get('/my-gifts/orders', [CustomerDashboardController::class, 'orders'])->name('customer.orders');
    Route::get('/my-gifts/beneficiaries', [CustomerDashboardController::class, 'beneficiaries'])->name('customer.beneficiaries');
    Route::get('/my-gifts/orders/{order}', [CustomerDashboardController::class, 'showOrder'])
        ->whereNumber('order')
        ->name('customer.orders.show');
    Route::post('/my-gifts/orders/{order}/cancel', [CustomerDashboardController::class, 'cancelOrder'])
        ->whereNumber('order')
        ->name('customer.orders.cancel');
});

// Organization Portal (Bulk Orders, Bilingual Excel/CSV Imports, Closure Reports)
Route::middleware(['auth', 'role:organization'])->prefix('organization')->name('organization.')->group(function () {
    Route::get('/', [OrganizationController::class, 'dashboard'])->name('dashboard');
    Route::get('/batches', [OrganizationController::class, 'batches'])->name('batches');
    Route::get('/beneficiaries', [OrganizationController::class, 'beneficiaries'])->name('beneficiaries');
    Route::get('/campaigns/create', OrganizationCampaignCreate::class)->name('campaigns.create');
    Route::get('/template', [OrganizationController::class, 'downloadTemplate'])->name('template');
    Route::post('/bulk', [OrganizationController::class, 'createBulkOrder'])->name('bulk');
    Route::post('/import', [OrganizationController::class, 'uploadImport'])->name('import');
    Route::get('/batches/{batch}', [OrganizationController::class, 'showBatch'])->whereNumber('batch')->name('batches.show');
    Route::delete('/batches/{batch}/draft', [OrganizationController::class, 'destroyDraft'])->whereNumber('batch')->name('batches.destroy_draft');
    Route::post('/batches/{batch}/pay', [OrganizationController::class, 'payBatch'])->name('batches.pay');
    Route::get('/batches/{batch}/export', [OrganizationController::class, 'exportClosureCsv'])->name('batches.export');
    Route::get('/candidates/create', OrganizationCandidateCreate::class)->name('candidates.create');
    Route::get('/candidates/export', [OrganizationController::class, 'exportCandidates'])->name('candidates.export');
    Route::get('/candidates/template', [OrganizationController::class, 'downloadCandidatesTemplate'])->name('candidates.template');
    Route::get('/beneficiaries/print', [OrganizationController::class, 'printBeneficiaries'])->name('beneficiaries.print');
    Route::post('/candidates', [OrganizationController::class, 'storeCandidate'])->name('candidates.store');
    Route::post('/candidates/{candidate}/status', [OrganizationController::class, 'updateCandidateStatus'])->name('candidates.status');
});

// Distributor Lightweight Portal (Orders, Organization Campaigns & Pickup Reminder SMS)
Route::middleware(['auth', 'role:distributor'])->group(function () {
    Route::get('/distributor', DistributorPortal::class)->name('distributor.portal');
    Route::get('/distributor/campaigns', DistributorCampaigns::class)->name('distributor.campaigns');
    Route::get('/distributor/campaigns/{batch}', DistributorCampaignShow::class)
        ->whereNumber('batch')
        ->name('distributor.campaigns.show');
    Route::get('/distributor/sms', DistributorSmsPage::class)->name('distributor.sms');
    Route::get('/distributor/account', DistributorAccount::class)->name('distributor.account');
    Route::get('/distributor/account/statement', [AdminAccountsController::class, 'printDistributorStatement'])
        ->name('distributor.account.statement');
});

// Admin Control Panel (Dedicated Section Pages)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin', AdminDashboard::class)->name('admin.dashboard');
    Route::get('/admin/accounts', AdminAccounts::class)->name('admin.accounts');
    Route::get('/admin/accounts/transactions', AdminAccounts::class)->name('admin.accounts.transactions');
    Route::get('/admin/accounts/{merchantAccount}/statement', [AdminAccountsController::class, 'printStatement'])
        ->whereNumber('merchantAccount')
        ->name('admin.accounts.statement');
    Route::get('/admin/users/create', AdminUserForm::class)->name('admin.users.create');
    Route::get('/admin/users/{user}/edit', AdminUserForm::class)
        ->whereNumber('user')
        ->name('admin.users.edit');
    Route::get('/admin/beneficiaries/create', AdminBeneficiaryCreate::class)
        ->name('admin.beneficiaries.create');
    Route::get('/admin/beneficiaries/export', [AdminBeneficiaryExcelController::class, 'export'])
        ->name('admin.beneficiaries.export');
    Route::get('/admin/beneficiaries/template', [AdminBeneficiaryExcelController::class, 'template'])
        ->name('admin.beneficiaries.template');
    Route::get('/admin/orders/{order}/print', [InvoiceController::class, 'printAdminOrder'])
        ->whereNumber('order')
        ->name('admin.orders.print');
    Route::get('/admin/orders/{order}', AdminOrderShow::class)
        ->whereNumber('order')
        ->name('admin.orders.show');
    Route::get('/admin/campaigns/{batch}', AdminCampaignShow::class)
        ->whereNumber('batch')
        ->name('admin.campaigns.show');
    Route::get('/admin/incomplete-orders/export', [AdminIncompleteOrdersController::class, 'export'])
        ->name('admin.incomplete_orders.export');
    Route::get('/admin/backups/{filename}/download', [AdminBackupController::class, 'download'])
        ->where('filename', '[A-Za-z0-9_\-\.]+')
        ->name('admin.backups.download');
    Route::get('/admin/{section}', AdminDashboard::class)
        ->where('section', 'overview|catalog|baskets|categories|pricing|beneficiaries|orders|incomplete-orders|campaigns|campaign-beneficiaries|blind-orders|users|sms-settings|contacts|backups|activity-logs')
        ->name('admin.section');
});
