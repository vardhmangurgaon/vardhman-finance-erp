<?php

namespace App\Http\Controllers;

use App\Models\EmiSchedule;
use Illuminate\Http\Request;

class EmiScheduleController extends Controller
{
    /**
     * EMI Schedule List
     */
    public function index()
    {
        $emis = EmiSchedule::with([
                    'loan.customer'
                ])
                ->orderBy('due_date')
                ->get();

        return view(
            'emis.index',
            compact('emis')
        );
    }
}