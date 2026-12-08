<?php

use App\Http\Controllers\ChatController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PredictController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/metodologi', [PageController::class, 'methodology'])->name('methodology');

Route::get('/locale/{locale}', [LocaleController::class, 'switchGet'])
    ->whereIn('locale', ['id', 'en'])
    ->name('locale.switch.get');
Route::post('/locale', [LocaleController::class, 'switch'])->name('locale.switch');

Route::post('/predict', PredictController::class)
    ->middleware('throttle:predict')
    ->name('predict');

Route::prefix('api/chat')->group(function () {
    Route::get('/history', [ChatController::class, 'history'])->name('chat.history');
    Route::post('/', [ChatController::class, 'send'])
        ->middleware('throttle:chat')
        ->name('chat.send');
    Route::delete('/', [ChatController::class, 'clear'])->name('chat.clear');
});
