<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\FriendController;
use App\Http\Controllers\FriendRequestController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/chats/{user?}', [ChatController::class, 'index'])->name('chat');
    Route::post('/chats/{user}', [ChatController::class, 'store'])->name('chat.store');

    Route::get('/friends', [FriendController::class, 'index'])->name('friend');
    Route::post('/friends', [FriendController::class, 'store'])->name('friend.send');

    Route::get('/friend/requests', [FriendRequestController::class, 'index'])->name('friend.request');
    Route::patch('/friend/requests/{friendship}/accept', [FriendRequestController::class, 'accept'])->name('friend.request.accept');
    Route::patch('/friend/requests/{friendship}/reject', [FriendRequestController::class, 'reject'])->name('friend.request.reject');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
