@extends('layouts.app')

@section('content')

<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">{{trans('lang.complaints')}}</h3>
        </div>

        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">{{trans('lang.dashboard')}}</a></li>
                <li class="breadcrumb-item active">{{trans('lang.complaints')}}</li>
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
                        <div class="table-responsive m-t-10">
                            <table id="complaintsTable" class="display nowrap table table-hover table-striped table-bordered table table-striped"
                                cellspacing="0" width="100%">
                                <thead>
                                    <tr>
                                        <th>{{trans('lang.booking_id')}}</th>
                                        <th>{{trans('lang.complaint_by')}}</th>
                                        <th>{{trans('lang.complaint_for')}}</th>
                                        <th>{{trans('lang.title')}}</th>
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
<div class="modal fade" id="showComplaintModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered location_modal">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title locationModalTitle">{{trans('lang.complaint_detail')}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <div class="form-row">
                    <div class="form-group row">
                        <input type="text" name="complaint_id" id="complaint_id" hidden>
                        <input type="text" name="client_email" id="client_email" hidden>

                        <div class="form-group row width-100">
                            <label class="col-12 control-label">{{trans('lang.title')}}</label>
                            <div class="col-12 title">
                            </div>
                        </div>
                        <div class="form-group row width-100">
                            <label class="col-12 control-label">{{trans('lang.description')}}</label>
                            <div class="col-12 message">
                            </div>
                        </div>
                        <div class="form-group row width-100">
                            <label class="col-12 control-label">{{trans('lang.block_account')}}</label>
                            <div class="col-12">
                                <select name="block_account" class="form-control" id="block_account">
                                    <option value="" selected>{{trans("lang.select_user")}}</option>
                                </select>
                            </div>
                        </div>
                        <div class="form-group row width-100">
                            <label class="col-12 control-label">{{trans('lang.status')}}</label>
                            <div class="col-12">
                                <select name="complaint_status" class="form-control" id="complaint_status">
                                    <option value="Pending">{{trans('lang.pending')}}</option>
                                    <option value="Resolved">{{trans('lang.resolved')}}</option>
                                </select>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-primary edit-form-btn" id="update-complaint-btn">{{trans('lang.submit')}}</a>
                    </button>
                    <button type="button" class="btn btn-primary" data-dismiss="modal" aria-label="Close">
                        {{trans('lang.close')}}</a>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')

<script type="text/javascript">

    var database = firebase.firestore();
    var ref = database.collection('reports_help');
    var placeholderImage = '';
    var append_list = '';
    var user_permissions = '<?php echo @session('user_permissions') ?>';

    user_permissions = JSON.parse(user_permissions);

    var checkDeletePermission = false;
    var checkEditPermission = false;
    if ($.inArray('complaints.delete', user_permissions) >= 0) {
        checkDeletePermission = true;
    }
    if ($.inArray('complaints.edit', user_permissions) >= 0) {
        checkEditPermission = true;
    }
    $(document).ready(function () {

        jQuery("#overlay").show();

        const table = $('#complaintsTable').DataTable({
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

                const orderableColumns = ['bookingId', 'fromUserName', 'toUserName', 'title', '',''];

                const orderByField = orderableColumns[orderColumnIndex];

                if (searchValue.length >= 3 || searchValue.length === 0) {
                    $('#overlay').show();
                }

                try {
                    const querySnapshot = await ref.get();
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

                    await Promise.all(querySnapshot.docs.map(async (doc) => {
                        let childData = doc.data();
                        childData.id = doc.id;
                        if(childData.hasOwnProperty('reportedFrom')){
                            var reportedFrom = await getUserData(childData.reportedFrom);
                            childData.fromUserName = reportedFrom.firstName + ' ' + reportedFrom.lastName;
                            childData.email = reportedFrom.email;
                        }else{
                            childData.fromUserName = '{{trans("lang.unknown_user")}}';
                        }
                        if(childData.hasOwnProperty('reportedTo')){
                            var reportedTo = await getUserData(childData.reportedTo);
                            childData.toUserName = reportedTo.firstName + ' ' + reportedTo.lastName;
                        }else{
                            childData.toUserName = '{{trans("lang.unknown_user")}}';
                        }
                        if (searchValue) {                            
                            if (
                                (childData.bookingId && childData.bookingId.toLowerCase().includes(searchValue)) ||
                                (childData.fromUserName && childData.fromUserName.toLowerCase().includes(searchValue)) ||
                                (childData.status && childData.status.toLowerCase().includes(searchValue)) || (childData.title && childData.title.toLowerCase().includes(searchValue)) ||
                                (childData.toUserName && childData.toUserName.toLowerCase().includes(searchValue))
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
            order: [0,'asc'],
            columnDefs: [

                { orderable: false, targets: [4, 5] },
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
        route1 = "{{route('users.view', ':id')}}";
        route1 = route1.replace(':id', val.reportedFrom);
        route2 = "{{route('users.view', ':id')}}";
        route2 = route2.replace(':id', val.reportedTo);
        rideRoute = "{{route('rides.show', ':id')}}";
        rideRoute = rideRoute.replace(':id', val.bookingId);
        html.push('<a href="' + rideRoute + '">' + val.bookingId + '</a>');
        if (val.fromUserName == '') {
            reportedFromName = '{{trans("lang.unknown_user")}}';
            html.push(reportedFromName);
        } else {
            html.push('<a href="' + route1 + '">' + val.fromUserName + '</a>');
        }
        if (val.toUserName == '') {
            reportedToName = '{{trans("lang.unknown_user")}}';
            html.push(reportedToName);
        } else {
            html.push('<a href="' + route1 + '">' + val.toUserName + '</a>');
        }
        var id = val.id;
        html.push(val.title);

        if (val.status == "Resolved") {
            status = 'Resolved';
            html.push('<span class="badge badge-success">' + status + '</span>');
        } else {    
            status = 'Pending'
            html.push('<span class="badge badge-primary">' + status + '</span>');
        }
        var actionHtml = '';
        actionHtml += '<span class="action-btn">';
        if (checkEditPermission) {
            actionHtml = actionHtml + '<a href="javascript:void(0)" name="complaint-edit" id="' + val.id + '" data-email="' + val.email + '" data-fromId="' + val.reportedFrom + '" data-toId="' + val.reportedTo + '"><i class="fa fa-edit"></i></a>';
        }
        if (checkDeletePermission) {
            actionHtml = actionHtml + '<a id="' + val.id + '" name="complaint-delete" class="delete-btn" href="javascript:void(0)"><i class="fa fa-trash"></i></a>';
        }
        actionHtml = actionHtml + '</span>';
        html.push(actionHtml);
        return html;
    }

    $(document.body).on('click', '.redirecttopage', function () {
        var url = $(this).attr('data-url');
        window.location.href = url;
    });

    $(document).on("click", "a[name='complaint-delete']", function (e) {
        var id = this.id;
        database.collection('reports_help').doc(id).delete().then(function () {
            window.location.reload();
        });
    });
    async function getUserData(userId) {
        var userData = '';
        await database.collection('users').where('id', '==', userId).get().then(async function (snapshots) {

            if (snapshots.docs.length > 0) {
                userData = snapshots.docs[0].data();

            }

        });
        return userData;
    }
    async function getoptionData(fromId, toId) {
        await database.collection('users').where('id', 'in', [fromId, toId]).get().then(async function (snapshots) {
            $('#block_account').html('');

            if (snapshots.docs.length > 0) {
                $('#block_account').append('<option value="" disabled selected>{{trans("lang.select_user")}}</option>')

                userData = snapshots.docs.forEach(element => {
                    userData = element.data();
                    $('#block_account').append($("<option></option>")
                        .attr("value", userData.id)
                        .text(userData.firstName + ' ' + userData.lastName));
                });

            }

        });
    }

    $(document).on("click", "a[name='complaint-edit']", async function (e) {
        var id = this.id;
        var clientEmail = $(this).attr('data-email');
        var reportedFrom = $(this).attr('data-fromId');
        var reportedTo = $(this).attr('data-toId');
        await getoptionData(reportedFrom, reportedTo);
        await database.collection('reports_help').where('id', '==', id).get().then(async function (snapshots) {
            if (snapshots.docs.length > 0) {
                var data = snapshots.docs[0].data();
                $('.title').text(data.title);
                $('.message').text(data.description);
                $('#complaint_status').val(data.status);
                $('#complaint_id').val(data.id);
                $('#client_email').val(clientEmail);
            }
        });
        $('#showComplaintModal').modal('show');
    });
    $('#update-complaint-btn').on("click", async function () {
        var id = $('#complaint_id').val();
        var status = $('#complaint_status').val();
        var blockAccount = $('#block_account').val();
        var email = $('#client_email').val();

        await database.collection('reports_help').doc(id).update({ 'status': status }).then(async function (result) {


            if (blockAccount != '' && blockAccount != null) {
                await database.collection('users').doc(blockAccount).update({
                    'isActive': false
                });
            }
            if (status == "Resolved") {
                var url = "{{url('send-email')}}";
                var subject = "{{trans('lang.complaint_status_upadted')}}";
                message = "<p>{{trans('lang.complaint_resolved')}}</p>";
                var sendEmailStatus = await sendEmail(url, subject, message, email);
                if (sendEmailStatus) {

                    window.location.reload();
                } else {
                    window.location.reload();
                }
            } else {
                window.location.reload();
            }

        });
    })
    async function sendEmail(url, subject, message, recipients) {

        var checkFlag = false;

        await $.ajax({

            type: 'POST',
            data: {
                subject: subject,
                message: btoa(message),
                recipients: recipients
            },
            url: url,
            headers: {

                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function (data) {
                checkFlag = true;
            },
            error: function (xhr, status, error) {
                checkFlag = true;
            }
        });

        return checkFlag;

    }

</script>

@endsection