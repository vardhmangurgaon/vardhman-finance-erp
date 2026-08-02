<?php

namespace App\Services;

use App\Models\Loan;
use Razorpay\Api\Api;
use Razorpay\Api\Errors\SignatureVerificationError;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RazorpayService
{
    /**
     * Razorpay API
     */
    protected Api $api;

    /**
     * Smart Collection Service
     */
    protected SmartCollectionService $collectionService;

    /**
     * Loan Transaction Service
     */
    protected LoanTransactionService $transactionService;

    /**
     * Constructor
     */
    public function __construct(
        SmartCollectionService $collectionService,
        LoanTransactionService $transactionService
    ) {

        $this->api = new Api(
            config('razorpay.key_id'),
            config('razorpay.key_secret')
        );

        $this->collectionService = $collectionService;

        $this->transactionService = $transactionService;
    }

    /**
     * Create Razorpay Order
     */
    public function createOrder(
        Loan $loan,
        float $amount
    ): array {

        $amount = round($amount, 2);

        $order = $this->api->order->create([

            'receipt' => uniqid('LN'.$loan->id.'_'),

            'amount' => intval($amount * 100),

            'currency' => 'INR',

            'payment_capture' => 1,

            'notes' => [

                'loan_id' => $loan->id,

                'loan_no' => $loan->loan_no,

                'customer' => optional($loan->customer)->customer_name,

            ]

        ]);

        return [

            'key' => config('razorpay.key_id'),

            'order_id' => $order['id'],

            'amount' => $amount,

            'currency' => 'INR',

            'loan_id' => $loan->id,

            'loan_no' => $loan->loan_no,

            'customer_name' => optional($loan->customer)->customer_name,

            'mobile' => optional($loan->customer)->mobile,

            'email' => optional($loan->customer)->email,

            'company' => config('app.name'),

        ];
    }

    /**
     * Create Payment Link
     */
    public function createPaymentLink(
        Loan $loan,
        float $amount
    ): array {

        $payment = $this->api->paymentLink->create([

            'amount' => intval($amount * 100),

            'currency' => 'INR',

            'accept_partial' => true,

            'description' =>

                'Loan EMI : '.$loan->loan_no,

            'customer' => [

                'name' => optional($loan->customer)->customer_name,

                'contact' => optional($loan->customer)->mobile,

                'email' => optional($loan->customer)->email,

            ],

            'notify' => [

                'sms' => true,

                'email' => false,

            ],

            'reminder_enable' => true,

            'notes' => [

                'loan_id' => $loan->id,

                'loan_no' => $loan->loan_no,

            ]

        ]);

        return [

            'id' => $payment['id'],

            'short_url' => $payment['short_url'],

            'status' => $payment['status'],

        ];
    }

    /**
     * Verify Razorpay Signature
     */
    public function verifySignature(array $data): bool
    {
        try {

            $this->api
                ->utility
                ->verifyPaymentSignature([

                    'razorpay_order_id'
                        => $data['razorpay_order_id'],

                    'razorpay_payment_id'
                        => $data['razorpay_payment_id'],

                    'razorpay_signature'
                        => $data['razorpay_signature'],

                ]);

            return true;

        } catch (SignatureVerificationError $e) {

            Log::error($e->getMessage());

            return false;
        }
    }
}
    /**
     * Process Successful Payment
     */
    public function processSuccessfulPayment(
        Loan $loan,
        array $paymentData,
        float $amount
    ) {
        return DB::transaction(function () use (
            $loan,
            $paymentData,
            $amount
        ) {

            /*
            |--------------------------------------------------------------------------
            | Prevent Duplicate Payment
            |--------------------------------------------------------------------------
            */

            $existing = \App\Models\Collection::where(
                'razorpay_payment_id',
                $paymentData['razorpay_payment_id']
            )->first();

            if ($existing) {
                return $existing;
            }

            /*
            |--------------------------------------------------------------------------
            | Create Collection
            |--------------------------------------------------------------------------
            */

            $collection = $this->collectionService->saveCollection([

                'loan_id'         => $loan->id,

                'collection_date' => now()->toDateString(),

                'amount'          => $amount,

                'payment_mode'    => 'Razorpay',

                'transaction_no'  => $paymentData['razorpay_payment_id'],

                'remarks'         => 'Online payment via Razorpay',

            ]);

            /*
            |--------------------------------------------------------------------------
            | Update Razorpay Details
            |--------------------------------------------------------------------------
            */

            $collection->update([

                'razorpay_order_id'   => $paymentData['razorpay_order_id'],

                'razorpay_payment_id' => $paymentData['razorpay_payment_id'],

                'razorpay_signature'  => $paymentData['razorpay_signature'],

                'payment_status'      => 'Success',

                'gateway_response'    => $paymentData,

            ]);

            /*
            |--------------------------------------------------------------------------
            | Loan Transaction
            |--------------------------------------------------------------------------
            */

            if (method_exists(
                $this->transactionService,
                'collection'
            )) {

                $this->transactionService->collection(
                    $collection
                );
            }

            return $collection;
        });
    }

    /**
     * Process Failed Payment
     */
    public function processFailedPayment(
        Loan $loan,
        array $paymentData,
        string $reason = ''
    ): void {

        Log::warning('Razorpay Payment Failed', [

            'loan_id' => $loan->id,

            'loan_no' => $loan->loan_no,

            'reason' => $reason,

            'response' => $paymentData,

        ]);
    }

    /**
     * Fetch Payment Details
     */
    public function fetchPayment(
        string $paymentId
    ): array {

        return $this->api
            ->payment
            ->fetch($paymentId)
            ->toArray();
    }

    /**
     * Fetch Order Details
     */
    public function fetchOrder(
        string $orderId
    ): array {

        return $this->api
            ->order
            ->fetch($orderId)
            ->toArray();
    }

    /**
     * Refund Payment
     */
    public function refund(
        string $paymentId,
        float $amount = null
    ): array {

        $payment = $this->api
            ->payment
            ->fetch($paymentId);

        $data = [];

        if (! is_null($amount)) {

            $data['amount'] = intval(
                round($amount, 2) * 100
            );
        }

        return $payment
            ->refund($data)
            ->toArray();
    }
        /**
     * Handle Razorpay Webhook
     */
    public function handleWebhook(array $payload): bool
    {
        try {

            Log::info('Razorpay Webhook Received', $payload);

            $event = $payload['event'] ?? '';

            switch ($event) {

                case 'payment.captured':

                    return $this->handleCapturedPayment($payload);

                case 'payment.failed':

                    return $this->handleFailedWebhook($payload);

                case 'refund.processed':

                    return $this->handleRefundWebhook($payload);

                default:

                    Log::info(
                        'Unhandled Razorpay Event',
                        ['event' => $event]
                    );

                    return true;
            }

        } catch (\Throwable $e) {

            Log::error(
                'Webhook Error : '.$e->getMessage(),
                [
                    'payload' => $payload
                ]
            );

            return false;
        }
    }

    /**
     * Captured Payment
     */
    protected function handleCapturedPayment(array $payload): bool
    {
        $payment = data_get(
            $payload,
            'payload.payment.entity'
        );

        if (!$payment) {
            return false;
        }

        $loanId = data_get(
            $payment,
            'notes.loan_id'
        );

        if (!$loanId) {

            Log::warning('Loan ID Missing');

            return false;
        }

        $loan = Loan::find($loanId);

        if (!$loan) {

            Log::warning('Loan Not Found');

            return false;
        }

        return (bool) $this->processSuccessfulPayment(

            $loan,

            [

                'razorpay_order_id'
                    => $payment['order_id'],

                'razorpay_payment_id'
                    => $payment['id'],

                'razorpay_signature'
                    => '',

                'gateway'
                    => $payment,

            ],

            $payment['amount'] / 100

        );
    }

    /**
     * Failed Webhook
     */
    protected function handleFailedWebhook(array $payload): bool
    {
        Log::warning(

            'Payment Failed',

            $payload

        );

        return true;
    }

    /**
     * Refund Webhook
     */
    protected function handleRefundWebhook(array $payload): bool
    {
        Log::info(

            'Refund Processed',

            $payload

        );

        return true;
    }

    /**
     * Verify Callback
     */
    public function verifyCallback(array $request): bool
    {
        if (

            empty($request['razorpay_order_id'])

            ||

            empty($request['razorpay_payment_id'])

            ||

            empty($request['razorpay_signature'])

        ) {

            return false;
        }

        return $this->verifySignature($request);
    }

    /**
     * Create Checkout Data
     */
    public function checkoutData(
        Loan $loan,
        float $amount
    ): array
    {
        $order = $this->createOrder(
            $loan,
            $amount
        );

        return [

            'key' => config('razorpay.key_id'),

            'order_id' => $order['order_id'],

            'amount' => intval($amount * 100),

            'currency' => 'INR',

            'name' => config('app.name'),

            'description'
                => 'Loan EMI Payment',

            'prefill' => [

                'name'
                    => optional($loan->customer)
                        ->customer_name,

                'contact'
                    => optional($loan->customer)
                        ->mobile,

                'email'
                    => optional($loan->customer)
                        ->email,

            ],

            'theme' => [

                'color' => '#0B4EA2'

            ]

        ];
    }
        /**
     * Get Collection by Razorpay Payment ID
     */
    public function collectionByPaymentId(string $paymentId)
    {
        return \App\Models\Collection::where(
            'razorpay_payment_id',
            $paymentId
        )->first();
    }

    /**
     * Payment Status
     */
    public function paymentStatus(string $paymentId): ?string
    {
        $collection = $this->collectionByPaymentId(
            $paymentId
        );

        return $collection?->payment_status;
    }

    /**
     * Generate Receipt Data
     */
    public function receiptData(
        \App\Models\Collection $collection
    ): array {

        $collection->load([

            'loan.customer',

            'allocations.emiSchedule',

        ]);

        return [

            'receipt_no' => $collection->receipt_no,

            'date' => optional(
                $collection->collection_date
            )->format('d-m-Y'),

            'customer' => optional(
                $collection->loan->customer
            )->customer_name,

            'loan_no' => optional(
                $collection->loan
            )->loan_no,

            'amount' => $collection->amount,

            'payment_mode' => $collection->payment_mode,

            'transaction_no' => $collection->transaction_no,

            'payment_status' => $collection->payment_status,

            'allocations' => $collection->allocations,

        ];
    }

    /**
     * Expire Payment Link
     */
    public function expirePaymentLink(
        string $paymentLinkId
    ): bool {

        try {

            $this->api
                ->paymentLink
                ->fetch($paymentLinkId)
                ->cancel();

            return true;

        } catch (\Throwable $e) {

            Log::error(
                'Expire Payment Link Failed',
                [

                    'payment_link' => $paymentLinkId,

                    'message' => $e->getMessage(),

                ]
            );

            return false;
        }
    }

    /**
     * Log Gateway Response
     */
    protected function logGatewayResponse(
        string $type,
        array $payload
    ): void {

        Log::channel('daily')->info(

            'RAZORPAY_'.$type,

            $payload

        );
    }

    /**
     * Log Error
     */
    protected function logError(
        \Throwable $exception
    ): void {

        Log::error(

            'Razorpay Exception',

            [

                'message' => $exception->getMessage(),

                'file' => $exception->getFile(),

                'line' => $exception->getLine(),

            ]

        );
    }

    /**
     * Health Check
     */
    public function ping(): bool
    {
        try {

            $this->api->order->all([
                'count' => 1
            ]);

            return true;

        } catch (\Throwable $e) {

            $this->logError($e);

            return false;
        }
    }