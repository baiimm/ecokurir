<?php
use App\Http\Controllers\{AccountController, AdminController, AuthController, CourierController, CustomerController};
use App\Http\Middleware\Role;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check()
    ? redirect()->route(auth()->user()->role . '.dashboard')
    : view('welcome'))->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('akun')->name('account.')->group(function () {
    Route::get('/', [AccountController::class, 'edit'])->name('edit');
    Route::post('/', [AccountController::class, 'update'])->name('update');
    Route::post('/password', [AccountController::class, 'password'])->name('password');
});

Route::middleware(['auth', Role::class . ':customer'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/', [CustomerController::class, 'dashboard'])->name('dashboard');
    Route::get('/pesan', [CustomerController::class, 'order'])->name('order');
    Route::get('/riwayat', [CustomerController::class, 'history'])->name('history');
    Route::post('/orders', [CustomerController::class, 'store'])->name('orders.store');
    Route::post('/orders/{order}/rate', [CustomerController::class, 'rate'])->name('orders.rate');
});

Route::middleware(['auth', Role::class . ':courier'])->prefix('courier')->name('courier.')->group(function () {
    Route::get('/', [CourierController::class, 'dashboard'])->name('dashboard');
    Route::get('/tugas', [CourierController::class, 'tasks'])->name('tasks');
    Route::get('/biaya', [CourierController::class, 'expenses'])->name('expenses');
    Route::get('/rekap', [CourierController::class, 'recapPage'])->name('recap');
    Route::post('/pengaturan-biaya', [CourierController::class, 'settingsUpdate'])->name('settings.update');
    Route::post('/orders/{order}/accept', [CourierController::class, 'accept'])->name('accept');
    Route::post('/batches/accept', [CourierController::class, 'acceptBatch'])->name('batch.accept');
    Route::post('/orders/{order}/deliver', [CourierController::class, 'deliver'])->name('deliver');
    Route::post('/expenses', [CourierController::class, 'storeExpense'])->name('expenses.store');
});

Route::middleware(['auth', Role::class . ':admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/orders/{order}/cancel', [AdminController::class, 'cancel'])->name('cancel');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
});
