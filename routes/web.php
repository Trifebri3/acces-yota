<?php

use App\Http\Controllers\AccessController;
use App\Http\Controllers\Auth\AccessSsoController;
use Illuminate\Support\Facades\Route;

Route::get('/auth/login', [AccessSsoController::class, 'redirect'])->name('access.login');
Route::get('/auth/callback', [AccessSsoController::class, 'callback'])->name('access.callback');
Route::post('/auth/backchannel-logout', [AccessSsoController::class, 'backchannelLogout'])->name('access.backchannel-logout');
Route::post('/auth/logout', [AccessSsoController::class, 'logout'])->name('access.logout');
Route::post('/auth/demo-login', [AccessSsoController::class, 'demoLogin'])->name('access.demo-login');

Route::get('/', [AccessController::class, 'workspace'])->name('access.workspace');

Route::middleware('auth')->group(function (): void {
    Route::get('/launch/{code}', [AccessController::class, 'launch'])->name('access.launch');
    Route::post('/apps/{code}/favorite', [AccessController::class, 'toggleFavorite'])->name('access.apps.favorite');
    Route::get('/akun', [AccessController::class, 'account'])->name('access.account');
    Route::get('/notifikasi', [AccessController::class, 'notifications'])->name('access.notifications');
    Route::post('/notifikasi/{notification}/baca', [AccessController::class, 'markNotificationRead'])->name('access.notifications.read');
    Route::get('/admin', [AccessController::class, 'admin'])->name('access.admin');
    Route::patch('/admin/users/{targetUser}', [AccessController::class, 'updateUserAccess'])->name('access.admin.users.update');
});
