<?php

namespace App\Services;

use App\Models\Collection;
use App\Models\Customer;
use App\Models\EmiSchedule;
use App\Models\Loan;
use App\Models\LoanTransaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /**
     * Dashboard
     */
    public function dashboard(): array
    {
        return [

            'cards' => $this->cards(),

            'collectionTrend' => $this->collectionTrend(),

            'monthlyTrend' => $this->monthlyTrend(),

            'paymentModes' => $this->paymentModes(),

            'recentCollections' => $this->recentCollections(),

            'todayDue' => $this->todayDue(),

            'overdueLoans' => $this->overdueLoans(),

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Dashboard Cards
    |--------------------------------------------------------------------------
    */

    protected function cards(): array
    {
        $today = Carbon::today();

        return [

            /*
            |--------------------------------------------------------------------------
            | Customers
            |--------------------------------------------------------------------------
            */

            'customers' => Customer::count(),

            /*
            |--------------------------------------------------------------------------
            | Loans
            |--------------------------------------------------------------------------
            */

            'activeLoans' => Loan::where(
                'status',
                'Active'
            )->count(),

            'closedLoans' => Loan::where(
                'status',
                'Closed'
            )->count(),

            /*
            |--------------------------------------------------------------------------
            | Today's Collection
            |--------------------------------------------------------------------------
            */

            'todayCollection' => Collection::whereDate(
                'collection_date',
                $today
            )->sum('amount'),

            /*
            |--------------------------------------------------------------------------
            | Cash Collection
            |--------------------------------------------------------------------------
            */

            'todayCash' => Collection::whereDate(
                'collection_date',
                $today
            )
            ->where(
                'payment_mode',
                'Cash'
            )
            ->sum('amount'),

            /*
            |--------------------------------------------------------------------------
            | Bank Collection
            |--------------------------------------------------------------------------
            */

            'todayBank' => Collection::whereDate(
                'collection_date',
                $today
            )
            ->whereIn(
                'payment_mode',
                [
                    'Bank',
                    'Cheque'
                ]
            )
            ->sum('amount'),

            /*
            |--------------------------------------------------------------------------
            | Online Collection
            |--------------------------------------------------------------------------
            */

            'todayOnline' => Collection::whereDate(
                'collection_date',
                $today
            )
            ->where(
                'payment_mode',
                'UPI'
            )
            ->sum('amount'),

            /*
            |--------------------------------------------------------------------------
            | Outstanding Balance
            |--------------------------------------------------------------------------
            */

            'outstanding' => EmiSchedule::sum(
                'balance_amount'
            ),

            /*
            |--------------------------------------------------------------------------
            | EMI Due Today
            |--------------------------------------------------------------------------
            */

            'emiDueToday' => EmiSchedule::whereDate(
                'due_date',
                $today
            )
            ->where(
                'status',
                'Pending'
            )
            ->count(),

            /*
            |--------------------------------------------------------------------------
            | Overdue EMI
            |--------------------------------------------------------------------------
            */

            'overdue' => EmiSchedule::whereDate(
                'due_date',
                '<',
                $today
            )
            ->where(
                'status',
                'Pending'
            )
            ->count(),

        ];
    }
        /*
    |--------------------------------------------------------------------------
    | Collection Trend (Last 30 Days)
    |--------------------------------------------------------------------------
    */

    protected function collectionTrend(): array
    {
        $labels = [];

        $values = [];

        for ($i = 29; $i >= 0; $i--) {

            $date = Carbon::today()->subDays($i);

            $labels[] = $date->format('d M');

            $values[] = (float) Collection::whereDate(
                'collection_date',
                $date
            )->sum('amount');
        }

        return [

            'labels' => $labels,

            'values' => $values,

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Monthly Collection Trend (Last 12 Months)
    |--------------------------------------------------------------------------
    */

    protected function monthlyTrend(): array
    {
        $labels = [];

        $values = [];

        for ($i = 11; $i >= 0; $i--) {

            $month = Carbon::now()->subMonths($i);

            $labels[] = $month->format('M Y');

            $values[] = (float) Collection::whereYear(
                    'collection_date',
                    $month->year
                )
                ->whereMonth(
                    'collection_date',
                    $month->month
                )
                ->sum('amount');
        }

        return [

            'labels' => $labels,

            'values' => $values,

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Payment Mode Summary
    |--------------------------------------------------------------------------
    */

    protected function paymentModes(): array
    {
        $paymentModes = Collection::select(
                'payment_mode',
                DB::raw('SUM(amount) as total')
            )
            ->groupBy('payment_mode')
            ->orderBy('payment_mode')
            ->get();

        return [

            'labels' => $paymentModes
                ->pluck('payment_mode')
                ->toArray(),

            'values' => $paymentModes
                ->pluck('total')
                ->map(function ($value) {

                    return (float) $value;

                })
                ->toArray(),

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Monthly Summary
    |--------------------------------------------------------------------------
    */

    protected function monthlySummary(): array
    {
        $start = Carbon::now()->startOfMonth();

        $end = Carbon::now()->endOfMonth();

        return [

            'collection' => (float) Collection::whereBetween(
                'collection_date',
                [$start, $end]
            )->sum('amount'),

            'cash' => (float) Collection::whereBetween(
                    'collection_date',
                    [$start, $end]
                )
                ->where('payment_mode', 'Cash')
                ->sum('amount'),

            'bank' => (float) Collection::whereBetween(
                    'collection_date',
                    [$start, $end]
                )
                ->whereIn(
                    'payment_mode',
                    ['Bank', 'Cheque']
                )
                ->sum('amount'),

            'upi' => (float) Collection::whereBetween(
                    'collection_date',
                    [$start, $end]
                )
                ->where('payment_mode', 'UPI')
                ->sum('amount'),

        ];
    }
        /*
    |--------------------------------------------------------------------------
    | Recent Collections
    |--------------------------------------------------------------------------
    */

    protected function recentCollections()
    {
        return Collection::with([
                'loan.customer'
            ])
            ->orderByDesc('collection_date')
            ->orderByDesc('id')
            ->limit(10)
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Today's Due EMI
    |--------------------------------------------------------------------------
    */

    protected function todayDue()
    {
        return EmiSchedule::query()

            ->join(
                'loans',
                'emi_schedules.loan_id',
                '=',
                'loans.id'
            )

            ->join(
                'customers',
                'loans.customer_id',
                '=',
                'customers.id'
            )

            ->select(

                'emi_schedules.*',

                'loans.loan_no',

                'customers.customer_name',

                'customers.mobile'

            )

            ->whereDate(
                'emi_schedules.due_date',
                Carbon::today()
            )

            ->whereIn(
                'emi_schedules.status',
                [
                    'Pending',
                    'Partial'
                ]
            )

            ->orderBy('customers.customer_name')

            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Overdue EMI
    |--------------------------------------------------------------------------
    */

    protected function overdueLoans()
    {
        return EmiSchedule::query()

            ->join(
                'loans',
                'emi_schedules.loan_id',
                '=',
                'loans.id'
            )

            ->join(
                'customers',
                'loans.customer_id',
                '=',
                'customers.id'
            )

            ->select(

                'emi_schedules.*',

                'loans.loan_no',

                'customers.customer_name',

                'customers.mobile'

            )

            ->whereDate(
                'emi_schedules.due_date',
                '<',
                Carbon::today()
            )

            ->whereIn(
                'emi_schedules.status',
                [
                    'Pending',
                    'Partial',
                    'Overdue'
                ]
            )

            ->orderBy('emi_schedules.due_date')

            ->limit(20)

            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Recent Loan Transactions
    |--------------------------------------------------------------------------
    */

    protected function recentTransactions()
    {
        return LoanTransaction::with([
                'loan.customer'
            ])
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(10)
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Recovery Summary
    |--------------------------------------------------------------------------
    */

    protected function recoverySummary(): array
    {
        $totalDemand = (float) EmiSchedule::whereMonth(
                'due_date',
                Carbon::now()->month
            )
            ->whereYear(
                'due_date',
                Carbon::now()->year
            )
            ->sum('emi_amount');

        $totalCollection = (float) Collection::whereMonth(
                'collection_date',
                Carbon::now()->month
            )
            ->whereYear(
                'collection_date',
                Carbon::now()->year
            )
            ->sum('amount');

        $percentage = 0;

        if ($totalDemand > 0) {

            $percentage = round(

                ($totalCollection / $totalDemand) * 100,

                2

            );

        }

        return [

            'demand' => $totalDemand,

            'collection' => $totalCollection,

            'percentage' => $percentage,

        ];
    }
        /*
    |--------------------------------------------------------------------------
    | Finance Summary
    |--------------------------------------------------------------------------
    */

    protected function financeSummary(): array
    {
        return [

            'totalCollection' => (float) Collection::sum('amount'),

            'cashCollection' => (float) Collection::where(
                'payment_mode',
                'Cash'
            )->sum('amount'),

            'bankCollection' => (float) Collection::whereIn(
                'payment_mode',
                [
                    'Bank',
                    'Cheque'
                ]
            )->sum('amount'),

            'upiCollection' => (float) Collection::where(
                'payment_mode',
                'UPI'
            )->sum('amount'),

            'transactionCount' => LoanTransaction::count(),

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Loan Portfolio
    |--------------------------------------------------------------------------
    */

    protected function loanPortfolio(): array
    {
        return [

            'totalLoans' => Loan::count(),

            'activeLoans' => Loan::where(
                'status',
                'Active'
            )->count(),

            'closedLoans' => Loan::where(
                'status',
                'Closed'
            )->count(),

            'pendingLoans' => Loan::where(
                'status',
                'Pending'
            )->count(),

            'financeAmount' => (float) Loan::sum(
                'finance_amount'
            ),

            'vehicleValue' => (float) Loan::sum(
                'vehicle_price'
            ),

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Outstanding Portfolio
    |--------------------------------------------------------------------------
    */

    protected function outstandingPortfolio(): array
    {
        return [

            'principalOutstanding' => (float)
                EmiSchedule::sum('balance_amount'),

            'pendingEmiAmount' => (float)
                EmiSchedule::where(
                    'status',
                    'Pending'
                )
                ->sum('balance_amount'),

            'overdueAmount' => (float)
                EmiSchedule::whereDate(
                    'due_date',
                    '<',
                    Carbon::today()
                )
                ->whereIn(
                    'status',
                    [
                        'Pending',
                        'Partial',
                        'Overdue'
                    ]
                )
                ->sum('balance_amount'),

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Recent Customers
    |--------------------------------------------------------------------------
    */

    protected function recentCustomers()
    {
        return Customer::latest('id')
            ->limit(10)
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Dashboard Health
    |--------------------------------------------------------------------------
    */

    protected function dashboardHealth(): array
    {
        return [

            'customers' => Customer::count(),

            'loans' => Loan::count(),

            'collections' => Collection::count(),

            'transactions' => LoanTransaction::count(),

            'emis' => EmiSchedule::count(),

            'pendingEmis' => EmiSchedule::where(
                'status',
                'Pending'
            )->count(),

            'overdueEmis' => EmiSchedule::whereDate(
                    'due_date',
                    '<',
                    Carbon::today()
                )
                ->whereIn(
                    'status',
                    [
                        'Pending',
                        'Partial',
                        'Overdue'
                    ]
                )
                ->count(),

        ];
    }
        /*
    |--------------------------------------------------------------------------
    | Dashboard Summary
    |--------------------------------------------------------------------------
    */

    protected function summary(): array
    {
        return [

            'customers' => Customer::count(),

            'activeLoans' => Loan::where(
                'status',
                'Active'
            )->count(),

            'closedLoans' => Loan::where(
                'status',
                'Closed'
            )->count(),

            'collections' => Collection::count(),

            'loanTransactions' => LoanTransaction::count(),

            'pendingEmis' => EmiSchedule::where(
                'status',
                'Pending'
            )->count(),

            'overdueEmis' => EmiSchedule::whereDate(
                    'due_date',
                    '<',
                    Carbon::today()
                )
                ->whereIn(
                    'status',
                    [
                        'Pending',
                        'Partial',
                        'Overdue'
                    ]
                )
                ->count(),

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Complete Dashboard Data
    |--------------------------------------------------------------------------
    */

    public function getDashboardData(): array
    {
        return [

            'cards' => $this->cards(),

            'collectionTrend' => $this->collectionTrend(),

            'monthlyTrend' => $this->monthlyTrend(),

            'paymentModes' => $this->paymentModes(),

            'monthlySummary' => $this->monthlySummary(),

            'recentCollections' => $this->recentCollections(),

            'recentCustomers' => $this->recentCustomers(),

            'recentTransactions' => $this->recentTransactions(),

            'todayDue' => $this->todayDue(),

            'overdueLoans' => $this->overdueLoans(),

            'recoverySummary' => $this->recoverySummary(),

            'financeSummary' => $this->financeSummary(),

            'loanPortfolio' => $this->loanPortfolio(),

            'outstandingPortfolio' => $this->outstandingPortfolio(),

            'dashboardHealth' => $this->dashboardHealth(),

            'summary' => $this->summary(),

        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Dashboard Alias
    |--------------------------------------------------------------------------
    */

    public function dashboard(): array
    {
        return $this->getDashboardData();
    }
}