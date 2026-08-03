@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="row">

<div class="col-md-3">

<div class="card dashboard-card bg-primary text-white">

<div class="d-flex justify-content-between">

<div>

<h6>Total Customers</h6>

<h2>{{ number_format($stats['customers']) }}</h2>

</div>

<i class="fa fa-users"></i>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card dashboard-card bg-success text-white">

<div class="d-flex justify-content-between">

<div>

<h6>Active Loans</h6>

<h2>{{ number_format($stats['active_loans']) }}</h2>

</div>

<i class="fa fa-file-invoice-dollar"></i>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card dashboard-card bg-warning">

<div class="d-flex justify-content-between">

<div>

<h6>Today's Cash</h6>

<h2>

₹ {{ number_format($stats['today_cash'],2) }}

</h2>

</div>

<i class="fa fa-money-bill-wave"></i>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card dashboard-card bg-info text-white">

<div class="d-flex justify-content-between">

<div>

<h6>Today's Bank</h6>

<h2>

₹ {{ number_format($stats['today_bank'],2) }}

</h2>

</div>

<i class="fa fa-building-columns"></i>

</div>

</div>

</div>

</div>

<div class="row mt-3">

<div class="col-md-3">

<div class="card dashboard-card bg-secondary">

<div class="d-flex justify-content-between">

<div>

<h6>Month Collection</h6>

<h2>

₹ {{ number_format($stats['month_collection'],2) }}

</h2>

</div>

<i class="fa fa-calendar"></i>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card dashboard-card bg-danger text-white">

<div class="d-flex justify-content-between">

<div>

<h6>Outstanding</h6>

<h2>

₹ {{ number_format($stats['outstanding'],2) }}

</h2>

</div>

<i class="fa fa-triangle-exclamation"></i>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card dashboard-card bg-dark text-white">

<div class="d-flex justify-content-between">

<div>

<h6>Overdue Loans</h6>

<h2>

{{ number_format($stats['overdue_loans']) }}

</h2>

</div>

<i class="fa fa-clock"></i>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card dashboard-card bg-success text-white">

<div class="d-flex justify-content-between">

<div>

<h6>Closed Loans</h6>

<h2>

{{ number_format($stats['closed_loans']) }}

</h2>

</div>

<i class="fa fa-circle-check"></i>

</div>

</div>

</div>

</div>

<!-- Recent Collections Starts Here -->
 <div class="row mt-4">

    <div class="col-md-8">

        <div class="card shadow">

            <div class="card-header bg-primary text-white">

                <h5 class="mb-0">

                    <i class="fa fa-list"></i>

                    Recent Collections

                </h5>

            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped table-hover mb-0">

                        <thead class="table-dark">

                            <tr>

                                <th>Date</th>

                                <th>Receipt</th>

                                <th>Customer</th>

                                <th>Loan No</th>

                                <th>Mode</th>

                                <th class="text-end">Amount</th>

                            </tr>

                        </thead>

                        <tbody>

                        @forelse($recentCollections as $collection)

                            <tr>

                                <td>

                                    {{ $collection->collection_date->format('d-m-Y') }}

                                </td>

                                <td>

                                    {{ $collection->receipt_no }}

                                </td>

                                <td>

                                    {{ optional($collection->loan->customer)->customer_name }}

                                </td>

                                <td>

                                    {{ optional($collection->loan)->loan_no }}

                                </td>

                                <td>

                                    <span class="badge bg-secondary">

                                        {{ $collection->payment_mode }}

                                    </span>

                                </td>

                                <td class="text-end fw-bold">

                                    {{ number_format($collection->amount,2) }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="6"
                                    class="text-center text-muted">

                                    No Collections Found

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card shadow">

            <div class="card-header bg-success text-white">

                <h5 class="mb-0">

                    <i class="fa fa-bolt"></i>

                    Quick Actions

                </h5>

            </div>

            <div class="list-group list-group-flush">

                <a href="{{ route('customers.create') }}"
                   class="list-group-item list-group-item-action">

                    <i class="fa fa-user-plus text-primary"></i>

                    Add Customer

                </a>

                <a href="{{ route('loans.create') }}"
                   class="list-group-item list-group-item-action">

                    <i class="fa fa-file-circle-plus text-success"></i>

                    Create Loan

                </a>

                <a href="{{ route('smartcollection.index') }}"
                   class="list-group-item list-group-item-action">

                    <i class="fa fa-money-bill-wave text-warning"></i>

                    Smart Collection

                </a>

                <a href="{{ route('loanledger.index') }}"
                   class="list-group-item list-group-item-action">

                    <i class="fa fa-book text-info"></i>

                    Loan Ledger

                </a>

                <a href="{{ route('customerledger.index') }}"
                   class="list-group-item list-group-item-action">

                    <i class="fa fa-address-book text-secondary"></i>

                    Customer Ledger

                </a>

                <a href="{{ route('cashbook.index') }}"
                   class="list-group-item list-group-item-action">

                    <i class="fa fa-cash-register text-danger"></i>

                    Cash Book

                </a>

                <a href="{{ route('bankbook.index') }}"
                   class="list-group-item list-group-item-action">

                    <i class="fa fa-building-columns text-primary"></i>

                    Bank Book

                </a>

            </div>

        </div>

    </div>

</div>

<div class="row mt-4">

    <div class="col-md-12">

        <div class="card shadow">

            <div class="card-header bg-dark text-white">

                <h5 class="mb-0">

                    <i class="fa fa-chart-line"></i>

                    System Summary

                </h5>

            </div>

            <div class="card-body">

                <div class="row text-center">

                    <div class="col-md-3">

                        <h4 class="text-primary">

                            {{ number_format($stats['customers']) }}

                        </h4>

                        <small>Total Customers</small>

                    </div>

                    <div class="col-md-3">

                        <h4 class="text-success">

                            {{ number_format($stats['active_loans']) }}

                        </h4>

                        <small>Active Loans</small>

                    </div>

                    <div class="col-md-3">

                        <h4 class="text-danger">

                            {{ number_format($stats['overdue_loans']) }}

                        </h4>

                        <small>Overdue Loans</small>

                    </div>

                    <div class="col-md-3">

                        <h4 class="text-dark">

                            ₹ {{ number_format($stats['outstanding'],2) }}

                        </h4>

                        <small>Total Outstanding</small>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</div>

@endsection
