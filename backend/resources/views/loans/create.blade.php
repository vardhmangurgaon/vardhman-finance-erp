<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <title>Loan Master | Vardhman Finance ERP</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>

        body{
            background:#eef2f7;
            font-family:Segoe UI,Arial,sans-serif;
        }

        .card{
            border:none;
            border-radius:12px;
            box-shadow:0 5px 18px rgba(0,0,0,.08);
        }

        .card-header{
            background:#0B4EA2;
            color:#fff;
            font-size:22px;
            font-weight:bold;
            border-radius:12px 12px 0 0 !important;
        }

        label{
            font-weight:600;
            margin-bottom:6px;
        }

        .form-control,
        .form-select{
            height:45px;
        }

        textarea.form-control{
            height:90px;
        }

        .summary-box{
            background:#f8f9fa;
            border-radius:10px;
            padding:20px;
            border:1px solid #ddd;
        }

        .summary-title{
            font-size:18px;
            font-weight:bold;
            color:#0B4EA2;
            margin-bottom:15px;
        }

        .btn-save{
            background:#0B4EA2;
            color:#fff;
            padding:12px 35px;
            font-size:17px;
            font-weight:bold;
        }

        .btn-save:hover{
            background:#083b7c;
            color:#fff;
        }

        .amount-box{
            background:#eaf4ff;
            font-size:18px;
            font-weight:bold;
        }

    </style>

</head>

<body>

<div class="container-fluid mt-4 mb-5">

<div class="row justify-content-center">

<div class="col-lg-11">

<div class="card">

<div class="card-header">

<i class="fa-solid fa-file-invoice-dollar"></i>

Loan Master Entry

</div>

<div class="card-body">

<form action="{{ route('loans.store') }}" method="POST">

@csrf

<div class="row">

<div class="col-md-3 mb-3">

<label>Loan Number</label>

<input
type="text"
name="loan_no"
class="form-control"
value="{{ $loanNo }}"
readonly>

</div>

<div class="col-md-3 mb-3">

<label>Loan Date</label>

<input
type="date"
name="loan_date"
class="form-control"
value="{{ date('Y-m-d') }}">

</div>

<div class="col-md-6 mb-3">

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

</div>

<hr>

<div class="row">

<div class="col-md-4 mb-3">

<label>Vehicle Price</label>

<input
type="number"
class="form-control"
id="vehicle_price"
name="vehicle_price">

</div>

<div class="col-md-4 mb-3">

<label>Down Payment</label>

<input
type="number"
class="form-control"
id="down_payment"
name="down_payment">

</div>

<div class="col-md-4 mb-3">

<label>Finance Amount</label>

<input
type="number"
class="form-control amount-box"
id="finance_amount"
name="finance_amount"
readonly>

</div>

</div>
<div class="row">

    <div class="col-md-3 mb-3">

        <label>Interest Rate (%)</label>

        <input
            type="number"
            step="0.01"
            class="form-control"
            id="interest_rate"
            name="interest_rate"
            value="12">

    </div>

    <div class="col-md-3 mb-3">

        <label>Tenure (Months)</label>

        <input
            type="number"
            class="form-control"
            id="tenure"
            name="tenure"
            value="24">

    </div>

    <div class="col-md-3 mb-3">

        <label>Monthly EMI</label>

        <input
            type="number"
            step="0.01"
            class="form-control amount-box"
            id="emi"
            name="emi"
            readonly>

    </div>

    <div class="col-md-3 mb-3">

        <label>Collection Type</label>

        <select
            class="form-select"
            name="collection_type">

            <option value="Daily">Daily</option>
            <option value="Weekly">Weekly</option>
            <option value="Monthly" selected>Monthly</option>

        </select>

    </div>

</div>


<div class="row">

    <div class="col-md-3 mb-3">

        <label>First EMI Date</label>

        <input
            type="date"
            class="form-control"
            name="first_emi_date"
            id="first_emi_date">

    </div>

    <div class="col-md-3 mb-3">

        <label>Processing Fee</label>

        <input
            type="number"
            class="form-control"
            name="processing_fee"
            value="0">

    </div>

    <div class="col-md-3 mb-3">

        <label>Insurance</label>

        <input
            type="number"
            class="form-control"
            name="insurance"
            value="0">

    </div>

    <div class="col-md-3 mb-3">

        <label>Other Charges</label>

        <input
            type="number"
            class="form-control"
            name="other_charge"
            value="0">

    </div>

</div>


<div class="row">

    <div class="col-md-6 mb-3">

        <label>Status</label>

        <select
            class="form-select"
            name="status">

            <option value="Active" selected>Active</option>
            <option value="Pending">Pending</option>
            <option value="Closed">Closed</option>

        </select>

    </div>

    <div class="col-md-6 mb-3">

        <label>Remarks</label>

        <textarea
            class="form-control"
            name="remarks"
            placeholder="Enter Remarks"></textarea>

    </div>

</div>


<hr>


<div class="row">

    <div class="col-md-4">

        <div class="summary-box">

            <div class="summary-title">

                <i class="fa-solid fa-chart-line"></i>

                Loan Summary

            </div>

            <table class="table table-borderless">

                <tr>

                    <td>Finance Amount</td>

                    <td class="text-end">

                        <strong id="sumFinance">0.00</strong>

                    </td>

                </tr>

                <tr>

                    <td>Monthly EMI</td>

                    <td class="text-end">

                        <strong id="sumEMI">0.00</strong>

                    </td>

                </tr>

                <tr>

                    <td>Interest</td>

                    <td class="text-end">

                        <strong id="sumInterest">0.00</strong>

                    </td>

                </tr>

                <tr>

                    <td>Total Repayment</td>

                    <td class="text-end">

                        <strong id="sumTotal">0.00</strong>

                    </td>

                </tr>

            </table>

        </div>

    </div>

    <div class="col-md-8">
<div class="d-flex justify-content-end mt-4">

    <a href="{{ route('loans.index') }}" class="btn btn-secondary me-2">
        <i class="fa fa-arrow-left"></i> Back
    </a>

    <button type="reset" class="btn btn-warning me-2">
        <i class="fa fa-rotate-left"></i> Reset
    </button>

    <button type="submit" class="btn btn-save">
        <i class="fa fa-save"></i> Save Loan
    </button>

</div>

    </div>

</div>

</form>

</div>

</div>

</div>

</div>

<script>

document.addEventListener("DOMContentLoaded", function () {

    const vehicle = document.getElementById("vehicle_price");
    const down = document.getElementById("down_payment");
    const finance = document.getElementById("finance_amount");
    const rate = document.getElementById("interest_rate");
    const tenure = document.getElementById("tenure");
    const emi = document.getElementById("emi");

    const sumFinance = document.getElementById("sumFinance");
    const sumEMI = document.getElementById("sumEMI");
    const sumInterest = document.getElementById("sumInterest");
    const sumTotal = document.getElementById("sumTotal");

    function calculateLoan(){

        let vp = parseFloat(vehicle.value) || 0;
        let dp = parseFloat(down.value) || 0;
        let ir = parseFloat(rate.value) || 0;
        let tn = parseFloat(tenure.value) || 0;

        let fa = vp - dp;

        if(fa < 0){
            fa = 0;
        }

        finance.value = fa.toFixed(2);

        let interest = 0;
        let total = 0;
        let emiValue = 0;

        if(fa > 0 && ir > 0 && tn > 0){

            // Simple Interest
            interest = (fa * ir * tn) / (12 * 100);

            total = fa + interest;

            emiValue = total / tn;

            emi.value = emiValue.toFixed(2);

        }else{

            emi.value = "";

        }

        sumFinance.innerHTML = fa.toFixed(2);
        sumInterest.innerHTML = interest.toFixed(2);
        sumTotal.innerHTML = total.toFixed(2);
        sumEMI.innerHTML = emiValue.toFixed(2);

    }

    vehicle.addEventListener("input", calculateLoan);
    down.addEventListener("input", calculateLoan);
    rate.addEventListener("input", calculateLoan);
    tenure.addEventListener("input", calculateLoan);

});

</script>

</body>
</html>