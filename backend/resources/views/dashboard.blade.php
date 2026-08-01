@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="row mb-4">

        <div class="col-md-3">
            <div class="card bg-primary text-white shadow">
                <div class="card-body">
                    <h6>Total Customers</h6>
                    <h2>{{ $totalCustomers }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white shadow">
                <div class="card-body">
                    <h6>Total Loans</h6>
                    <h2>{{ $totalLoans }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-info text-white shadow">
                <div class="card-body">
                    <h6>Active Loans</h6>
                    <h2>{{ $activeLoans }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning shadow">
                <div class="card-body">
                    <h6>Total Finance</h6>
                    <h3>₹ {{ number_format($totalFinance,2) }}</h3>
                </div>
            </div>
        </div>

    </div>
        <div class="row mb-4">

        <div class="col-md-4">
            <div class="card border-success shadow">
                <div class="card-body">
                    <h6 class="text-success">Today's Collection</h6>
                    <h2>₹ {{ number_format($todayCollection,2) }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-primary shadow">
                <div class="card-body">
                    <h6 class="text-primary">This Month Collection</h6>
                    <h2>₹ {{ number_format($monthCollection,2) }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-danger shadow">
                <div class="card-body">
                    <h6 class="text-danger">Overdue EMI</h6>
                    <h2>{{ $overdueEmi }}</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card border-warning shadow">
                <div class="card-body">
                    <h6 class="text-warning">Pending EMI</h6>
                    <h2>{{ $pendingEmi }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-info shadow">
                <div class="card-body">
                    <h6 class="text-info">Paid EMI</h6>
                    <h2>{{ $paidEmi }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-secondary shadow">
                <div class="card-body">
                    <h6 class="text-secondary">Total Vehicles</h6>
                    <h2>{{ $totalVehicles }}</h2>
                </div>
            </div>
        </div>

    </div>

    <div class="row mb-4">

        <div class="col-md-12">

            <div class="card shadow">

                <div class="card-header bg-primary text-white">

                    <h5 class="mb-0">
                        <i class="fa fa-chart-line"></i>
                        Finance Summary
                    </h5>

                </div>

                <div class="card-body">

                    <div class="row text-center">

                        <div class="col-md-4">
                            <h6>Total Guarantors</h6>
                            <h3>{{ $totalGuarantors }}</h3>
                        </div>

                        <div class="col-md-4">
                            <h6>Loan Portfolio</h6>
                            <h3>₹ {{ number_format($totalFinance,2) }}</h3>
                        </div>

                        <div class="col-md-4">
                            <h6>Collection This Month</h6>
                            <h3>₹ {{ number_format($monthCollection,2) }}</h3>
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>
    <div class="row">

    <div class="col-md-12">

        <div class="card shadow">

            <div class="card-header bg-primary text-white d-flex justify-content-between">

                <h5 class="mb-0">
                    <i class="fa fa-money-bill-wave"></i>
                    Recent Collections
                </h5>

                <a href="{{ route('collections.index') }}" class="btn btn-light btn-sm">
                    View All
                </a>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-hover">

                        <thead class="table-primary">

                            <tr>
                                <th>Receipt</th>
                                <th>Loan No</th>
                                <th>Customer</th>
                                <th>Date</th>
                                <th>Amount</th>
                                <th>Payment Mode</th>
                            </tr>

                        </thead>

                        <tbody>

                        @forelse($recentCollections as $collection)

                            <tr>

                                <td>{{ $collection->receipt_no }}</td>

                                <td>{{ $collection->loan->loan_no }}</td>

                                <td>{{ $collection->loan->customer->customer_name }}</td>

                                <td>{{ date('d-m-Y', strtotime($collection->collection_date)) }}</td>

                                <td>
                                    ₹ {{ number_format($collection->amount,2) }}
                                </td>

                                <td>
                                    {{ $collection->payment_mode }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6" class="text-center text-muted">

                                    No Collections Available

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

</div>

@endsection