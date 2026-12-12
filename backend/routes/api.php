<?php

use App\Http\Controllers\PatientController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::group(['middleware' => 'api', 'prefix' => 'auth'], function ($router){
        Route::post('/register', [UserController::class, 'registerUser'])->name('register');
        Route::post('/login', [UserController::class, 'login'])->name('login');
        Route::post('/me', [UserController::class, 'me'])->name('me');
        Route::post('/logout', [UserController::class, 'logout'])->name('logout');
});

Route::group(['middleware' => 'api', 'prefix' => 'patient'], function($router){
        Route::post('/create', [PatientController::class, 'create'])->name('create');
        Route::post('/filter', [PatientController::class, 'filterPatient'])->name('filterPatient');
        Route::post('/filterByQuestion', [PatientController::class, 'filterByQuestion'])->name('filterByQuestion');
        
   
});
