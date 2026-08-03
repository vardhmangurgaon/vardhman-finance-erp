@extends('layouts.app')

@section('content')

<div class="container-fluid">

    {{-- ===========================
        PAGE HEADER
    ============================ --}}

    <div class="card shadow mb-4">

        <div class="card-header bg-primary text-white">

            <div class="d-flex justify-content-between align-items-center">

                <h3 class="mb-0">

                    <i class="fa fa-list"></i>

                    Collection Register

                </h3>

                <a href="{{ route('smartcollection.index') }}"
                   class="btn btn-light">

                    <i class="fa fa-plus"></i>

                    New Collection

                </a>

            </div>

        </div>

    </div>

    {{-- ===========================
        SUCCESS MESSAGE
    ============================ --}}

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            <i class="fa fa-check-circle"></i>

            {{ session('success') }}

            <button
                class="btn-close"
                data-bs-dismiss="alert">
            </button>

        </div>

    @endif

    {{-- ===========================
        ERROR MESSAGE
    ============================ --}}

    @if($errors->any())

        <div class="alert alert-danger">

            <strong>

                Please correct the following:

            </strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)

                    <li>{{ $error }}</li>

                @endforeach

            </ul>

        </div>

    @endif

    {{-- ===========================
        SEARCH PANEL
    ============================ --}}

    <div class="card shadow mb-4">

        <div class="card-header bg-secondary text-white">

            <h5 class="mb-0">

                <i class="fa fa-search"></i>

                Search Collections

            </h5>

        </div>

        <div class="card-body">

            <form
                method="GET"
                action="{{ route('collectionregister.index') }}">

                <div class="row">

                    <div class="col-md-2">

                        <label>

                            Date From

                        </label>

                        <input
                            type="date"
                            name="date_from"
                            value="{{ request('date_from') }}"
                            class="form-control">

                    </div>

                    <div class="col-md-2">

                        <label>

                            Date To

                        </label>

                        <input
                            type="date"
                            name="date_to"
                            value="{{ request('date_to') }}"
                            class="form-control">

                    </div>

                    <div class="col-md-2">

                        <label>

                            Receipt No

                        </label>

                        <input
                            type="text"
                            name="receipt_no"
                            value="{{ request('receipt_no') }}"
                            class="form-control">

                    </div>

                    <div class="col-md-2">

                        <label>

                            Loan No

                        </label>

                        <input
                            type="text"
                            name="loan_no"
                            value="{{ request('loan_no') }}"
                            class="form-control">

                    </div>

                    <div class="col-md-2">

                        <label>

                            Customer

                        </label>

                        <input
                            type="text"
                            name="customer_name"
                            value="{{ request('customer_name') }}"
                            class="form-control">

                    </div>

                    <div class="col-md-2">

                        <label>

                            Mobile

                        </label>

                        <input
                            type="text"
                            name="mobile"
                            value="{{ request('mobile') }}"
                            class="form-control">

                    </div>

                </div>

                <div class="row mt-3">

                    <div class="col-md-3">

                        <label>

                            Payment Mode

                        </label>

                        <select
                            name="payment_mode"
                            class="form-control">

                            <option value="">All</option>

                            <option
                                value="Cash"
                                {{ request('payment_mode')=='Cash'?'selected':'' }}>
                                Cash
                            </option>

                            <option
                                value="UPI"
                                {{ request('payment_mode')=='UPI'?'selected':'' }}>
                                UPI
                            </option>

                            <option
                                value="Bank"
                                {{ request('payment_mode')=='Bank'?'selected':'' }}>
                                Bank
                            </option>

                            <option
                                value="Cheque"
                                {{ request('payment_mode')=='Cheque'?'selected':'' }}>
                                Cheque
                            </option>

                            <option
                                value="NEFT"
                                {{ request('payment_mode')=='NEFT'?'selected':'' }}>
                                NEFT
                            </option>

                            <option
                                value="RTGS"
                                {{ request('payment_mode')=='RTGS'?'selected':'' }}>
                                RTGS
                            </option>

                        </select>

                    </div>

                    <div class="col-md-9 text-end align-self-end">

                        <button
                            class="btn btn-primary">

                            <i class="fa fa-search"></i>

                            Search

                        </button>

                        <a
                            href="{{ route('collectionregister.index') }}"
                            class="btn btn-secondary">

                            Reset

                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- ===========================
        COLLECTION LIST
        (Part 2 starts here)
    ============================ --}}
    <div class="card shadow">

    <div class="card-header bg-dark text-white">

        <h5 class="mb-0">

            <i class="fa fa-money-bill-wave"></i>

            Collection Register

        </h5>

    </div>

    <div class="card-body p-0">

        <div class="table-responsive">

            <table class="table table-striped table-hover table-bordered mb-0">

                <thead class="table-primary">

                    <tr>

                        <th width="60">#</th>

                        <th>Receipt No</th>

                        <th>Date</th>

                        <th>Loan No</th>

                        <th>Customer</th>

                        <th>Mobile</th>

                        <th class="text-end">Amount</th>

                        <th>Payment</th>

                        <th>User</th>

                        <th width="260" class="text-center">Action</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($collections as $collection)

                    <tr>

                        <td>

                            {{ $collections->firstItem() + $loop->index }}

                        </td>

                        <td>

                            <strong>

                                {{ $collection->receipt_no }}

                            </strong>

                        </td>

                        <td>

                            {{ optional($collection->collection_date)->format('d-m-Y') }}

                        </td>

                        <td>

                            {{ $collection->loan->loan_no ?? '-' }}

                        </td>

                        <td>

                            {{ $collection->loan->customer->customer_name ?? '-' }}

                        </td>

                        <td>

                            {{ $collection->loan->customer->mobile ?? '-' }}

                        </td>

                        <td class="text-end">

                            <strong>

                                ₹ {{ number_format($collection->amount,2) }}

                            </strong>

                        </td>

                        <td>

                            @php

                                $badge = match($collection->payment_mode){

                                    'Cash'   => 'success',

                                    'UPI'    => 'primary',

                                    'Bank'   => 'info',

                                    'Cheque' => 'warning',

                                    'NEFT'   => 'secondary',

                                    'RTGS'   => 'dark',

                                    default  => 'secondary'

                                };

                            @endphp

                            <span class="badge bg-{{ $badge }}">

                                {{ $collection->payment_mode }}

                            </span>

                        </td>

                        <td>

                            {{ $collection->user->name ?? '-' }}

                        </td>

                        <td class="text-center">

                            <div class="btn-group">

                                <a
                                    href="{{ route('smartcollection.receipt',$collection->id) }}"
                                    class="btn btn-sm btn-primary">

                                    <i class="fa fa-print"></i>

                                    Receipt

                                </a>

                                <a
                                    href="{{ route('loans.index',['search'=>$collection->loan->loan_no]) }}"
                                    class="btn btn-sm btn-info text-white">

                                    <i class="fa fa-book"></i>

                                    Loan

                                </a>

                                <button
                                    class="btn btn-sm btn-warning">

                                    <i class="fa fa-user"></i>

                                    Customer

                                </button>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="10" class="text-center p-5">

                            <i class="fa fa-folder-open fa-3x text-secondary mb-3"></i>

                            <h5>

                                No Collection Found

                            </h5>

                            <p>

                                Try changing the search criteria.

                            </p>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

<div class="mt-3">

    {{ $collections->links() }}

</div>

</div>

@endsection