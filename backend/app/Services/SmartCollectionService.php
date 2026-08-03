<?php

namespace App\Services;

use App\Models\Collection;
use App\Models\CollectionAllocation;
use App\Models\EmiSchedule;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SmartCollectionService
{
    /**
     * Create a smart collection and post the corresponding loan transaction.
     */
    public function __construct(
        protected LoanTransactionService $loanTransactionService
    ) {
    }

    /**
     * Find a loan by loan number, customer name, or mobile number.
     */
    public function searchLoan(?string $search): ?Loan
    {
        if (blank($search)) {
            return null;
        }

        return Loan::with(['customer', 'emiSchedules'])
            ->where('loan_no', 'like', "%{$search}%")
            ->orWhereHas('customer', function ($query) use ($search) {
                $query->where('customer_name', 'like', "%{$search}%")
                    ->orWhere('mobile', 'like', "%{$search}%");
            })
            ->first();
    }

    /**
     * Return the first unpaid or partly paid EMI for a loan.
     */
    public function nextPendingEmi(?Loan $loan): ?EmiSchedule
    {
        if (! $loan) {
            return null;
        }

        return $loan->emiSchedules()
            ->whereIn('status', ['Pending', 'Partial', 'Overdue'])
            ->orderBy('emi_no')
            ->first();
    }

    /**
     * Return the current EMI balance for a loan.
     */
    public function outstanding(?Loan $loan): float
    {
        if (! $loan) {
            return 0.0;
        }

        return (float) $loan->emiSchedules()->sum('balance_amount');
    }

    /**
     * Return the number of pending, partial, or overdue EMIs for a loan.
     */
    public function pendingCount(?Loan $loan): int
    {
        if (! $loan) {
            return 0;
        }

        return $loan->emiSchedules()
            ->whereIn('status', ['Pending', 'Partial', 'Overdue'])
            ->count();
    }

    /**
     * Generate the next monthly receipt number.
     */
    public function generateReceiptNo(): string
    {
        $prefix = 'RC' . now()->format('ym');

        $last = Collection::where('receipt_no', 'like', $prefix . '%')
            ->latest('id')
            ->first();

        if (! $last) {
            return $prefix . '000001';
        }

        $number = (int) substr($last->receipt_no, strlen($prefix));

        return $prefix . str_pad($number + 1, 6, '0', STR_PAD_LEFT);
    }

    /**
     * Save a collection, allocate it to open EMIs, and post the loan transaction.
     */
    public function saveCollection(array $data): Collection
    {
        return DB::transaction(function () use ($data) {
            $loan = Loan::with('emiSchedules')
                ->lockForUpdate()
                ->findOrFail($data['loan_id']);

            $collection = Collection::create([
                'loan_id' => $loan->id,
                'receipt_no' => $this->generateReceiptNo(),
                'collection_date' => $data['collection_date'],
                'amount' => $data['amount'],
                'payment_mode' => $data['payment_mode'],
                'transaction_no' => $data['transaction_no'] ?? null,
                'remarks' => $data['remarks'] ?? null,
                'created_by' => Auth::id(),
                'razorpay_order_id' => $data['razorpay_order_id'] ?? null,
                'razorpay_payment_id' => $data['razorpay_payment_id'] ?? null,
                'razorpay_signature' => $data['razorpay_signature'] ?? null,
                'payment_status' => $data['payment_status'] ?? 'Pending',
                'gateway_response' => $data['gateway_response'] ?? null,
            ]);

            $balance = (float) $data['amount'];

            $emis = $loan->emiSchedules()
                ->whereIn('status', ['Pending', 'Partial', 'Overdue'])
                ->orderBy('emi_no')
                ->lockForUpdate()
                ->get();

            foreach ($emis as $emi) {
                if ($balance <= 0) {
                    break;
                }

                $due = (float) $emi->balance_amount;

                if ($due <= 0) {
                    continue;
                }

                $allocation = min($due, $balance);

                $emi->paid_amount += $allocation;
                $emi->balance_amount -= $allocation;

                if ($emi->balance_amount <= 0.01) {
                    $emi->balance_amount = 0;
                    $emi->status = 'Paid';
                    $emi->paid_date = now();
                } else {
                    $emi->status = 'Partial';
                }

                $emi->save();

                CollectionAllocation::create([
                    'collection_id' => $collection->id,
                    'emi_schedule_id' => $emi->id,
                    'allocated_amount' => $allocation,
                    'remarks' => 'Auto Allocation',
                ]);

                $balance -= $allocation;
            }

            $this->loanTransactionService->postCollection(
                loanId: $loan->id,
                receiptNo: $collection->receipt_no,
                collectionDate: $collection->collection_date->format('Y-m-d'),
                amount: (float) $collection->amount,
                remarks: $collection->remarks
            );

            $pending = $loan->emiSchedules()
                ->whereIn('status', ['Pending', 'Partial', 'Overdue'])
                ->count();

            if ($pending === 0) {
                $loan->status = 'Closed';
                $loan->save();
            }

            return $collection;
        });
    }
}
