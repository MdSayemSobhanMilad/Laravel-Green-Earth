<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'landingPageAction']);
Route::get('/about', [HomeController::class,'aboutPageAction']);
Route::get('/service', [HomeController::class,'servicePageAction']);
Route::get('/project', [HomeController::class,'projectPageAction']);
Route::get('/resources', [HomeController::class,'resourcesPageAction']);
Route::get('/blog', [HomeController::class,'blogPageAction']);
Route::get('/contact', [HomeController::class,'contactPageAction']);



use App\Http\Controllers\ServiceController;

Route::get('/service', [ServiceController::class,'index']);
Route::post('/service', [ServiceController::class,'store']);

Route::get('/service/{id}/edit', [ServiceController::class, 'edit']);
Route::put('/service/{id}', [ServiceController::class, 'update']);
Route::delete('/service/{id}', [ServiceController::class, 'destroy']);
