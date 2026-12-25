<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

Route::controller(PortfolioController::class)->group(function (): void {
    Route::get('/', 'index')->name('home');
    Route::get('/projects/{item}', 'showProject')->name('projects.show');
    Route::post('/contact', 'storeContact')->middleware('throttle:10,1')->name('contact.store');
    Route::post('/comments', 'storeComment')->middleware('throttle:10,1')->name('comments.store');
    Route::post('/comments/{comment}/like', 'toggleCommentLike')->middleware('throttle:30,1')->name('comments.like');
});

Route::middleware('guest')->group(function (): void {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->controller(AdminController::class)->group(function (): void {
    Route::get('/', 'dashboard')->name('dashboard');
    Route::get('/profile', 'profile')->name('profile');
    Route::put('/profile', 'updateProfile');

    Route::get('/messages', 'messages')->name('messages.index');
    Route::delete('/messages/{message}', 'destroyMessage')->name('messages.destroy');

    Route::get('/comments', 'comments')->name('comments.index');
    Route::post('/comments/{comment}/admin-like', 'toggleCommentAdminLike')->name('comments.admin-like');
    Route::delete('/comments/{comment}', 'destroyComment')->name('comments.destroy');

    Route::whereIn('type', ['projects', 'certificates', 'achievements', 'experiences', 'educations', 'skills'])->group(function (): void {
        Route::get('/{type}', 'index')->name('items.index');
        Route::get('/{type}/create', 'create')->name('items.create');
        Route::post('/{type}', 'store')->name('items.store');
        Route::get('/{type}/{item}/edit', 'edit')->name('items.edit');
        Route::put('/{type}/{item}', 'update')->name('items.update');
        Route::delete('/{type}/{item}', 'destroy')->name('items.destroy');
    });
});


use Illuminate\Support\Facades\DB;

Route::get('/cek-sistem', function () {
    try {
        DB::connection()->getPdo();
        $dbStatus = 'TERHUBUNG (' . DB::connection()->getDatabaseName() . ')';
    } catch (\Throwable $e) {
        $dbStatus = 'GAGAL: ' . $e->getMessage();
    }

    return response()->json([
        'app_env' => config('app.env'),
        'r2_key' => config('filesystems.disks.r2.key') ? 'TERBACA' : 'KOSONG',
        'r2_secret' => config('filesystems.disks.r2.secret') ? 'TERBACA' : 'KOSONG',
        'r2_bucket' => config('filesystems.disks.r2.bucket') ?: 'KOSONG',
        'r2_endpoint' => config('filesystems.disks.r2.endpoint') ?: 'KOSONG',
        'supabase_db' => $dbStatus,
    ]);
});