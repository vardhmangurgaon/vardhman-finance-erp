@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-primary text-white d-flex justify-content-between">

        <h3>
            <i class="fa fa-money-bill-wave"></i>
            Daily Collection
        </h3>

        <a href="{{ route('collections.create') }}" class="btn btn-light">
            <i class="fa fa-plus"></i> New Collection
        </a>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-primary">

            <tr>

                <th>Receipt</th>
                <th>Loan</th>
                <th>Customer</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Mode</th>

            </tr>

            </thead>

            <tbody>

            @forelse($collections as $collection)

            <tr>

                <td>{{ $collection->receipt_no }}</td>

                <td>{{ $collection->loan->loan_no }}</td>

                <td>{{ $collection->loan->customer->customer_name }}</td>

                <td>{{ date('d-m-Y',strtotime($collection->collection_date)) }}</td>

                <td>₹ {{ number_format($collection->amount,2) }}</td>

                <td>{{ $collection->payment_mode }}</td>

            </tr>

            @empty

            <tr>

                <td colspan="6" class="text-center">

                    No Collection Found

                </td>

            </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection