<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\GuarantorController;
use App\Http\Controllers\EmiScheduleController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ===========================
// COMPANY
// ===========================

Route::get('/', [CompanyProfileController::class, 'index'])
    ->name('company.index');

Route::post('/company/save', [CompanyProfileController::class, 'store'])
    ->name('company.store');


// ===========================
// CUSTOMER MASTER
// ===========================

Route::get('/customers', [CustomerController::class, 'index'])
    ->name('customers.index');

Route::get('/customers/create', [CustomerController::class, 'create'])
    ->name('customers.create');

Route::post('/customers/store', [CustomerController::class, 'store'])
    ->name('customers.store');


// ===========================
// LOAN MASTER
// ===========================

Route::get('/loans', [LoanController::class, 'index'])
    ->name('loans.index');

Route::get('/loans/create', [LoanController::class, 'create'])
    ->name('loans.create');

Route::post('/loans/store', [LoanController::class, 'store'])
    ->name('loans.store');


// ===========================
// VEHICLE MASTER
// ===========================

Route::get('/vehicles', [VehicleController::class, 'index'])
    ->name('vehicles.index');

Route::get('/vehicles/create', [VehicleController::class, 'create'])
    ->name('vehicles.create');

Route::post('/vehicles/store', [VehicleController::class, 'store'])
    ->name('vehicles.store');


// ===========================
// GUARANTOR MASTER
// ===========================

Route::get('/guarantors', [GuarantorController::class, 'index'])
    ->name('guarantors.index');

Route::get('/guarantors/create', [GuarantorController::class, 'create'])
    ->name('guarantors.create');

Route::post('/guarantors/store', [GuarantorController::class, 'store'])
    ->name('guarantors.store');
// ===========================
// EMI SCHEDULE
// ===========================

Route::get('/emis', [EmiScheduleController::class, 'index'])
    ->name('emis.index');
// ===========================
// COLLECTION
// ===========================

Route::get('/collections', [CollectionController::class, 'index'])
    ->name('collections.index');

Route::get('/collections/create', [CollectionController::class, 'create'])
    ->name('collections.create');

Route::post('/collections/store', [CollectionController::class, 'store'])
    ->name('collections.store');
// ===========================
// RECEIPTS
// ===========================

Route::get('/receipts', [ReceiptController::class,'index'])
    ->name('receipts.index');

Route::get('/receipts/{id}', [ReceiptController::class,'show'])
    ->name('receipts.show');
Route::get('/', [DashboardController::class,'index'])
    ->name('dashboard');
// ===========================
// REPORT CENTER
// ===========================

Route::get('/reports', [ReportController::class,'index'])
    ->name('reports.index');

Route::get('/reports/daily-collection', [ReportController::class,'dailyCollection'])
    ->name('reports.daily');

Route::get('/reports/monthly-collection', [ReportController::class,'monthlyCollection'])
    ->name('reports.monthly');

Route::get('/reports/outstanding', [ReportController::class,'outstanding'])
    ->name('reports.outstanding');

Route::get('/reports/emi-due', [ReportController::class,'emiDue'])
    ->name('reports.emi_due');

Route::get('/reports/overdue', [ReportController::class,'overdue'])
    ->name('reports.overdue');