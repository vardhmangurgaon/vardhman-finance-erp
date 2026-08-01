<?php

namespace App\Exports;

use App\Models\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class DailyCollectionExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    /**
     * Export Collection Data
     */
    public function collection()
    {
        return Collection::with(['loan.customer'])
            ->get()
            ->map(function ($collection) {

                return [

                    'Receipt No'   => $collection->receipt_no,

                    'Date'         => date('d-m-Y', strtotime($collection->collection_date)),

                    'Loan No'      => optional($collection->loan)->loan_no,

                    'Customer'     => optional(optional($collection->loan)->customer)->customer_name,

                    'Payment Mode' => $collection->payment_mode,

                    'Amount'       => $collection->amount,

                ];

            });
    }

    /**
     * Excel Header
     */
    public function headings(): array
    {
        return [

            'Receipt No',

            'Collection Date',

            'Loan No',

            'Customer Name',

            'Payment Mode',

            'Amount',

        ];
    }
}