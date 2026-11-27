<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DailyTimeRecordController;

Route::get('/', [DailyTimeRecordController::class, 'index']);
Route::post('/sign-up', [UserController::class, 'signUp']);
Route::post('/log-in', [UserController::class, 'logIn']);
Route::post('/log-out', [UserController::class, 'logOut']);
Route::post('/time-in', [DailyTimeRecordController::class, 'timeIn']);
Route::post('/time-out', [DailyTimeRecordController::class, 'timeOut']);