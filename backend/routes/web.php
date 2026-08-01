<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CompanyProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\CustomerProfileController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\GuarantorController;
use App\Http\Controllers\EmiScheduleController;
use App\Http\Controllers\CollectionController;
use App\Http\Controllers\ReceiptController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/


//==================================================
// DASHBOARD
//==================================================

Route::get('/', [DashboardController::class, 'index'])
    ->name('dashboard');


//==================================================
// COMPANY PROFILE
//==================================================

Route::get('/company', [CompanyProfileController::class, 'index'])
    ->name('company.index');

Route::post('/company/save', [CompanyProfileController::class, 'store'])
    ->name('company.store');


//==================================================
// CUSTOMER MASTER
//==================================================

Route::get('/customers', [CustomerController::class, 'index'])
    ->name('customers.index');

Route::get('/customers/create', [CustomerController::class, 'create'])
    ->name('customers.create');

Route::post('/customers/store', [CustomerController::class, 'store'])
    ->name('customers.store');

Route::get('/customers/profile/{id}', [CustomerProfileController::class, 'show'])
    ->name('customers.profile');


//==================================================
// LOAN MASTER
//==================================================

Route::get('/loans', [LoanController::class, 'index'])
    ->name('loans.index');

Route::get('/loans/create', [LoanController::class, 'create'])
    ->name('loans.create');

Route::post('/loans/store', [LoanController::class, 'store'])
    ->name('loans.store');


//==================================================
// VEHICLE MASTER
//==================================================

Route::get('/vehicles', [VehicleController::class, 'index'])
    ->name('vehicles.index');

Route::get('/vehicles/create', [VehicleController::class, 'create'])
    ->name('vehicles.create');

Route::post('/vehicles/store', [VehicleController::class, 'store'])
    ->name('vehicles.store');


//==================================================
// GUARANTOR MASTER
//==================================================

Route::get('/guarantors', [GuarantorController::class, 'index'])
    ->name('guarantors.index');

Route::get('/guarantors/create', [GuarantorController::class, 'create'])
    ->name('guarantors.create');

Route::post('/guarantors/store', [GuarantorController::class, 'store'])
    ->name('guarantors.store');


//==================================================
// EMI SCHEDULE
//==================================================

Route::get('/emis', [EmiScheduleController::class, 'index'])
    ->name('emis.index');


//==================================================
// DAILY COLLECTION
//==================================================

Route::get('/collections', [CollectionController::class, 'index'])
    ->name('collections.index');

Route::get('/collections/create', [CollectionController::class, 'create'])
    ->name('collections.create');

Route::post('/collections/store', [CollectionController::class, 'store'])
    ->name('collections.store');


//==================================================
// RECEIPTS
//==================================================

Route::get('/receipts', [ReceiptController::class, 'index'])
    ->name('receipts.index');


//==================================================
// REPORT CENTER
//==================================================

Route::get('/reports', [ReportController::class, 'index'])
    ->name('reports.index');

Route::get('/reports/daily', [ReportController::class, 'dailyCollection'])
    ->name('reports.daily');

Route::get('/reports/daily/excel', [ReportController::class, 'exportDailyExcel'])
    ->name('reports.daily.excel');

Route::get('/reports/monthly', [ReportController::class, 'monthlyCollection'])
    ->name('reports.monthly');

Route::get('/reports/customer-ledger', [ReportController::class, 'customerLedger'])
    ->name('reports.customerledger');

Route::get('/reports/loan-ledger', [ReportController::class, 'loanLedger'])
    ->name('reports.loanledger');

Route::get('/reports/outstanding', [ReportController::class, 'outstanding'])
    ->name('reports.outstanding');

Route::get('/reports/overdue', [ReportController::class, 'overdue'])
    ->name('reports.overdue');

Route::get('/reports/cash-book', [ReportController::class, 'cashBook'])
    ->name('reports.cashbook');

Route::get('/reports/bank-book', [ReportController::class, 'bankBook'])
    ->name('reports.bankbook');