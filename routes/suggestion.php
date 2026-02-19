<?php

use App\Http\Controllers\SuggestionController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'active.partner', 'terms.acceptance'])->group(function ()
{
    Route::get('/informacoes', function() {
        return view('partner.suggestions.suggestion_info');
    });
    Route::get('/lista-de-indicacoes', [SuggestionController::class, 'index'])->name('suggestion.index');
    Route::get('/indicacoes', [SuggestionController::class, 'create'])->name('suggestion.create');
    Route::post('/indicacoes', [SuggestionController::class, 'store'])->name('suggestion.store');
    Route::delete('/indicacoes/{indicacao}', [SuggestionController::class, 'destroy'])->name('suggestion.destroy');

    Route::get('/check_partner', [SuggestionController::class, 'checkSuggestion']);

    Route::patch('/indicacoes/{indicacao}/toggle-status', [SuggestionController::class, 'approveStatus'])->name('indicacoes.toggle-status');
    Route::patch('/indicacoes/{indicacao}/indicacoes.reproved-status', [SuggestionController::class, 'reprovedStatus'])->name('indicacoes.reproved-status');
    
});
