@extends('layouts.app')

@section('content')

<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">{{trans('lang.all_coupon_plural')}}</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">{{trans('lang.dashboard')}}</a></li>
                <li class="breadcrumb-item active">{{trans('lang.coupon_table')}}</li>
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
                        <span class="icon mr-3"><img src="{{ asset('images/coupon.png') }}"></span>
                        <h3 class="mb-0">{{trans('lang.all_coupon_plural')}}</h3>
                        <span class="counter ml-3 total_count"></span>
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
                            <h3 class="text-dark-2 mb-2 h4">{{trans('lang.coupon_table')}}</h3>
                            <p class="mb-0 text-dark-2">{{trans('lang.coupon_table_text')}}</p>
                        </div>
                        <div class="card-header-right d-flex align-items-center">
                            <div class="card-header-btn mr-3"> 
                                <a class="btn-primary btn rounded-full" href="{!! url('/coupons/save/0') !!}"><i class="mdi mdi-plus mr-2"></i>{{trans('lang.coupon_create')}}</a>
                            </div>
                        </div>             
                        </div>
                        <div class="card-body">
                                <div class="table-responsive m-t-10">
                                    <table id="taxTable"
                                        class="display nowrap table table-hover table-striped table-bordered table table-striped"
                                        cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            
                                            <th class="delete-all"><input type="checkbox" id="is_active"><label class="col-3 control-label" for="is_active"><a id="deleteAll"
                                            class="do_not_delete" href="javascript:void(0)"><i class="mdi mdi-delete"></i> {{trans('lang.all')}}</a></label></th>
                                        
                                            <th>{{trans('lang.coupon_title')}}</th>
                                            <th>{{trans('lang.coupon_code')}}</th>
                                            <th>{{trans('lang.coupon_type')}}</th>
                                            <th>{{trans('lang.coupon_discount')}}</th>
                                            <th>{{trans('lang.coupon_enable')}}</th>
                                            <th>{{trans('lang.privacy')}}</th>
                                            <th>{{trans('lang.coupon_validity')}}</th>
                                            <th>{{trans('lang.actions')}}</th>
                                        </tr>
                                        </thead>  
                                        <tbody id="append_list1">
                                        </tbody>
                                        
                                    </table>
                                </div>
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
        var offest = 1;
        var pagesize = 10;
        var end = null;
        var endarray = [];
        var start = null;
        var user_number = [];

        var ref = database.collection('coupon').orderBy('title');

        var refCurrency = database.collection('currency').where('enable', '==', true).limit('1');

        var decimal_degits = 0;
        var symbolAtRight = false;
        var currentCurrency = '';
        refCurrency.get().then(async function (snapshots) {
            var currencyData = snapshots.docs[0].data();
            currentCurrency = currencyData.symbol;
            decimal_degits = currencyData.decimalDigits;

            if (currencyData.symbolAtRight) {
                symbolAtRight = true;
            }
        });
        var append_list = '';

        $(document).ready(function () {
            $(document.body).on('click', '.redirecttopage', function () {
                var url = $(this).attr('data-url');
                window.location.href = url;
            });
            var inx = parseInt(offest) * parseInt(pagesize);
            jQuery("#overlay").show();

            const table = $('#taxTable').DataTable({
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
                    
                    const orderableColumns =  ['', 'title', 'code','type', 'amount', '','','validity',''] ; 
                
                    const orderByField = orderableColumns[orderColumnIndex]; 

                    if (searchValue.length >= 3 || searchValue.length === 0) {
                        $('#overlay').show();
                    }

                    await ref.get().then(async function (querySnapshot) {
                        if (querySnapshot.empty) {
                            $('.total_count').text(0); 
                            console.error("No data found in Firestore.");
                            $('#overlay').hide(); 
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
                                var date = '';
                                var time = '';
                                if (childData.hasOwnProperty("validity")) {
                                    try {
                                        date = childData.validity.toDate().toDateString();
                                        time = childData.validity.toDate().toLocaleTimeString('en-US');
                                    } catch (err) {
                                    }
                                }
                                var validity = date + ' ' + time;
                                if (
                                    (childData.title && childData.title.toString().toLowerCase().includes(searchValue)) ||
                                    (childData.code && childData.code.toString().toLowerCase().includes(searchValue)) || 
                                    (childData.amount && childData.amount.toString().toLowerCase().includes(searchValue)) ||
                                    (childData.validity && childData.validity.toString().toLowerCase().includes(searchValue)) || (validity && validity.toString().toLowerCase().indexOf(searchValue) > -1)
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
                            if (orderByField === 'amount') {
                                aValue = a[orderByField] ? parseInt(a[orderByField]) : 0;
                                bValue = b[orderByField] ? parseInt(b[orderByField]) : 0;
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
                            data: records 
                        });
                    }).catch(function (error) {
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
                order: [7,'desc'],
                columnDefs: [
                        {
                            targets: 7,
                            type: 'date',
                            render: function (data) {
                                return data;
                            }
                        },
                        {orderable: false, targets: [0, 5,6, 8]},
                ],
                "language": datatableLang,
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
            newdate = '';
            var id = val.id;
            var route1 = '{{route("coupons.save",":id")}}';
            route1 = route1.replace(':id', id);
            var trroute1 = '';
            trroute1 = trroute1.replace(':id', id);
            html.push('<td class="delete-all"><input type="checkbox" id="is_open_' + id + '" class="is_open" dataId="' + id + '"><label class="col-3 control-label"\n' +
                'for="is_open_' + id + '" ></label></td>');
           
            html.push('<td><a href="' + route1 + '">' + val.title + '</a></td>');           
            html.push('<td>' + val.code + '</td>');
            html.push('<td>' + (val.type.charAt(0).toUpperCase()) + val.type.slice(1) + '</td>');

            if (val.type == "fix") {
                var amount = parseFloat(val.amount);
                if (symbolAtRight) {
                    html.push('<td>' + amount.toFixed(decimal_degits) + currentCurrency + '</td>');

                } else {
                    html.push('<td>' + currentCurrency + amount.toFixed(decimal_degits) + '</td>');
                }
            } else {
                html.push('<td>' + val.amount + '%</td>');

            }

            if (val.enable) {
                html.push('<td><label class="switch"><input type="checkbox" checked id="' + val.id + '" name="isActive"><span class="slider round"></span></label></td>');
            } else {
                html.push('<td><label class="switch"><input type="checkbox" id="' + val.id + '" name="isActive"><span class="slider round"></span></label></td>');
            }
            if (val.isPublic) {
                html.push('<td><span class="badge badge-success py-2 px-3">{{trans("lang.public")}}</span></td>');
            } else {
                html.push('<td><span class="badge badge-danger py-2 px-3">{{trans("lang.private")}}</span></td>');
            }
           
            var date = '';
            var time = '';
            if (val.hasOwnProperty("validity")) {
                try {
                    date = val.validity.toDate().toDateString();
                    time = val.validity.toDate().toLocaleTimeString('en-US');
                } catch (err) {
                }
            }
            
            html.push('<td class="dt-time">' + date + ' '+time + '</td>');
            html.push('<span class="action-btn"><a href="' + route1 + '"><i class="mdi mdi-lead-pencil"></i></a><a id="' + val.id + '" class="delete-btn" name="tax-delete" href="javascript:void(0)"><i class="mdi mdi-delete"></i></a></span>');
            return html;
        }


        $("#is_active").click(function () {
            $("#taxTable .is_open").prop('checked', $(this).prop('checked'));
        });

        $("#deleteAll").click(function () {
            if ($('#taxTable .is_open:checked').length) {
                if (confirm("{{trans('lang.selected_delete_alert')}}")) {
                    jQuery("#overlay").show();
                    var deleteCount = 0;
                    var totalCount = $('#taxTable .is_open:checked').length;
                    $('#taxTable .is_open:checked').each(function () {
                        var dataId = $(this).attr('dataId');
                        database.collection('coupon').doc(dataId).delete({}).then(function () {
                            deleteCount++;  
                            if (deleteCount === totalCount) {                                
                                window.location.reload();
                            }
                        });
                    });
                } else {
                    return false;
                }
            } else {
                alert("{{trans('lang.select_delete_alert')}}");
            }
        });

        $(document).on("click", "input[name='isActive']", function (e) {
            var ischeck = $(this).is(':checked');
            var id = this.id;
            database.collection('coupon').doc(id).update({
                'enable': ischeck ? true : false
            }).then(function (result) {
            });
        });

        $(document).on("click", "a[name='tax-delete']", function (e) {
            if (confirm("{{trans('lang.delete_alert')}}")) {
                var id = this.id;
                jQuery("#overlay").show();
                database.collection('coupon').doc(id).delete({}).then(function (result) {
                    window.location.href = '{{ url()->current() }}';
                });
            } else {
                return false;
            }
        });
    </script>

@endsection
