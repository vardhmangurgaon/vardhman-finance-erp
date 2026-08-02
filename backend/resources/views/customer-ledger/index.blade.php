@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h3 class="mb-0">

                <i class="fa fa-address-book"></i>

                Customer Ledger

            </h3>

        </div>

        <div class="card-body">

            <form method="GET"
                  action="{{ route('customerledger.index') }}">

                <div class="row">

                    <div class="col-md-10">

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control form-control-lg"
                            placeholder="Customer Code / Customer Name / Mobile"
                            autofocus>

                    </div>

                    <div class="col-md-2">

                        <button class="btn btn-primary btn-lg w-100">

                            <i class="fa fa-search"></i>

                            Search

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

@if($customer)

<div class="row mt-4">

    <div class="col-md-6">

        <div class="card shadow">

            <div class="card-header bg-success text-white">

                Customer Details

            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <tr>

                        <th width="35%">

                            Customer

                        </th>

                        <td>

                            {{ $customer->customer_name }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Customer Code

                        </th>

                        <td>

                            {{ $customer->customer_code }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Mobile

                        </th>

                        <td>

                            {{ $customer->mobile }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            City

                        </th>

                        <td>

                            {{ $customer->city }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Active Loans

                        </th>

                        <td>

                            {{ $summary['active_loans'] }}

                        </td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

    <div class="col-md-6">

        <div class="card shadow">

            <div class="card-header bg-warning">

                Ledger Summary

            </div>

            <div class="card-body">

                <table class="table table-bordered">

                    <tr>

                        <th width="45%">

                            Total Finance

                        </th>

                        <td>

                            ₹ {{ number_format($summary['finance_amount'],2) }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Total Collection

                        </th>

                        <td>

                            ₹ {{ number_format($summary['total_collection'],2) }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Outstanding

                        </th>

                        <td class="text-danger fw-bold">

                            ₹ {{ number_format($summary['outstanding'],2) }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Total Loans

                        </th>

                        <td>

                            {{ $summary['loan_count'] }}

                        </td>

                    </tr>

                    <tr>

                        <th>

                            Closed Loans

                        </th>

                        <td>

                            {{ $summary['closed_loans'] }}

                        </td>

                    </tr>

                </table>

            </div>

        </div>

    </div>

</div>

<!-- Ledger Grid Starts Here -->
 <div class="card shadow mt-4">

    <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">

        <h5 class="mb-0">

            <i class="fa fa-book"></i>

            Customer Ledger

        </h5>

        <a href="{{ route('customerledger.print', $customer->id) }}"
           target="_blank"
           class="btn btn-light btn-sm">

            <i class="fa fa-print"></i>

            Print Statement

        </a>

    </div>

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-bordered table-striped table-hover mb-0">

                <thead class="table-dark">

                    <tr>

                        <th>Date</th>

                        <th>Loan No</th>

                        <th>Voucher</th>

                        <th>Reference</th>

                        <th>Particular</th>

                        <th class="text-end">Debit</th>

                        <th class="text-end">Credit</th>

                        <th class="text-end">Balance</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($ledger as $row)

                    <tr>

                        <td>

                            {{ $row->transaction_date->format('d-m-Y') }}

                        </td>

                        <td>

                            {{ optional($row->loan)->loan_no }}

                        </td>

                        <td>

                            {{ $row->voucher_type }}

                            @if($row->voucher_no)

                                <br>

                                <small class="text-muted">

                                    {{ $row->voucher_no }}

                                </small>

                            @endif

                        </td>

                        <td>

                            {{ $row->reference_no }}

                        </td>

                        <td>

                            {{ $row->transaction_type }}

                            @if($row->remarks)

                                <br>

                                <small class="text-muted">

                                    {{ $row->remarks }}

                                </small>

                            @endif

                        </td>

                        <td class="text-end">

                            @if($row->debit > 0)

                                {{ number_format($row->debit,2) }}

                            @endif

                        </td>

                        <td class="text-end">

                            @if($row->credit > 0)

                                {{ number_format($row->credit,2) }}

                            @endif

                        </td>

                        <td class="text-end fw-bold">

                            {{ number_format($row->running_balance,2) }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8"
                            class="text-center text-muted">

                            No Transactions Found

                        </td>

                    </tr>

                @endforelse

                </tbody>

                <tfoot class="table-secondary">

                    <tr>

                        <th colspan="5"
                            class="text-end">

                            Grand Total

                        </th>

                        <th class="text-end">

                            {{ number_format($ledger->sum('debit'),2) }}

                        </th>

                        <th class="text-end">

                            {{ number_format($ledger->sum('credit'),2) }}

                        </th>

                        <th class="text-end text-danger">

                            {{ number_format($summary['outstanding'],2) }}

                        </th>

                    </tr>

                </tfoot>

            </table>

        </div>

    </div>

</div>

@elseif(request('search'))

<div class="alert alert-danger mt-4">

    <i class="fa fa-circle-exclamation"></i>

    Customer not found.

</div>

@endif

</div>

@endsection