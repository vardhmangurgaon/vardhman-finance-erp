@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <h3 class="mb-0">

                <i class="fa fa-book"></i>

                Loan Ledger

            </h3>

        </div>

        <div class="card-body">

            <form method="GET"
                  action="{{ route('loanledger.index') }}">

                <div class="row">

                    <div class="col-md-10">

                        <input
                            type="text"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control form-control-lg"
                            placeholder="Loan No / Customer Name / Mobile Number"
                            autofocus>

                    </div>

                    <div class="col-md-2">

                        <button
                            class="btn btn-primary btn-lg w-100">

                            <i class="fa fa-search"></i>

                            Search

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

    @if($loan)

    <div class="row mt-4">

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header bg-success text-white">

                    Customer Details

                </div>

                <div class="card-body">

                    <table class="table table-bordered">

                        <tr>

                            <th width="35%">Customer</th>

                            <td>

                                {{ $loan->customer->customer_name }}

                            </td>

                        </tr>

                        <tr>

                            <th>Mobile</th>

                            <td>

                                {{ $loan->customer->mobile }}

                            </td>

                        </tr>

                        <tr>

                            <th>Loan No</th>

                            <td>

                                {{ $loan->loan_no }}

                            </td>

                        </tr>

                        <tr>

                            <th>Loan Date</th>

                            <td>

                                {{ $loan->loan_date->format('d-m-Y') }}

                            </td>

                        </tr>

                        <tr>

                            <th>Vehicle</th>

                            <td>

                                {{ optional($loan->vehicle)->vehicle_name ?? '-' }}

                            </td>

                        </tr>

                    </table>

                </div>

            </div>

        </div>

        <div class="col-md-6">

            <div class="card shadow">

                <div class="card-header bg-warning">

                    Loan Summary

                </div>

                <div class="card-body">

                    <table class="table table-bordered">

                        <tr>

                            <th width="45%">

                                Finance Amount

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

                            <td class="fw-bold text-danger">

                                ₹ {{ number_format($summary['outstanding'],2) }}

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Pending EMI

                            </th>

                            <td>

                                {{ $summary['pending_emi'] }}

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Next EMI

                            </th>

                            <td>

                                @if($summary['next_emi'])

                                    EMI {{ $summary['next_emi']->emi_no }}

                                    -

                                    {{ $summary['next_emi']->due_date->format('d-m-Y') }}

                                @else

                                    -

                                @endif

                            </td>

                        </tr>

                        <tr>

                            <th>

                                Last Collection

                            </th>

                            <td>

                                @if($summary['last_collection'])

                                    {{ $summary['last_collection']->collection_date->format('d-m-Y') }}

                                @else

                                    -

                                @endif

                            </td>

                        </tr>

                    </table>

                </div>

            </div>

        </div>

    </div>

    <!-- Ledger Table starts here in Part 2 -->
         <div class="card shadow mt-4">

        <div class="card-header bg-info text-white d-flex justify-content-between align-items-center">

            <h5 class="mb-0">

                <i class="fa fa-book-open"></i>

                Loan Ledger

            </h5>

            <a href="{{ route('loanledger.print', $loan->id) }}"
               target="_blank"
               class="btn btn-light btn-sm">

                <i class="fa fa-print"></i>

                Print

            </a>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover mb-0">

                    <thead class="table-dark">

                        <tr>

                            <th width="110">Date</th>

                            <th width="90">Voucher</th>

                            <th width="130">Reference</th>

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

                                {{ $row->voucher_type }}

                                @if($row->voucher_no)

                                    <br>

                                    <small>{{ $row->voucher_no }}</small>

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

                            <td colspan="7"
                                class="text-center text-muted">

                                No Ledger Entries Found

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                    <tfoot class="table-secondary">

                        <tr>

                            <th colspan="6"
                                class="text-end">

                                Outstanding Balance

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

            <i class="fa fa-exclamation-circle"></i>

            Loan not found.

        </div>

    @endif

</div>

@endsection