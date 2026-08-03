<?php

namespace App\Http\Controllers;

use App\Http\Requests\SmartCollectionRequest;
use App\Models\Collection;
use App\Services\SmartCollectionService;
use Illuminate\Http\Request;

class SmartCollectionController extends Controller
{
    /**
     * Smart Collection Service
     */
    protected SmartCollectionService $service;

    /**
     * Constructor
     */
    public function __construct(SmartCollectionService $service)
    {
        $this->service = $service;
    }

    /**
     * Smart Collection Home
     */
    public function index(Request $request)
    {
        $loan = null;
        $nextEmi = null;
        $outstanding = 0;
        $pendingCount = 0;

        $receiptNo = $this->service->generateReceiptNo();

        if ($request->filled('search')) {

            $loan = $this->service->searchLoan($request->search);

            if ($loan) {

                $nextEmi = $this->service->nextPendingEmi($loan);

                $outstanding = $this->service->outstanding($loan);

                $pendingCount = $this->service->pendingCount($loan);
            }
        }

        return view('smartcollection.index', compact(
            'loan',
            'nextEmi',
            'outstanding',
            'pendingCount',
            'receiptNo'
        ));
    }

    /**
     * Save Collection
     */
    public function store(SmartCollectionRequest $request)
    {
        try {

            $collection = $this->service->saveCollection(
                $request->validated()
            );

            return redirect()
                ->route('smartcollection.receipt', $collection->id)
                ->with('success', 'Collection saved successfully.');

        } catch (\Throwable $e) {

            report($e);

            return back()
                ->withInput()
                ->withErrors([
                    'error' => $e->getMessage(),
                ]);
        }
    }

    /**
     * Print Receipt
     */
    public function receipt(Collection $collection)
    {
        $collection->load([

            'loan.customer',

            'allocations.emiSchedule',

            'user',

        ]);

        return view(
            'smartcollection.receipt',
            compact('collection')
        );
    }
}