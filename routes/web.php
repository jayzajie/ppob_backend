<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

Route::get('/products', function () {
    return view('products');
});

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        if (Auth::user()->role !== 'superadmin') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return back()->withErrors([
                'email' => 'Access denied. Superadmin only.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        return redirect()->intended('dashboard');
    }

    return back()->withErrors([
        'email' => 'The provided credentials do not match our records.',
    ])->onlyInput('email');
});

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

use App\Http\Controllers\AdminController;

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::resource('transactions', \App\Http\Controllers\TransactionController::class);

    Route::get('/products/daily', [\App\Http\Controllers\ProductController::class, 'daily'])->name('products.daily');
    Route::get('/products/bills', [\App\Http\Controllers\ProductController::class, 'bills'])->name('products.bills');
    Route::get('/products/entertainment', [\App\Http\Controllers\ProductController::class, 'entertainment'])->name('products.entertainment');
    Route::get('/products/games', [\App\Http\Controllers\ProductController::class, 'games'])->name('products.games');
    
    Route::post('/products/sync', [\App\Http\Controllers\ProductController::class, 'sync'])->name('products.sync');
    Route::put('/products/{id}/price', [\App\Http\Controllers\ProductController::class, 'updatePrice'])->name('products.update-price');
    Route::post('/products/update-status-all', [\App\Http\Controllers\ProductController::class, 'updateStatusAll'])->name('products.update-status-all');
    Route::post('/products/bulk-markup', [\App\Http\Controllers\ProductController::class, 'bulkMarkup'])->name('products.bulk-markup');
    
    Route::resource('products', \App\Http\Controllers\ProductController::class);
    Route::resource('promo-codes', \App\Http\Controllers\Admin\PromoCodeController::class);

    Route::resource('settings/api-providers', \App\Http\Controllers\ApiProviderController::class)->names([
        'index' => 'settings.api.index',
        'store' => 'settings.api.store',
        'update' => 'settings.api.update',
        'destroy' => 'settings.api.destroy',
    ]);
});
