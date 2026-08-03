@extends('layouts.app')

@section('content')

<div class="card">

    <div class="card-header bg-primary text-white">

        <h4>

            <i class="fa fa-truck"></i>

            Vehicle Entry

        </h4>

    </div>

    <div class="card-body">

        <form action="{{ route('vehicles.store') }}" method="POST" enctype="multipart/form-data"

            @csrf

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label>Vehicle Code</label>

                    <input
                        type="text"
                        name="vehicle_code"
                        class="form-control"
                        value="{{ $vehicleCode }}"
                        readonly>

                </div>

                <div class="col-md-4 mb-3">

                    <label>Customer</label>

                    <select
                        name="customer_id"
                        class="form-select">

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
                        class="form-select">

                        <option value="">Select Loan</option>

                        @foreach($loans as $loan)

                        <option value="{{ $loan->id }}">

                            {{ $loan->loan_no }}

                        </option>

                        @endforeach

                    </select>

                </div>

            </div>
                        <hr>

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label>Company</label>

                    <input
                        type="text"
                        name="company"
                        class="form-control"
                        placeholder="e.g. Greaves, Piaggio, Mahindra">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Model</label>

                    <input
                        type="text"
                        name="model"
                        class="form-control"
                        placeholder="Vehicle Model">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Variant</label>

                    <input
                        type="text"
                        name="variant"
                        class="form-control"
                        placeholder="Vehicle Variant">

                </div>

            </div>

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label>Color</label>

                    <input
                        type="text"
                        name="color"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Chassis Number</label>

                    <input
                        type="text"
                        name="chassis_no"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Engine / Motor Number</label>

                    <input
                        type="text"
                        name="engine_no"
                        class="form-control">

                </div>

            </div>

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label>Battery Number</label>

                    <input
                        type="text"
                        name="battery_no"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Registration Number</label>

                    <input
                        type="text"
                        name="registration_no"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Registration Date</label>

                    <input
                        type="date"
                        name="registration_date"
                        class="form-control">

                </div>

            </div>
                        <hr>

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label>Insurance Company</label>

                    <input
                        type="text"
                        name="insurance_company"
                        class="form-control"
                        placeholder="Insurance Company">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Policy Number</label>

                    <input
                        type="text"
                        name="policy_no"
                        class="form-control"
                        placeholder="Policy Number">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Insurance Expiry Date</label>

                    <input
                        type="date"
                        name="insurance_expiry"
                        class="form-control">

                </div>

            </div>

            <div class="row">

                <div class="col-md-4 mb-3">

                    <label>Vehicle Photo</label>

                    <input
                        type="file"
                        name="vehicle_photo"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>RC Copy</label>

                    <input
                        type="file"
                        name="rc_copy"
                        class="form-control">

                </div>

                <div class="col-md-4 mb-3">

                    <label>Insurance Copy</label>

                    <input
                        type="file"
                        name="insurance_copy"
                        class="form-control">

                </div>

            </div>

            <div class="row">

                <div class="col-md-6 mb-3">

                    <label>Status</label>

                    <select
                        name="status"
                        class="form-select">

                        <option value="Active" selected>Active</option>
                        <option value="Inactive">Inactive</option>

                    </select>

                </div>

                <div class="col-md-6 mb-3">

                    <label>Remarks</label>

                    <textarea
                        name="remarks"
                        class="form-control"
                        rows="3"
                        placeholder="Vehicle Remarks"></textarea>

                </div>

            </div>
                        <hr>

            <div class="d-flex justify-content-end">

                <a href="{{ route('vehicles.index') }}"
                   class="btn btn-secondary me-2">

                    <i class="fa fa-arrow-left"></i>

                    Back

                </a>

                <button
                    type="reset"
                    class="btn btn-warning me-2">

                    <i class="fa fa-rotate-left"></i>

                    Reset

                </button>

                <button
                    type="submit"
                    class="btn btn-primary">

                    <i class="fa fa-save"></i>

                    Save Vehicle

                </button>

            </div>

        </form>

    </div>

</div>

@endsection