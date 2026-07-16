<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Loan;
use App\Models\Customer;
use App\Models\EmiSchedule;

class ReportController extends Controller
{
    /**
     * Report Dashboard
     */
    public function index()
    {
        return view('reports.index');
    }

    /**
     * Daily Collection Report
     */
    public function dailyCollection()
    {
        $collections = Collection::with('loan.customer')
            ->whereDate('collection_date', today())
            ->latest()
            ->get();

        return view('reports.daily_collection', compact('collections'));
    }

    /**
     * Monthly Collection Report
     */
    public function monthlyCollection()
    {
        $collections = Collection::with('loan.customer')
            ->whereMonth('collection_date', now()->month)
            ->whereYear('collection_date', now()->year)
            ->latest()
            ->get();

        return view('reports.monthly_collection', compact('collections'));
    }

    /**
     * Outstanding Report
     */
    public function outstanding()
    {
        $emis = EmiSchedule::with('loan.customer')
            ->where('balance_amount', '>', 0)
            ->orderBy('due_date')
            ->get();

        return view('reports.outstanding', compact('emis'));
    }

    /**
     * EMI Due Report
     */
    public function emiDue()
    {
        $emis = EmiSchedule::with('loan.customer')
            ->where('status', 'Pending')
            ->orderBy('due_date')
            ->get();

        return view('reports.emi_due', compact('emis'));
    }

    /**
     * Overdue Report
     */
    public function overdue()
    {
        $emis = EmiSchedule::with('loan.customer')
            ->where('status', 'Pending')
            ->where('due_date', '<', today())
            ->orderBy('due_date')
            ->get();

        return view('reports.overdue', compact('emis'));
    }
}