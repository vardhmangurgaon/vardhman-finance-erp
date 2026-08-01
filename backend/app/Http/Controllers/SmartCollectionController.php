<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Loan;

class SmartCollectionController extends Controller
{
    /**
     * Smart Collection Home
     */
    public function index(Request $request)
    {
        $loan = null;

        if ($request->filled('loan_no')) {

            $loan = Loan::with([
                    'customer',
                    'emiSchedules' => function ($q) {
                        $q->where('status', '!=', 'Paid')
                          ->orderBy('emi_no');
                    }
                ])
                ->where('loan_no', $request->loan_no)
                ->first();

        }

        return view('smartcollection.index', compact('loan'));
    }
}