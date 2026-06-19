@extends('layouts.app')

@section('content')

<div class="page-wrapper">

    <div class="row page-titles">

        <div class="col-md-5 align-self-center">

            <h3 class="text-themecolor">{{trans('lang.payout_request')}}</h3>

        </div>

        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">{{trans('lang.dashboard')}}</a></li>
                <li class="breadcrumb-item active">{{trans('lang.payout_request')}}</li>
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
                            <span class="icon mr-3"><img src="{{ asset('images/payment.png') }}"></span>
                            <h3 class="mb-0">{{trans('lang.payout_request')}}</h3>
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
                                <h3 class="text-dark-2 mb-2 h4">{{trans('lang.payout_request')}}</h3>
                                <p class="mb-0 text-dark-2">{{trans('lang.payout_request_table_text')}}</p>
                            </div>
                            
                        </div>
                       
                        <div class="card-body">

                            <div id="data-table_processing" class="dataTables_processing panel panel-default"
                                style="display: none;">{{trans('lang.processing')}}
                            </div>


                            <div class="table-responsive m-t-10">
                                <table id="payoutTable"
                                    class="display nowrap table table-hover table-striped table-bordered table table-striped"
                                    cellspacing="0" width="100%">

                                    <thead>


                                        <tr>
                                        <th class="delete-all"><input type="checkbox" id="is_active"><label

                                            class="col-3 control-label" for="is_active"><a id="deleteAll"

                                                class="do_not_delete" href="javascript:void(0)"><i

                                                    class="mdi mdi-delete"></i>

                                                {{trans('lang.all')}}</a></label></th>
                                        <th>{{ trans('lang.id')}}</th>
                                        <th>{{ trans('lang.user')}}</th>
                                        <th>{{trans('lang.amount')}}</th>
                                        <th>{{trans('lang.note')}}</th>
                                        <th>{{trans('lang.drivers_payout_paid_date')}}</th>
                                        <th>{{trans('lang.status')}}</th>
                                        <th>{{trans('lang.admin_note')}}</th>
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



    <div class="modal fade" id="bankdetailsModal" tabindex="-1" role="dialog" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered location_modal">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title locationModalTitle">{{trans('lang.bankdetails')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <form class="">

                        <div class="form-row">

                            <input type="hidden" name="userId" id="userId">

                            <div class="form-group row">

                                <div class="form-group row width-100">
                                    <label class="col-12 control-label">{{
                                    trans('lang.bank_name')}}</label>
                                    <div class="col-12">
                                        <input type="text" name="bank_name" class="form-control" id="bankName">
                                    </div>
                                </div>

                                <div class="form-group row width-100">
                                    <label class="col-12 control-label">{{
                                    trans('lang.branch_name')}}</label>
                                    <div class="col-12">
                                        <input type="text" name="branch_name" class="form-control" id="branchName">
                                    </div>
                                </div>

                                <div class="form-group row width-100">
                                    <label class="col-4 control-label">{{
                                    trans('lang.holder_name')}}</label>
                                    <div class="col-12">
                                        <input type="text" name="holer_name" class="form-control" id="holderName">
                                    </div>
                                </div>

                                <div class="form-group row width-100">
                                    <label class="col-12 control-label">{{
                                    trans('lang.account_number')}}</label>
                                    <div class="col-12">
                                        <input type="text" name="account_number" class="form-control"
                                               id="accountNumber">
                                    </div>
                                </div>

                                <div class="form-group row width-100">
                                    <label class="col-12 control-label">{{
                                    trans('lang.other_information')}}</label>
                                    <div class="col-12">
                                        <input type="text" name="other_information" class="form-control"
                                               id="otherDetails">
                                    </div>
                                </div>

                            </div>

                        </div>

                    </form>

                    <div class="modal-footer">

                        <a class="btn btn-primary edit-form-btn acceptBtn" href="javascript:void(0)">{{trans("lang.accept")}}</a>
                        <a name="reject-request" class="btn btn-primary rejectBtn" href="javascript:void(0)"
                           data-toggle="modal" data-target="#reasonModal">{{trans("lang.reject")}}</a>

                    </div>
                </div>
            </div>

        </div>

    </div>
    <div class="modal fade" id="reasonModal" tabindex="-1" role="dialog" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered location_modal">

            <div class="modal-content">

                <div class="modal-header">

                    <h5 class="modal-title locationModalTitle">{{trans('lang.reason')}}</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>

                </div>

                <div class="modal-body">

                    <form class="">

                        <div class="form-row">

                            <div class="form-group row">

                                <div class="form-group row width-100">

                                    <div class="col-12">
                                        <label
                                            class="col-12 control-label">{{trans('lang.reason_for_rejection')}}</label>
                                        <input type="text" name="reason" class="form-control" id="reason">
                                        <input type="text" name="ride_id" class="form-control" id="ride_id" hidden>
                                        <input type="text" name="user_id" class="form-control" id="user_id" hidden>
                                        <input type="text" name="price_add" class="form-control" id="price_add" hidden>
                                    </div>
                                </div>

                            </div>

                        </div>


                        <div class="modal-footer">
                            <button type="button" class="btn btn-primary save_reason">{{trans('submit')}}</button>
                            <button type="button" class="btn btn-primary" data-dismiss="modal"
                                    aria-label="Close">{{trans('close')}}</a>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

@endsection


@section('scripts')

    <script>

        var database = firebase.firestore();

        var refData = database.collection('withdrawal_history');

        var ref = refData.orderBy('createdDate', 'desc');
        
        var currentCurrency = '';

        var currencyAtRight = false;
        var decimal_degits = 0;

        var refCurrency = database.collection('currency').where('enable', '==', true);

        refCurrency.get().then(async function (snapshots) {

            var currencyData = snapshots.docs[0].data();

            currentCurrency = currencyData.symbol;

            currencyAtRight = currencyData.symbolAtRight;

            currencyAtRight = currencyData.symbolAtRight;

            if (currencyData.decimalDigits) {
                decimal_degits = currencyData.decimalDigits;
            }


        });
        var refUser = database.collection('users');

        $(document).ready(function () {

            jQuery("#overlay").show();
            const table = $('#payoutTable').DataTable({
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
                    
                    const orderableColumns =  ['','payoutId', 'name', 'amount','note', 'paidDate', 'paymentStatus','adminNote', ''] ; 
                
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
                            childData.payoutId = id;
                            childData.name = ownerNames[childData.userId] || '' ;    
                           
                            if (searchValue) {
                                var date = '';
                                var time = '';
                                if (childData.hasOwnProperty("paidDate")) {
                                    try {
                                        date = childData.paidDate.toDate().toDateString();
                                        time = childData.paidDate.toDate().toLocaleTimeString('en-US');
                                    } catch (err) {
                                    }
                                }
                                var paidDate = date + ' ' + time;
                                if (
                                    (childData.name && childData.name.toString().toLowerCase().includes(searchValue)) || (childData.payoutId && childData.payoutId.toString().toLowerCase().includes(searchValue)) || 
                                    (childData.amount && childData.amount.toString().toLowerCase().includes(searchValue))
                                    || (childData.note && childData.note.toString().toLowerCase().includes(searchValue)) || (childData.paymentStatus && childData.paymentStatus.toString().toLowerCase().includes(searchValue)) || (childData.adminNote && childData.adminNote.toString().toLowerCase().includes(searchValue)) || (paidDate && paidDate.toString().toLowerCase().indexOf(searchValue) > -1)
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
                            if (orderByField === 'paidDate') {
                                aValue = a[orderByField] ? new Date(a[orderByField].toDate()).getTime() : 0;
                                bValue = b[orderByField] ? new Date(b[orderByField].toDate()).getTime() : 0;
                            }if (orderByField === 'amount') {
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
                order: [[5,'desc']],
                columnDefs: [
                    {orderable: false,targets: [0,8]},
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

        $(document.body).on('click', '.redirecttopage', function () {
            var url = $(this).attr('data-url');
            window.location.href = url;
        });

        async function buildHTML(val) {
            var html = []; 
             
            html.push('<td class="delete-all"><input type="checkbox" id="is_open_'+val.id+'" class="is_open" dataId="'+val.id+'"><label class="col-3 control-label"\n'+

            'for="is_open_'+val.id+'" ></label></td>');
            html.push(val.payoutId);
            if (val.name != '') {
                var routeuser = '{{route("users.view",":id")}}';
                routeuser = routeuser.replace(':id', val.userId);
                html.push('<span class="user_' + val.userId + ' redirecttopage">' + '<a href="' + routeuser + '" class="redirecttopage">' + val.name + '</a>' + '</span>');
            } else {
                html.push('<span class="user_' + val.userId + '">' + '{{trans("lang.unknown_user")}}' + '</span>');
            }

            if (currencyAtRight) {
                html.push((parseFloat(val.amount).toFixed(decimal_degits)) + '' + currentCurrency );
            } else {
                html.push(currentCurrency + '' + (parseFloat(val.amount).toFixed(decimal_degits)));
            }
            var date = val.createdDate.toDate().toDateString();

            var time = val.createdDate.toDate().toLocaleTimeString('en-US');

            html.push(val.note);

            html.push('<span class="dt-time">' + date + ' ' + time + '</span>');

            if (val.paymentStatus) {
                if (val.paymentStatus == "approved") {
                    html.push('<span  class="badge badge-success py-2 px-3">Approved</span>');
                } else if (val.paymentStatus == "pending") {
                    html.push('<span class="badge badge-warning py-2 px-3">Pending</span>');
                } else if (val.paymentStatus == "rejected") {
                    html.push('<span class="badge badge-danger py-2 px-3">Rejected</span>');
                }
            } else {
                html.push('');
            }

            if (val.adminNote) {
                html.push(val.adminNote);
            } else {
                html.push('');
            }
            var actionHtml = '';
            if (val.paymentStatus && val.paymentStatus == "pending") {
                actionHtml += '<span class="action-btn">';
                if (val.name != '') {
                    actionHtml += '<div class="user_not_found_' + val.id + '"><a id="' + val.id + '" data-price="' + val.amount + '" name="user_view" data-auth="' + val.userId + '" href="javascript:void(0)" data-toggle="modal" data-target="#bankdetailsModal"><i class="mdi mdi-eye"></i></a><a id="' + val.id + '" name="user_check" data-price="' + val.amount + '" data-auth="' + val.userId + '" href="javascript:void(0)" data-toggle="modal" data-target="#bankdetailsModal"><i class="mdi mdi-check" style="color:green"></i></a>' + '<a id="' + val.id + '" data-price="' + val.amount + '" name="reject-request" data-auth="' + val.userId + '" href="javascript:void(0)" data-toggle="modal" data-target="#reasonModal"><i class="mdi mdi-close" ></i></a></div></span>';
                }
            } else {
                actionHtml += '';
            }

            html.push(actionHtml);
            return html;
        }

        async function getuserBankDetails() {
            var userId = $('#userId').val();

            await database.collection('bank_details').where("userId", "==", userId).get().then(async function (snapshotss) {

                if (snapshotss.docs[0]) {
                    var user_data = snapshotss.docs[0].data();
                    if (user_data) {

                        $('#bankName').val(user_data.bankName);
                        $('#branchName').val(user_data.branchName);
                        $('#holderName').val(user_data.holderName);
                        $('#accountNumber').val(user_data.accountNumber);
                        $('#otherDetails').val(user_data.otherInformation);

                    }

                }
            });

        }

        $(document).on("click", "a[name='user_view']", function (e) {
            $('#bankName').val("");
            $('#branchName').val("");
            $('#holderName').val("");
            $('#accountNumber').val("");
            $('#otherDetails').val("");

            var id = this.id;
            var auth = $(this).attr('data-auth');
            var price = $(this).attr('data-price');
            $('#userId').val(auth);
            $('.acceptBtn').attr('data-auth', auth);
            $('.acceptBtn').attr('data-price', price);
            $('.acceptBtn').attr('id', id);
            $('.rejectBtn').attr('data-auth', auth);
            $('.rejectBtn').attr('data-price', price);
            $('.rejectBtn').attr('id', id);
            getuserBankDetails();

        });

        $(document).on("click", "a[name='user_check']", function (e) {
            var id = this.id;
            var fullname = $(this).attr('data-name');
            var auth = $(this).attr('data-auth');
            var price = $(this).attr('data-price');
            $('.acceptBtn').attr('data-auth', auth);
            $('.acceptBtn').attr('data-price', price);
            $('.acceptBtn').attr('id', id);
            $('.rejectBtn').attr('data-auth', auth);
            $('.rejectBtn').attr('data-price', price);
            $('.rejectBtn').attr('id', id);
            $('#userId').val(auth);


            getuserBankDetails();


        });

        $("#is_active").click(function() {
            $("#payoutTable .is_open").prop('checked',$(this).prop('checked'));
        });

        $("#deleteAll").click(function() {

            if($('#payoutTable .is_open:checked').length) {

                if(confirm("{{trans('lang.selected_delete_alert')}}")) {

                    jQuery("#overlay").show();

                    var deleteCount=0;

                    var totalCount=$('#payoutTable .is_open:checked').length;



                    $('#payoutTable .is_open:checked').each(function() {

                        var dataId=$(this).attr('dataId');

                        database.collection('withdrawal_history').doc(dataId).delete().then(function() {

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


        $(document).on("click", "a[name='reject-request']", function (e) {
            $('#bankdetailsModal').modal('hide');
            var id = this.id;
            var auth = $(this).attr('data-auth');
            var priceadd = $(this).attr('data-price');
            $('#ride_id').val(id);
            $('#user_id').val(auth);
            $('#price_add').val(priceadd);
        });

        $('.save_reason').click(function () {
            var id = $('#ride_id').val();
            var auth = $('#user_id').val();
            var priceadd = $('#price_add').val();
            var reason = $('#reason').val();
            jQuery("#overlay").show().html("{{trans('lang.saving')}}");
            database.collection('users').where("id", "==", auth).get().then(function (resultuser) {
                if (resultuser.docs.length) {
                    var user = resultuser.docs[0].data();
                    var walletAmount = 0;
                    if (isNaN(user.walletAmount) || user.walletAmount == undefined) {
                        walletAmount = 0;
                    } else {
                        walletAmount = user.walletAmount;
                    }

                    price = parseFloat(walletAmount) + parseFloat(priceadd);
                    price = price.toString();
                    database.collection('withdrawal_history').doc(id).update({
                        'paymentStatus': 'rejected',
                        'adminNote': reason
                    }).then(function (result) {
                        database.collection('users').doc(user.id).update({'walletAmount': price}).then(function (result) {
                            window.location.href = '{{ url()->current() }}';
                        });
                    });

                } else {
                    alert('user not found.');
                }
            });
        });

        $('.acceptBtn').click(function () {

            var id = this.id;
            var auth = $(this).attr('data-auth');
            jQuery("#overlay").show().html("{{trans('lang.saving')}}");
            database.collection('withdrawal_history').doc(id).update({'paymentStatus': 'approved'}).then(function (result) {
                window.location.href = '{{ url()->current() }}';
            });
        });


    </script>


@endsection
