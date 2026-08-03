@extends('layouts.app')

@section('content')

<div class="container-fluid">

<div class="card shadow">

    <div class="card-header bg-primary text-white">

        <h3>

            <i class="fa fa-building-columns"></i>

            Bank Book

        </h3>

    </div>

    <div class="card-body">

        <form method="GET"
              action="{{ route('bankbook.index') }}">

            <div class="row">

                <div class="col-md-4">

                    <label>From Date</label>

                    <input type="date"
                           name="from_date"
                           value="{{ $fromDate }}"
                           class="form-control">

                </div>

                <div class="col-md-4">

                    <label>To Date</label>

                    <input type="date"
                           name="to_date"
                           value="{{ $toDate }}"
                           class="form-control">

                </div>

                <div class="col-md-4 d-flex align-items-end">

                    <button class="btn btn-primary w-100">

                        <i class="fa fa-search"></i>

                        Show Bank Book

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

<div class="row mt-4">

<div class="col-md-3">

<div class="card bg-info text-white">

<div class="card-body">

<h6>Opening Balance</h6>

<h3>

₹ {{ number_format($summary['opening_balance'],2) }}

</h3>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card bg-success text-white">

<div class="card-body">

<h6>Bank Receipts</h6>

<h3>

₹ {{ number_format($summary['bank_receipts'],2) }}

</h3>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card bg-danger text-white">

<div class="card-body">

<h6>Bank Payments</h6>

<h3>

₹ {{ number_format($summary['bank_payments'],2) }}

</h3>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card bg-dark text-white">

<div class="card-body">

<h6>Closing Balance</h6>

<h3>

₹ {{ number_format($summary['closing_balance'],2) }}

</h3>

</div>

</div>

</div>

</div>

<!-- Bank Book Grid Starts Here -->
 <div class="card shadow mt-4">

    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">

        <h5 class="mb-0">

            <i class="fa fa-book"></i>

            Bank Book Details

        </h5>

        <a href="{{ route('bankbook.print',[
                'from_date'=>$fromDate,
                'to_date'=>$toDate
            ]) }}"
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

                        <th width="80">Voucher</th>

                        <th width="120">Payment</th>

                        <th width="140">Reference</th>

                        <th width="120">Loan No</th>

                        <th>Particular</th>

                        <th>Cashier</th>

                        <th class="text-end">Receipt</th>

                        <th class="text-end">Payment</th>

                        <th class="text-end">Balance</th>

                    </tr>

                </thead>

                <tbody>

                @php

                    $balance = $summary['opening_balance'];

                @endphp

                <tr class="table-warning">

                    <td colspan="9">

                        <strong>Opening Balance</strong>

                    </td>

                    <td class="text-end fw-bold">

                        {{ number_format($balance,2) }}

                    </td>

                </tr>

                @forelse($bankBook as $row)

                    @php

                        $balance += (float)$row->credit;
                        $balance -= (float)$row->debit;

                    @endphp

                    <tr>

                        <td>

                            {{ $row->transaction_date->format('d-m-Y') }}

                        </td>

                        <td>

                            {{ $row->voucher_type }}

                            @if($row->voucher_no)

                                <br>

                                <small>

                                    {{ $row->voucher_no }}

                                </small>

                            @endif

                        </td>

                        <td>

                            {{ $row->payment_mode }}

                        </td>

                        <td>

                            {{ $row->reference_no }}

                        </td>

                        <td>

                            {{ optional($row->loan)->loan_no }}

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

                        <td>

                            {{ optional($row->user)->name ?? '-' }}

                        </td>

                        <td class="text-end text-success">

                            @if($row->credit > 0)

                                {{ number_format($row->credit,2) }}

                            @endif

                        </td>

                        <td class="text-end text-danger">

                            @if($row->debit > 0)

                                {{ number_format($row->debit,2) }}

                            @endif

                        </td>

                        <td class="text-end fw-bold">

                            {{ number_format($balance,2) }}

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="10"
                            class="text-center text-muted">

                            No Bank Transactions Found

                        </td>

                    </tr>

                @endforelse

                </tbody>

                <tfoot class="table-secondary">

                    <tr>

                        <th colspan="7"
                            class="text-end">

                            Totals

                        </th>

                        <th class="text-end text-success">

                            {{ number_format($summary['bank_receipts'],2) }}

                        </th>

                        <th class="text-end text-danger">

                            {{ number_format($summary['bank_payments'],2) }}

                        </th>

                        <th class="text-end">

                            {{ number_format($summary['closing_balance'],2) }}

                        </th>

                    </tr>

                </tfoot>

            </table>

        </div>

    </div>

</div>

</div>

@endsection