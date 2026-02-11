<?php

use Illuminate\Support\Facades\Route;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
use App\Http\Controllers\EmployeeOrderController;
use App\Http\Controllers\KitchenController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\UserOrdersController;
use App\Http\Controllers\AdminReportsController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminItemController;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Redirect;

// Auth
Route::middleware('guest')->group(function () {
	Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
	Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Locale switcher
Route::get('/locale/{lang}', function (string $lang) {
	if (! in_array($lang, ['ar', 'en'])) {
		$lang = 'ar';
	}
	Session::put('locale', $lang);
	return Redirect::back();
})->name('locale.switch');

// Protected screens (localized)
Route::group([
	'prefix' => LaravelLocalization::setLocale(),
	'middleware' => ['localeSessionRedirect', 'localizationRedirect', 'localeViewPath', 'auth', 'force.password.change'],
], function () {
	// Employee order screen
	Route::get('/', [EmployeeOrderController::class, 'index'])->middleware('can:employee')->name('employee.index');
	Route::post('/orders', [EmployeeOrderController::class, 'store'])->middleware('can:employee')->name('orders.store');

	// Kitchen/waiter screen
	Route::get('/kitchen', [KitchenController::class, 'index'])->middleware('can:waiter')->name('kitchen.index');
	Route::get('/kitchen/data', [KitchenController::class, 'data'])->middleware('can:waiter')->name('kitchen.data');
	Route::post('/orders/{order}/status', [KitchenController::class, 'updateStatus'])->middleware('can:waiter')->name('orders.updateStatus');

	// Waiter delivered orders view
	Route::get('/waiter/delivered', [KitchenController::class, 'delivered'])->middleware('can:waiter')->name('waiter.delivered');

	// Waiter status-filtered today view
	Route::get('/waiter/status/{status}', [KitchenController::class, 'statusToday'])->middleware('can:waiter')->name('waiter.status');

	// Dashboard & reports (admin only)
	Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('can:admin')->name('dashboard.index');

	// My Orders
	Route::get('/my/orders', [UserOrdersController::class, 'index'])->name('my.orders');

	// Admin detailed reports
	Route::get('/reports', [AdminReportsController::class, 'index'])->middleware('can:admin')->name('admin.reports');

	// Admin users management
	Route::middleware('can:admin')->group(function() {
		Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users.index');
		Route::get('/admin/users/create', [AdminUserController::class, 'create'])->name('admin.users.create');
		Route::post('/admin/users', [AdminUserController::class, 'store'])->name('admin.users.store');
		Route::get('/admin/users/{user}/edit', [AdminUserController::class, 'edit'])->name('admin.users.edit');
		Route::put('/admin/users/{user}', [AdminUserController::class, 'update'])->name('admin.users.update');
		Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');

		// Items CRUD
		Route::get('/admin/items', [AdminItemController::class, 'index'])->name('admin.items.index');
		Route::get('/admin/items/create', [AdminItemController::class, 'create'])->name('admin.items.create');
		Route::post('/admin/items', [AdminItemController::class, 'store'])->name('admin.items.store');
		Route::get('/admin/items/{item}/edit', [AdminItemController::class, 'edit'])->name('admin.items.edit');
		Route::put('/admin/items/{item}', [AdminItemController::class, 'update'])->name('admin.items.update');
		Route::delete('/admin/items/{item}', [AdminItemController::class, 'destroy'])->name('admin.items.destroy');
	});

	// Account management
	Route::get('/account', [AccountController::class, 'index'])->name('account.index');
	Route::post('/account/password', [AccountController::class, 'updatePassword'])->name('account.password');
	Route::post('/account/photo', [AccountController::class, 'updatePhoto'])->name('account.photo');
});
