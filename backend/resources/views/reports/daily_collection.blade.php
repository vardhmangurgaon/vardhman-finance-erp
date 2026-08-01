@extends('layouts.app')

@section('content')

<div class="container-fluid">

    <div class="card shadow">

        <div class="card-header bg-primary text-white">

            <div class="d-flex justify-content-between align-items-center">

                <h3 class="mb-0">
                    <i class="fa fa-calendar-day"></i>
                    Daily Collection Report
                </h3>

                <div>

                    <a href="{{ route('reports.daily.excel') }}"
                       class="btn btn-success me-2">
                        <i class="fa fa-file-excel"></i>
                        Export Excel
                    </a>

                    <button onclick="window.print()"
                            class="btn btn-light">
                        <i class="fa fa-print"></i>
                        Print
                    </button>

                </div>

            </div>

        </div>

        <div class="card-body">

            <form method="GET"
                  action="{{ route('reports.daily') }}">

                <div class="row mb-4">

                    <div class="col-md-3">

                        <label class="form-label">
                            Collection Date
                        </label>

                        <input type="date"
                               name="date"
                               class="form-control"
                               value="{{ request('date') }}">

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">
                            Customer
                        </label>

                        <input type="text"
                               name="customer"
                               class="form-control"
                               placeholder="Customer Name"
                               value="{{ request('customer') }}">

                    </div>

                    <div class="col-md-3">

                        <label class="form-label">
                            Loan Number
                        </label>

                        <input type="text"
                               name="loan"
                               class="form-control"
                               placeholder="Loan Number"
                               value="{{ request('loan') }}">

                    </div>

                    <div class="col-md-3 d-flex align-items-end">

                        <button class="btn btn-primary w-100">

                            <i class="fa fa-search"></i>

                            Search

                        </button>

                    </div>

                </div>

            </form>

            @php
                $total = 0;
            @endphp

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover">

                    <thead class="table-dark">

                        <tr>

                            <th width="60">#</th>

                            <th>Receipt No</th>

                            <th>Date</th>

                            <th>Loan No</th>

                            <th>Customer</th>

                            <th>Payment Mode</th>

                            <th class="text-end">Amount</th>

                        </tr>

                    </thead>

                    <tbody>

                    @forelse($collections as $collection)

                        @php
                            $total += $collection->amount;
                        @endphp

                        <tr>

                            <td>{{ $loop->iteration }}</td>

                            <td>{{ $collection->receipt_no }}</td>

                            <td>

                                {{ \Carbon\Carbon::parse($collection->collection_date)->format('d-m-Y') }}

                            </td>

                            <td>

                                {{ optional($collection->loan)->loan_no }}

                            </td>

                            <td>

                                {{ optional(optional($collection->loan)->customer)->customer_name }}

                            </td>

                            <td>

                                {{ $collection->payment_mode }}

                            </td>

                            <td class="text-end">

                                ₹ {{ number_format($collection->amount,2) }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="7"
                                class="text-center text-danger">

                                No Collection Found.

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                    <tfoot>

                        <tr class="table-warning">

                            <th colspan="6"
                                class="text-end">

                                TOTAL COLLECTION

                            </th>

                            <th class="text-end">

                                ₹ {{ number_format($total,2) }}

                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection