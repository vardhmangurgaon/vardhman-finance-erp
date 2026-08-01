@extends('layouts.app')

@section('content')

<div class="card shadow">

    <div class="card-header bg-primary text-white">

        <div class="d-flex justify-content-between align-items-center">

            <h3>
                <i class="fa fa-user-shield"></i>
                New Guarantor
            </h3>

            <a href="{{ route('guarantors.index') }}" class="btn btn-light">
                Back
            </a>

        </div>

    </div>

    <div class="card-body">

        <form action="{{ route('guarantors.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label>Guarantor Code</label>

                    <input
                        type="text"
                        name="guarantor_code"
                        class="form-control"
                        value="{{ $guarantorCode }}"
                        readonly>

                </div>

                <div class="col-md-4 mb-3">

                    <label>Customer</label>

                    <select
                        name="customer_id"
                        class="form-control">

                        @foreach($customers as $customer)

                        <option value="{{ $customer->id }}">

                            {{ $customer->customer_code }}
                            -
                            {{ $customer->customer_name }}

                        </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-4 mb-3">

                    <label>Loan</label>

                    <select
                        name="loan_id"
                        class="form-control">

                        <option value="">Select Loan</option>

                        @foreach($loans as $loan)

                        <option value="{{ $loan->id }}">

                            {{ $loan->loan_no }}

                        </option>

                        @endforeach

                    </select>

                </div>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label>Guarantor Name</label>

                    <input
                        type="text"
                        name="guarantor_name"
                        class="form-control"
                        required>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Father Name</label>

                    <input
                        type="text"
                        name="father_name"
                        class="form-control">

                </div>

            </div>

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label>Mobile</label>

                    <input
                        type="text"
                        name="mobile"
                        class="form-control"
                        required>

                </div>

                <div class="col-md-4 mb-3">

                    <label>Alternate Mobile</label>

                    <input
                        type="text"
                        name="alternate_mobile"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Occupation</label>

                    <input
                        type="text"
                        name="occupation"
                        class="form-control">

                </div>

            </div>

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label>Aadhaar No</label>

                    <input
                        type="text"
                        name="aadhaar"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>PAN No</label>

                    <input
                        type="text"
                        name="pan"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Monthly Income</label>

                    <input
                        type="number"
                        step="0.01"
                        name="monthly_income"
                        class="form-control">

                </div>

            </div>

            <div class="row">

                <div class="col-md-8 mb-3">

                    <label>Address</label>

                    <textarea
                        name="address"
                        rows="3"
                        class="form-control"></textarea>

                </div>

                <div class="col-md-4 mb-3">

                    <label>City</label>

                    <input
                        type="text"
                        name="city"
                        class="form-control">

                </div>

            </div>

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label>State</label>

                    <input
                        type="text"
                        name="state"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Pincode</label>

                    <input
                        type="text"
                        name="pincode"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Relationship with Customer</label>

                    <input
                        type="text"
                        name="relation"
                        class="form-control">

                </div>

            </div>

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label>Photo</label>

                    <input
                        type="file"
                        name="photo"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Aadhaar Copy</label>

                    <input
                        type="file"
                        name="aadhaar_file"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>PAN Copy</label>

                    <input
                        type="file"
                        name="pan_file"
                        class="form-control">

                </div>

            </div>

            <div class="row">

                <div class="col-md-8 mb-3">

                    <label>Remarks</label>

                    <textarea
                        name="remarks"
                        rows="3"
                        class="form-control"></textarea>

                </div>

                <div class="col-md-2 mb-3">

                    <label>Status</label>

                    <select
                        name="status"
                        class="form-control">

                        <option value="Active">Active</option>
                        <option value="Inactive">Inactive</option>

                    </select>

                </div>

                <div class="col-md-2 d-flex align-items-end">

                    <button
                        type="submit"
                        class="btn btn-primary w-100">

                        <i class="fa fa-save"></i>

                        Save

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

@endsection