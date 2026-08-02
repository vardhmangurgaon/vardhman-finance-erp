<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SmartCollectionRequest extends FormRequest
{
    /**
     * Authorize the request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Validation Rules
     */
    public function rules(): array
    {
        return [

            /*
            |--------------------------------------------------------------------------
            | Loan
            |--------------------------------------------------------------------------
            */

            'loan_id' => [
                'required',
                'exists:loans,id',
            ],

            /*
            |--------------------------------------------------------------------------
            | Collection
            |--------------------------------------------------------------------------
            */

            'collection_date' => [
                'required',
                'date',
            ],

            'amount' => [
                'required',
                'numeric',
                'gt:0',
            ],

            /*
            |--------------------------------------------------------------------------
            | Payment
            |--------------------------------------------------------------------------
            */

            'payment_mode' => [

                'required',

                Rule::in([
                    'Cash',
                    'UPI',
                    'Bank',
                    'Cheque',
                    'NEFT',
                    'RTGS',
                ]),

            ],

            'transaction_no' => [

                Rule::requiredIf(function () {

                    return request('payment_mode') !== 'Cash';

                }),

                'nullable',
                'string',
                'max:100',

            ],

            /*
            |--------------------------------------------------------------------------
            | Remarks
            |--------------------------------------------------------------------------
            */

            'remarks' => [
                'nullable',
                'string',
                'max:500',
            ],

        ];
    }

    /**
     * Validation Messages
     */
    public function messages(): array
    {
        return [

            'loan_id.required' => 'Please select a loan.',
            'loan_id.exists'   => 'Selected loan does not exist.',

            'collection_date.required' => 'Collection date is required.',
            'collection_date.date'     => 'Invalid collection date.',

            'amount.required' => 'Please enter collection amount.',
            'amount.numeric'  => 'Collection amount must be numeric.',
            'amount.gt'       => 'Collection amount must be greater than zero.',

            'payment_mode.required' => 'Please select payment mode.',
            'payment_mode.in'       => 'Invalid payment mode.',

            'transaction_no.required' =>
                'Transaction No. is required for non-cash payments.',

        ];
    }

    /**
     * Prepare Input
     */
    protected function prepareForValidation(): void
    {
        $this->merge([

            'transaction_no' => trim((string) $this->transaction_no),

            'remarks' => trim((string) $this->remarks),

        ]);
    }
}