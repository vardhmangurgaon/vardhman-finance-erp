@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-primary text-white d-flex justify-content-between">

        <h3>
            <i class="fa fa-receipt"></i>
            Payment Receipt
        </h3>

        <button onclick="window.print()" class="btn btn-light">
            <i class="fa fa-print"></i> Print
        </button>

    </div>

    <div class="card-body">

        <div class="text-center mb-4">

            <h2>VARDHMAN FINANCE ERP</h2>

            <h5>Payment Receipt</h5>

        </div>

        <table class="table table-bordered">

            <tr>
                <th width="30%">Receipt No</th>
                <td>{{ $collection->receipt_no }}</td>
            </tr>

            <tr>
                <th>Date</th>
                <td>{{ date('d-m-Y',strtotime($collection->collection_date)) }}</td>
            </tr>

            <tr>
                <th>Loan No</th>
                <td>{{ $collection->loan->loan_no }}</td>
            </tr>

            <tr>
                <th>Customer</th>
                <td>{{ $collection->loan->customer->customer_name }}</td>
            </tr>

            <tr>
                <th>EMI No</th>
                <td>{{ $collection->emi->emi_no }}</td>
            </tr>

            <tr>
                <th>Amount Received</th>
                <td>₹ {{ number_format($collection->amount,2) }}</td>
            </tr>

            <tr>
                <th>Payment Mode</th>
                <td>{{ $collection->payment_mode }}</td>
            </tr>

            <tr>
                <th>Transaction No</th>
                <td>{{ $collection->transaction_no }}</td>
            </tr>

            <tr>
                <th>Remarks</th>
                <td>{{ $collection->remarks }}</td>
            </tr>

        </table>

        <br><br>

        <div class="row">

            <div class="col-6 text-center">

                ______________________

                <br>

                Customer Signature

            </div>

            <div class="col-6 text-center">

                ______________________

                <br>

                Authorized Signatory

            </div>

        </div>

    </div>

</div>

@endsection