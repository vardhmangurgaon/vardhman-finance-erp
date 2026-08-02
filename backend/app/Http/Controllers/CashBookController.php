<?php

namespace App\Http\Controllers;

use App\Services\CashBookService;
use Illuminate\Http\Request;

class CashBookController extends Controller
{
    /**
     * Cash Book Service
     */
    protected CashBookService $service;

    /**
     * Constructor
     */
    public function __construct(CashBookService $service)
    {
        $this->service = $service;
    }

    /**
     * Cash Book
     */
    public function index(Request $request)
    {
        $fromDate = $request->get(
            'from_date',
            now()->startOfMonth()->format('Y-m-d')
        );

        $toDate = $request->get(
            'to_date',
            now()->format('Y-m-d')
        );

        $cashBook = $this->service->cashBook(
            $fromDate,
            $toDate
        );

        $summary = $this->service->summary(
            $fromDate,
            $toDate
        );

        return view(
            'cash-book.index',
            compact(
                'cashBook',
                'summary',
                'fromDate',
                'toDate'
            )
        );
    }

    /**
     * Print Cash Book
     */
    public function print(Request $request)
    {
        $fromDate = $request->get(
            'from_date',
            now()->startOfMonth()->format('Y-m-d')
        );

        $toDate = $request->get(
            'to_date',
            now()->format('Y-m-d')
        );

        $cashBook = $this->service->cashBook(
            $fromDate,
            $toDate
        );

        $summary = $this->service->summary(
            $fromDate,
            $toDate
        );

        return view(
            'cash-book.print',
            compact(
                'cashBook',
                'summary',
                'fromDate',
                'toDate'
            )
        );
    }
}