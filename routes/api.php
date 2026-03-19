<?php

use App\Http\Controllers\Api\LeadController;
use App\Http\Controllers\Api\LeadNoteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/leads', [LeadController::class, 'index']);
Route::post('/leads/{lead}/notes', [LeadNoteController::class, 'store']);
