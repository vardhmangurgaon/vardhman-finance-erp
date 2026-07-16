@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-success text-white">

        <h4>New Customer</h4>

    </div>

    <div class="card-body">

        <form action="{{ route('customers.store') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label>Customer Code</label>

                <input
                    type="text"
                    name="customer_code"
                    value="{{ $customerCode }}"
                    class="form-control"
                    readonly>

            </div>

            <div class="mb-3">

                <label>Customer Name</label>

                <input
                    type="text"
                    name="customer_name"
                    class="form-control"
                    required>

            </div>

            <div class="mb-3">

                <label>Father Name</label>

                <input
                    type="text"
                    name="father_name"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Mobile</label>

                <input
                    type="text"
                    name="mobile"
                    class="form-control">

            </div>

            <div class="mb-3">

                <label>Address</label>

                <textarea
                    name="address"
                    class="form-control"></textarea>

            </div>

            <div class="mb-3">

                <label>City</label>

                <input
                    type="text"
                    name="city"
                    class="form-control">

            </div>

            <button class="btn btn-success">

                Save Customer

            </button>

        </form>

    </div>

</div>

@endsection