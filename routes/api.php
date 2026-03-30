<?php

use Illuminate\Http\Request;
use App\Http\Controllers\UcasApiController;
use Illuminate\Support\Facades\Route;


Route::post('/ucas/login', [UcasApiController::class, 'login']);
Route::post('/ucas/get-table', [UcasApiController::class, 'getTable']);
Route::get('/ucas/student-table/{studentNumber}', [UcasApiController::class, 'showStudentTable']);