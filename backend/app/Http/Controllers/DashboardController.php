<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Loan;
use App\Models\Vehicle;
use App\Models\Guarantor;
use App\Models\Collection;
use App\Models\EmiSchedule;

class DashboardController extends Controller
{
    public function index()
    {
        $totalCustomers = Customer::count();

        $totalLoans = Loan::count();

        $activeLoans = Loan::where('status','Active')->count();

        $totalVehicles = Vehicle::count();

        $totalGuarantors = Guarantor::count();

        $totalFinance = Loan::sum('finance_amount');

        $todayCollection = Collection::whereDate(
            'collection_date',
            today()
        )->sum('amount');

        $monthCollection = Collection::whereMonth(
            'collection_date',
            now()->month
        )->whereYear(
            'collection_date',
            now()->year
        )->sum('amount');

        $pendingEmi = EmiSchedule::where('status','Pending')->count();

        $paidEmi = EmiSchedule::where('status','Paid')->count();

        $overdueEmi = EmiSchedule::where('due_date','<',today())
                        ->where('status','Pending')
                        ->count();

        $recentCollections = Collection::with('loan.customer')
                            ->latest()
                            ->take(10)
                            ->get();

        return view('dashboard',compact(
            'totalCustomers',
            'totalLoans',
            'activeLoans',
            'totalVehicles',
            'totalGuarantors',
            'totalFinance',
            'todayCollection',
            'monthCollection',
            'pendingEmi',
            'paidEmi',
            'overdueEmi',
            'recentCollections'
        ));
    }
}