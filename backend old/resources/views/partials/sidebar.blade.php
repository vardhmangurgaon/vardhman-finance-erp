<div class="sidebar">

    <h3 class="text-center py-3 border-bottom">
        VARDHMAN ERP
    </h3>

    <a href="{{ url('/') }}">
        <i class="fa fa-gauge"></i>
        Dashboard
    </a>

    <a href="{{ route('customers.index') }}">
        <i class="fa fa-users"></i>
        Customer Master
    </a>

    <a href="{{ route('vehicles.index') }}">
        <i class="fa fa-truck"></i>
        Vehicle Master
    </a>

    <a href="{{ route('loans.index') }}">
        <i class="fa fa-money-bill-wave"></i>
        Loan Master
    </a>

    <a href="{{ route('guarantors.index') }}">
        <i class="fa fa-user-shield"></i>
        Guarantor Master
    </a>

    <a href="{{ route('emis.index') }}">
        <i class="fa fa-calendar-check"></i>
        EMI Schedule
    </a>

    <a href="{{ route('collections.index') }}">
        <i class="fa fa-indian-rupee-sign"></i>
        Daily Collection
    </a>

    <a href="{{ route('receipts.index') }}">
        <i class="fa fa-receipt"></i>
        Receipts
    </a>

    <a href="{{ route('reports.index') }}">
        <i class="fa fa-chart-line"></i>
        Report Center
    </a>

    <a href="#">
        <i class="fa fa-gear"></i>
        Settings
    </a>

</div>

<style>

.sidebar{
    width:250px;
    height:100vh;
    position:fixed;
    left:0;
    top:0;
    background:#0B4EA2;
    overflow-y:auto;
}

.sidebar h3{
    color:#fff;
    font-weight:bold;
}

.sidebar a{
    display:block;
    color:#fff;
    text-decoration:none;
    padding:14px 20px;
    border-bottom:1px solid rgba(255,255,255,.08);
    transition:.3s;
}

.sidebar a:hover{
    background:#1565C0;
    color:#fff;
}

.sidebar i{
    width:24px;
    text-align:center;
    margin-right:8px;
}

<a href="{{ route('smartcollection.index') }}">
    <i class="fa fa-bolt"></i>
    Smart Collection
</a>

</style>