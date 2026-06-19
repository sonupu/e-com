<?php

use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Livewire\Storefront;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public storefront
|--------------------------------------------------------------------------
*/
Route::get('/', Storefront\Home::class)->name('home');
Route::get('/search', Storefront\Search::class)->name('search');
Route::get('/c/{category}', Storefront\CategoryShow::class)->name('category.show');
Route::get('/p/{product}', Storefront\ProductShow::class)->name('product.show');
Route::get('/compare', Storefront\Compare::class)->name('compare');
Route::get('/cart', Storefront\CartPage::class)->name('cart');
Route::get('/rfq', Storefront\RfqForm::class)->name('rfq.create');
Route::get('/support', Storefront\SupportCenter::class)->name('support');
Route::get('/blog', fn () => view('storefront.blog'))->name('blog');
Route::get('/page/{slug}', Storefront\PageShow::class)->name('page.show');

/*
|--------------------------------------------------------------------------
| Guest auth
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

Route::post('/logout', function () {
    AuditLog::record('auth.logout');
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect('/');
})->name('logout');

/*
|--------------------------------------------------------------------------
| Checkout (authenticated)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/checkout', Storefront\Checkout::class)->name('checkout');
});

/*
|--------------------------------------------------------------------------
| Customer dashboard
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->prefix('account')->group(function () {
    Route::get('/', App\Livewire\Customer\Dashboard::class)->name('customer.dashboard');
    Route::get('/orders', App\Livewire\Customer\Orders::class)->name('customer.orders');
    Route::get('/orders/{order}', App\Livewire\Customer\OrderShow::class)->name('customer.orders.show');
    Route::get('/invoices', App\Livewire\Customer\Invoices::class)->name('customer.invoices');
    Route::get('/rfqs', App\Livewire\Customer\Rfqs::class)->name('customer.rfqs');
    Route::get('/rfqs/{rfq}', App\Livewire\Customer\RfqShow::class)->name('customer.rfqs.show');
    Route::get('/wishlist', App\Livewire\Customer\Wishlist::class)->name('customer.wishlist');
    Route::get('/returns', App\Livewire\Customer\Returns::class)->name('customer.returns');
    Route::get('/addresses', App\Livewire\Customer\Addresses::class)->name('customer.addresses');
    Route::get('/tickets', App\Livewire\Customer\Tickets::class)->name('customer.tickets');
});

/*
|--------------------------------------------------------------------------
| Dealer dashboard
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:dealer|distributor|admin'])->prefix('dealer')->group(function () {
    Route::get('/', App\Livewire\Dealer\Dashboard::class)->name('dealer.dashboard');
    Route::get('/pricing', App\Livewire\Dealer\Pricing::class)->name('dealer.pricing');
    Route::get('/bulk-upload', App\Livewire\Dealer\BulkUpload::class)->name('dealer.bulk');
    Route::get('/rfqs', App\Livewire\Customer\Rfqs::class)->name('dealer.rfqs');
    Route::get('/orders', App\Livewire\Customer\Orders::class)->name('dealer.orders');
    Route::get('/credit', App\Livewire\Dealer\Credit::class)->name('dealer.credit');
    Route::get('/reports', App\Livewire\Dealer\Reports::class)->name('dealer.reports');
});

/*
|--------------------------------------------------------------------------
| Distributor dashboard
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:distributor|admin'])->prefix('distributor')->group(function () {
    Route::get('/', App\Livewire\Distributor\Dashboard::class)->name('distributor.dashboard');
    Route::get('/dealers', App\Livewire\Distributor\Dealers::class)->name('distributor.dealers');
    Route::get('/onboarding', App\Livewire\Distributor\Onboarding::class)->name('distributor.onboarding');
    Route::get('/stock', App\Livewire\Distributor\StockRequests::class)->name('distributor.stock');
    Route::get('/analytics', App\Livewire\Distributor\Analytics::class)->name('distributor.analytics');
});

/*
|--------------------------------------------------------------------------
| Admin panel
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/', App\Livewire\Admin\Dashboard::class)->name('admin.dashboard');
    Route::get('/products', App\Livewire\Admin\Products::class)->name('admin.products');
    Route::get('/categories', App\Livewire\Admin\Categories::class)->name('admin.categories');
    Route::get('/pricing', App\Livewire\Admin\Pricing::class)->name('admin.pricing');
    Route::get('/orders', App\Livewire\Admin\Orders::class)->name('admin.orders');
    Route::get('/rfqs', App\Livewire\Admin\Rfqs::class)->name('admin.rfqs');
    Route::get('/users', App\Livewire\Admin\Users::class)->name('admin.users');
    Route::get('/promotions', App\Livewire\Admin\Promotions::class)->name('admin.promotions');
    Route::get('/pages', App\Livewire\Admin\Pages::class)->name('admin.pages');
    Route::get('/tickets', App\Livewire\Admin\Tickets::class)->name('admin.tickets');
    Route::get('/audit', App\Livewire\Admin\Audit::class)->name('admin.audit');
});
