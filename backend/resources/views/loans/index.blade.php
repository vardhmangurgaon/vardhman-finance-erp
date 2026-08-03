@extends('layouts.app')

@section('content')

<div class="row mb-4">

    <div class="col-md-4">

        <div class="card bg-primary text-white">

            <div class="card-body">

                <h6>Total Loans</h6>

                <h2>{{ $loans->count() }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card bg-success text-white">

            <div class="card-body">

                <h6>Active Loans</h6>

                <h2>{{ $loans->where('status','Active')->count() }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card bg-warning text-dark">

            <div class="card-body">

                <h6>Total Finance</h6>

                <h2>₹ {{ number_format($loans->sum('finance_amount'),2) }}</h2>

            </div>

        </div>

    </div>

</div>

<div class="card">

    <div class="card-header bg-primary text-white">

        <div class="d-flex justify-content-between align-items-center">

            <h4 class="mb-0">

                <i class="fa fa-file-invoice-dollar"></i>

                Loan Master

            </h4>

            <a href="{{ route('loans.create') }}" class="btn btn-light">

                <i class="fa fa-plus"></i>

                New Loan

            </a>

        </div>

    </div>

    <div class="card-body">

        <div class="row mb-3">

            <div class="col-md-4">

                <input
                    type="text"
                    id="searchLoan"
                    class="form-control"
                    placeholder="Search Loan...">

            </div>

        </div>

        <table class="table table-bordered table-hover" id="loanTable">

            <thead>

            <tr>

                <th>Loan No</th>

                <th>Customer</th>

                <th>Loan Date</th>

                <th>Finance Amount</th>

                <th>EMI</th>

                <th>Status</th>

                <th class="text-end">Action</th>

            </tr>

            </thead>

            <tbody>

            @forelse($loans as $loan)

            <tr>

                <td>{{ $loan->loan_no }}</td>

                <td>{{ $loan->customer->customer_name }}</td>

                <td>{{ date('d-m-Y',strtotime($loan->loan_date)) }}</td>

                <td>₹ {{ number_format($loan->finance_amount,2) }}</td>

                <td>₹ {{ number_format($loan->emi,2) }}</td>

                <td>

                    @if($loan->status=="Active")

                        <span class="badge bg-success">

                            Active

                        </span>

                    @elseif($loan->status=="Pending")

                        <span class="badge bg-warning text-dark">

                            Pending

                        </span>

                    @else

                        <span class="badge bg-danger">

                            Closed

                        </span>

                    @endif

                </td>

                <td class="text-end">

                    @if($loan->status === 'Active')

                        <a
                            href="{{ route('razorpay.checkout', ['loan' => $loan->id, 'amount' => $loan->emi]) }}"
                            class="btn btn-sm btn-primary">

                            <i class="fa fa-credit-card"></i>

                            Pay EMI

                        </a>

                    @endif

                </td>

            </tr>

            @empty

            <tr>

                <td colspan="7" class="text-center">

                    No Loans Found

                </td>

            </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

<script>

document.getElementById("searchLoan").addEventListener("keyup", function(){

    let value=this.value.toLowerCase();

    let rows=document.querySelectorAll("#loanTable tbody tr");

    rows.forEach(function(row){

        row.style.display=row.innerText.toLowerCase().includes(value) ? "" : "none";

    });

});

</script>

@endsection
