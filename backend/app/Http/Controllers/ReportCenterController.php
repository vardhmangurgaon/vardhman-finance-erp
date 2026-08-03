<?php

namespace App\Http\Controllers;

use App\Services\ReportCenterService;
use Illuminate\Http\Request;

class ReportCenterController extends Controller
{
    protected ReportCenterService $service;

    public function __construct(ReportCenterService $service)
    {
        $this->service = $service;
    }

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
    public function daily(Request $request)
    {
        $fromDate = $request->get(
            'from_date',
            now()->toDateString()
        );

        $toDate = $request->get(
            'to_date',
            now()->toDateString()
        );

        $report = $this->service->dailyCollection(
            $fromDate,
            $toDate
        );

        $summary = $this->service->dailySummary(
            $fromDate,
            $toDate
        );

        return view(
            'reports.daily-collection',
            compact(
                'report',
                'summary',
                'fromDate',
                'toDate'
            )
        );
    }
}