<?php

namespace App\Http\Controllers;

use App\Models\Collection;
use App\Models\Loan;
use App\Models\EmiSchedule;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CollectionController extends Controller
{
    /**
     * Collection List
     */
    public function index()
    {
        $collections = Collection::with([
                'loan.customer',
                'emi'
            ])
            ->latest()
            ->get();

        return view('collections.index', compact('collections'));
    }

    /**
     * New Collection Form
     */
    public function create()
    {
        $last = Collection::latest()->first();

        if ($last) {
            $number = intval(substr($last->receipt_no, 2)) + 1;
        } else {
            $number = 1;
        }

        $receiptNo = 'RC' . str_pad($number, 6, '0', STR_PAD_LEFT);

        $loans = Loan::with('customer')
            ->orderBy('loan_no')
            ->get();

        return view('collections.create', compact(
            'receiptNo',
            'loans'
        ));
    }

    /**
     * Save Collection
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'receipt_no'      => 'required|unique:collections',
            'loan_id'         => 'required|exists:loans,id',
            'emi_schedule_id' => 'required|exists:emi_schedules,id',
            'collection_date' => 'required|date',
            'amount'          => 'required|numeric|min:1',
            'payment_mode'    => 'required',
            'transaction_no'  => 'nullable',
            'remarks'         => 'nullable',
        ]);

        DB::transaction(function () use ($validated) {

            Collection::create($validated);

            $emi = EmiSchedule::findOrFail($validated['emi_schedule_id']);

            $emi->paid_amount += $validated['amount'];

            $emi->balance_amount =
                $emi->emi_amount - $emi->paid_amount;

            if ($emi->balance_amount <= 0) {

                $emi->status = 'Paid';
                $emi->balance_amount = 0;
                $emi->paid_date = now();

            } elseif ($emi->paid_amount > 0) {

                $emi->status = 'Partial';

            } else {

                $emi->status = 'Pending';
            }

            $emi->save();
        });

        return redirect()
            ->route('collections.index')
            ->with('success', 'Collection Saved Successfully.');
    }
}