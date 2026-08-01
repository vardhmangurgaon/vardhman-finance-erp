<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Collection;
use App\Models\Loan;
use App\Models\Customer;
use App\Models\EmiSchedule;
use App\Exports\DailyCollectionExport;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    /**
     * Report Dashboard
     */
    public function index()
    {
        return view('reports.index', [

            'todayCollection' => Collection::whereDate('collection_date', today())->sum('amount'),

            'monthCollection' => Collection::whereMonth('collection_date', now()->month)
                                ->whereYear('collection_date', now()->year)
                                ->sum('amount'),

            'loanCount' => Loan::count(),

            'customerCount' => Customer::count(),

            'pendingEmi' => EmiSchedule::where('status', 'Pending')->count(),

            'overdueEmi' => EmiSchedule::where('status', 'Overdue')->count(),

        ]);
    }

    /**
     * Daily Collection Report
     */
    public function dailyCollection(Request $request)
    {
        $query = Collection::with(['loan.customer']);

        if ($request->filled('date')) {
            $query->whereDate('collection_date', $request->date);
        }

        if ($request->filled('customer')) {
            $query->whereHas('loan.customer', function ($q) use ($request) {
                $q->where('customer_name', 'like', '%' . $request->customer . '%');
            });
        }

        if ($request->filled('loan')) {
            $query->whereHas('loan', function ($q) use ($request) {
                $q->where('loan_no', 'like', '%' . $request->loan . '%');
            });
        }

        $collections = $query
            ->orderBy('collection_date', 'desc')
            ->get();

        return view('reports.daily_collection', compact('collections'));
    }

    /**
     * Export Daily Collection Excel
     */
    public function exportDailyExcel()
    {
        return Excel::download(
            new DailyCollectionExport,
            'Daily_Collection_Report.xlsx'
        );
    }

    /**
     * Monthly Collection Report
     */
    public function monthlyCollection()
    {
        return view('reports.monthly_collection');
    }

    /**
     * Customer Ledger
     */
    public function customerLedger()
    {
        return view('reports.customer_ledger');
    }

    /**
     * Loan Ledger
     */
    public function loanLedger()
    {
        return view('reports.loan_ledger');
    }

    /**
     * Outstanding Report
     */
    public function outstanding()
    {
        return view('reports.outstanding');
    }

    /**
     * EMI Due Report
     */
    public function emiDue()
    {
        return view('reports.emi_due');
    }

    /**
     * Overdue Report
     */
    public function overdue()
    {
        return view('reports.overdue');
    }

    /**
     * Cash Book
     */
    public function cashBook()
    {
        return view('reports.cashbook');
    }

    /**
     * Bank Book
     */
    public function bankBook()
    {
        return view('reports.bankbook');
    }
}