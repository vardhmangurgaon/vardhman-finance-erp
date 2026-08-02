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
use App\Http\Controllers\SmartCollectionController;
use App\Http\Controllers\ReportCenterController;
use App\Http\Controllers\RazorpayController;
use App\Http\Controllers\LoanLedgerController;
use App\Http\Controllers\CustomerLedgerController;
use App\Http\Controllers\CashBookController;
use App\Http\Controllers\BankBookController;

Route::prefix('reports')
    ->name('reports.')
    ->group(function () {

        Route::get(
            '/',
            [ReportCenterController::class, 'index']
        )->name('index');

        Route::get(
            '/daily',
            [ReportCenterController::class, 'daily']
        )->name('daily');
    });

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
// SMART COLLECTION
//==================================================

Route::get('/smart-collection', [SmartCollectionController::class, 'index'])
    ->name('smartcollection.index');

Route::post('/smart-collection', [SmartCollectionController::class, 'store'])
    ->name('smartcollection.store');

Route::get('/smart-collection/receipt/{collection}', [SmartCollectionController::class, 'receipt'])
    ->name('smartcollection.receipt');


//==================================================
// RECEIPTS
//==================================================

Route::get('/receipts', [ReceiptController::class, 'index'])
    ->name('receipts.index');


//==================================================
// REPORT CENTER
//==================================================

Route::get('/reports', [ReportCenterController::class, 'index'])
    ->name('reports.index');

Route::get('/reports/daily', [ReportCenterController::class, 'dailyCollection'])
    ->name('reports.daily');

Route::get('/reports/daily/excel', [ReportCenterController::class, 'exportDailyExcel'])
    ->name('reports.daily.excel');

Route::get('/reports/monthly', [ReportCenterController::class, 'monthlyCollection'])
    ->name('reports.monthly');

Route::get('/reports/customer-ledger', [ReportCenterController::class, 'customerLedger'])
    ->name('reports.customerledger');

Route::get('/reports/loan-ledger', [ReportCenterController::class, 'loanLedger'])
    ->name('reports.loanledger');

Route::get('/reports/outstanding', [ReportCenterController::class, 'outstanding'])
    ->name('reports.outstanding');

Route::get('/reports/overdue', [ReportCenterController::class, 'overdue'])
    ->name('reports.overdue');

Route::get('/reports/cash-book', [ReportCenterController::class, 'cashBook'])
    ->name('reports.cashbook');

Route::get('/reports/bank-book', [ReportCenterController::class, 'bankBook'])
    ->name('reports.bankbook');
    Route::get('/loan-ledger', [LoanLedgerController::class, 'index'])
    ->name('loanledger.index');

Route::get('/loan-ledger/{loan}/print', [LoanLedgerController::class, 'print'])
    ->name('loanledger.print');
    /*
|--------------------------------------------------------------------------
| Customer Ledger
|--------------------------------------------------------------------------
*/


Route::get('/customer-ledger', [CustomerLedgerController::class, 'index'])
    ->name('customerledger.index');

Route::get('/customer-ledger/{customer}/print', [CustomerLedgerController::class, 'print'])
    ->name('customerledger.print');
   

/*
|--------------------------------------------------------------------------
| Cash Book
|--------------------------------------------------------------------------
*/

Route::get('/cash-book', [CashBookController::class, 'index'])
    ->name('cashbook.index');

Route::get('/cash-book/print', [CashBookController::class, 'print'])
    ->name('cashbook.print');
    

/*
|--------------------------------------------------------------------------
| Bank Book
|--------------------------------------------------------------------------
*/

Route::get('/bank-book', [BankBookController::class, 'index'])
    ->name('bankbook.index');

Route::get('/bank-book/print', [BankBookController::class, 'print'])
    ->name('bankbook.print');
    /*
|--------------------------------------------------------------------------
| Razorpay
|--------------------------------------------------------------------------
*/

Route::prefix('razorpay')
    ->name('razorpay.')
    ->group(function () {

        Route::get(
            '/checkout/{loan}',
            [RazorpayController::class, 'checkout']
        )->name('checkout');

        Route::post(
            '/create-order',
            [RazorpayController::class, 'createOrder']
        )->name('create-order');

        Route::post(
            '/verify',
            [RazorpayController::class, 'verify']
        )->name('verify');

        Route::post(
            '/webhook',
            [RazorpayController::class, 'webhook']
        )->name('webhook');

        Route::get(
            '/success/{collection}',
            [RazorpayController::class, 'success']
        )->name('success');

        Route::get(
            '/failed',
            [RazorpayController::class, 'failed']
        )->name('failed');

        Route::get(
            '/status/{paymentId}',
            [RazorpayController::class, 'paymentStatus']
        )->name('status');

        Route::post(
            '/payment-link',
            [RazorpayController::class, 'paymentLink']
        )->name('payment-link');

        Route::post(
            '/refund',
            [RazorpayController::class, 'refund']
        )->name('refund');

        Route::get(
            '/health',
            [RazorpayController::class, 'health']
        )->name('health');

    });