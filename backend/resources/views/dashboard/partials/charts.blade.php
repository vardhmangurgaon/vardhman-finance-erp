<div class="row mb-4">

    {{-- Collection Trend --}}
    <div class="col-lg-8">

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">

                <h5 class="mb-0">

                    <i class="fa fa-chart-line"></i>

                    Collection Trend (Last 30 Days)

                </h5>

            </div>

            <div class="card-body">

                <canvas id="collectionTrendChart" height="110"></canvas>

            </div>

        </div>

    </div>

    {{-- Payment Mode --}}
    <div class="col-lg-4">

        <div class="card shadow-sm">

            <div class="card-header bg-success text-white">

                <h5 class="mb-0">

                    <i class="fa fa-chart-pie"></i>

                    Payment Mode

                </h5>

            </div>

            <div class="card-body">

                <canvas id="paymentModeChart" height="250"></canvas>

            </div>

        </div>

    </div>

</div>

<div class="row mb-4">

    <div class="col-12">

        <div class="card shadow-sm">

            <div class="card-header bg-info text-white">

                <h5 class="mb-0">

                    <i class="fa fa-chart-area"></i>

                    Monthly Collection Trend

                </h5>

            </div>

            <div class="card-body">

                <canvas id="monthlyTrendChart" height="90"></canvas>

            </div>

        </div>

    </div>

</div>

@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

/*
|--------------------------------------------------------------------------
| Collection Trend
|--------------------------------------------------------------------------
*/

new Chart(document.getElementById('collectionTrendChart'),{

    type:'line',

    data:{

        labels:@json($dashboard['collectionTrend']['labels']),

        datasets:[{

            label:'Collection',

            data:@json($dashboard['collectionTrend']['values']),

            borderColor:'#0B4EA2',

            backgroundColor:'rgba(11,78,162,.10)',

            fill:true,

            tension:.35

        }]

    },

    options:{

        responsive:true,

        maintainAspectRatio:false

    }

});

/*
|--------------------------------------------------------------------------
| Payment Mode
|--------------------------------------------------------------------------
*/

new Chart(document.getElementById('paymentModeChart'),{

    type:'pie',

    data:{

        labels:@json($dashboard['paymentModes']['labels']),

        datasets:[{

            data:@json($dashboard['paymentModes']['values'])

        }]

    },

    options:{

        responsive:true,

        maintainAspectRatio:false

    }

});

/*
|--------------------------------------------------------------------------
| Monthly Trend
|--------------------------------------------------------------------------
*/

new Chart(document.getElementById('monthlyTrendChart'),{

    type:'bar',

    data:{

        labels:@json($dashboard['monthlyTrend']['labels']),

        datasets:[{

            label:'Monthly Collection',

            data:@json($dashboard['monthlyTrend']['values']),

            backgroundColor:'#43A047'

        }]

    },

    options:{

        responsive:true,

        maintainAspectRatio:false

    }

});

</script>

@endpush