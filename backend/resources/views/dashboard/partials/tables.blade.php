<div class="row">

    {{-- Recent Collections --}}
    <div class="col-lg-8">

        <div class="card shadow-sm mb-4">

            <div class="card-header bg-primary text-white">

                <h5 class="mb-0">

                    <i class="fa fa-money-bill-wave"></i>

                    Recent Collections

                </h5>

            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-striped table-hover mb-0">

                        <thead>

                            <tr>

                                <th>Date</th>
                                <th>Customer</th>
                                <th>Loan No</th>
                                <th>Mode</th>
                                <th class="text-end">Amount</th>

                            </tr>

                        </thead>

                        <tbody>

                        @forelse($dashboard['recentCollections'] as $collection)

                            <tr>

                                <td>

                                    {{ \Carbon\Carbon::parse($collection->collection_date)->format('d-m-Y') }}

                                </td>

                                <td>

                                    {{ optional(optional($collection->loan)->customer)->customer_name }}

                                </td>

                                <td>

                                    {{ optional($collection->loan)->loan_no }}

                                </td>

                                <td>

                                    <span class="badge bg-secondary">

                                        {{ $collection->payment_mode }}

                                    </span>

                                </td>

                                <td class="text-end">

                                    ₹ {{ number_format($collection->amount,2) }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="5" class="text-center text-muted">

                                    No Collection Found

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    {{-- Quick Actions --}}
    <div class="col-lg-4">

        <div class="card shadow-sm mb-4">

            <div class="card-header bg-success text-white">

                <h5 class="mb-0">

                    <i class="fa fa-bolt"></i>

                    Quick Actions

                </h5>

            </div>

            <div class="card-body d-grid gap-2">

                <a href="{{ route('customers.create') }}" class="btn btn-primary">

                    <i class="fa fa-user-plus"></i>

                    New Customer

                </a>

                <a href="{{ route('loans.create') }}" class="btn btn-success">

                    <i class="fa fa-file-circle-plus"></i>

                    New Loan

                </a>

                <a href="{{ route('smartcollection.index') }}" class="btn btn-warning text-dark">

                    <i class="fa fa-money-bill-wave"></i>

                    Smart Collection

                </a>

                <a href="{{ route('reports.index') }}" class="btn btn-info text-white">

                    <i class="fa fa-chart-line"></i>

                    Reports

                </a>

                <a href="{{ route('cashbook.index') }}" class="btn btn-secondary">

                    <i class="fa fa-cash-register"></i>

                    Cash Book

                </a>

                <a href="{{ route('bankbook.index') }}" class="btn btn-dark">

                    <i class="fa fa-building-columns"></i>

                    Bank Book

                </a>

            </div>

        </div>

    </div>

</div>

{{-- EMI Due Today --}}

<div class="row">

    <div class="col-lg-6">

        <div class="card shadow-sm mb-4">

            <div class="card-header bg-warning">

                <h5 class="mb-0">

                    <i class="fa fa-calendar-day"></i>

                    EMI Due Today

                </h5>

            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-sm table-striped mb-0">

                        <thead>

                        <tr>

                            <th>Loan</th>

                            <th>Customer</th>

                            <th class="text-end">EMI</th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($dashboard['todayDue'] as $emi)

                            <tr>

                                <td>{{ $emi->loan_no }}</td>

                                <td>{{ $emi->customer_name }}</td>

                                <td class="text-end">

                                    ₹ {{ number_format($emi->emi_amount,2) }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3" class="text-center text-muted">

                                    No EMI Due Today

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

    {{-- Overdue Loans --}}

    <div class="col-lg-6">

        <div class="card shadow-sm mb-4">

            <div class="card-header bg-danger text-white">

                <h5 class="mb-0">

                    <i class="fa fa-triangle-exclamation"></i>

                    Overdue Loans

                </h5>

            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-sm table-striped mb-0">

                        <thead>

                        <tr>

                            <th>Loan</th>

                            <th>Customer</th>

                            <th>Due Date</th>

                        </tr>

                        </thead>

                        <tbody>

                        @forelse($dashboard['overdueLoans'] as $loan)

                            <tr>

                                <td>{{ $loan->loan_no }}</td>

                                <td>{{ $loan->customer_name }}</td>

                                <td>

                                    {{ \Carbon\Carbon::parse($loan->due_date)->format('d-m-Y') }}

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="3" class="text-center text-muted">

                                    No Overdue Loans

                                </td>

                            </tr>

                        @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>