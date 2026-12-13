<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\GoogleDriveController;
use App\Http\Controllers\TicketController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Route;

Route::get('/google-drive/callback', [
    GoogleDriveController::class,
    'callback',
])->name('google-drive.callback');

Route::view('/', 'public.home')->name('home');
Route::view('/panduan', 'public.panduan')->name('panduan');
Route::get('/form-lapor', [TicketController::class, 'create'])->name('laporan.form');
Route::post('/store-laporan', [TicketController::class, 'storeReport'])
    ->middleware('throttle:5,1')
    ->name('laporan.store');
Route::get('/laporan-sukses', [TicketController::class, 'sukses'])->name('laporan.sukses');
Route::get('/lacak-status', [TicketController::class, 'lacakStatus'])
    ->middleware('throttle:20,1')
    ->name('lacak.status');
Route::get('/lacak-status/{ticketCode}/lampiran/{fileIndex}', [TicketController::class, 'showAttachment'])
    ->whereNumber('fileIndex')
    ->middleware('throttle:30,1')
    ->name('lacak.lampiran');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('auth.login');
    Route::post('/admin/login', [AuthController::class, 'login'])->name('auth.login.submit');
});

Route::post('/admin/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware(['auth', AdminMiddleware::class])->group(function () {
    Route::get('/admin/google-drive', [GoogleDriveController::class, 'status'])
        ->name('admin.google-drive');
    Route::get('/google-drive/connect', [GoogleDriveController::class, 'redirectToGoogle'])
        ->name('google-drive.connect');

    Route::livewire('/admin/dashboard', 'admin.dashboard-index')
        ->name('admin.dashboard');

    Route::livewire('/admin/manage-user', 'admin.manage-user')
        ->name('manage-user');

    Route::livewire('/admin/manage-laporan', 'admin.manage-laporan')
        ->name('manage-laporan');
});
