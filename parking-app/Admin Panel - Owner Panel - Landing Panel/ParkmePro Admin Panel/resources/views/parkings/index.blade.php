@extends('layouts.app')



@section('content')

<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">{{trans('lang.parking_plural')}}</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">{{trans('lang.dashboard')}}</a></li>
                <li class="breadcrumb-item active">{{trans('lang.parking_list')}}</li>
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
                        <span class="icon mr-3"><img src="{{ asset('images/parking.png') }}"></span>
                        <h3 class="mb-0">{{trans('lang.parking_plural')}}</h3>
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
                            <h3 class="text-dark-2 mb-2 h4">{{trans('lang.parking_list')}}</h3>
                            <p class="mb-0 text-dark-2">{{trans('lang.parking_table_text')}}</p>
                        </div>
                        <div class="card-header-right d-flex align-items-center">
                            <div class="card-header-btn mr-3"> 
                                <a class="btn-primary btn rounded-full" href="{!! route('parking-list.save') !!}"><i class="mdi mdi-plus mr-2"></i>{{trans('lang.parking_create')}}</a>
                            </div>
                        </div>             
                        </div>
                        <div class="card-body">
                                <div class="table-responsive m-t-10">
                                    <table id="parkingTable"
                                        class="display nowrap table table-hover table-striped table-bordered table table-striped"
                                        cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            
                                            <th class="delete-all"><input type="checkbox" id="is_active"><label class="col-3 control-label" for="is_active"><a id="deleteAll"
                                            class="do_not_delete" href="javascript:void(0)"><i class="mdi mdi-delete"></i> {{trans('lang.all')}}</a></label></th>
                                        

                                            <th>{{trans('lang.parking_info')}}</th>

                                            <th>{{trans('lang.owner')}}</th>

                                            <th>{{trans('lang.address')}}</th>

                                            <th>{{trans('lang.dashboard_total_orders')}}</th>

                                            <th>{{trans('lang.status')}}</th>

                                            <th>{{trans('lang.actions')}}</th>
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

    



@endsection



@section('scripts')



    <script type="text/javascript">

        var database = firebase.firestore();

       

        var defaultImg = "{{ asset('/images/default_user.png') }}";

        var deleteMsg = "{{trans('lang.delete_alert')}}";

        var deleteSelectedRecordMsg = "{{trans('lang.selected_delete_alert')}}";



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

        var fieldConfig='';



        var refData = database.collection('parkings');

        var refUser = database.collection('users');

        $(document).ready(function () {



            jQuery("#overlay").show(); 

            fieldConfig={
            columns: [
                {key: 'name',header: "{{trans('lang.parking_name')}}"},
                {key: 'ownerName',header: "{{trans('lang.owner')}}"},
                {key: 'address',header: "{{trans('lang.address')}}"},
                {key: 'totalBookings',header: "{{trans('lang.dashboard_total_orders')}}"},
            ],
            fileName: "{{trans('lang.parking_table')}}",
        };

           

            const table = $('#parkingTable').DataTable({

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

                    

                    const orderableColumns =  ['', 'name', 'ownerName','address', 'totalBookings', '',''] ; 

                

                    const orderByField = orderableColumns[orderColumnIndex]; 



                    if (searchValue.length >= 3 || searchValue.length === 0) {

                        $('#overlay').show();

                    }



                    await refData.get().then(async function (querySnapshot) {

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

                        let ownerNames = [];




                        const userDocs = await refUser.get();

                        userDocs.forEach(doc => {

                            ownerNames[doc.id] = doc.data().fullName;

                        });



                        

                        await Promise.all(querySnapshot.docs.map(async (doc) => {

                            let childData = doc.data();

                            childData.id = doc.id; 

                            childData.totalBookings = await database.collection('booked_parking_order').where('parkingId', '==', childData.id).get().then(snapshot => snapshot.size);             

                            childData.ownerName = ownerNames[childData.userId] || '' ;               

                            if (searchValue) {

                               

                                if (

                                    (childData.name && childData.name.toString().toLowerCase().includes(searchValue)) ||

                                    (childData.ownerName && childData.ownerName.toString().toLowerCase().includes(searchValue))

                                    || (childData.address && childData.address.toString().toLowerCase().includes(searchValue)) 

                                ) {

                                    filteredRecords.push(childData);

                                }

                            } else {

                                filteredRecords.push(childData);

                            }

                        }));



                        

                        filteredRecords.sort((a, b) => {

                            let aValue = a[orderByField] ? a[orderByField].toString().toLowerCase().trim() : '' ;

                            let bValue = b[orderByField] ? b[orderByField].toString().toLowerCase().trim() : '';                       

                                                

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

                            filteredData:filteredRecords,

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

                order: [2,'asc'],

                columnDefs: [

                    {

                        orderable: false,

                        targets: [0, 5, 6],

                    },                  



                ],

               "language": datatableLang,
                dom: 'lfrtipB',
                buttons: [
                    {
                        extend: 'collection',
                        text: '<i class="mdi mdi-cloud-download"></i> {{trans("lang.export_as")}}',
                        className: 'btn btn-info',
                        buttons: [
                            {
                                extend: 'excelHtml5',
                                text: '{{trans("lang.export_excel")}}',
                                action: function(e,dt,button,config) {
                                    exportData(dt,'excel',fieldConfig);
                                }
                            },
                            {
                                
                                extend: 'pdfHtml5',
                                text: '{{trans("lang.export_pdf")}}',
                                action: function(e,dt,button,config) {
                                
                                    exportData(dt,'pdf',fieldConfig);
                                }
                            },
                            {
                                extend: 'csvHtml5',
                                text: '{{trans("lang.export_csv")}}',
                                action: function(e,dt,button,config) {
                                    exportData(dt,'csv',fieldConfig);
                                }
                            }
                        ]
                    }
                ],
                initComplete: function() {
                    $(".dataTables_filter").append($(".dt-buttons").detach());
                    $('.dataTables_filter input').attr('placeholder','Search here...').attr('autocomplete','new-password').val('');
                    $('.dataTables_filter label').contents().filter(function() {
                        return this.nodeType===3;
                    }).remove();
                }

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

            var id = val.id;

            var user_id = val.userId;

            var parking_view = '{{route("parking-list.show",":id")}}';

            parking_view = parking_view.replace(':id', val.id);

            var route1 = '{{route("parking-list.save",":id")}}';

            route1 = route1.replace(':id', id);



            html.push('<td class="delete-all"><input type="checkbox" id="is_open_' + id + '" class="is_open" dataId="' + id + '"><label class="col-3 control-label"\n' +

                'for="is_open_' + id + '" ></label></td>');

            id = id.substring(0, 7);

            if (val.images == '' || val.images == null) {



                html.push('<img class="rounded" style="width:50px" src="' + defaultImg + '" alt="image">'+'<a href="' + parking_view + '">' + val.name + '</a>');

            } else {

                html.push('<img class="rounded" style="width:50px" src="' + val.images + '" alt="image">'+'<a href="' + parking_view + '">' + val.name + '</a>');

            }


            if (val.userId) {

                if(val.ownerName != ''){

                    var customer_view = '{{route("users.view",":id")}}';

                    customer_view = customer_view.replace(':id', val.userId);

                    html.push('<td class="redirecttopage user_name_' + val.id + '"><a href="' + customer_view + '">' + val.ownerName + '</a></td>');

                } else {

                    html.push('<td class="redirecttopage user_name_' + val.id + '">' + '{{trans("lang.unknown_user")}}' + '</td>');

                }

            } else {

                html.push('<td class="redirecttopage user_name_' + val.id + '"></td>');

            }



            html.push(val.address);

            var bookings_view = '{{route("parking-bookings",":id")}}';

            bookings_view = bookings_view.replace(':id', val.id);

            html.push('<td class="redirecttopage booking_' + val.id + '"><a href="' + bookings_view + '">' + val.totalBookings + '</a></td>');



            if (val.isEnable) {

                html.push('<label class="switch"><input type="checkbox" checked id="' + val.id + '" name="isActive"><span class="slider round"></span></label></td>');

            } else {

                html.push('<td><label class="switch"><input type="checkbox" id="' + val.id + '" name="isActive"><span class="slider round"></span></label></td>');

            }



            html.push('<span class="action-btn"><a href="' + parking_view + '"><i class="mdi mdi-eye"></i></a><a href="' + route1 + '"><i class="mdi mdi-lead-pencil"></i></a><a id="' + val.id + '" class="delete-btn" href="javascript:void(0)" name="parking-delete"><i class="mdi mdi-delete"></i></a></span>');

            return html;

            

        }



        $("#is_active").click(function () {

            $("#parkingTable .is_open").prop('checked', $(this).prop('checked'));



        });



        $("#deleteAll").click(function () {

            if ($('#parkingTable .is_open:checked').length) {

                if (confirm("{{trans('lang.selected_delete_alert')}}")) {

                    jQuery("#overlay").show();

                    var deleteCount = 0;

                    var totalCount = $('#parkingTable .is_open:checked').length;

                    $('#parkingTable .is_open:checked').each(async function () {

                        var dataId = $(this).attr('dataId');

                        await deleteDocumentWithImage('parkings', dataId, 'image');

                            deleteCount++;  

                            if (deleteCount === totalCount) {                                

                                window.location.reload();

                            } 

                    });

                }

            } else {

                alert("{{trans('lang.select_delete_alert')}}");

            }

        });



        $(document).on("click", "a[name='parking-delete']", async function (e) {

            var id = this.id;

            await deleteDocumentWithImage('parkings', id, 'image');

            window.location.href = '{{ url()->current() }}';

        });



        $(document).on("click", "input[name='isActive']", function (e) {

            var ischeck = $(this).is(':checked');

            var id = this.id;

            database.collection('parkings').doc(id).update({'isEnable': ischeck ? true : false}).then(function (result) {

            });

        });



    </script>



@endsection

