<?php

namespace App\Services;

class BankBookService extends BaseReportService
{
    /**
     * Bank Book
     */
    public function bankBook(string $fromDate, string $toDate)
    {
        $query = $this->paymentMode(

            $this->betweenDates(

                $this->transactionQuery(),

                $fromDate,

                $toDate

            ),

            [

                'UPI',

                'Bank',

                'Cheque'

            ]

        );

        $transactions = $query

            ->orderBy('transaction_date')

            ->orderBy('id')

            ->get();

        $openingBalance = $this->openingBalance(

            [

                'UPI',

                'Bank',

                'Cheque'

            ],

            $fromDate

        );

        return $this->runningBalance(

            $transactions,

            $openingBalance

        );
    }

    /**
     * Bank Book Summary
     */
    public function summary(string $fromDate, string $toDate): array
    {
        $query = $this->paymentMode(

            $this->betweenDates(

                $this->transactionQuery(),

                $fromDate,

                $toDate

            ),

            [

                'UPI',

                'Bank',

                'Cheque'

            ]

        );

        $bankReceipts = (clone $query)->sum('credit');

        $bankPayments = (clone $query)->sum('debit');

        $openingBalance = $this->openingBalance(

            [

                'UPI',

                'Bank',

                'Cheque'

            ],

            $fromDate

        );

        return [

            'opening_balance' => $openingBalance,

            'bank_receipts' => $bankReceipts,

            'bank_payments' => $bankPayments,

            'closing_balance' =>

                $openingBalance
                + $bankReceipts
                - $bankPayments,

        ];
    }

    /**
     * Opening Balance
     */
    public function opening(string $fromDate): float
    {
        return $this->openingBalance(

            [

                'UPI',

                'Bank',

                'Cheque'

            ],

            $fromDate

        );
    }

    /**
     * Closing Balance
     */
    public function closing(string $fromDate, string $toDate): float
    {
        $summary = $this->summary(

            $fromDate,

            $toDate

        );

        return $summary['closing_balance'];
    }

    /**
     * Total Bank Receipts
     */
    public function totalReceipts(string $fromDate, string $toDate): float
    {
        return $this->summary(

            $fromDate,

            $toDate

        )['bank_receipts'];
    }

    /**
     * Total Bank Payments
     */
    public function totalPayments(string $fromDate, string $toDate): float
    {
        return $this->summary(

            $fromDate,

            $toDate

        )['bank_payments'];
    }
}