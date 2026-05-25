<?php

use App\Http\Controllers\OpportunityController;
use Illuminate\Support\Facades\Route;

// Dashboard Pipeline View endpoint
Route::get('/', [OpportunityController::class, 'index'])->name('opportunities.index');

// Stage and Data Capture processing endpoint
Route::patch('/opportunities/{id}/update-stage', [OpportunityController::class, 'updateStage'])->name('opportunities.update-stage');
