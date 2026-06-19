@extends('layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor orderTitle">{{trans('lang.order_plural')}}</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">{{trans('lang.dashboard')}}</a></li>
                <li class="breadcrumb-item active">{{trans('lang.order_plural')}}</li>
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
                            <table id="orderTable"
                                class="display nowrap  table table-hover table-striped table-bordered table table-striped"
                                cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <?php if ((in_array('order.delete', json_decode(@session('user_permissions'))))) { ?>

                                        <th class="delete-all"><input type="checkbox" id="is_active"><label class="col-3 control-label" for="is_active"><a id="deleteAll" class="do_not_delete" href="javascript:void(0)"><i class="fa fa-trash"></i></a></label>
                                        </th>
                                        <?php } ?>
                                        <th>{{trans('lang.booking_id')}}</th>
                                        <th>{{trans('lang.publish_by')}}</th>
                                        <th>{{trans('lang.departure_date_time')}}</th>
                                        <th>{{trans('lang.created_at')}}</th>
                                        <th>{{trans('lang.publish')}}</th>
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

@endsection

@section('scripts')

<script type="text/javascript">
    var database = firebase.firestore();

    var user_permissions = '<?php echo @session('user_permissions') ?>';

    user_permissions = JSON.parse(user_permissions);

    var checkDeletePermission = false;
    if ($.inArray('order.delete', user_permissions) >= 0) {
        checkDeletePermission = true;
    }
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

    var refData = database.collection('booking').orderBy('createdAt', 'desc');
    var subject = '';
    var userRef = database.collection('users');
    $(document).ready(function () {

        jQuery('#search').hide();

        $(document.body).on('click', '.redirecttopage', function () {
            var url = $(this).attr('data-url');
            window.location.href = url;
        });

        jQuery("#overlay").show();
        const table = $('#orderTable').DataTable({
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

                const orderableColumns = (checkDeletePermission) ? ['', 'id', 'userName', 'departureDateTime', 'createdAt', '', 'status',''] : ['id', 'name', 'departureDateTime', 'createdAt', '', 'status',''];

                const orderByField = orderableColumns[orderColumnIndex];

                if (searchValue.length >= 3 || searchValue.length === 0) {
                    $('#overlay').show();
                }

                try {
                    const querySnapshot = await refData.get();
                    if (querySnapshot.empty) {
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
                    let userNames = {};

                    // Fetch user names
                    const userDocs = await userRef.get();
                    userDocs.forEach(doc => {
                        userNames[doc.id] = doc.data().firstName + ' ' + doc.data().lastName;
                    });

                    await Promise.all(querySnapshot.docs.map(async (doc) => {
                        let childData = doc.data();
                        childData.id = doc.id;
                        if(childData.hasOwnProperty('createdBy')){
                            childData.userName = userNames[childData.createdBy] || '';
                        }else{
                            childData.userName = '{{trans("lang.unknown_user")}}';
                        }
                        if (searchValue) {
                            var date = '';
                            var time = '';
                            if (childData.hasOwnProperty("createdAt") && childData.createdAt != '') {
                                try {
                                    date = childData.createdAt.toDate().toDateString();
                                    time = childData.createdAt.toDate().toLocaleTimeString('en-US');
                                } catch (err) {

                                }
                            }
                            var createdAt = date + ' ' + time ;
                            var dateDept = '';
                            var timeDept = '';
                            if (childData.hasOwnProperty("departureDateTime") && childData.departureDateTime != '') {
                                try {
                                    dateDept = childData.departureDateTime.toDate().toDateString();
                                    timeDept = childData.departureDateTime.toDate().toLocaleTimeString('en-US');
                                } catch (err) {

                                }
                            }
                            var departureDateTime = dateDept + ' ' + timeDept ;
                            if (
                                (childData.id && childData.id.toLowerCase().includes(searchValue)) ||
                                (childData.userName && childData.userName.toLowerCase().includes(searchValue)) ||
                                (childData.status && childData.status.toLowerCase().includes(searchValue)) ||
                                (departureDateTime && departureDateTime.toString().toLowerCase().indexOf(searchValue) > -1) ||
                                (departureDateTime && departureDateTime.toString().toLowerCase().indexOf(searchValue) > -1)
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
                        if (orderByField === 'createdAt' && a[orderByField] != '' && b[orderByField] != '') {
                            try {
                                aValue = a[orderByField] ? new Date(a[orderByField].toDate()).getTime() : 0;
                                bValue = b[orderByField] ? new Date(b[orderByField].toDate()).getTime() : 0;
                            } catch (err) {
                            }
                        }
                        if (orderByField === 'departureDateTime' && a[orderByField] != '' && b[orderByField] != '') {
                            try {
                                aValue = a[orderByField] ? new Date(a[orderByField].toDate()).getTime() : 0;
                                bValue = b[orderByField] ? new Date(b[orderByField].toDate()).getTime() : 0;
                            } catch (err) {
                            }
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

                    $('#overlay').hide();
                    callback({
                        draw: data.draw,
                        recordsTotal: totalRecords,
                        recordsFiltered: totalRecords,
                        data: formattedRecords
                    });

                } catch (error) {
                    console.error("Error fetching data from Firestore:", error);
                    $('#overlay').hide();
                    callback({
                        draw: data.draw,
                        recordsTotal: 0,
                        recordsFiltered: 0,
                        data: []
                    });
                }
            },
            order: (checkDeletePermission) ?  [4 , 'desc'] : [3, 'desc'],
            columnDefs: [
                {
                    targets: (checkDeletePermission) ? [3, 4] : [2, 3],
                    type: 'date',
                    render: function(data) {
                        return data;
                    }
                },
                {orderable: false, targets: (checkDeletePermission) ? [0, 5, 6, 7] : [4, 5, 6]},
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
        var id = val.id;
        var user_id = val.userId;
        var ride_view = '{{route("rides.show", ":id")}}';
        ride_view = ride_view.replace(':id', val.id);

        if (checkDeletePermission) {
            html.push('<td class="delete-all"><input type="checkbox" id="is_open_' + id + '" class="is_open" dataId="' + id + '"><label class="col-3 control-label"\n' + 'for="is_open_' + id + '" ></label></td>');
        }

        html.push('<a href="' + ride_view + '">' + id + '</a>');
        if (val.createdBy) {
            // var userData = await getUserName(val.createdBy);
            if (val.userName != '') {
                var customer_view = '{{route("users.view", ":id")}}';
                customer_view = customer_view.replace(':id', val.createdBy);
                html.push('<td class="redirecttopage user_name_' + val.id + '"><a href="' + customer_view + '">' + val.userName  + '</a></td>');
            } else {
                html.push('<td class="user_name_' + val.id + '">' + '{{trans("lang.unknown_user")}}' + '</td>');
            }
        } else {
            html.push('<td class="redirecttopage user_name_' + val.id + '"></td>');
        }
        var date = '';
        var time = '';
        if (val.hasOwnProperty("departureDateTime")) {
            try {
                date = val.departureDateTime.toDate().toDateString();
                time = val.departureDateTime.toDate().toLocaleTimeString('en-US');
            } catch (err) {
            }
            html.push('<td class="dt-time">' + date + ' ' + time + '</td>');
        } else {
            html.push('');
        }

        var date = '';
        var time = '';
        if (val.hasOwnProperty("createdAt")) {
            try {
                date = val.createdAt.toDate().toDateString();
                time = val.createdAt.toDate().toLocaleTimeString('en-US');
            } catch (err) {
            }
            html.push('<td class="dt-time">' + date + ' ' + time + '</td>');
        } else {
            html.push('');
        }
        if (val.status == "placed") {
            if (val.publish) {
                html.push('<label class="switch"><input type="checkbox" checked id="' + val.id + '" name="isActive"><span class="slider round"></span></label>');
            } else {
                html.push('<label class="switch"><input type="checkbox" id="' + val.id + '" name="isActive"><span class="slider round"></span></label>');
            }
        } else {
            html.push('');
        }
        if (val.status == "placed") {
            status = 'Placed'
            html.push('<td><span class="badge badge-primary py-2 px-3">' + status + '</span></td>');
        } else if (val.status == "completed") {
            status = 'Completed';
            html.push('<td><span  class="badge badge-success py-2 px-3">' + status + '</span></td>');
        } else if (val.status == "onGoing") {
            status = 'On Going';
            html.push('<td><span  class="badge badge-warning py-2 px-3">' + status + '</span></td>');
        }
        else if (val.status == "canceled") {
            status = 'Cancelled';
            html.push('<td><span  class="badge badge-danger py-2 px-3">' + status + '</span></td>');
        }
        else {
            html.push('<td><span class="badge badge-warning py-2 px-3">' + val.status + '</span></td>');
        }
        var actionHtml = '';
        actionHtml += '<span class="action-btn">';
        actionHtml += '<a href="' + ride_view + '"><i class="fa fa-eye"></i></a>';
        if (checkDeletePermission) {
            actionHtml += '<a id="' + val.id + '" class="delete-btn" name="ride-delete" href="javascript:void(0)"><i class="fa fa-trash"></i></a>';
        }
        actionHtml += '</span>';
        html.push(actionHtml);
        return html;
    }


    $("#is_active").click(function () {
        $("#orderTable .is_open").prop('checked', $(this).prop('checked'));

    });

    $("#deleteAll").click(function () {
        if ($('#orderTable .is_open:checked').length) {
            if (confirm("{{trans('lang.selected_delete_alert')}}")) {
                jQuery("#overlay").show();
                $('#orderTable .is_open:checked').each(function () {
                    var dataId = $(this).attr('dataId');
                    database.collection('booking').doc(dataId).delete().then(function () {
                        setTimeout(function () {
                            window.location.reload();
                        }, 5000);
                    });

                });

            }
        } else {
            alert("{{trans('lang.select_delete_alert')}}");
        }
    });


    $(document).on("click", "a[name='ride-delete']", function (e) {

        var id = this.id;
        jQuery("#overlay").show();
        database.collection('booking').doc(id).delete().then(function (result) {

            window.location.href = '{{ url()->current() }}';
        });

    });

    async function getUserName(userId) {
        var user = {};
        await database.collection('users').where('id', '==', userId).get().then(async function (snapshots) {
            if (snapshots.docs.length > 0) {
                user = snapshots.docs[0].data();
            }
        });
        return user;
    }

    $(document).on("click", "input[name='isActive']", async function (e) {

        var ischeck = $(this).is(':checked');
        var id = this.id;

        if (ischeck) {
            database.collection('booking').doc(id).update({ 'publish': true }).then(function (result) {

            });
        } else {
            $('#overlay').show();
            await database.collection('booking').where('id', '==', id).get().then(async function (snapshot) {
                var bookingData = snapshot.docs[0].data();
                var totalSeatBooked = bookingData.bookedSeat;
                var bookedUserSnapshots = await database.collection('booking/' + id + '/bookedUser').get();

                var bookedUserArr = [];

                if (bookingData.hasOwnProperty("bookedUserId") && bookingData.bookedUserId != null) {
                    bookedUserArr = bookingData.bookedUserId;
                }
                if (bookedUserSnapshots.docs != undefined && bookedUserSnapshots.docs.length > 0) {

                    await Promise.all(bookedUserSnapshots.docs.map(async (element) => {
                        var userFcm = '';
                        var amount = 0;
                        var adminCommision = 0;
                        var tax_amount_total = parseFloat(0);
                        var bookedUserObj = element.data();
                        if (bookedUserObj.paymentStatus == true) {

                            var amount = parseFloat(bookedUserObj.subTotal);
                            if (bookedUserObj.hasOwnProperty('taxList') && bookedUserObj.taxList.length > 0) {
                                var taxData = bookedUserObj.taxList;
                                for (var i = 0; i < taxData.length; i++) {
                                    var data = taxData[i];
                                    if (data.enable) {
                                        var tax_amount = parseFloat(data.tax);
                                        if (data.type == "percentage") {
                                            tax_amount = (parseFloat(data.tax) * amount) / 100;
                                        }
                                        tax_amount_total += parseFloat(tax_amount);
                                    }
                                }
                                amount += tax_amount_total;
                            }
                            if (bookedUserObj.hasOwnProperty('adminCommission')) {
                                var commissionObj = bookedUserObj.adminCommission;
                                if (commissionObj.type == "percentage") {
                                    adminCommision = (parseFloat(commissionObj.amount) * parseFloat(bookedUserObj.subTotal)) / 100;
                                } else {
                                    adminCommision = parseFloat(commissionObj.amount);
                                }
                            }

                            var publisherAmount = parseFloat(amount) - parseFloat(adminCommision);


                        }

                        if (bookingData.hasOwnProperty("bookedUserId") && bookingData.bookedUserId != null && bookingData.bookedUserId.includes(bookedUserObj.id)) {
                            bookedUserArr = bookedUserArr.filter(bookedId => bookedId !== bookedUserObj.id)
                        }
                        await setCancelUSerBooking(bookingData, bookedUserObj);
                        await removeBookedUserBooking(bookingData, bookedUserObj);

                        var publisherData = await getUserName(bookingData.createdBy);
                        if (publisherData) {
                            userFcm = publisherData.fcmToken;
                            subject = publisherData.firstName + ' ' + publisherData.lastName;
                            await sendNotification(userFcm, 'publisher', bookingData.id);

                        }
                        var bookdedUserData = await getUserName(bookedUserObj.id);
                        if (bookdedUserData) {
                            userFcm = bookdedUserData.fcmToken;
                            await sendNotification(userFcm);

                        }



                    }))
                }
                await database.collection('booking').doc(id).update({
                    'publish': false,
                    'bookedSeat': '0',
                    'bookedUserId': bookedUserArr
                }).then(async function (result) {
                    window.location.reload();
                });

            })

        }

    });

    async function addWalletTransaction(totalAmount, publisherAmount, adminCommision, publisherId, bookedUserId, bookingId, paymentType) {
        var wId = database.collection('tmp').doc().id;
        var bookdedUserData = await getUserName(bookedUserId);
        userFcm = bookdedUserData.fcmToken;
        var publisherData = await getUserName(publisherId);
        await database.collection('wallet_transaction').doc(wId).set({
            'id': wId,
            'amount': adminCommision.toString(),
            'createdDate': firebase.firestore.FieldValue.serverTimestamp(),
            "paymentType": "Wallet",
            'transactionId': bookingId,
            "isCredit": true,
            "type": "publisher",
            "userId": publisherId,
            "note": "Admin commission credited for" + bookdedUserData.firstName + ' ' + bookdedUserData.lastName + "ride"
        }).then(async function (result) {
            if (paymentType.toLowerCase() != 'cash') {
                var wId = database.collection('tmp').doc().id;
                await database.collection('wallet_transaction').doc(wId).set({
                    'id': wId,
                    'amount': totalAmount.toString(),
                    'createdDate': firebase.firestore.FieldValue.serverTimestamp(),
                    "paymentType": "Wallet",
                    'transactionId': bookingId,
                    "isCredit": false,
                    "type": "publisher",
                    "userId": publisherId,
                    "note": "Amount refunded for" + bookdedUserData.firstName + ' ' + bookdedUserData.lastName + "ride"
                }).then(async function (result) {

                })
            }
            await database.collection('users').where('id', '==', publisherId).get().then(async function (snapshot) {
                if (snapshot.docs.length > 0) {
                    var userData = userRef.docs[0].data();
                    userWallet = 0;
                    if (userData.walletAmount != null && userData.walletAmount != '' && !isNaN(userData.walletAmount)) {
                        userWallet = userData.walletAmount;
                    }
                    if (paymentType.toLowerCase() != 'cash') {
                        newWalletAmount = parseFloat(userWallet) - parseFloat(publisherAmount)
                    } else {
                        newWalletAmount = parseFloat(userWallet) + parseFloat(adminCommision)
                    }

                    await database.collection('users').where('id', '==', publisherId).update({ 'walletAmount': newWalletAmount.toString() })
                }
            })
            await database.collection('users').where('id', '==', bookedUserId).get().then(async function (snapshot) {
                if (snapshot.docs.length > 0) {
                    var userData = userRef.docs[0].data();
                    userWallet = 0;
                    if (userData.walletAmount != null && userData.walletAmount != '' && !isNaN(userData.walletAmount)) {
                        userWallet = userData.walletAmount;
                    }
                    if (paymentType.toLowerCase() != 'cash') {
                        newWalletAmount = parseFloat(userWallet) + parseFloat(totalAmount);
                        await database.collection('users').where('id', '==', bookedUserId).update({ 'walletAmount': newWalletAmount.toString() }).then(async function (result) {
                            var wId = database.collection('tmp').doc().id;
                            await database.collection('wallet_transaction').doc(wId).set({
                                'id': wId,
                                'amount': totalAmount.toString(),
                                'createdDate': firebase.firestore.FieldValue.serverTimestamp(),
                                "paymentType": "Wallet",
                                'transactionId': bookingId,
                                "isCredit": true,
                                "type": "customer",
                                "userId": bookedUserId,
                                "note": "Amount refunded for" + publisherData.firstName + ' ' + publisherData.lastName + "ride"
                            })
                        });
                    }


                }
            })

        })

    }

    async function setCancelUSerBooking(bookingData, bookedUserObj) {
        await database.collection('booking/' + bookingData.id + '/cancelledUser').doc(bookedUserObj.id).set({ ...bookedUserObj });
    }
    async function removeBookedUserBooking(bookingData, bookedUserObj) {
        var docRef = database.collection('booking/' + bookingData.id + '/bookedUser').doc(bookedUserObj.id).delete();

    }
    async function sendNotification(fcmToken, notify = null, bookingId = null) {
        await $.ajax({
            type: 'POST',
            url: "<?php echo route('send-notification'); ?>",
            data: {
                _token: '<?php echo csrf_token() ?>',
                'fcm': fcmToken,
                'title': subject,
                'message': (notify == null) ? '{{trans("lang.booking_cancelled_message")}}' : '{{trans("lang.your_ride_id")}} #' + bookingId + '{{trans("lang.has_been_cancelled_by_administrator")}}',
            },
            success: function (data) {

                console.log(data);


            }
        });

    }
</script>


@endsection