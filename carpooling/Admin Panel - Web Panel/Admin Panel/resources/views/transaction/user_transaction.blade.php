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

            <div class="row">

                <div class="col-12">

                    <div class="card">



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





                                        <th>{{trans('lang.id')}}</th>

                                        <th>{{trans('lang.user_name')}}</th>

                                        <th>{{trans('lang.payment_method')}}</th>

                                        <th>{{trans('lang.total_amount')}}</th>

                                        <th>{{trans('lang.note')}}</th>

                                        <th>{{trans('lang.date')}}</th>

                                        <th>{{trans('lang.actions')}} </th>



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



        var append_list = '';



        var deleteMsg = "{{trans('lang.delete_alert')}}";

        var deleteSelectedRecordMsg = "{{trans('lang.selected_delete_alert')}}";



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



                    const orderableColumns = ['id','userName','paymentType','amount','note','createdDate',''];



                    const orderByField = orderableColumns[orderColumnIndex];



                    if (searchValue.length >= 3 || searchValue.length === 0) {

                        $('#overlay').show();

                    }



                    try {

                        const querySnapshot = await ref.get();

                        if (!querySnapshot || querySnapshot.empty) {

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



                            if (childData.userId)

                                var userName = await payoutuserfunction(childData.userId);



                            childData.rideExist=await checkRideExist(childData.transactionId);

                            childData.userName = userName ? userName : '{{trans("lang.unknown_user")}}';

                            var date = '';

                            var time = '';

                            if (childData.hasOwnProperty("createdDate") && childData.createdDate != '') {

                                try {

                                    date = childData.createdDate.toDate().toDateString();

                                    time = childData.createdDate.toDate().toLocaleTimeString('en-US');

                                } catch (err) {



                                }

                            }

                            var createdDate = date + ' ' + time ;



                            if (searchValue) {

                                if (

                                    (childData.id && childData.id.toLowerCase().includes(searchValue)) ||

                                    (childData.userName && childData.userName.toLowerCase().includes(searchValue)) ||

                                    (childData.paymentType && childData.paymentType.toLowerCase().includes(searchValue)) ||

                                    (childData.amount && childData.amount.toLowerCase().includes(searchValue)) ||

                                    (childData.note && childData.note.toLowerCase().includes(searchValue)) ||

                                    (createdDate && createdDate.toString().toLowerCase().indexOf(searchValue) > -1)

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

                        jQuery('#overlay').hide();



                        callback({

                            draw: data.draw,

                            recordsTotal: totalRecords,

                            recordsFiltered: totalRecords,

                            data: formattedRecords

                        });



                    } catch (error) {

                        console.error("Error fetching data from Firestore:", error);

                        jQuery('#overlay').hide();

                        callback({

                            draw: data.draw,

                            recordsTotal: 0,

                            recordsFiltered: 0,

                            data: []

                        });

                    }

                },

                order: [5, 'desc'],

                columnDefs: [

                    {

                        targets: 5,

                        type: 'date',

                        render: function (data) {

                            return data;

                        }

                    },

                    {orderable: false, targets: [2, 6]},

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

            var id = val.userId;

            var route1 = '{{route("users.view", ":id")}}';

            route1 = route1.replace(':id', id);



            html.push('<td>' + val.id + '</td>');



            if (val.userName) {

                html.push('<td><a class="user_role_' + val.userId + '" href="' + route1 + '">' + val.userName + '</a></td>')

            } else {

                html.push('<td></td>');

            }



            var paymentType = '';

            paymentType = paymentType + '<td>';

            if(val.paymentType == "FlutterWave"){

                paymentType = paymentType + '<img src="{{ asset("/images/flutter_wave.png") }}">';

            }else if(val.paymentType == "MercadoPago"){

                paymentType = paymentType + '<img src="{{ asset("/images/marcado_pago.png") }}">';

            }else if(val.paymentType == "PayStack"){

                paymentType = paymentType + '<img src="{{ asset("/images/paystack.png") }}">';

            }else if(val.paymentType == "PayFast"){

                paymentType = paymentType + '<img src="{{ asset("/images/payfast.png") }}">';

            }else if(val.paymentType == "Paypal"){

                paymentType = paymentType + '<img src="{{ asset("/images/paypal.png") }}">';

            }else if(val.paymentType == "RazorPay"){

                paymentType = paymentType + '<img src="{{ asset("/images/razorepay.png") }}">';

            }else if(val.paymentType == "Stripe"){

                paymentType = paymentType + '<img src="{{ asset("/images/stripe.png") }}">';

            } else if (val.paymentType == "Cash") {
                paymentType = paymentType + '<img src="{{ asset("/images/cash.png") }}">';
            } else if (val.paymentType == "wallet") {
                paymentType = paymentType + '<img src="{{ asset("/images/wallet.png") }}">';
            } else if (val.paymentType == "Wallet") {
                paymentType = paymentType + '<img src="{{ asset("/images/wallet.png") }}">';
            } else if (val.paymentType == "MidTrans") {
                paymentType = paymentType + '<img src="{{ asset("/images/midtrans.png") }}">';
            } else if (val.paymentType == "Xendit") {
                paymentType = paymentType + '<img src="{{ asset("/images/xendit.png") }}">';
            } else if (val.paymentType == "OrangePay") {
                paymentType = paymentType + '<img src="{{ asset("/images/orangepay.png") }}">';
            } else{
                paymentType = paymentType + '<span class="badge badge-info py-2 px-3" style="text-transform: capitalize;">' + val.paymentType + '</span>';

            }

            paymentType = paymentType + '</td>';

            html.push(paymentType);

            if (val.amount.charAt(0) == "-") {

                amount = Math.abs(val.amount);

                if (symbolAtRight) {

                    amount = parseFloat(amount).toFixed(decimal_degits) + currentCurrency;

                } else {

                    amount = currentCurrency + parseFloat(amount).toFixed(decimal_degits);

                }

                html.push('<td><span class="text-danger">(-' + amount + ')</span></td>');

            } else {

                if (symbolAtRight) {

                    amount = parseFloat(val.amount).toFixed(decimal_degits) + currentCurrency;

                } else {

                    amount = currentCurrency + parseFloat(val.amount).toFixed(decimal_degits);

                }

                html.push('<td><span class="text-success">(' + amount + ')</span></td>');

            }

            html.push('<td>' + val.note + '</td>');

            if (val.hasOwnProperty("createdDate")) {

                var date = val.createdDate.toDate().toDateString();

                var time = val.createdDate.toDate().toLocaleTimeString('en-US');

                html.push('<td class="dt-time">' + date + ' ' + time + '</td>');

            } else {

                html.push('<td></td>');

            }

            var trroute1 = '{{route("rides.show", ":id")}}';

            trroute1 = trroute1.replace(':id', val.transactionId);

            if(val.rideExist){

                html.push('<span class="action-btn"><a href="' + trroute1 + '"><i class="fa fa-eye" aria-hidden="true"></i></a></span>');

            }else{

                html.push('<td></td>');

            }

            return html;

        }



        async function payoutuserfunction(user) {

            var payoutuser = '';

            await database.collection('users').where("id", "==", user).get().then(async function (snapshotss) {

                if (snapshotss.docs[0]) {

                    var user_data = snapshotss.docs[0].data();

                    payoutuser = user_data.firstName+' '+user_data.lastName;

                }

            });

            return payoutuser;

        }



     async function checkRideExist(rideId){

        var rideExist=false;

        await database.collection('booking').where('id','==',rideId).get().then(async function(snapshots){

            if(snapshots.docs.length>0){

                rideExist=true;

            }

        })

        return rideExist;

     }

    </script>



@endsection

