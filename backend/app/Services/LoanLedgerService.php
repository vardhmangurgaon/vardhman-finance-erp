<?php

namespace App\Services;

use App\Models\Collection;
use App\Models\Loan;

class LoanLedgerService extends BaseReportService
{
    /**
     * Loan Ledger
     */
    public function ledger(Loan $loan)
    {
        $transactions = $this->loan(

                $this->transactionQuery(),

                $loan->id

            )
            ->orderBy('transaction_date')
            ->orderBy('id')
            ->get();

        return $this->runningBalance($transactions);
    }

    /**
     * Loan Summary
     */
    public function summary(Loan $loan): array
    {
        $query = $this->loan(

            $this->transactionQuery(),

            $loan->id

        );

        $totalDebit = (clone $query)->sum('debit');

        $totalCredit = (clone $query)->sum('credit');

        $pendingEmi = $loan->emiSchedules()

            ->whereIn('status', [

                'Pending',

                'Partial',

                'Overdue'

            ])

            ->count();

        $nextEmi = $loan->emiSchedules()

            ->whereIn('status', [

                'Pending',

                'Partial',

                'Overdue'

            ])

            ->orderBy('emi_no')

            ->first();

        $lastCollection = Collection::where(

                'loan_id',

                $loan->id

            )

            ->latest('collection_date')

            ->first();

        return [

            'finance_amount' => (float) $loan->finance_amount,

            'total_collection' => (float) Collection::where(
                    'loan_id',
                    $loan->id
                )->sum('amount'),

            'outstanding' => (float) ($totalDebit - $totalCredit),

            'pending_emi' => $pendingEmi,

            'next_emi' => $nextEmi,

            'last_collection' => $lastCollection,

        ];
    }

    /**
     * Outstanding
     */
    public function outstanding(Loan $loan): float
    {
        $query = $this->loan(

            $this->transactionQuery(),

            $loan->id

        );

        return (clone $query)->sum('debit')
            -
            (clone $query)->sum('credit');
    }

    /**
     * Total Collection
     */
    public function totalCollection(Loan $loan): float
    {
        return (float) Collection::where(

                'loan_id',

                $loan->id

            )->sum('amount');
    }

    /**
     * Pending EMI Count
     */
    public function pendingEmiCount(Loan $loan): int
    {
        return $loan->emiSchedules()

            ->whereIn('status', [

                'Pending',

                'Partial',

                'Overdue'

            ])

            ->count();
    }

    /**
     * Next Pending EMI
     */
    public function nextEmi(Loan $loan)
    {
        return $loan->emiSchedules()

            ->whereIn('status', [

                'Pending',

                'Partial',

                'Overdue'

            ])

            ->orderBy('emi_no')

            ->first();
    }

    /**
     * Last Collection
     */
    public function lastCollection(Loan $loan)
    {
        return Collection::where(

                'loan_id',

                $loan->id

            )

            ->latest('collection_date')

            ->first();
    }
}