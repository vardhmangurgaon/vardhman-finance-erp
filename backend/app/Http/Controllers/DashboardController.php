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

        return view(
            'dashboard.index',
            compact('dashboard')
        );
    }
}