<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Services\RazorpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class RazorpayController extends Controller
{
    protected RazorpayService $service;

    public function __construct(RazorpayService $service)
    {
        $this->service = $service;
    }

    /**
     * Show Payment Page
     */
    public function checkout(Request $request, Loan $loan)
    {
        $amount = $request->get('amount');

        if (empty($amount) || $amount <= 0) {

            return back()->with(
                'error',
                'Invalid payment amount.'
            );
        }

        $checkout = $this->service->checkoutData(
            $loan,
            (float) $amount
        );

        return view(
            'razorpay.checkout',
            compact(
                'loan',
                'amount',
                'checkout'
            )
        );
    }

    /**
     * Create Order (AJAX)
     */
    public function createOrder(Request $request)
    {
        $request->validate([

            'loan_id' => 'required|exists:loans,id',

            'amount' => 'required|numeric|min:1',

        ]);

        $loan = Loan::with('customer')
            ->findOrFail($request->loan_id);

        $order = $this->service->createOrder(

            $loan,

            (float) $request->amount

        );

        return response()->json($order);
    }

    /**
     * Verify Payment
     */
    public function verify(Request $request)
    {
        $data = $request->only([

            'loan_id',

            'amount',

            'razorpay_order_id',

            'razorpay_payment_id',

            'razorpay_signature',

        ]);

        if (!$this->service->verifyCallback($data)) {

            return redirect()

                ->route('razorpay.failed')

                ->with(

                    'error',

                    'Payment verification failed.'

                );
        }

        $loan = Loan::findOrFail(
            $request->loan_id
        );

        $collection = $this->service
            ->processSuccessfulPayment(

                $loan,

                $data,

                (float) $request->amount

            );

        return redirect()

            ->route(

                'razorpay.success',

                $collection->id

            );
    }
        /**
     * Razorpay Webhook
     */
    public function webhook(Request $request)
    {
        $payload = $request->all();

        try {

            $this->service->handleWebhook($payload);

            return response()->json([

                'success' => true,

                'message' => 'Webhook processed.'

            ]);

        } catch (\Throwable $e) {

            Log::error(

                'Razorpay Webhook Error',

                [

                    'message' => $e->getMessage(),

                    'payload' => $payload,

                ]

            );

            return response()->json([

                'success' => false,

                'message' => $e->getMessage()

            ], 500);
        }
    }

    /**
     * Payment Success
     */
    public function success($collectionId)
    {
        $collection = \App\Models\Collection::with([

            'loan.customer',

            'allocations.emiSchedule'

        ])->findOrFail($collectionId);

        return view(

            'razorpay.success',

            compact('collection')

        );
    }

    /**
     * Payment Failed
     */
    public function failed()
    {
        return view('razorpay.failed');
    }

    /**
     * Payment Status
     */
    public function paymentStatus($paymentId)
    {
        return response()->json([

            'status' => $this->service->paymentStatus($paymentId)

        ]);
    }

    /**
     * Receipt
     */
    public function receipt($paymentId)
    {
        $collection = $this->service
            ->collectionByPaymentId($paymentId);

        if (!$collection) {

            abort(404);

        }

        $receipt = $this->service
            ->receiptData($collection);

        return view(

            'receipts.show',

            compact('receipt')

        );
    }

    /**
     * Generate Payment Link
     */
    public function paymentLink(Request $request)
    {
        $request->validate([

            'loan_id' => 'required|exists:loans,id',

            'amount' => 'required|numeric|min:1',

        ]);

        $loan = Loan::with('customer')
            ->findOrFail($request->loan_id);

        $link = $this->service->createPaymentLink(

            $loan,

            (float) $request->amount

        );

        return response()->json($link);
    }

    /**
     * Refund Payment
     */
    public function refund(Request $request)
    {
        $request->validate([

            'payment_id' => 'required',

            'amount' => 'nullable|numeric|min:1'

        ]);

        $refund = $this->service->refund(

            $request->payment_id,

            $request->amount

        );

        return response()->json($refund);
    }

    /**
     * Gateway Health Check
     */
    public function health()
    {
        return response()->json([

            'connected' => $this->service->ping()

        ]);
    }
}