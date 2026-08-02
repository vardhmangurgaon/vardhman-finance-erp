<?php

namespace App\Services;

class CashBookService extends BaseReportService
{
    /**
     * Cash Book
     */
    public function cashBook(string $fromDate, string $toDate)
    {
        $query = $this->paymentMode(

            $this->betweenDates(

                $this->transactionQuery(),

                $fromDate,

                $toDate

            ),

            ['Cash']

        );

        $transactions = $query

            ->orderBy('transaction_date')

            ->orderBy('id')

            ->get();

        $openingBalance = $this->openingBalance(

            ['Cash'],

            $fromDate

        );

        return $this->runningBalance(

            $transactions,

            $openingBalance

        );
    }

    /**
     * Summary
     */
    public function summary(string $fromDate, string $toDate): array
    {
        $query = $this->paymentMode(

            $this->betweenDates(

                $this->transactionQuery(),

                $fromDate,

                $toDate

            ),

            ['Cash']

        );

        $cashReceipts = (clone $query)->sum('credit');

        $cashPayments = (clone $query)->sum('debit');

        $openingBalance = $this->openingBalance(

            ['Cash'],

            $fromDate

        );

        return [

            'opening_balance' => $openingBalance,

            'cash_receipts' => $cashReceipts,

            'cash_payments' => $cashPayments,

            'closing_balance' =>

                $openingBalance
                + $cashReceipts
                - $cashPayments,

        ];
    }

    /**
     * Opening Balance Shortcut
     */
    public function opening(string $fromDate): float
    {
        return $this->openingBalance(

            ['Cash'],

            $fromDate

        );
    }

    /**
     * Closing Balance Shortcut
     */
    public function closing(string $fromDate, string $toDate): float
    {
        $summary = $this->summary(

            $fromDate,

            $toDate

        );

        return $summary['closing_balance'];
    }
}