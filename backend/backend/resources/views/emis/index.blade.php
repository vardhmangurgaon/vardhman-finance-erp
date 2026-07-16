@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-primary text-white">
        <h3>
            <i class="fa fa-calendar"></i>
            EMI Schedule
        </h3>
    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead class="table-primary">

            <tr>
                <th>Loan No</th>
                <th>Customer</th>
                <th>EMI No</th>
                <th>Due Date</th>
                <th>EMI Amount</th>
                <th>Paid Amount</th>
                <th>Balance</th>
                <th>Status</th>
            </tr>

            </thead>

            <tbody>

            @forelse($emis as $emi)

            <tr>

                <td>{{ $emi->loan->loan_no }}</td>

                <td>{{ $emi->loan->customer->customer_name }}</td>

                <td>{{ $emi->emi_no }}</td>

                <td>{{ date('d-m-Y', strtotime($emi->due_date)) }}</td>

                <td>{{ number_format($emi->emi_amount,2) }}</td>

                <td>{{ number_format($emi->paid_amount,2) }}</td>

                <td>{{ number_format($emi->balance_amount,2) }}</td>

                <td>

                    @if($emi->status=='Paid')
                        <span class="badge bg-success">Paid</span>

                    @elseif($emi->status=='Partial')
                        <span class="badge bg-warning">Partial</span>

                    @elseif($emi->status=='Overdue')
                        <span class="badge bg-danger">Overdue</span>

                    @else
                        <span class="badge bg-secondary">Pending</span>

                    @endif

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="8" class="text-center">

                    No EMI Found

                </td>

            </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection