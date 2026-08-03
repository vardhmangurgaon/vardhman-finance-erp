<?php

namespace App\Services;

use App\Models\Collection;
use App\Models\Customer;

class CustomerLedgerService extends BaseReportService
{
    /**
     * Customer Ledger
     */
    public function ledger(Customer $customer)
    {
        $transactions = $this->customer(

                $this->transactionQuery(),

                $customer->id

            )
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();

        return $this->runningBalance($transactions);
    }

    /**
     * Customer Summary
     */
    public function summary(Customer $customer): array
    {
        $query = $this->customer(

            $this->transactionQuery(),

            $customer->id

        );

        $totalDebit = (clone $query)->sum('debit');

        $totalCredit = (clone $query)->sum('credit');

        $loanCount = $customer->loans()->count();

        $activeLoans = $customer->loans()
            ->where('status', 'Active')
            ->count();

        $closedLoans = $customer->loans()
            ->where('status', 'Closed')
            ->count();

        $totalCollection = Collection::whereHas('loan', function ($q) use ($customer) {

                $q->where('customer_id', $customer->id);

            })
            ->sum('amount');

        $lastCollection = Collection::with('loan')
            ->whereHas('loan', function ($q) use ($customer) {

                $q->where('customer_id', $customer->id);

            })
            ->latest('collection_date')
            ->first();

        return [

            'loan_count'       => $loanCount,

            'active_loans'     => $activeLoans,

            'closed_loans'     => $closedLoans,

            'total_finance'    => (float) $totalDebit,

            'total_collection' => (float) $totalCollection,

            'outstanding'      => (float) ($totalDebit - $totalCredit),

            'last_collection'  => $lastCollection,

        ];
    }

    /**
     * Outstanding Balance
     */
    public function outstanding(Customer $customer): float
    {
        $query = $this->customer(

            $this->transactionQuery(),

            $customer->id

        );

        return (clone $query)->sum('debit')
             - (clone $query)->sum('credit');
    }

    /**
     * Total Finance
     */
    public function totalFinance(Customer $customer): float
    {
        $query = $this->customer(

            $this->transactionQuery(),

            $customer->id

        );

        return (float) (clone $query)->sum('debit');
    }

    /**
     * Total Collection
     */
    public function totalCollection(Customer $customer): float
    {
        return (float) Collection::whereHas('loan', function ($q) use ($customer) {

                $q->where('customer_id', $customer->id);

            })
            ->sum('amount');
    }

    /**
     * Last Collection
     */
    public function lastCollection(Customer $customer)
    {
        return Collection::with('loan')
            ->whereHas('loan', function ($q) use ($customer) {

                $q->where('customer_id', $customer->id);

            })
            ->latest('collection_date')
            ->first();
    }

    /**
     * Active Loans
     */
    public function activeLoans(Customer $customer): int
    {
        return $customer->loans()
            ->where('status', 'Active')
            ->count();
    }

    /**
     * Closed Loans
     */
    public function closedLoans(Customer $customer): int
    {
        return $customer->loans()
            ->where('status', 'Closed')
            ->count();
    }
}