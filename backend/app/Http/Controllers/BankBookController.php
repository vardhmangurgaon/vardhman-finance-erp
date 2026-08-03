<?php

namespace App\Http\Controllers;

use App\Services\BankBookService;
use Illuminate\Http\Request;

class BankBookController extends Controller
{
    /**
     * Bank Book Service
     */
    protected BankBookService $service;

    /**
     * Constructor
     */
    public function __construct(BankBookService $service)
    {
        $this->service = $service;
    }

    /**
     * Bank Book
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

        $bankBook = $this->service->bankBook(
            $fromDate,
            $toDate
        );

        $summary = $this->service->summary(
            $fromDate,
            $toDate
        );

        return view(
            'bank-book.index',
            compact(
                'bankBook',
                'summary',
                'fromDate',
                'toDate'
            )
        );
    }

    /**
     * Print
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

        $bankBook = $this->service->bankBook(
            $fromDate,
            $toDate
        );

        $summary = $this->service->summary(
            $fromDate,
            $toDate
        );

        return view(
            'bank-book.print',
            compact(
                'bankBook',
                'summary',
                'fromDate',
                'toDate'
            )
        );
    }
}
