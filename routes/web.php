<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index']);
Route::get('/commits/{repo}', [DashboardController::class, 'commits']);
Route::get('/commit-activity/{repo}', [DashboardController::class, 'commitActivity']);
Route::post('/cache/clear', [DashboardController::class, 'clearCache']);
 