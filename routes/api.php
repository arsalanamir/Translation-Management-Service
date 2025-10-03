<?php

use App\Http\Controllers\Api\TranslationController;
use Illuminate\Support\Facades\Route;

Route::middleware(['api_token_auth'])->group(function (): void {
    Route::get('translations', [TranslationController::class, 'index']);
    Route::post('translations', [TranslationController::class, 'store']);
    Route::get('translations/{id}', [TranslationController::class, 'show']);
    Route::put('translations/{id}', [TranslationController::class, 'update']);
    Route::delete('translations/{id}', [TranslationController::class, 'destroy']);

    Route::get('translations/export/json', [TranslationController::class, 'exportJson']);
});
