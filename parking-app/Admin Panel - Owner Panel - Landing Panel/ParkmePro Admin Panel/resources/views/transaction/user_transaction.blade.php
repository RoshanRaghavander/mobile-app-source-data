@extends('layouts.app')

@section('content')

<div class="page-wrapper">

    <div class="row page-titles">

        <div class="col-md-5 align-self-center">

            <h3 class="text-themecolor">{{trans('lang.users_wallet_transactions')}}</h3>

        </div>

        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">{{trans('lang.dashboard')}}</a></li>
                <li class="breadcrumb-item active">{{trans('lang.users_wallet_transactions')}}</li>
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
                            <span class="icon mr-3"><img src="{{ asset('images/wallet.png') }}"></span>
                            <h3 class="mb-0">{{trans('lang.users_wallet_transactions')}}</h3>
                            <span class="counter ml-3 total_count"></span>
                        </div>
                        <div class="d-flex top-title-right align-self-center">
                            <div class="select-box pl-3">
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
                                <h3 class="text-dark-2 mb-2 h4">{{trans('lang.users_wallet_transactions')}}</h3>
                                <p class="mb-0 text-dark-2">{{trans('lang.user_wallet_transaction_table_text')}}</p>
                            </div>
                            <div class="card-header-right d-flex align-items-center">
                                <div class="card-header-btn mr-3">
                                </div>
                            </div>
                        </div>
                       
                        <div class="card-body">

                            <div id="data-table_processing" class="dataTables_processing panel panel-default"
                                style="display: none;">{{trans('lang.processing')}}
                            </div>


                            <div class="table-responsive m-t-10">
                                <table id="userTable"
                                    class="display nowrap table table-hover table-striped table-bordered table table-striped"
                                    cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                     
                                        <th class="delete-all"><input type="checkbox" id="is_active"><label

                                            class="col-3 control-label" for="is_active"><a id="deleteAll"

                                                class="do_not_delete" href="javascript:void(0)"><i

                                                    class="mdi mdi-delete"></i>

                                                {{trans('lang.all')}}</a></label></th>
                                                <th>{{trans('lang.id')}}</th>
                                                <th>{{trans('lang.user_name')}}</th>
                                                <th>{{trans('lang.payment_method')}}</th>
                                                <th>{{trans('lang.total_amount')}}</th>
                                                <th>{{trans('lang.note')}}</th>
                                                <th>{{trans('lang.date')}}</th>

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

        var symbolAtRight = false;
        var ref = database.collection('wallet_transaction').orderBy('createdDate', 'desc');
        var refCurrency = database.collection('currency').where('enable', '==', true).limit('1');
        refCurrency.get().then(async function (snapshots) {
            var currencyData = snapshots.docs[0].data();
            currentCurrency = currencyData.symbol;
            decimal_degits = currencyData.decimalDigits;

            if (currencyData.symbolAtRight) {
                symbolAtRight = true;
            }
        });
        

        var deleteMsg = "{{trans('lang.delete_alert')}}";
        var deleteSelectedRecordMsg = "{{trans('lang.selected_delete_alert')}}";
        var refUser = database.collection('users');

        $(document).ready(function () {
            $(document.body).on('click', '.redirecttopage', function () {
                var url = $(this).attr('data-url');
                window.location.href = url;
            });
            jQuery("#overlay").show();
           
            const table = $('#userTable').DataTable({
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
                    
                    const orderableColumns =  ['','transId', 'userName', '','amount', 'note', 'createdDate',] ; 
                
                    const orderByField = orderableColumns[orderColumnIndex]; 

                    if (searchValue.length >= 3 || searchValue.length === 0) {
                        $('#overlay').show();
                    }

                    await ref.get().then(async function (querySnapshot) {
                        if (querySnapshot.empty) {
                            $(".total_count").text(0);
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
                            
                            var id = childData.id.substring(0,7); 
                            childData.transId = id;
                            childData.userName = ownerNames[childData.userId] || '' ;    
                           
                            if (searchValue) {
                                var date = '';
                                var time = '';
                                if (childData.hasOwnProperty("createdDate")) {
                                    try {
                                        date = childData.createdDate.toDate().toDateString();
                                        time = childData.createdDate.toDate().toLocaleTimeString('en-US');
                                    } catch (err) {
                                    }
                                }
                                var createdDate = date + ' ' + time;
                                if (
                                    (childData.userName && childData.userName.toString().toLowerCase().includes(searchValue)) || (childData.transId && childData.transId.toString().toLowerCase().includes(searchValue)) || 
                                    (childData.amount && childData.amount.toString().toLowerCase().includes(searchValue))
                                    || (childData.note && childData.note.toString().toLowerCase().includes(searchValue)) || (createdDate && createdDate.toString().toLowerCase().indexOf(searchValue) > -1)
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
                            if (orderByField === 'createdDate') {
                                aValue = a[orderByField] ? new Date(a[orderByField].toDate()).getTime() : 0;
                                bValue = b[orderByField] ? new Date(b[orderByField].toDate()).getTime() : 0;
                            }else if (orderByField === 'amount') {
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
                        $(".total_count").text(totalRecords);

                        const paginatedRecords = filteredRecords.slice(start, start + length);
                    
                        await Promise.all(paginatedRecords.map(async (childData) => {
                            var getData = await buildHTML(childData);
                            
                            records.push(getData);
                        }));

                        console.log("Records fetched:", records.length);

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

                order: [[4,'asc']],
                columnDefs: [
                    {orderable: false,targets: [0,3]},
                ],
                
    
                "language": {
                    "zeroRecords": "{{trans("lang.no_record_found")}}",
                    "emptyTable": "{{trans("lang.no_record_found")}}",
                    "processing": "" 
                },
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
            html.push('<td class="delete-all"><input type="checkbox" id="is_open_'+val.id+'" class="is_open" dataId="'+val.id+'"><label class="col-3 control-label"\n'+

            'for="is_open_'+val.id+'" ></label></td>');
            var id = val.userId;
            var route1 = '{{route("users.view",":id")}}';
            route1 = route1.replace(':id', id);
            var trroute1 = '';
            trroute1 = trroute1.replace(':id', id);           
            html.push(val.transId);
            if (val.userId) {
                if (val.userName != '') {
                    html.push('<a class="user_role_' + val.userId + '" href="' + route1 + '">' + val.userName + '</a>');
                } else {
                    html.push('{{trans("lang.unknown_user")}}');
                }
            } else {
                html.push('');
            }
            var paymentIMG = await getPaymentImage(val.paymentType, val.id);
            html.push('<span class="payment_method_' + val.id + '"><img style="width:100px" src="' + paymentIMG + '" alt="image"></span>');
            if (val.amount.charAt(0) == "-") {
                amount = Math.abs(val.amount);
                if (symbolAtRight) {
                    amount = parseFloat(amount).toFixed(decimal_degits) + currentCurrency;
                } else {
                    amount = currentCurrency + parseFloat(amount).toFixed(decimal_degits);
                }
                html.push('<span class="text-danger">(-' + amount + ')</span>');
            } else {
                if (symbolAtRight) {
                    amount = parseFloat(val.amount).toFixed(decimal_degits) + currentCurrency;
                } else {
                    amount = currentCurrency + parseFloat(val.amount).toFixed(decimal_degits);
                }
                html.push('<span class="text-success">(' + amount + ')</span>');
            }
            html.push(val.note);
            if (val.hasOwnProperty("createdDate")) {
                var date = val.createdDate.toDate().toDateString();
                var time = val.createdDate.toDate().toLocaleTimeString('en-US');
                html.push('<span class="dt-time">' + date + ' ' + time + '</span>');
            } else {
                html.push('');
            }
            return html;
        }

        $("#is_active").click(function() {
            $("#userTable .is_open").prop('checked',$(this).prop('checked'));
        });

        $("#deleteAll").click(function() {

            if($('#userTable .is_open:checked').length) {

                if(confirm("{{trans('lang.selected_delete_alert')}}")) {

                    jQuery("#overlay").show();

                    var deleteCount=0;

                    var totalCount=$('#userTable .is_open:checked').length;



                    $('#userTable .is_open:checked').each(function() {

                        var dataId=$(this).attr('dataId');

                        database.collection('wallet_transaction').doc(dataId).delete().then(function() {

                            deleteCount++;

                            if(deleteCount===totalCount) {

                                setTimeout(function() {

                                    window.location.reload();

                                },100);

                            }

                        }).catch(function(error) {

                            console.error("Error deleting document: ",error);

                        });



                    });



                }

            } else {

                alert("{{trans('lang.select_delete_alert')}}");

            }

        });

        async function getPaymentImage(paymentType, id) {
            var img = '';
            paymentType = paymentType.charAt(0).toUpperCase() + paymentType.slice(1);

            await database.collection('settings').doc('payment').get().then(async function (snapshots) {
                var payment = snapshots.data();
                var payamentData = Object.values(payment).filter((data) => data.name == paymentType).map((filterData) => filterData)

                if (payamentData.length > 0) {
                    img = payamentData[0].image;
                } 
            });
            return img;
        }
    
    </script>

@endsection
