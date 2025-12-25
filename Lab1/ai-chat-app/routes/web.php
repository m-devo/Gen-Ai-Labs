<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ChatController;

// Chat routes (protected by auth middleware)
Route::middleware('auth')->group(function () {
    Route::get('/', [ChatController::class, 'index'])->name('chat.index');
    Route::post('/create', [ChatController::class, 'create'])->name('chat.create');
    Route::get('/chat/{conversation}', [ChatController::class, 'show'])->name('chat.show');
    Route::post('/chat/{conversation}/send', [ChatController::class, 'sendMessage'])->name('chat.send-message');
    Route::delete('/chat/{conversation}', [ChatController::class, 'delete'])->name('chat.delete');
    Route::get('/api/models', [ChatController::class, 'models'])->name('chat.models');
});

// Temporary: Redirect to dashboard for testing
Route::get('/test', fn () => redirect('/'))->name('test');

// Include auth routes if file exists
if (file_exists(__DIR__ . '/auth.php')) {
    require __DIR__ . '/auth.php';
}
