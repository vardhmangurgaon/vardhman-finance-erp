@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

        <h3 class="mb-0">
            <i class="fa fa-receipt"></i>
            Receipt Register
        </h3>

    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">

            <table class="table table-bordered table-hover">

                <thead class="table-primary">

                    <tr>
                        <th>Receipt No</th>
                        <th>Date</th>
                        <th>Loan No</th>
                        <th>Customer</th>
                        <th>EMI No</th>
                        <th>Amount</th>
                        <th>Payment Mode</th>
                        <th width="120">Print</th>
                    </tr>

                </thead>

                <tbody>

                @forelse($collections as $collection)

                    <tr>

                        <td>{{ $collection->receipt_no }}</td>

                        <td>{{ date('d-m-Y', strtotime($collection->collection_date)) }}</td>

                        <td>{{ $collection->loan->loan_no }}</td>

                        <td>{{ $collection->loan->customer->customer_name }}</td>

                        <td>
                            EMI {{ optional($collection->emi)->emi_no }}
                        </td>

                        <td>
                            ₹ {{ number_format($collection->amount,2) }}
                        </td>

                        <td>
                            {{ $collection->payment_mode }}
                        </td>

                        <td class="text-center">

                            <a href="{{ route('receipts.show',$collection->id) }}"
                               class="btn btn-primary btn-sm">

                                <i class="fa fa-print"></i>

                                Print

                            </a>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8" class="text-center">

                            No Receipts Found

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection