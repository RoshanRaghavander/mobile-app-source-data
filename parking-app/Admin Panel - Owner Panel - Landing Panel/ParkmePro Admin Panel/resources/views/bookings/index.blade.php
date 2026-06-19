@extends('layouts.app')

@section('content')
    <div class="page-wrapper">

        <div class="row page-titles">

            <div class="col-md-5 align-self-center">

                <h3 class="text-themecolor">{{ trans('lang.booking_plural') }}</h3>

            </div>

            <div class="col-md-7 align-self-center">

                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{ url('/dashboard') }}">{{ trans('lang.dashboard') }}</a></li>

                    <li class="breadcrumb-item active">{{ trans('lang.booking_plural') }}</li>

                </ol>

            </div>

            <div>

            </div>

        </div>

        <div class="container-fluid">

            <div class="admin-top-section">

                <div class="row">

                    <div class="col-12">

                        <div class="d-flex top-title-section pb-4 justify-content-between">

                            <div class="d-flex top-title-left align-self-center">

                                <span class="icon mr-3"><img src="{{ asset('images/list-view.png') }}"></span>

                                <h3 class="mb-0">{{ trans('lang.booking_plural') }}</h3>

                                <span class="counter ml-3 total_count"></span>

                            </div>

                            <div class="d-flex top-title-right align-self-center">

                                <div class="d-flex top-title-right align-self-center">

                                    <div class="select-box pl-3">

                                        <select class="form-control status_selector filteredRecords">

                                            <option value="" selected>{{ trans('lang.status') }}</option>

                                            <option value='all'>{{ trans('lang.all') }}</option>

                                            <option value='placed'>{{ trans('lang.placed') }}</option>

                                            <option value='onGoing'>{{ trans('lang.ongoing') }}</option>

                                            <option value='completed'>{{ trans('lang.completed') }}</option>

                                            <option value='canceled'>{{ trans('lang.canceled') }}</option>

                                        </select>

                                    </div>

                                    <div class="select-box pl-3">

                                        <div id="daterange"><i class="fa fa-calendar"></i>&nbsp;

                                            <span></span>&nbsp; <i class="fa fa-caret-down"></i>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="row">

                    <div class="col-md-3">

                        <div class="card card-box-with-icon bg--15">

                            <div class="card-body d-flex justify-content-between align-items-center">

                                <div class="card-box-with-content">

                                    <h4 class="text-dark-2 mb-1 h4 total_ride">00</h4>

                                    <p class="mb-0 small text-dark-2">{{ trans('lang.total_bookings') }}</p>

                                </div>

                                <span class="box-icon ab"><img src="{{ asset('images/total_rides.png') }}"></span>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="card card-box-with-icon bg--5">

                            <div class="card-body d-flex justify-content-between align-items-center">

                                <div class="card-box-with-content">

                                    <h4 class="text-dark-2 mb-1 h4 placed_ride">00</h4>

                                    <p class="mb-0 small text-dark-2">{{ trans('lang.placed') }}</p>

                                </div>

                                <span class="box-icon ab"><img src="{{ asset('images/placed_rides.png') }}"></span>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="card card-box-with-icon bg--1">

                            <div class="card-body d-flex justify-content-between align-items-center">

                                <div class="card-box-with-content">

                                    <h4 class="text-dark-2 mb-1 h4 active_ride">00</h4>

                                    <p class="mb-0 small text-dark-2">{{ trans('lang.ongoing') }}</p>

                                </div>

                                <span class="box-icon ab"><img src="{{ asset('images/active_rides.png') }}"></span>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="card card-box-with-icon bg--24">

                            <div class="card-body d-flex justify-content-between align-items-center">

                                <div class="card-box-with-content">

                                    <h4 class="text-dark-2 mb-1 h4 completed_ride">00</h4>

                                    <p class="mb-0 small text-dark-2">{{ trans('lang.completed') }}</p>

                                </div>

                                <span class="box-icon ab"><img src="{{ asset('images/complete_rides.png') }}"></span>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        <div class="table-list">

            <div class="row">

                <div class="col-12">

                    <div class="card border">

                        <div class="card-header d-flex justify-content-between align-items-center border-0">

                            <div class="card-header-title">

                                <h3 class="text-dark-2 mb-2 h4">{{ trans('lang.bookinglist') }}</h3>

                                <p class="mb-0 text-dark-2">{{ trans('lang.parkingbooking_table_text') }}</p>

                            </div>

                        </div>

                        <div class="card-body">

                            <div class="table-responsive m-t-10">

                                <table id="orderTable" class="display nowrap table table-hover table-striped table-bordered table table-striped" cellspacing="0" width="100%">

                                    <thead>

                                        <tr>

                                            <th class="delete-all"><input type="checkbox" id="is_active"><label class="col-3 control-label" for="is_active"><a id="deleteAll" class="do_not_delete" href="javascript:void(0)"><i class="mdi mdi-delete"></i>

                                                        {{ trans('lang.all') }}</a></label></th>

                                            <th>{{ trans('lang.booking_id') }}</th>

                                            <th>{{ trans('lang.booked_by') }}</th>

                                            <th>{{ trans('lang.parking') }}</th>

                                            <th>{{ trans('lang.date&time') }}</th>

                                            <th>{{ trans('lang.duration') }}</th>

                                            <th>{{ trans('lang.slot') }}</th>

                                            <th>{{ trans('lang.amount') }}</th>

                                            <th>{{ trans('lang.createdAt') }}</th>

                                            <th>{{ trans('lang.status') }}</th>

                                            <th>{{ trans('lang.actions') }}</th>

                                        </tr>

                                    </thead>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    </div>

    <div class="modal fade" id="bookingStatusModal" tabindex="-1" role="dialog" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered location_modal">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title locationModalTitle">{{ trans('lang.update_status') }}</h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                        <span aria-hidden="true">&times;</span>

                    </button>

                </div>

                <div class="modal-body">

                    <form class="">

                        <div class="form-row">

                            <input type="hidden" name="booking_id" id="booking_id">

                            <div class="form-group row">

                                <div class="form-group row width-100">

                                    <label class="col-12 control-label">{{ trans('lang.status') }}</label>

                                    <div class="col-12">

                                        <select name="booking_status" class="form-control" id="booking_status">

                                            <option value='placed'>{{ trans('lang.placed') }}</option>

                                            <option value='onGoing'>{{ trans('lang.ongoing') }}</option>

                                            <option value='completed'>{{ trans('lang.completed') }}</option>

                                            <option value='canceled'>{{ trans('lang.canceled') }}</option>

                                        </select>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <div class="modal-footer">

                            <button type="button" class="btn btn-primary" id="save-form-btn">{{ trans('submit') }}

                            </button>

                            <button type="button" class="btn btn-primary" data-dismiss="modal" aria-label="Close">

                                {{ trans('close') }}

                            </button>

                        </div>

                    </form>

                </div>

            </div>

        </div>

    </div>
@endsection

@section('scripts')
    <script type="text/javascript">
        var database = firebase.firestore();



        var id = "{{ $id }}";

        var refCurrency = database.collection('currency').where('enable', '==', true).limit('1');



        var decimal_degits = 0;

        var symbolAtRight = false;

        var currentCurrency = '';

        refCurrency.get().then(async function(snapshots) {



            var currencyData = snapshots.docs[0].data();

            currentCurrency = currencyData.symbol;

            decimal_degits = currencyData.decimalDigits;



            if (currencyData.symbolAtRight) {

                symbolAtRight = true;

            }

        });
        setDate();
        var initialref = database.collection('booked_parking_order');
        var refData = initialref;
        if (id.includes('today')) {
            var today = moment();

            if ($('#daterange').data('daterangepicker')) {
                $('#daterange').trigger('apply.daterangepicker', {
                    startDate: today,
                    endDate: today
                });
            }

            const todayDate = new Date();
            todayDate.setHours(0, 0, 0, 0);
            refData = refData.where('createdAt', '>=', firebase.firestore.Timestamp.fromDate(todayDate));

            let status = id.replace('today_', '');
            let validStatuses = ["placed", "onGoing", "completed", "canceled"];

            if (validStatuses.includes(status)) {
                $('.status_selector').val(status);
                refData = refData.where('status', '==', status);
            }

        } else if (["placed", "onGoing", "completed", "canceled"].includes(id)) {
            $('.status_selector').val(id);
            refData = refData.where('status', '==', id);

        } else {
            if (id != null && id != '') {
                refData = refData.where('parkingId', '==', id).orderBy('createdAt', 'desc');
            }
        }


        $('.status_selector').select2({

            placeholder: '{{ trans('lang.status') }}',

            minimumResultsForSearch: Infinity,

            allowClear: true

        });

        $('select').on("select2:unselecting", function(e) {

            var self = $(this);

            setTimeout(function() {

                self.select2('close');

            }, 0);

        });

        function setDate() {

            $('#daterange span').html('{{ trans('lang.select_range') }}');

            $('#daterange').daterangepicker({

                autoUpdateInput: false,

            }, function(start, end) {

                $('#daterange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));

                $('.filteredRecords').trigger('change');

            });

            $('#daterange').on('apply.daterangepicker', function(ev, picker) {

                $('#daterange span').html(picker.startDate.format('MMMM D, YYYY') + ' - ' + picker.endDate.format('MMMM D, YYYY'));

                $('.filteredRecords').trigger('change');

            });

            $('#daterange').on('cancel.daterangepicker', function(ev, picker) {

                $('#daterange span').html('{{ trans('lang.select_range') }}');

                $('.filteredRecords').trigger('change');

            });

        }


        var initialRef = initialref;

        $('.filteredRecords').change(async function() {

            var status = $('.status_selector').val();

            var daterangepicker = $('#daterange').data('daterangepicker');

            var filterRef = initialRef;



            if (status != 'all' && status != '') {

                filterRef = filterRef.where('status', '==', status);

            }



            if ($('#daterange span').html() != '{{ trans('lang.select_range') }}' && daterangepicker) {

                var from = moment(daterangepicker.startDate).toDate();

                var to = moment(daterangepicker.endDate).toDate();

                if (from && to) {

                    var fromDate = firebase.firestore.Timestamp.fromDate(new Date(from));

                    filterRef = filterRef.where('createdAt', '>=', fromDate);

                    var toDate = firebase.firestore.Timestamp.fromDate(new Date(to));

                    filterRef = filterRef.where('createdAt', '<=', toDate);

                }

            }

            refData = filterRef;

            $('#orderTable').DataTable().ajax.reload();

        });

        $(document).ready(function() {



            jQuery("#overlay").show();



            var userRef = database.collection('users');

            $(document).on('click', '.dt-button-collection .dt-button', function() {

                $('.dt-button-collection').hide();

                $('.dt-button-background').hide();

            });

            $(document).on('click', function(event) {

                if (!$(event.target).closest('.dt-button-collection, .dt-buttons').length) {

                    $('.dt-button-collection').hide();

                    $('.dt-button-background').hide();

                }

            });

            var fieldConfig = {

                columns: [

                    {
                        key: 'id',
                        header: "{{ trans('lang.order_order_status_id') }}"
                    },

                    {
                        key: 'userName',
                        header: "{{ trans('lang.booked_by') }}"
                    },

                    {
                        key: 'parkingName',
                        header: "{{ trans('lang.parking') }}"
                    },

                    {
                        key: 'bookingDate',
                        header: "{{ trans('lang.date&time') }}"
                    },

                    {
                        key: 'parkingSlotId',
                        header: "{{ trans('lang.slot') }}"
                    },

                    {
                        key: 'amount',
                        header: "{{ trans('lang.amount') }}"
                    },

                    {
                        key: 'status',
                        header: "{{ trans('lang.status') }}"
                    },

                ],

                fileName: "{{ trans('lang.booking_table') }}",

            };

            const table = $('#orderTable').DataTable({

                pageLength: 10,

                processing: false,

                serverSide: true,

                responsive: true,

                ajax: async function(data, callback, settings) {

                    const start = data.start;

                    const length = data.length;

                    const searchValue = data.search.value.toLowerCase();

                    const orderColumnIndex = data.order[0].column;

                    const orderDirection = data.order[0].dir;



                    const orderableColumns = ['', 'id', 'userName', 'parkingName', 'bookingDate', 'duration', 'parkingSlotId', 'amount', 'createdAt', '', '']; // Ensure this matches the actual column names



                    const orderByField = orderableColumns[orderColumnIndex];



                    if (searchValue.length >= 3 || searchValue.length === 0) {

                        $('#overlay').show();

                    }



                    await refData.get().then(async function(querySnapshot) {

                        if (querySnapshot.empty) {

                            $('.total_count').text(0);

                            console.error("No data found in Firestore.");

                            $('#overlay').hide();

                            callback({

                                draw: data.draw,

                                recordsTotal: 0,

                                recordsFiltered: 0,

                                filteredData: [],

                                data: []

                            });

                            return;

                        }



                        let records = [];

                        let filteredRecords = [];

                        let userNames = {};

                        const userDocs = await userRef.get();

                        userDocs.forEach(doc => {

                            userNames[doc.id] = doc.data().fullName;

                        });



                        await Promise.all(querySnapshot.docs.map(async (doc) => {

                            let childData = doc.data();

                            childData.id = doc.id;

                            childData.userName = userNames[childData.userId] || '';

                            childData.parkingName = childData.parkingDetails.name || '';

                            childData.amount = await getOrderDetails(childData);



                            if (searchValue) {

                                var date = '';

                                var time = '';

                                if (childData.hasOwnProperty("createdAt")) {

                                    try {

                                        date = childData.createdAt.toDate().toDateString();

                                        time = childData.createdAt.toDate().toLocaleTimeString('en-US');

                                    } catch (err) {

                                    }

                                }

                                var createdAt = date + ' ' + time;

                                var bdate = '';

                                var btime = '';

                                if (childData.hasOwnProperty("bookingDate")) {

                                    try {

                                        date = childData.bookingDate.toDate().toDateString();

                                        time = childData.bookingDate.toDate().toLocaleTimeString('en-US');

                                    } catch (err) {

                                    }

                                }

                                var bookingDate = bdate + ' ' + btime;

                                if (

                                    (childData.status && childData.status.toString().toLowerCase().includes(searchValue)) ||

                                    (childData.id && childData.id.toString().toLowerCase().includes(searchValue)) ||

                                    (childData.userName && childData.userName.toString().toLowerCase().includes(searchValue))

                                    ||
                                    (createdAt && createdAt.toString().toLowerCase().indexOf(searchValue) > -1) || (bookingDate && bookingDate.toString().toLowerCase().indexOf(searchValue) > -1) || (childData.parkingName && childData.parkingName.toString().toLowerCase().includes(searchValue)) || (childData.parkingSlotId && childData.parkingSlotId.toString().toLowerCase().includes(searchValue)) || (childData.amount && childData.amount.toString()
                                        .toLowerCase().includes(searchValue))

                                ) {

                                    filteredRecords.push(childData);

                                }

                            } else {

                                filteredRecords.push(childData);

                            }

                        }));



                        filteredRecords.sort((a, b) => {

                            let aValue = a[orderByField];

                            let bValue = b[orderByField];

                            if (orderByField === 'createdAt') {

                                aValue = a[orderByField] ? new Date(a[orderByField].toDate()).getTime() : 0;

                                bValue = b[orderByField] ? new Date(b[orderByField].toDate()).getTime() : 0;

                            } else if (orderByField === 'amount') {

                                aValue = a[orderByField] ? parseFloat(a[orderByField]) : 0.0;

                                bValue = b[orderByField] ? parseFloat(b[orderByField]) : 0.0;

                            } else if (orderByField === 'duration') {

                                aValue = a[orderByField] ? parseFloat(a[orderByField]) : 0.0;

                                bValue = b[orderByField] ? parseFloat(b[orderByField]) : 0.0;

                            } else {

                                aValue = a[orderByField] ? a[orderByField].toString().toLowerCase().trim() : '';

                                bValue = b[orderByField] ? b[orderByField].toString().toLowerCase().trim() : ''

                            }

                            if (orderDirection === 'asc') {

                                return (aValue > bValue) ? 1 : -1;

                            } else {

                                return (aValue < bValue) ? 1 : -1;

                            }



                        });



                        const totalRecords = filteredRecords.length;



                        $('.total_count').text(totalRecords);

                        $('.total_ride').text(totalRecords);

                        let active_ride = 0;

                        let placed_ride = 0;

                        let completed_ride = 0;

                        await Promise.all(filteredRecords.map(async (childData) => {

                            if (childData.status && childData.status == 'onGoing') {

                                active_ride += 1;

                            }

                            if (childData.status && childData.status == 'placed') {

                                placed_ride += 1;

                            }

                            if (childData.status && childData.status == 'completed') {

                                completed_ride += 1;

                            }

                        }));

                        $('.active_ride').text(active_ride);

                        $('.placed_ride').text(placed_ride);

                        $('.completed_ride').text(completed_ride);

                        const paginatedRecords = filteredRecords.slice(start, start + length);



                        await Promise.all(paginatedRecords.map(async (childData) => {

                            var getData = await buildHTML(childData);



                            records.push(getData);

                        }));





                        $('#overlay').hide();

                        callback({

                            draw: data.draw,

                            recordsTotal: totalRecords,

                            recordsFiltered: totalRecords,

                            filteredData: filteredRecords,

                            data: records



                        });

                    }).catch(function(error) {

                        console.error("Error fetching data from Firestore:", error);

                        $('#overlay').hide();

                        callback({

                            draw: data.draw,

                            recordsTotal: 0,

                            recordsFiltered: 0,

                            data: []

                        });

                    });

                },

                order: [8, 'desc'],

                columnDefs: [

                    {

                        orderable: false,

                        targets: [0, 9, 10],

                    },

                    {

                        type: 'date',

                        render: function(data) {

                            return data;

                        },

                        targets: [7],

                    }



                ],

               "language": datatableLang,

                dom: 'lfrtipB',

                buttons: [

                    {

                        extend: 'collection',

                        text: '<i class="mdi mdi-cloud-download"></i> {{ trans("lang.export_as") }}',

                        className: 'btn btn-info',

                        buttons: [

                            {

                                extend: 'excelHtml5',

                                text: '{{ trans("lang.export_excel") }}',

                                action: function(e, dt, button, config) {

                                    exportData(dt, 'excel', fieldConfig);

                                }

                            },

                            {

                                extend: 'pdfHtml5',

                                text: '{{ trans("lang.export_pdf") }}',

                                action: function(e, dt, button, config) {

                                    exportData(dt, 'pdf', fieldConfig);

                                }

                            },

                            {

                                extend: 'csvHtml5',

                                text: '{{ trans("lang.export_csv") }}',

                                action: function(e, dt, button, config) {

                                    exportData(dt, 'csv', fieldConfig);

                                }

                            }

                        ]

                    }

                ],

                initComplete: function() {

                    $(".dataTables_filter").append($(".dt-buttons").detach());

                    $('.dataTables_filter input').attr('placeholder', '{{trans("lang.search_here")}}').attr('autocomplete', 'new-password').val('');

                    $('.dataTables_filter label').contents().filter(function() {

                        return this.nodeType === 3;

                    }).remove();

                }

            });



            function debounce(func, wait) {

                let timeout;

                const context = this;

                return function(...args) {

                    clearTimeout(timeout);

                    timeout = setTimeout(() => func.apply(context, args), wait);

                };

            }



            $('#search-input').on('input', debounce(function() {

                const searchValue = $(this).val();

                if (searchValue.length >= 3) {

                    $('#overlay').show();

                    table.search(searchValue).draw();

                } else if (searchValue.length === 0) {

                    $('#overlay').show();

                    table.search('').draw();

                }

            }, 300));

        });



        async function buildHTML(val) {

            var html = [];

            var id = val.id;

            var user_id = val.userId;

            var ride_view = '';

            var ride_view = '{{ route('parking-bookings.show', ':id') }}';

            ride_view = ride_view.replace(':id', val.id);

            var parking_view = '{{ route('parking-list.show', ':id') }}';

            parking_view = parking_view.replace(':id', val.parkingId);

            id = id.substring(0, 7);

            html.push('<td class="delete-all"><input type="checkbox" id="is_open_' + val.id + '" class="is_open" dataId="' + val.id + '"><label class="col-3 control-label"\n' +

                'for="is_open_' + val.id + '" ></label></td>');



            html.push('<a href="' + ride_view + '">' + id + '</a>');

            if (val.userId) {

                if (val.userName != '') {

                    var customer_view = '{{ route('users.view', ':id') }}';

                    customer_view = customer_view.replace(':id', val.userId);

                    html.push('<td class="redirecttopage user_name_' + val.id + '"><a href="' + customer_view + '">' + val.userName + '</a></td>');

                } else {

                    html.push('<td class="redirecttopage user_name_' + val.id + '">' + '{{ trans('lang.unknown_user') }}' + '</td>');

                }

            } else {

                html.push('<td class="redirecttopage user_name_' + val.id + '">{{trans('lang.owner')}}</td>');

            }

            html.push('<a href="' + parking_view + '">' + val.parkingName + '</a>');


              const options = {
                year: 'numeric',
                month: 'long',
                day: 'numeric'
            };
            const timeOptions = {
                hour: 'numeric',
                minute: 'numeric',
                hour12: true  // Uses AM/PM format (e.g., 2:30 PM)
            };
        let durationDisplay = val.duration + ' {{ trans('lang.hours') }}';  // Default fallback
            if (val.priceType === 'Hourly') {
                 const bookingDate = val.bookingStartTime.toDate().toLocaleDateString('en-US', options);
                                    const startDate = val.bookingStartTime.toDate();
                                    const endDate =  val.bookingEndTime.toDate();

                                   
                                    timeDisplay = startDate.toLocaleTimeString('en-US', timeOptions) + ' - ' + 
                                                endDate.toLocaleTimeString('en-US', timeOptions);

                html.push(
                    `<span class="dt-time">
                        ${bookingDate}<br>
                        ${timeDisplay}
                    </span>`
                );

               
            } 
            else {
                 const start = val.bookingStartTime.toDate();
                const end = val.bookingEndTime.toDate();
                // Safe: both fields exist
                const bookingStartTime = val.bookingStartTime.toDate().toLocaleDateString('en-US', options);
                const bookingEndTime = val.bookingEndTime.toDate().toLocaleDateString('en-US', options);

                html.push('<span class="dt-time">' + bookingStartTime +'-'+ '<br>' + bookingEndTime + '</span>');
                const daysCount = Math.round((end - start) / (1000 * 60 * 60 * 24));

                const dayLabel = daysCount === 1 
                    ? '{{ trans("lang.day") }}' 
                    : '{{ trans("lang.days") }}';

                durationDisplay = daysCount + ' ' + dayLabel;
            }
           


            let extraTimeHtml = '';
            let extraCost = 0;
            if (
                val.bookingEndTime &&
                val.bookingEndTime.toDate() < new Date() &&
                val.status === 'onGoing'
            ) {
                const endTime = val.bookingEndTime.toDate();
                const now = new Date();
                const diffMs = now - endTime;
                const diffMins = Math.floor(diffMs / 60000);
                const hours = Math.floor(diffMins / 60);
                const minutes = diffMins % 60;

                const totalRoundedHours = Math.ceil(diffMins / 60); // rounded up to next full hour

                const perHrPrice = val.parkingDetails?.perHrPrice || 0;
                extraCost = (totalRoundedHours * perHrPrice).toFixed(2);

                if (diffMins > 0) {
                    extraTimeHtml = `<span style="color: red;">(Overtime Parking ${hours}h ${minutes}m)</span>`;
                }
            }

            html.push(durationDisplay + '<br>' + extraTimeHtml);

            html.push(val.parkingSlotId);



            if (symbolAtRight) {
                if (extraCost > 0) {
                    html.push(val.amount + currentCurrency + '<br>' + `<span style="color: red;">(Extra Payment ${extraCost})</span>` + currentCurrency);
                } else {
                    html.push(val.amount + currentCurrency);
                }
                // html.push('<td>'+val.amount+currentCurrency+'</td>');
            } else {
                if (extraCost > 0) {
                    html.push(currentCurrency + val.amount + '<br>' + `<span style="color: red;">(Extra Payment ${currentCurrency}${extraCost})</span>`);
                } else {
                    html.push(currentCurrency + val.amount);
                }
            }





            var date = '';

            var time = '';

            if (val.hasOwnProperty("createdAt")) {

                date = val.createdAt.toDate().toDateString();

                time = val.createdAt.toDate().toLocaleTimeString('en-US');



            }

            html.push('<span class="dt-time">' + date + ' ' + time + '</span>');



            if (val.status == "placed") {

                html.push('<span class="badge badge-primary py-2 px-3">{{ trans('lang.placed') }}</span>');

            } else if (val.status == "canceled") {

                html.push('<span  class="badge badge-danger py-2 px-3">{{ trans('lang.canceled') }}</span>');

            } else if (val.status == "onGoing") {

                html.push('<span class="badge badge-info py-2 px-3">{{ trans('lang.ongoing') }}</span>');

            } else if (val.status == "completed") {

                html.push('<span class="badge badge-success py-2 px-3">{{ trans('lang.completed') }}</span>');



            } else {

                html.push('<span class="badge badge-primary py-2 px-3">' + val.status + '</span>');



            }
            var actionHtml = '<span class="action-btn">';
            if (val.paymentCompleted === false && val.paymentType === 'Cash') {
                actionHtml += `<a href="javascript:void(0)" data-toggle="true" title="{{ trans('lang.confirm_cash_payment') }}" class="confirm-payment-button" data-id="${val.id}"><i class="fa fa-money" style="font-size: 24px;"></i></a>`;
            }
            if (
                val.bookingEndTime &&
                val.bookingEndTime.toDate() < new Date() &&
                val.status === 'onGoing' && val.isExtraDuesPending !== false
            ) {
                const endTime = val.bookingEndTime.toDate();
                const now = new Date();
                const diffMs = now - endTime;
                const diffMins = Math.floor(diffMs / 60000);

                const hours = Math.floor(diffMins / 60);
                const minutes = diffMins % 60;
                const totalRoundedHours = Math.ceil(diffMins / 60);

                const perHrPrice = val.parkingDetails?.perHrPrice || 0;
                const extraCost = (totalRoundedHours * perHrPrice).toFixed(2);
                var extraCommissionCharge = 0;
                if (val.hasOwnProperty('adminCommission') && val.adminCommission.enable) {
                    var data = val.adminCommission;
                    if (data.type == "fix") {
                        extraCommissionCharge = parseFloat(data.amount);
                    } else {
                        extraCommissionCharge = (data.amount * extraCost) / 100;
                    }
                }
                actionHtml += `
                <a href="javascript:void(0)" 
                data-toggle="true" 
                title="{{ trans('lang.confirm_extra_payment') }}" 
                class="confirm-extra-payment-button" 
                data-id="${val.id}" 
                data-extra-hours="${hours}" 
                data-extra-mins="${minutes}" 
                data-total-rounded-hours="${totalRoundedHours}"
                data-extra-cost="${extraCost}"
                data-commission="${extraCommissionCharge}"
                data-ownerid="${val.parkingDetails.userId}">
                <i class="fa fa-usd" style="font-size: 24px;"></i>
                </a>
            `;
            }

            actionHtml += '<a href="' + ride_view + '"><i class="mdi mdi-eye"></i></a><a name="change-status" href="javascript:void(0)" data-toggle="modal" data-target="#bookingStatusModal" data-id="' + val.id + '" data-status="' + val.status + '"><i class="mdi mdi-lead-pencil"></i></a><a id="' + val.id + '" class="delete-btn" href="javascript:void(0)" name="booking-delete"><i class="mdi mdi-delete"></span>';

            html.push(actionHtml);

            return html;

        }



        async function getOrderDetails(orderData) {



            var amount = 0;

            var total_amount = 0;



            if (orderData.subTotal) {

                amount = parseFloat(orderData.subTotal);



            }

            total_amount = amount;



            var discount_amount = 0;

            if (orderData.hasOwnProperty('coupon') && orderData.coupon.enable) {

                var data = orderData.coupon;



                if (data.type == "fix") {

                    discount_amount = data.amount;

                } else {

                    discount_amount = (data.amount * amount) / 100;

                }



                total_amount -= parseFloat(discount_amount);



            }





            if (orderData.hasOwnProperty('taxList') && orderData.taxList.length > 0) {

                var taxData = orderData.taxList;



                var tax_amount_total = 0;

                for (var i = 0; i < taxData.length; i++) {



                    var data = taxData[i];



                    if (data.enable) {



                        var tax_amount = data.tax;



                        if (data.type == "percentage") {



                            tax_amount = (data.tax * total_amount) / 100;

                        }



                        tax_amount_total += parseFloat(tax_amount);



                    }

                }

                total_amount += parseFloat(tax_amount_total);





            }

            total_amount = total_amount.toFixed(decimal_degits);



            return total_amount;

        }



        $("#is_active").click(function() {

            $("#orderTable .is_open").prop('checked', $(this).prop('checked'));



        });



        $("#deleteAll").click(function() {

            if ($('#orderTable .is_open:checked').length) {

                if (confirm("{{ trans('lang.selected_delete_alert') }}")) {

                    jQuery("#overlay").show();

                    var deleteCount = 0;

                    var totalCount = $('#orderTable .is_open:checked').length;



                    $('#orderTable .is_open:checked').each(function() {

                        var dataId = $(this).attr('dataId');

                        database.collection('booked_parking_order').doc(dataId).delete().then(function() {

                            deleteCount++;

                            if (deleteCount === totalCount) {

                                setTimeout(function() {

                                    window.location.reload();

                                }, 100);

                            }

                        }).catch(function(error) {

                            console.error("Error deleting document: ", error);

                        });



                    });



                }

            } else {

                alert("{{ trans('lang.select_delete_alert') }}");

            }

        });





        $(document).on("click", "a[name='booking-delete']", function(e) {

            var id = this.id;

            jQuery("#overlay").show();

            database.collection('booked_parking_order').doc(id).delete().then(function(result) {

                window.location.href = '{{ url()->current() }}';

            });

        });



        $(document).on("click", "a[name='change-status']", function(e) {

            var id = $(this).attr('data-id');

            var status = $(this).attr('data-status');

            $('#booking_status').val(status).trigger('change');

            $('#booking_id').val(id);

        });



        $('#save-form-btn').on('click', function() {

            var status = $('#booking_status').val();

            var id = $('#booking_id').val();

            var updateData = {
                status: status
            };

            if (status === 'completed') {
                updateData.bookingCompletedDate = firebase.firestore.FieldValue.serverTimestamp();
            }

            database.collection('booked_parking_order').doc(id).update(updateData)
                .then(function(result) {
                    window.location.reload();
                })
                .catch(function(error) {
                    console.error("Error updating status:", error);
                });

        });

        $(document).on("click", ".confirm-payment-button", async function(e) {
            e.preventDefault();

            var bookingId = $(this).data("id");
            var data = await getAdminCommision(bookingId);
            var commission_amount = data.commission_amount;
            var userId = data.userId;
            if (confirm("{{ trans('lang.payment_confirm_alert') }}")) {
                jQuery("#overlay").show();
                database.collection("booked_parking_order").doc(bookingId).update({
                    paymentCompleted: true
                }).then(async function(result) {
                    if (parseFloat(commission_amount) != 0) {
                        await addWalletTransaction(commission_amount, bookingId, userId, 'bookingCharge');
                    }
                    jQuery("#overlay").hide();
                    window.location.reload();
                }).catch(function(error) {
                    jQuery("#overlay").hide();
                    console.error("Error updating payment:", error);
                });
            }
        });

        $(document).on("click", ".confirm-extra-payment-button", function(e) {
            e.preventDefault();

            var bookingId = $(this).data("id");
            var extraCost = $(this).data("extra-cost");
            var commission_amount = $(this).data("commission");
            var userId = $(this).data("ownerid");
            if (confirm("{{ trans('lang.extra_payment_confirm_alert') }}")) {
                jQuery("#overlay").show();
                database.collection("booked_parking_order").doc(bookingId).update({
                    isExtraDuesPending: false,
                    subExtraTotal: extraCost,
                }).then(async function(result) {
                    if (parseFloat(commission_amount) != 0) {
                        await addWalletTransaction(commission_amount, bookingId, userId, 'extraCharge');
                    }
                    jQuery("#overlay").hide();
                    window.location.reload();
                }).catch(function(error) {
                    jQuery("#overlay").hide();
                    console.error("Error updating payment:", error);
                });
            }
        });

        async function getAdminCommision(bookingId) {
            var commission_amount = 0;
            var userId = '';
            var snapshot = await database.collection('booked_parking_order').doc(bookingId).get();
            if (snapshot.exists) {
                var orderData = snapshot.data();
                userId = orderData.parkingDetails.userId;
                var amount = 0;
                var total_amount = 0;

                if (orderData.subTotal) {
                    amount = parseFloat(orderData.subTotal);

                }
                total_amount = amount;

                var discount_amount = 0;
                if (orderData.hasOwnProperty('coupon') && orderData.coupon.enable) {
                    var data = orderData.coupon;

                    if (data.type == "fix") {
                        discount_amount = data.amount;
                    } else {
                        discount_amount = (data.amount * amount) / 100;
                    }

                    total_amount -= parseFloat(discount_amount);

                }
                if (orderData.hasOwnProperty('adminCommission') && orderData.adminCommission.enable) {
                    var data = orderData.adminCommission;
                    if (data.type == "fix") {
                        commission_amount = parseFloat(data.amount);
                    } else {
                        commission_amount = (data.amount * total_amount) / 100;
                    }


                }


            }
            var data = {
                'commission_amount': commission_amount,
                'userId': userId
            }
            return data;
        }
        async function addWalletTransaction(commission_amount, bookingId, userId, type) {
            var wId = database.collection('temp').doc().id;
            var note = 'Admin commission debited';
            if (type == 'extraCharge') {
                note = 'Admin Commission debited from extra charges';
            }
            await database.collection('wallet_transaction').doc(wId).set({
                'id': wId,
                'amount': '-' + commission_amount,
                'createdDate': firebase.firestore.FieldValue.serverTimestamp(),
                'isCredit': false,
                'note': note,
                'paymentType': 'Cash',
                'transactionId': bookingId,
                'userId': userId
            }).then(async function(result) {
                var userSnap = await database.collection('users').doc(userId).get();
                if (userSnap.exists) {
                    var userData = userSnap.data();
                    var walletAmount = 0;
                    if (userData.hasOwnProperty('walletAmount') && userData.walletAmount != null && userData.walletAmount != '') {
                        walletAmount = userData.walletAmount;
                    }
                    var newWalletBalalnce = parseFloat(walletAmount) - parseFloat(commission_amount);
                    await database.collection('users').doc(userId).update({
                        'walletAmount': newWalletBalalnce.toString()
                    });
                }
            })
        }
    </script>
@endsection
