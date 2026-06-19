@extends('user.layouts.master')

@section('breadcrumb')
    @include('user.components.breadcrumb',['breadcrumbs' => [
        [
            'name'  => __("Dashboard"),
            'url'   => setRoute("user.dashboard"),
        ]
    ], 'active' => __("Dashboard")])
@endsection

@section('content')

<div class="dashboard-area mt-10">
    <div class="dashboard-header-wrapper">
        <h3 class="title">{{ __("Overview") }}</h3>
    </div>
    <div class="dashboard-item-area">
        <div class="row mb-20-none">

            <div class="col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-20">
                <div class="dashbord-item">
                    <div class="dashboard-content">
                        <span class="sub-title">{{ __("My Balance") }}</span>
                        <h3 class="title"> {{ get_amount($data['user_wallet']['balance']) }} <span class="text--base">{{ get_default_currency_code() }}</span></h3>
                    </div>
                    <div class="dashboard-icon">
                        <i class="fas fa-coins"></i>
                    </div>
                </div>
            </div>
            <div class="col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-20">
                <div class="dashbord-item">
                    <div class="dashboard-content">
                        <span class="sub-title">{{ __("Complete Service") }}</span>
                        <h3 class="title">  {{ @$data['complete_order'] }}</h3>
                    </div>
                    <div class="dashboard-icon">
                        <i class="fas fa-broom"></i>
                    </div>
                </div>
            </div>

            <div class="col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-20">
                <div class="dashbord-item">
                    <div class="dashboard-content">
                        <span class="sub-title">{{ __("Active Ticket") }}</span>
                        <h3 class="title">{{ @$data['active_ticket'] }}</h3>
                    </div>
                    <div class="dashboard-icon">
                        <i class="fas fa-paper-plane"></i>
                    </div>
                </div>
            </div>
            <div class="col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-20">
                <div class="dashbord-item">
                    <div class="dashboard-content">
                        <span class="sub-title">{{ __("Pending Tickets") }}</span>
                        <h3 class="title"> {{ @$data['pending_ticket'] }} </h3>
                    </div>
                    <div class="dashboard-icon">
                        <i class="fas fa-ticket-alt"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="chart-area mt-30">
    <div class="row mb-20-none">
        <div class="col-xxl-12 col-xl-12 col-lg-12 mb-20">
            <div class="chart-wrapper">
                <div class="dashboard-header-wrapper">
                    <h4 class="title">{{ __("Service") }}</h4>
                </div>
                <div class="chart-container">
                    <div id="chart1" data-chart_one_data="{{ json_encode($chartData['chart_one_data']) }}" data-month_day="{{ json_encode($chartData['month_day']) }}" class="chart"></div>
                </div>
            </div>
        </div>
        <div class="col-xxl-6 col-xl-6 col-lg-6 mb-20">
            <div class="chart-wrapper">
                <div class="dashboard-header-wrapper">
                    <h4 class="title">{{ __("Pickup") }}</h4>
                </div>
                <div class="chart-container">
                    <div id="chart2" data-chart_two_data="{{ json_encode($chartData['chart_two_data']) }}" data-month_day="{{ json_encode($chartData['month_day']) }}" class="chart"></div>
                </div>
            </div>
        </div>
        <div class="col-xxl-6 col-xl-6 col-lg-6 mb-20">
            <div class="chart-wrapper">
                <div class="dashboard-header-wrapper">
                    <h4 class="title">{{ __("Delivery") }}</h4>
                </div>
                <div class="chart-container">
                    <div id="chart3" data-chart_three_data="{{ json_encode($chartData['chart_three_data']) }}" data-month_day="{{ json_encode($chartData['month_day']) }}" class="chart"></div>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection


@push('script')

    <script>
            // Service
            var chart1 = $('#chart1');
            var chart_one_data = chart1.data('chart_one_data');
            var month_day = chart1.data('month_day');
            var options = {
                series: [
                    {
                    name: '{{ __("Pending") }}',
                    color: "#FFC300",
                    data: chart_one_data.pending_data
                    }, {
                    name: '{{ __("Processing") }}',
                    color: "#0C56DB",
                    data: chart_one_data.processing_data
                    }, {
                    name: '{{ __("Completed") }}',
                    color: "rgba(0, 227, 150, 0.85)",
                    data: chart_one_data.success_data
                    }, {
                    name: '{{ __("Canceled") }}',
                    color: "#dc3545",
                    data: chart_one_data.canceled_data
                    }, {
                    name: '{{ __("Hold") }}',
                    color: "#ded7e9",
                    data: chart_one_data.hold_data
                    }
                ],
                chart: {
                    height: 350,
                    type: "area",
                    toolbar: {
                        show: false,
                    },
                },
                dataLabels: {
                    enabled: false,
                },
                stroke: {
                    curve: "smooth",
                },
                xaxis: {
                    type: "datetime",
                    categories:month_day,
                },
                tooltip: {
                    x: {
                        format: "dd/MM/yy HH:mm",
                    },
                },
            };

            var chart = new ApexCharts(document.querySelector("#chart1"), options);
            chart.render();





         //pickup
        var chart2 = $("#chart2");
        var chart_two_data = chart2.data("chart_two_data");
        var month_day = chart2.data("month_day");
        // apex-chart
        var options = {
            series: [
                {
                    name: '{{__("Pending")}}',
                    color: "#FFC300",
                    data: chart_two_data.pending_data
                    }, {
                    name: '{{__("Processing")}}',
                    color: "#0C56DB",
                    data: chart_two_data.processing_data
                    }, {
                    name: '{{__("Completed")}}',
                    color: "rgba(0, 227, 150, 0.85)",
                    data: chart_two_data.success_data
                    }, {
                    name: '{{__("Canceled")}}',
                    color: "#dc3545",
                    data: chart_two_data.canceled_data
                    }, {
                    name: '{{__("Hold")}}',
                    color: "#ded7e9",
                    data: chart_two_data.hold_data
                    }
            ],
            chart: {
                type: "bar",
                height: 350,
                stacked: true,
                toolbar: {
                    show: false,
                },
                zoom: {
                    enabled: true,
                },
            },
            responsive: [
                {
                    breakpoint: 480,
                    options: {
                        legend: {
                            position: "bottom",
                            offsetX: -10,
                            offsetY: 0,
                        },
                    },
                },
            ],
            plotOptions: {
                bar: {
                    horizontal: false,
                    borderRadius: 10,
                },
            },
            xaxis: {
                type: "datetime",
                categories: month_day,
            },
            legend: {
                position: "bottom",
                offsetX: 40,
            },
            fill: {
                opacity: 1,
            },
        };

        var chart = new ApexCharts(document.querySelector("#chart2"), options);
        chart.render();



        //Delivery
        var chart3 = $("#chart3");
        var chart_three_data = chart3.data("chart_three_data");
        var month_day = chart3.data("month_day");
        // apex-chart
        var options = {
            series: [
                {
                    name: '{{__("Pending")}}',
                    color: "#FFC300",
                    data: chart_three_data.pending_data
                    }, {
                    name: '{{__("Processing")}}',
                    color: "#0C56DB",
                    data: chart_three_data.processing_data
                    }, {
                    name: '{{__("Completed")}}',
                    color: "rgba(0, 227, 150, 0.85)",
                    data: chart_three_data.success_data
                    }, {
                    name: '{{__("Canceled")}}',
                    color: "#dc3545",
                    data: chart_three_data.canceled_data
                    }, {
                    name: '{{__("Hold")}}',
                    color: "#ded7e9",
                    data: chart_three_data.hold_data
                    }
            ],
            chart: {
                type: "bar",
                height: 350,
                stacked: true,
                toolbar: {
                    show: false,
                },
                zoom: {
                    enabled: true,
                },
            },
            responsive: [
                {
                    breakpoint: 480,
                    options: {
                        legend: {
                            position: "bottom",
                            offsetX: -10,
                            offsetY: 0,
                        },
                    },
                },
            ],
            plotOptions: {
                bar: {
                    horizontal: false,
                    borderRadius: 10,
                },
            },
            xaxis: {
                type: "datetime",
                categories: month_day,
            },
            legend: {
                position: "bottom",
                offsetX: 40,
            },
            fill: {
                opacity: 1,
            },
        };

        var chart = new ApexCharts(document.querySelector("#chart3"), options);
        chart.render();






    </script>

@endpush
