<div class="sidebar">

    <h2>
        <i class="fa-solid fa-building"></i><br>
        VARDHMAN ERP
    </h2>

    <!-- Dashboard -->

    <a href="{{ route('dashboard') }}">
        <i class="fa fa-home"></i>
        Dashboard
    </a>

    <hr class="text-white">

    <div class="px-3 text-uppercase small fw-bold text-white-50">
        Masters
    </div>

    <a href="{{ route('company.index') }}">
        <i class="fa fa-building"></i>
        Company
    </a>

    <a href="{{ route('customers.index') }}">
        <i class="fa fa-users"></i>
        Customer Master
    </a>

    <a href="{{ route('vehicles.index') }}">
        <i class="fa fa-truck"></i>
        Vehicle Master
    </a>

    <a href="{{ route('guarantors.index') }}">
        <i class="fa fa-user-shield"></i>
        Guarantor Master
    </a>

    <hr class="text-white">

    <div class="px-3 text-uppercase small fw-bold text-white-50">
        Finance
    </div>

    <a href="{{ route('loans.index') }}">
        <i class="fa fa-file-invoice-dollar"></i>
        Loan Master
    </a>

    <a href="{{ route('emis.index') }}">
        <i class="fa fa-calendar-alt"></i>
        EMI Schedule
    </a>

    <a href="{{ route('smartcollection.index') }}">
        <i class="fa fa-bolt"></i>
        Smart Collection
    </a>

    <a href="{{ route('collections.index') }}">
        <i class="fa fa-money-bill-wave"></i>
        Collection Register
    </a>

    <hr class="text-white">

    <div class="px-3 text-uppercase small fw-bold text-white-50">
        Accounts
    </div>

    <a href="{{ route('loanledger.index') }}">
        <i class="fa fa-book"></i>
        Loan Ledger
    </a>

    <a href="{{ route('customerledger.index') }}">
    <i class="fa fa-address-book"></i>
    Customer Ledger
</a>

    <a href="{{ route('cashbook.index') }}">
    <i class="fa fa-cash-register"></i>
    Cash Book
</a>

    <a href="{{ route('bankbook.index') }}">
    <i class="fa fa-building-columns"></i>
    Bank Book

    </a>

    <hr class="text-white">

    <div class="px-3 text-uppercase small fw-bold text-white-50">
        Reports
    </div>

    <a href="{{ route('reports.daily') }}">
        <i class="fa fa-chart-line"></i>
        Daily Collection
    </a>

    <a href="{{ route('reports.outstanding') }}">
        <i class="fa fa-list"></i>
        Outstanding Report
    </a>

    <a href="{{ route('reports.overdue') }}">
        <i class="fa fa-triangle-exclamation"></i>
        Overdue Report
    </a>

    <hr class="text-white">

    <div class="px-3 text-uppercase small fw-bold text-white-50">
        Administration
    </div>

    <a href="#">
        <i class="fa fa-gear"></i>
        Settings
    </a>

    <a href="#">
        <i class="fa fa-database"></i>
        Backup & Restore
    </a>

</div>