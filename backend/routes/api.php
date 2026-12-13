<?php

use App\Http\Controllers\PatientController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => ['api'], 'prefix' => 'auth'], function ($router) {

        Route::post('/register', [UserController::class, 'registerUser']);
        Route::post('/login', [UserController::class, 'login']);

        Route::middleware(['auth:api', 'admin'])->group(function () {
                Route::post('/me', [UserController::class, 'me']);
        });

        Route::post('/logout', [UserController::class, 'logout']);
});

Route::group(['middleware' => ['api'], 'prefix' => 'patient'], function () {
    Route::post('/create', [PatientController::class, 'create']);
});

Route::group(['middleware' => ['api', 'auth:api', 'admin'], 'prefix' => 'patient'], function ($router) {

        Route::post('/filter', [PatientController::class, 'filterPatient']);
        Route::post('/filterByQuestion', [PatientController::class, 'filterByQuestion']);
        Route::post('/total', [PatientController::class, 'downloadPdfTotal']);
        Route::post('/altered', [PatientController::class, 'downloadPdfAltered']);
        Route::post('/normal', [PatientController::class, 'downloadPdfNormal']);
        Route::get('/dashboard', [PatientController::class, 'getDashboardStats']);
});
