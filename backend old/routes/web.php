<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\EmiScheduleController;
use App\Http\Controllers\CustomerProfileController;
use App\Http\Controllers\SmartCollectionController;

Route::get('/', [CompanyProfileController::class,'index']);
Route::get('/emis', [EmiScheduleController::class, 'index'])
    ->name('emis.index');
// ===========================
// CUSTOMER PROFILE
// ===========================

Route::get('/customers/profile/{id}', [CustomerProfileController::class, 'show'])
    ->name('customers.profile');
Route::get('/smart-collection', [SmartCollectionController::class, 'index'])
    ->name('smartcollection.index');