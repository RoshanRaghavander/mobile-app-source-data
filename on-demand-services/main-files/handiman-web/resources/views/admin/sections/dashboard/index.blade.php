@extends('admin.layouts.master')

@push('css')

@endpush

@section('page-title')
    @include('admin.components.page-title',['title' => __($page_title)])
@endsection

@section('breadcrumb')
    @include('admin.components.breadcrumb',['breadcrumbs' => [
        [
            'name'  => __("Dashboard"),
            'url'   => setRoute("admin.dashboard"),
        ]
    ], 'active' => __("Dashboard")])
@endsection

@section('content')
    <div class="dashboard-area">
        <div class="dashboard-item-area">
            <div class="row">
                <div class="col-xxxl-4 col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-15">
                    <div class="dashbord-item">
                        <div class="dashboard-content">
                            <div class="left">
                                <h6 class="title">{{ __("Total Service") }}</h6>
                                <div class="user-info">
                                    <h2 class="user-count">{{ $service }}</h2>
                                </div>
                                <div class="user-badge">
                                    <span class="badge badge--info">{{ __("Active") }} {{ $active_service }}</span>
                                    <span class="badge badge--danger">{{ __("Rejected") }} {{ $rejected_service }}</span>
                                </div>
                            </div>
                            <div class="right">
                                <div class="chart" id="chart6" data-percent="{{ $service_percent }}"><span>{{ round($service_percent) }}%</span></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxxl-4 col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-15">
                    <div class="dashbord-item">
                        <div class="dashboard-content">
                            <div class="left">
                                <h6 class="title">{{ __("Total Service Order") }}</h6>
                                <div class="user-info">
                                    <h2 class="user-count">{{ $total_service_order }}</h2>
                                </div>
                                <div class="user-badge">
                                    <span class="badge badge--success">{{ __("Completed") }} {{ $active_service_order }}</span>
                                    <span class="badge badge--warning">{{ __("Processing") }} {{ $processing_service_order }}</span>
                                </div>
                            </div>
                            <div class="right">
                                <div class="chart" id="chart7" data-percent="{{ $service_order_percent }}"><span> {{ round($service_order_percent) }}%</span></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxxl-4 col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-15">
                    <div class="dashbord-item">
                        <div class="dashboard-content">
                            <div class="left">
                                <h6 class="title"> {{ __("Total Pickup Order") }} </h6>
                                <div class="user-info">
                                    <h2 class="user-count">{{ $total_pickup_order }}</h2>
                                </div>
                                <div class="user-badge">
                                    <span class="badge badge--success">{{ __("Completed") }} {{ $active_pickup_order }}</span>
                                    <span class="badge badge--warning">{{ __("Processing") }} {{ $processing_pickup_order }}</span>
                                </div>
                            </div>
                            <div class="right">
                                <div class="chart" id="chart8" data-percent="{{ $pickup_order_percent }}"><span>{{ round($pickup_order_percent) }}%</span></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxxl-4 col-xxl-3 col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-15">
                    <div class="dashbord-item">
                        <div class="dashboard-content">
                            <div class="left">
                                <h6 class="title">{{ __("Total Delivery Order") }}</h6>
                                <div class="user-info">
                                    <h2 class="user-count">{{ $total_delivery_order }}</h2>
                                </div>
                                <div class="user-badge">
                                    <span class="badge badge--success">{{ __("Completed") }} {{ $active_delivery_order }}</span>
                                    <span class="badge badge--warning">{{ __("Processing") }} {{ $processing_delivery_order }}</span>
                                </div>
                            </div>
                            <div class="right">
                                <div class="chart" id="chart9" data-percent="{{ $delivery_order_percent }}"><span>{{ round($delivery_order_percent) }}%</span></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-4 col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-15">
                    <div class="dashbord-item">
                        <div class="dashboard-content">
                            <div class="left">
                                <h6 class="title">{{ __("Active Tickets") }}</h6>
                                <div class="user-info">
                                    <h2 class="user-count">{{ $total_tickets }}</h2>
                                </div>
                                <div class="user-badge">
                                    <span class="badge badge--info">{{ __("Active") }} {{ $active_tickets }}</span>
                                    <span class="badge badge--warning">{{ __("Pending") }} {{ $pending_tickets }}</span>
                                </div>
                            </div>
                            <div class="right">
                                <div class="chart" id="chart10" data-percent="{{ $ticket_percent }}"><span>{{ round($ticket_percent) }}%</span></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-4 col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-15">
                    <div class="dashbord-item">
                        <div class="dashboard-content">
                            <div class="left">
                                <h6 class="title">{{ __("Total Users") }}</h6>
                                <div class="user-info">
                                    <h2 class="user-count">{{ $total_users }}</h2>
                                </div>
                                <div class="user-badge">
                                    <span class="badge badge--info">{{ __("Active") }} {{ $active_users }}</span>
                                    <span class="badge badge--warning">{{ __("unverified") }} {{ $unverified_users }}</span>
                                </div>
                            </div>
                            <div class="right">
                                <div class="chart" id="chart11" data-percent="{{ $user_percent }}"><span>{{ round($user_percent) }}%</span></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-4 col-xl-3 col-lg-6 col-md-6 col-sm-12 mb-15">
                    <div class="dashbord-item">
                        <div class="dashboard-content">
                            <div class="left">
                                <h6 class="title">{{ __("Total Vendors") }}</h6>
                                <div class="user-info">
                                    <h2 class="user-count">{{ $total_vendors }}</h2>
                                </div>
                                <div class="user-badge">
                                    <span class="badge badge--info">{{ __("Active") }} {{ $active_vendors }}</span>
                                    <span class="badge badge--warning">{{ __("unverified") }} {{ $unverified_vendors }}</span>
                                </div>
                            </div>
                            <div class="right">
                                <div class="chart" id="chart12" data-percent="{{ $vendor_percent }}"><span>{{ round($vendor_percent) }}%</span></div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="chart-area mt-15">
        <div class="row mb-15-none">
            <div class="col-xxl-6 col-xl-6 col-lg-6 mb-15">
                <div class="chart-wrapper">
                    <div class="chart-area-header">
                        <h5 class="title">{{ __("Service") }}</h5>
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
            <div class="col-xxxl-6 col-xxl-3 col-xl-6 col-lg-6 mb-15">
                <div class="chart-wrapper">
                    <div class="chart-area-header">
                        <h5 class="title">{{ __("User Analytics") }}</h5>
                    </div>
                    <div class="chart-container">
                        <div id="chart4" data-chart_four_data="{{ json_encode($chartData['chart_four_data']) }}" class="balance-chart"></div>
                    </div>
                    <div class="chart-area-footer">
                        <div class="chart-btn">
                            <a href="{{ setRoute('admin.users.index') }}" class="btn--base w-100">{{__("View User")}}</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxxl-6 col-xxl-3 col-xl-6 col-lg-6 mb-15">
                <div class="chart-wrapper">
                    <div class="chart-area-header">
                        <h5 class="title">{{ __("Vendor Analytics") }}</h5>
                    </div>
                    <div class="chart-container">
                        <div id="chart5" data-chart_five_data="{{ json_encode($chartData['chart_five_data']) }}" class="balance-chart"></div>
                    </div>
                    <div class="chart-area-footer">
                        <div class="chart-btn">
                            <a href="{{ setRoute('admin.vendors.index') }}" class="btn--base w-100">{{__("View Vendor")}}</a>
                        </div>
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
                name: '{{__("Processing")}}',
                color: "#0C56DB",
                data: chart_one_data.processing_data
                }, {
                name: '{{__("Completed")}}',
                color: "rgba(0, 227, 150, 0.85)",
                data: chart_one_data.success_data
                }, {
                name: '{{__("Canceled")}}',
                color: "#dc3545",
                data: chart_one_data.canceled_data
                }, {
                name: '{{__("Hold")}}',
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

        // User Analytics
        var chart4 = $('#chart4');
        var chart_four_data = chart4.data('chart_four_data');

        var options = {
            series: chart_four_data,
            chart: {
            width: 350,
            type: 'pie'
            },
            colors: ['#10c469', '#f03d30', '#ff9f43', '#A192D9'],
            labels: ['{{__("Active")}}', '{{__("Banned")}}','{{__("unverified")}}', '{{__("All")}}'],
            responsive: [{
            breakpoint: 1480,
            options: {
                chart: {
                width: 280
                },
                legend: {
                position: 'bottom'
                }
            },
            breakpoint: 1199,
            options: {
                chart: {
                width: 380
                },
                legend: {
                position: 'bottom'
                }
            },
            breakpoint: 575,
            options: {
                chart: {
                width: 280
                },
                legend: {
                position: 'bottom'
                }
            }
            }],
            legend: {
            position: 'bottom'
            },
            };

        var chart = new ApexCharts(document.querySelector("#chart4"), options);
        chart.render();



        // Vendor Analytics
        var chart4 = $('#chart5');
        var chart_five_data = chart4.data('chart_five_data');

        var options = {
        series: chart_five_data,
        chart: {
        width: 350,
        type: 'pie'
        },
        colors: ['#10c469', '#f03d30', '#ff9f43', '#A192D9'],
        labels: ['{{__("Active")}}','{{__("Banned")}}', '{{__("unverified")}}', '{{__("All")}}'],
        responsive: [{
        breakpoint: 1480,
        options: {
            chart: {
            width: 280
            },
            legend: {
            position: 'bottom'
            }
        },
        breakpoint: 1199,
        options: {
            chart: {
            width: 380
            },
            legend: {
            position: 'bottom'
            }
        },
        breakpoint: 575,
        options: {
            chart: {
            width: 280
            },
            legend: {
            position: 'bottom'
            }
        }
        }],
        legend: {
        position: 'bottom'
        },
        };

        var chart = new ApexCharts(document.querySelector("#chart5"), options);
        chart.render();

    </script>
@endpush
