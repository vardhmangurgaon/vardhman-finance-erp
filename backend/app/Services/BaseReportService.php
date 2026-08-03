<?php

namespace App\Services;

use App\Models\LoanTransaction;
use Illuminate\Database\Eloquent\Builder;

class BaseReportService
{
    /**
     * Base Loan Transaction Query
     */
    protected function transactionQuery(): Builder
    {
        return LoanTransaction::with([
            'loan.customer',
            'loan.vehicle',
            'collection',
            'emiSchedule',
            'user'
        ]);
    }

    /**
     * Date Range Filter
     */
    protected function betweenDates(
        Builder $query,
        string $fromDate,
        string $toDate
    ): Builder {
        return $query->whereBetween(
            'transaction_date',
            [$fromDate, $toDate]
        );
    }

    /**
     * Payment Mode Filter
     */
    protected function paymentMode(
        Builder $query,
        array $modes
    ): Builder {
        return $query->whereIn(
            'payment_mode',
            $modes
        );
    }

    /**
     * Loan Filter
     */
    protected function loan(
        Builder $query,
        int $loanId
    ): Builder {
        return $query->where(
            'loan_id',
            $loanId
        );
    }

    /**
     * Customer Filter
     */
    protected function customer(
        Builder $query,
        int $customerId
    ): Builder {
        return $query->whereHas('loan', function ($q) use ($customerId) {

            $q->where(
                'customer_id',
                $customerId
            );

        });
    }

    /**
     * Total Debit
     */
    protected function totalDebit(Builder $query): float
    {
        return (float) $query->sum('debit');
    }

    /**
     * Total Credit
     */
    protected function totalCredit(Builder $query): float
    {
        return (float) $query->sum('credit');
    }

    /**
     * Opening Balance
     */
    protected function openingBalance(
        array $paymentModes,
        string $fromDate
    ): float {

        $credit = LoanTransaction::whereIn(
                'payment_mode',
                $paymentModes
            )
            ->where(
                'transaction_date',
                '<',
                $fromDate
            )
            ->sum('credit');

        $debit = LoanTransaction::whereIn(
                'payment_mode',
                $paymentModes
            )
            ->where(
                'transaction_date',
                '<',
                $fromDate
            )
            ->sum('debit');

        return (float) ($credit - $debit);
    }

    /**
     * Running Balance
     */
    protected function runningBalance($transactions, float $opening = 0)
    {
        $balance = $opening;

        foreach ($transactions as $transaction) {

            $balance += (float) $transaction->credit;

            $balance -= (float) $transaction->debit;

            $transaction->running_balance = $balance;
        }

        return $transactions;
    }
}