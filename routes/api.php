<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PageController;

Route::get('/services', [ServiceController::class, 'index']);
Route::post('/contact', [InquiryController::class, 'store']);
Route::get('/pages/{slug}', [PageController::class, 'show']);