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
     * Return all data required by the dashboard.
     */
    public function dashboard(): array
    {
        return $this->getDashboardData();
    }

    /**
     * Alias retained for callers that use the original method name.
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
            'todayDue' => $this->todayDue(),
            'overdueLoans' => $this->overdueLoans(),
            'recentTransactions' => $this->recentTransactions(),
            'recoverySummary' => $this->recoverySummary(),
            'financeSummary' => $this->financeSummary(),
            'loanPortfolio' => $this->loanPortfolio(),
            'outstandingPortfolio' => $this->outstandingPortfolio(),
            'dashboardHealth' => $this->dashboardHealth(),
            'summary' => $this->summary(),
        ];
    }

    protected function cards(): array
    {
        $today = Carbon::today();

        return [
            'customers' => Customer::count(),
            'activeLoans' => Loan::where('status', 'Active')->count(),
            'closedLoans' => Loan::where('status', 'Closed')->count(),
            'todayCollection' => (float) Collection::whereDate('collection_date', $today)->sum('amount'),
            'todayCash' => (float) Collection::whereDate('collection_date', $today)
                ->where('payment_mode', 'Cash')
                ->sum('amount'),
            'todayBank' => (float) Collection::whereDate('collection_date', $today)
                ->whereIn('payment_mode', ['Bank', 'Cheque'])
                ->sum('amount'),
            'todayOnline' => (float) Collection::whereDate('collection_date', $today)
                ->whereIn('payment_mode', ['UPI', 'Razorpay'])
                ->sum('amount'),
            'outstanding' => (float) EmiSchedule::sum('balance_amount'),
            'emiDueToday' => EmiSchedule::whereDate('due_date', $today)
                ->whereIn('status', ['Pending', 'Partial', 'Overdue'])
                ->count(),
            'overdue' => EmiSchedule::whereDate('due_date', '<', $today)
                ->whereIn('status', ['Pending', 'Partial', 'Overdue'])
                ->count(),
        ];
    }

    protected function collectionTrend(): array
    {
        $start = Carbon::today()->subDays(29);
        $totals = Collection::query()
            ->selectRaw('DATE(collection_date) as date, SUM(amount) as total')
            ->whereBetween('collection_date', [$start->copy()->startOfDay(), Carbon::today()->endOfDay()])
            ->groupBy(DB::raw('DATE(collection_date)'))
            ->pluck('total', 'date');

        $labels = [];
        $values = [];

        for ($i = 0; $i < 30; $i++) {
            $date = $start->copy()->addDays($i);
            $labels[] = $date->format('d M');
            $values[] = (float) ($totals[$date->toDateString()] ?? 0);
        }

        return compact('labels', 'values');
    }

    protected function monthlyTrend(): array
    {
        $start = Carbon::now()->subMonths(11)->startOfMonth();
        $totals = Collection::query()
            ->selectRaw('YEAR(collection_date) as year, MONTH(collection_date) as month, SUM(amount) as total')
            ->whereBetween('collection_date', [$start, Carbon::now()->endOfMonth()])
            ->groupBy(DB::raw('YEAR(collection_date)'), DB::raw('MONTH(collection_date)'))
            ->get()
            ->mapWithKeys(fn ($row) => [sprintf('%04d-%02d', $row->year, $row->month) => (float) $row->total]);

        $labels = [];
        $values = [];

        for ($i = 0; $i < 12; $i++) {
            $month = $start->copy()->addMonths($i);
            $labels[] = $month->format('M Y');
            $values[] = (float) ($totals[$month->format('Y-m')] ?? 0);
        }

        return compact('labels', 'values');
    }

    protected function paymentModes(): array
    {
        $paymentModes = Collection::query()
            ->select('payment_mode', DB::raw('SUM(amount) as total'))
            ->groupBy('payment_mode')
            ->orderBy('payment_mode')
            ->get();

        return [
            'labels' => $paymentModes->pluck('payment_mode')->toArray(),
            'values' => $paymentModes->pluck('total')->map(fn ($value) => (float) $value)->toArray(),
        ];
    }

    protected function monthlySummary(): array
    {
        $collections = Collection::query()
            ->whereBetween('collection_date', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->selectRaw("SUM(amount) as collection")
            ->selectRaw("SUM(CASE WHEN payment_mode = 'Cash' THEN amount ELSE 0 END) as cash")
            ->selectRaw("SUM(CASE WHEN payment_mode IN ('Bank', 'Cheque') THEN amount ELSE 0 END) as bank")
            ->selectRaw("SUM(CASE WHEN payment_mode IN ('UPI', 'Razorpay') THEN amount ELSE 0 END) as upi")
            ->first();

        return [
            'collection' => (float) ($collections->collection ?? 0),
            'cash' => (float) ($collections->cash ?? 0),
            'bank' => (float) ($collections->bank ?? 0),
            'upi' => (float) ($collections->upi ?? 0),
        ];
    }

    protected function recentCollections()
    {
        return Collection::with('loan.customer')
            ->orderByDesc('collection_date')
            ->orderByDesc('id')
            ->limit(10)
            ->get();
    }

    protected function todayDue()
    {
        return $this->emiWithLoanAndCustomer()
            ->whereDate('emi_schedules.due_date', Carbon::today())
            ->whereIn('emi_schedules.status', ['Pending', 'Partial', 'Overdue'])
            ->orderBy('customers.customer_name')
            ->get();
    }

    protected function overdueLoans()
    {
        return $this->emiWithLoanAndCustomer()
            ->whereDate('emi_schedules.due_date', '<', Carbon::today())
            ->whereIn('emi_schedules.status', ['Pending', 'Partial', 'Overdue'])
            ->orderBy('emi_schedules.due_date')
            ->limit(20)
            ->get();
    }

    protected function emiWithLoanAndCustomer()
    {
        return EmiSchedule::query()
            ->join('loans', 'emi_schedules.loan_id', '=', 'loans.id')
            ->join('customers', 'loans.customer_id', '=', 'customers.id')
            ->select('emi_schedules.*', 'loans.loan_no', 'customers.customer_name', 'customers.mobile');
    }

    protected function recentTransactions()
    {
        return LoanTransaction::with('loan.customer')
            ->orderByDesc('transaction_date')
            ->orderByDesc('id')
            ->limit(10)
            ->get();
    }

    protected function recoverySummary(): array
    {
        $now = Carbon::now();
        $demand = (float) EmiSchedule::whereMonth('due_date', $now->month)
            ->whereYear('due_date', $now->year)
            ->sum('emi_amount');
        $collection = (float) Collection::whereMonth('collection_date', $now->month)
            ->whereYear('collection_date', $now->year)
            ->sum('amount');

        return [
            'demand' => $demand,
            'collection' => $collection,
            'percentage' => $demand > 0 ? round(($collection / $demand) * 100, 2) : 0,
        ];
    }

    protected function financeSummary(): array
    {
        $totals = Collection::query()
            ->selectRaw('SUM(amount) as total_collection')
            ->selectRaw("SUM(CASE WHEN payment_mode = 'Cash' THEN amount ELSE 0 END) as cash_collection")
            ->selectRaw("SUM(CASE WHEN payment_mode IN ('Bank', 'Cheque') THEN amount ELSE 0 END) as bank_collection")
            ->selectRaw("SUM(CASE WHEN payment_mode IN ('UPI', 'Razorpay') THEN amount ELSE 0 END) as upi_collection")
            ->first();

        return [
            'totalCollection' => (float) ($totals->total_collection ?? 0),
            'cashCollection' => (float) ($totals->cash_collection ?? 0),
            'bankCollection' => (float) ($totals->bank_collection ?? 0),
            'upiCollection' => (float) ($totals->upi_collection ?? 0),
            'transactionCount' => LoanTransaction::count(),
        ];
    }

    protected function loanPortfolio(): array
    {
        return [
            'totalLoans' => Loan::count(),
            'activeLoans' => Loan::where('status', 'Active')->count(),
            'closedLoans' => Loan::where('status', 'Closed')->count(),
            'pendingLoans' => Loan::where('status', 'Pending')->count(),
            'financeAmount' => (float) Loan::sum('finance_amount'),
            'vehicleValue' => (float) Loan::sum('vehicle_price'),
        ];
    }

    protected function outstandingPortfolio(): array
    {
        return [
            'principalOutstanding' => (float) EmiSchedule::sum('balance_amount'),
            'pendingEmiAmount' => (float) EmiSchedule::whereIn('status', ['Pending', 'Partial', 'Overdue'])->sum('balance_amount'),
            'overdueAmount' => (float) EmiSchedule::whereDate('due_date', '<', Carbon::today())
                ->whereIn('status', ['Pending', 'Partial', 'Overdue'])
                ->sum('balance_amount'),
        ];
    }

    protected function recentCustomers()
    {
        return Customer::latest('id')->limit(10)->get();
    }

    protected function dashboardHealth(): array
    {
        return [
            'customers' => Customer::count(),
            'loans' => Loan::count(),
            'collections' => Collection::count(),
            'transactions' => LoanTransaction::count(),
            'emis' => EmiSchedule::count(),
            'pendingEmis' => EmiSchedule::whereIn('status', ['Pending', 'Partial', 'Overdue'])->count(),
            'overdueEmis' => EmiSchedule::whereDate('due_date', '<', Carbon::today())
                ->whereIn('status', ['Pending', 'Partial', 'Overdue'])
                ->count(),
        ];
    }

    protected function summary(): array
    {
        return [
            'customers' => Customer::count(),
            'activeLoans' => Loan::where('status', 'Active')->count(),
            'closedLoans' => Loan::where('status', 'Closed')->count(),
            'collections' => Collection::count(),
            'loanTransactions' => LoanTransaction::count(),
            'pendingEmis' => EmiSchedule::whereIn('status', ['Pending', 'Partial', 'Overdue'])->count(),
            'overdueEmis' => EmiSchedule::whereDate('due_date', '<', Carbon::today())
                ->whereIn('status', ['Pending', 'Partial', 'Overdue'])
                ->count(),
        ];
    }
}
