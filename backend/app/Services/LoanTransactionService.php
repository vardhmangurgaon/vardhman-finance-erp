<?php

namespace App\Services;

use App\Models\Loan;
use App\Models\LoanTransaction;
use Illuminate\Support\Facades\Auth;

class LoanTransactionService
{
    public function generateVoucherNo(string $voucherType): string
    {
        $prefix = strtoupper($voucherType) . now()->format('ym');
        $last = LoanTransaction::where('voucher_type', $voucherType)
            ->where('voucher_no', 'like', $prefix . '%')
            ->latest('id')
            ->first();

        if (! $last) {
            return $prefix . '000001';
        }

        $number = (int) substr($last->voucher_no, strlen($prefix));

        return $prefix . str_pad($number + 1, 6, '0', STR_PAD_LEFT);
    }

    public function postDisbursement(Loan $loan): LoanTransaction
    {
        return LoanTransaction::create([
            'loan_id' => $loan->id,
            'transaction_date' => $loan->loan_date,
            'transaction_type' => 'Disbursement',
            'voucher_type' => 'DISB',
            'voucher_no' => $this->generateVoucherNo('DISB'),
            'reference_no' => $loan->loan_no,
            'debit' => $loan->finance_amount,
            'credit' => 0,
            'remarks' => 'Loan Disbursement',
            'created_by' => Auth::id(),
        ]);
    }

    public function postCollection(
        int $loanId,
        string $receiptNo,
        string $collectionDate,
        float $amount,
        ?string $remarks = null,
        ?string $paymentMode = null,
    ): LoanTransaction {
        return LoanTransaction::create([
            'loan_id' => $loanId,
            'transaction_date' => $collectionDate,
            'transaction_type' => 'Collection',
            'voucher_type' => 'RC',
            'voucher_no' => $receiptNo,
            'reference_no' => $receiptNo,
            'debit' => 0,
            'credit' => $amount,
            'payment_mode' => $paymentMode,
            'remarks' => $remarks,
            'created_by' => Auth::id(),
        ]);
    }

    public function postPenalty(
        int $loanId,
        string $date,
        float $amount,
        ?string $remarks = null,
    ): LoanTransaction {
        return $this->postDebitEntry($loanId, $date, $amount, 'Penalty', 'PEN', $remarks);
    }

    public function postBounce(
        int $loanId,
        string $date,
        float $amount,
        ?string $remarks = null,
    ): LoanTransaction {
        return $this->postDebitEntry($loanId, $date, $amount, 'Bounce', 'JV', $remarks);
    }

    protected function postDebitEntry(
        int $loanId,
        string $date,
        float $amount,
        string $transactionType,
        string $voucherType,
        ?string $remarks,
    ): LoanTransaction {
        return LoanTransaction::create([
            'loan_id' => $loanId,
            'transaction_date' => $date,
            'transaction_type' => $transactionType,
            'voucher_type' => $voucherType,
            'voucher_no' => $this->generateVoucherNo($voucherType),
            'reference_no' => null,
            'debit' => $amount,
            'credit' => 0,
            'remarks' => $remarks,
            'created_by' => Auth::id(),
        ]);
    }
}
