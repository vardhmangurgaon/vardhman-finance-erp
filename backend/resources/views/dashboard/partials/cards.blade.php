<div class="row g-4 mb-4">

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-card bg-gradient-blue">
            <div class="d-flex justify-content-between">
                <div>
                    <small>Total Customers</small>
                    <h2>{{ number_format($dashboard['cards']['customers']) }}</h2>
                </div>
                <i class="fa fa-users"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-card bg-gradient-green">
            <div class="d-flex justify-content-between">
                <div>
                    <small>Active Loans</small>
                    <h2>{{ number_format($dashboard['cards']['activeLoans']) }}</h2>
                </div>
                <i class="fa fa-file-invoice-dollar"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-card bg-gradient-orange">
            <div class="d-flex justify-content-between">
                <div>
                    <small>Closed Loans</small>
                    <h2>{{ number_format($dashboard['cards']['closedLoans']) }}</h2>
                </div>
                <i class="fa fa-check-circle"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-card bg-gradient-red">
            <div class="d-flex justify-content-between">
                <div>
                    <small>Today's Collection</small>
                    <h2>₹ {{ number_format($dashboard['cards']['todayCollection'],2) }}</h2>
                </div>
                <i class="fa fa-wallet"></i>
            </div>
        </div>
    </div>

</div>

<div class="row g-4 mb-4">

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-card bg-gradient-cyan">
            <div class="d-flex justify-content-between">
                <div>
                    <small>Cash Collection</small>
                    <h2>₹ {{ number_format($dashboard['cards']['todayCash'],2) }}</h2>
                </div>
                <i class="fa fa-money-bill-wave"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-card bg-gradient-purple">
            <div class="d-flex justify-content-between">
                <div>
                    <small>Bank Collection</small>
                    <h2>₹ {{ number_format($dashboard['cards']['todayBank'],2) }}</h2>
                </div>
                <i class="fa fa-building-columns"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-card bg-gradient-green">
            <div class="d-flex justify-content-between">
                <div>
                    <small>Online Collection</small>
                    <h2>₹ {{ number_format($dashboard['cards']['todayOnline'],2) }}</h2>
                </div>
                <i class="fa fa-mobile-screen-button"></i>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6">
        <div class="dashboard-card bg-gradient-blue">
            <div class="d-flex justify-content-between">
                <div>
                    <small>Outstanding</small>
                    <h2>₹ {{ number_format($dashboard['cards']['outstanding'],2) }}</h2>
                </div>
                <i class="fa fa-chart-pie"></i>
            </div>
        </div>
    </div>

</div>