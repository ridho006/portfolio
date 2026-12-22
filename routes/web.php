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
