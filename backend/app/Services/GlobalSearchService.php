<?php

namespace App\Services;

use App\Models\Collection;
use App\Models\Customer;
use App\Models\Loan;

class GlobalSearchService
{
    /**
     * Global Search
     */
    public function search(string $keyword): array
    {
        $keyword = trim($keyword);

        return [

            'customers'  => $this->customers($keyword),

            'loans'      => $this->loans($keyword),

            'collections'=> $this->collections($keyword),

        ];
    }

    /**
     * Search Customers
     */
    protected function customers(string $keyword)
    {
        return Customer::query()

            ->where('customer_name', 'like', "%{$keyword}%")

            ->orWhere('customer_code', 'like', "%{$keyword}%")

            ->orWhere('mobile', 'like', "%{$keyword}%")

            ->orderBy('customer_name')

            ->limit(10)

            ->get();
    }

    /**
     * Search Loans
     */
    protected function loans(string $keyword)
    {
        return Loan::with([
                'customer'
            ])

            ->where('loan_no', 'like', "%{$keyword}%")

            ->orWhereHas('customer', function ($query) use ($keyword) {

                $query->where('customer_name', 'like', "%{$keyword}%")

                      ->orWhere('mobile', 'like', "%{$keyword}%");

            })

            ->orderByDesc('id')

            ->limit(10)

            ->get();
    }

    /**
     * Search Collections / Receipts
     */
    protected function collections(string $keyword)
    {
        return Collection::with([
                'loan.customer'
            ])

            ->where('receipt_no', 'like', "%{$keyword}%")

            ->orWhereHas('loan', function ($loan) use ($keyword) {

                $loan->where('loan_no', 'like', "%{$keyword}%")

                     ->orWhereHas('customer', function ($customer) use ($keyword) {

                         $customer->where('customer_name', 'like', "%{$keyword}%")

                                  ->orWhere('mobile', 'like', "%{$keyword}%");

                     });

            })

            ->latest('collection_date')

            ->limit(10)

            ->get();
    }

    /**
     * Quick Loan Search
     */
    public function loan(string $loanNo): ?Loan
    {
        return Loan::with([
                'customer',
                'vehicle',
                'emiSchedules'
            ])
            ->where('loan_no', $loanNo)
            ->first();
    }

    /**
     * Quick Customer Search
     */
    public function customer(string $customerCode): ?Customer
    {
        return Customer::where(
                'customer_code',
                $customerCode
            )
            ->first();
    }

    /**
     * Quick Receipt Search
     */
    public function receipt(string $receiptNo): ?Collection
    {
        return Collection::with([
                'loan.customer'
            ])
            ->where('receipt_no', $receiptNo)
            ->first();
    }
}