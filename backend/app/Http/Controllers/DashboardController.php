<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;

class DashboardController extends Controller
{
    /**
     * Dashboard Service
     */
    protected DashboardService $dashboardService;

    /**
     * Constructor
     */
    public function __construct(
        DashboardService $dashboardService
    ) {
        $this->dashboardService = $dashboardService;
    }

    /**
     * Dashboard
     */
    public function index()
    {
        $dashboard = $this->dashboardService
            ->dashboard();

        // The dashboard view currently uses the original, flat variable names.
        // Keep those values available while the richer dashboard payload remains
        // available for the newer partial views.
        $cards = $dashboard['cards'];
        $stats = [
            'customers' => $cards['customers'],
            'active_loans' => $cards['activeLoans'],
            'today_cash' => $cards['todayCash'],
            'today_bank' => $cards['todayBank'],
            'month_collection' => $dashboard['monthlySummary']['collection'],
            'outstanding' => $cards['outstanding'],
            'overdue_loans' => $cards['overdue'],
            'closed_loans' => $cards['closedLoans'],
        ];
        $recentCollections = $dashboard['recentCollections'];

        return view(
            'dashboard.index',
            compact('dashboard', 'stats', 'recentCollections')
        );
    }
}
