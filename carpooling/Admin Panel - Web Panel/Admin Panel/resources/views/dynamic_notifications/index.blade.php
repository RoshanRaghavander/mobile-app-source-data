@extends('layouts.app')

@section('content')

    <div class="page-wrapper">


        <div class="row page-titles">

            <div class="col-md-5 align-self-center">

                <h3 class="text-themecolor">{{trans('lang.dynamic_notification')}}</h3>

            </div>

            <div class="col-md-7 align-self-center">

                <ol class="breadcrumb">

                    <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">{{trans('lang.dashboard')}}</a></li>

                    <li class="breadcrumb-item">{{trans('lang.dynamic_notification')}}</li>

                </ol>

            </div>

            <div>

            </div>

        </div>


        <div class="container-fluid">

            <div class="row">

                <div class="col-12">

                    <div class="card">
                        <div class="card-header">
                            <ul class="nav nav-tabs align-items-end card-header-tabs w-100">
                                <li class="nav-item">
                                    <a class="nav-link active" href="{!! url()->current() !!}"><i class="fa fa-list mr-2"></i>{{trans('lang.notificaions_table')}}</a>
                                </li>

                            </ul>
                        </div>
                        <div class="card-body">

                            <div class="table-responsive m-t-10">


                                <table id="notificationTable" class="display nowrap table table-hover table-striped table-bordered table table-striped" cellspacing="0" width="100%">
                                    <thead>
                                    <tr>
                                        <th>{{trans('lang.subject')}}</th>
                                        <th>{{trans('lang.message')}}</th>
                                        <th>{{trans('lang.actions')}}</th>
                                    </tr>

                                    </thead>

                                    <tbody id="append_restaurants">


                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


@endsection

@section('scripts')

    <script type="text/javascript">

        var database = firebase.firestore();

        var ref = database.collection('dynamic_notification');
        var append_list = '';


        $(document).ready(function () {

            jQuery("#data-table_processing").show();
            const table = $('#notificationTable').DataTable({
                pageLength: 10,
                processing: false,
                serverSide: true,
                responsive: true,
                ajax: async function (data, callback, settings) {
                    const start = data.start;
                    const length = data.length;
                    const searchValue = data.search.value.toLowerCase();
                    const orderColumnIndex = data.order[0].column;
                    const orderDirection = data.order[0].dir;

                    const orderableColumns = ['subject','message',''];

                    const orderByField = orderableColumns[orderColumnIndex];

                    if (searchValue.length >= 3 || searchValue.length === 0) {
                        $('#data-table_processing').show();
                    }

                    try {
                        const querySnapshot = await ref.get();
                        if (!querySnapshot || querySnapshot.empty) {
                            $('#data-table_processing').hide();
                            callback({
                                draw: data.draw,
                                recordsTotal: 0,
                                recordsFiltered: 0,
                                data: []
                            });
                            return;
                        }

                        let records = [];
                        let filteredRecords = [];

                        await Promise.all(querySnapshot.docs.map(async (doc) => {
                            let childData = doc.data();
                            childData.id = doc.id;

                            if (searchValue) {
                                if (
                                    (childData.subject && childData.subject.toLowerCase().includes(searchValue)) ||
                                    (childData.message && childData.message.toLowerCase().includes(searchValue))
                                ) {
                                    filteredRecords.push(childData);
                                }
                            } else {
                                filteredRecords.push(childData);
                            }
                        }));

                        filteredRecords.sort((a, b) => {
                            let aValue = a[orderByField] ? a[orderByField].toString().toLowerCase().trim() : '';
                            let bValue = b[orderByField] ? b[orderByField].toString().toLowerCase().trim() : '';
                            if (orderByField === 'createdDate' && a[orderByField] != '' && b[orderByField] != '') {
                                try {
                                    aValue = a[orderByField] ? new Date(a[orderByField].toDate()).getTime() : 0;
                                    bValue = b[orderByField] ? new Date(b[orderByField].toDate()).getTime() : 0;
                                } catch (err) {
                                }
                            }
                            function parseAmount(value) {
                                const cleanedValue = String(value)
                                    .replace(/[^0-9.-]/g, '')
                                    .replace(/(\d+)\.(?=\d{3}\b)/g, '$1');

                                return parseFloat(cleanedValue) || 0;
                            }
                            if (orderByField === 'amount') {
                                aValue = parseAmount(a[orderByField]);
                                bValue = parseAmount(b[orderByField]);
                            }
                            if (orderDirection === 'asc') {
                                return (aValue > bValue) ? 1 : -1;
                            } else {
                                return (aValue < bValue) ? 1 : -1;
                            }
                        });

                        const totalRecords = filteredRecords.length;
                        const paginatedRecords = filteredRecords.slice(start, start + length);

                        const formattedRecords = await Promise.all(paginatedRecords.map(async (childData) => {
                            return await buildHTML(childData);
                        }));

                        jQuery('#data-table_processing').hide();

                        callback({
                            draw: data.draw,
                            recordsTotal: totalRecords,
                            recordsFiltered: totalRecords,
                            data: formattedRecords
                        });

                    } catch (error) {
                        console.error("Error fetching data from Firestore:", error);
                        jQuery('#data-table_processing').hide();
                        callback({
                            draw: data.draw,
                            recordsTotal: 0,
                            recordsFiltered: 0,
                            data: []
                        });
                    }
                },
                order: [0, 'asc'],
                columnDefs: [
                    { orderable: false, targets: [2] },
                ],
                language: datatableLang,

            });
            function debounce(func, wait) {
                let timeout;
                const context = this;
                return function (...args) {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => func.apply(context, args), wait);
                };
            }
            $('#search-input').on('input', debounce(function () {
                const searchValue = $(this).val();
                if (searchValue.length >= 3) {
                    $('#data-table_processing').show();
                    table.search(searchValue).draw();
                } else if (searchValue.length === 0) {
                    $('#data-table_processing').show();
                    table.search('').draw();
                }
            }, 300));

        })


        function buildHTML(val) {

            var html = [];
            newdate = '';
            var id = val.id;
            route1 = '{{route("dynamic-notification.save",":id")}}'
            route1 = route1.replace(":id", id);
            var title = '';
            if (val.type == "booking_confirmed") {
                title = "{{trans('lang.booking_confirmed_notification')}}";
            } else if (val.type == "payment_successful") {
                title = "{{trans('lang.payment_successful_notification')}}";
            } else if (val.type == "feedback") {
                title = "{{trans('lang.feedback_notification')}}";
            } else if (val.type == "ride_completed") {
                title = "{{trans('lang.ride_completed_notification')}}";
            } else if (val.type == "ride_arrive") {
                title = "{{trans('lang.ride_arrive_notification')}}";
            }
            html.push('<td>' + val.subject + '</td>');
            html.push('<td>' + val.message + '</td>');
            html.push('<span class="action-btn"><i class="text-dark fs-12 fa-solid fa fa-info" data-toggle="tooltip" title="' + title + '" aria-describedby="tippy-3"></i><a href="' + route1 + '"><i class="fa fa-edit"></i></a></span>');

            return html;
        }

    </script>


@endsection
