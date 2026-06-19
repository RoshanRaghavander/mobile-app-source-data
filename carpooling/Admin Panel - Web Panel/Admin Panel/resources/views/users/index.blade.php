@extends('layouts.app')

@section('content')

<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">
                @if(request()->is('users/approved'))
                @php $type = 'approved'; @endphp
                {{trans('lang.approved_users')}}
                @elseif(request()->is('users/pending'))
                @php $type = 'pending'; @endphp
                {{trans('lang.pending_users')}}
                @else
                @php $type = 'all'; @endphp
                {{trans('lang.all_users')}}
                @endif
            </h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">{{trans('lang.dashboard')}}</a></li>
                <li class="breadcrumb-item active">{{trans('lang.user_table')}}</li>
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
                                        <?php if (
                                            ($type == "approved" && in_array('approve.user.delete', json_decode(@session('user_permissions'), true))) ||
                                            ($type == "pending" && in_array('pending.user.delete', json_decode(@session('user_permissions'), true))) ||
                                            ($type == "all" && in_array('user.delete', json_decode(@session('user_permissions'), true)))
                                        ) { ?>
                                            <th class="delete-all"><input type="checkbox" id="is_active"><label class="col-3 control-label" for="is_active"><a id="deleteAll" class="do_not_delete" href="javascript:void(0)"><i class="fa fa-trash"></i> {{trans('lang.all')}}</a></label></th>

                                        <?php } ?>


                                        <th>{{trans('lang.extra_image')}}</th>
                                        <th>{{trans('lang.user_name')}}</th>
                                        <th>{{trans('lang.email')}}</th>
                                        <th>{{trans('lang.phone')}}</th>
                                        <th>{{trans('lang.date')}}</th>
                                        <th>{{trans('lang.active')}}</th>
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
    var defaultImg = "{{ asset('/images/default_user.png') }}";    
    var type = "{{$type}}";
    var ref = database.collection('users');
    var lastVisible = null;
    var loadingData = false;
    var searchValue = '';

    if (type == 'pending') {
        ref = database.collection('users').where("isVerify", "==", false);
    } else if (type == 'approved') {
        ref = database.collection('users').where("isVerify", "==", true);
    }

    var user_permissions = '<?php echo @session('user_permissions') ?>';

    user_permissions = JSON.parse(user_permissions);

    var checkDeletePermission = false;
    if (
        (type == 'pending' && $.inArray('pending.user.delete', user_permissions) >= 0) ||
        (type == 'approved' && $.inArray('approve.user.delete', user_permissions) >= 0) ||
        (type == 'all' && $.inArray('user.delete', user_permissions) >= 0)

    ) {
        checkDeletePermission = true;
    }
    var placeholderImage = '';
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
            pageLength: 10, // Number of rows per page
            processing: false, // Show processing indicator
            serverSide: true, // Enable server-side processing
            responsive: true,
            ajax: async function (data, callback, settings) {
                const start = data.start;
                const length = data.length;
                const searchValue = data.search.value.toLowerCase();
                const orderColumnIndex = data.order[0].column;
                const orderDirection = data.order[0].dir;
                
                const orderableColumns = (checkDeletePermission) ? ['', '', 'name', 'email','countryCode', 'createdAt', '', ''] : ['', 'name', 'email','phoneNumber', 'createdAt', '', '']; // Ensure this matches the actual column names
               
                const orderByField = orderableColumns[orderColumnIndex]; // Adjust the index to match your table

                if (searchValue.length >= 3 || searchValue.length === 0) {
                    $('#overlay').show();
                }

                await ref.get().then(async function (querySnapshot) {
                    if (querySnapshot.empty) {
                        console.error("No data found in Firestore.");
                        $('#overlay').hide(); // Hide loader
                        callback({
                            draw: data.draw,
                            recordsTotal: 0,
                            recordsFiltered: 0,
                            data: [] // No data
                        });
                        return;
                    }
                    
                    let records = [];
                    let filteredRecords = [];

                    await Promise.all(querySnapshot.docs.map(async (doc) => {
                        let childData = doc.data();
                        childData.id = doc.id; // Ensure the document ID is included in the data
                        childData.name = childData.firstName + ' ' + childData.lastName;
                        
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
                            if (
                                (childData.name && childData.name.toString().toLowerCase().includes(searchValue)) ||
                                (childData.email && childData.email.toString().toLowerCase().includes(searchValue))
                                || (createdAt && createdAt.toString().toLowerCase().indexOf(searchValue) > -1) || (childData.phoneNumber && childData.phoneNumber.toString().toLowerCase().includes(searchValue))
                            ) {
                                filteredRecords.push(childData);
                            }
                        } else {
                            filteredRecords.push(childData);
                        }
                    }));
                    
                    filteredRecords.sort((a, b) => {
                        let aValue = a[orderByField] ;
                        let bValue = b[orderByField] ;                       
                        if (orderByField === 'createdAt') {
                            aValue = a[orderByField] ? new Date(a[orderByField].toDate()).getTime() : 0;
                            bValue = b[orderByField] ? new Date(b[orderByField].toDate()).getTime() : 0;
                        }else{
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

                    const paginatedRecords = filteredRecords.slice(start, start + length);
                   
                    await Promise.all(paginatedRecords.map(async (childData) => {
                        var getData = await buildHTML(childData);
                        
                        records.push(getData);
                    }));

                    // console.log("Records fetched:", records.length);

                    $('#overlay').hide(); // Hide loader
                    callback({
                        draw: data.draw,
                        recordsTotal: totalRecords, // Total number of records in Firestore
                        recordsFiltered: totalRecords, // Number of records after filtering (if any)
                        data: records // The actual data to display in the table
                    });
                }).catch(function (error) {
                    console.error("Error fetching data from Firestore:", error);
                    $('#overlay').hide(); // Hide loader
                    callback({
                        draw: data.draw,
                        recordsTotal: 0,
                        recordsFiltered: 0,
                        data: [] // No data due to error
                    });
                });
            },
            order: (checkDeletePermission) ? [5, 'desc'] : [4, 'desc'],
            columnDefs: [
                {
                    orderable: false,
                    targets: (checkDeletePermission) ? [0, 1, 6, 7] : [0, 5, 6] ,
                },
                {
                    type: 'date',
                    render: function(data) {
                        return data;
                    },
                    targets: (checkDeletePermission) ? [5] : [4],
                }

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

        jQuery("#overlay").hide();

    });

    async function buildHTML(val) {
        var html = [];
        var id = val.id;
        var route1 = '{{route("users.edit", ":id")}}';
        route1 = route1.replace(':id', id);

        var trroute1 = '';
        trroute1 = trroute1.replace(':id', id);

        var userview = '{{route("users.view", ":id")}}';
        userview = userview.replace(':id', id);

        if (checkDeletePermission) {
            html.push('<td class="delete-all"><input type="checkbox" id="is_open_' + id + '" class="is_open" dataId="' + id + '"><label class="col-3 control-label"\n' + 'for="is_open_' + id + '" ></label></td>');
        }

        if (val.profilePic == '' || val.profilePic == null) {
            html.push('<td><img class="rounded" style="width:50px" src="' + defaultImg + '" alt="image"></td>');
        } else {
            html.push('<td><img class="rounded" style="width:50px" src="' + val.profilePic + '" alt="image"></td>');
        }
        if (val.isVerify) {
            html.push('<td><a href="' + userview + '">' + val.name + '<sup class="badge badge-success ml-2"><i class="fa fa-check"></i> {{trans("lang.verified")}}</sup></a></td>');

        } else {
            html.push('<td><a href="' + userview + '">' + val.firstName + ' ' + val.lastName + '</a></td>');

        }

        html.push(shortEmail(val.email));
        var phoneNo = '+' + (val.countryCode.includes('+') ? val.countryCode.slice(1) : val.countryCode) + '-' + val.phoneNumber;        
         if(phoneNo.includes('+')){
            html.push('+' + EditPhoneNumber(phoneNo.slice(1)));
        }else{
            html.push(EditPhoneNumber(phoneNo))
        }

        var date = '';
        var time = '';
        if (val.hasOwnProperty("createdAt")) {
            try {
                date = val.createdAt.toDate().toDateString();
                time = val.createdAt.toDate().toLocaleTimeString('en-US');
            } catch (err) {

            }
            html.push('<span class="dt-time">' + date + ' ' + time + '</span>');
        } else {
            html.push('');
        }
        if (val.isActive) {
            html.push('<label class="switch"><input type="checkbox" checked id="' + val.id + '" name="isActive"><span class="slider round"></span></label>');
        } else {
            html.push('<label class="switch"><input type="checkbox" id="' + val.id + '" name="isActive"><span class="slider round"></span></label>');
        }
        document_list_view = "{{route('users.document', ':id')}}";
        document_list_view = document_list_view.replace(':id', val.id);

        var actionHtml = '';
        actionHtml += '<span class="action-btn"><a href="' + document_list_view + '"><i class="fa fa-file"></i></a><a href="' + userview + '"><i class="fa fa-eye"></i></a><a href="' + route1 + '"><i class="fa fa-edit"></i></a>';

        if (checkDeletePermission) {
            actionHtml += '<a id="' + val.id + '" class="delete-btn" name="user-delete" href="javascript:void(0)"><i class="fa fa-trash"></i></a>';
        }
        var chatViewRoute = "{{ route('users.chat', ':id') }}".replace(':id', val.id);
        let unreadHtml = '';
        if (val.unreadCount > 0) {
            unreadHtml = `<span class="unread-count">${val.unreadCount}</span>`;
        }
        if ($.inArray('users.chat', user_permissions) >= 0) {
            actionHtml +=  '<a href="' + chatViewRoute + '" class="chat-message" style="position: relative; display: inline-block;">' + '<i class="mdi mdi-wechat mdi-24px"></i>' + unreadHtml +'</a>' ;
        }     
                               
        actionHtml += '</span>';
        html.push(actionHtml)
        return html;

    }


    $("#is_active").click(function () {
        $("#userTable .is_open").prop('checked', $(this).prop('checked'));
    });

    $("#deleteAll").click(function () {
        if ($('#userTable .is_open:checked').length) {
            if (confirm(deleteSelectedRecordMsg)) {
                jQuery("#overlay").show();
                $('#userTable .is_open:checked').each(async function () {
                    var dataId = $(this).attr('dataId');
                    await deleteDocumentWithImage('users',dataId,'profilePic');
                    const getUser = deleteUserData(dataId);
                        setTimeout(function () {
                            window.location.reload();
                        }, 7000);
                });
            } else {
                return false;
            }
        } else {
            alert("{{trans('lang.select_delete_alert')}}");
        }
    });

    async function deleteUserData(userId) {
        //delete user from authentication
        var route1 = '{{route("delete-user", ":id")}}';
        route1 = route1.replace(':id', userId);
        jQuery.ajax({
            url: route1,
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '<?php echo csrf_token() ?>'
            },
            success: function (data) {
                console.log('Delete user success:', data);
            },
        });
        await database.collection('reports_help').where('reportedFrom', '==', userId).get().then(async function (snapshotsItem) {

            if (snapshotsItem.docs.length > 0) {
                snapshotsItem.docs.forEach((temData) => {
                    var item_data = temData.data();
                    database.collection('reports_help').doc(item_data.id).delete().then(function () {

                    });
                });
            }
        });
        await database.collection('reports_help').where('reportedTo', '==', userId).get().then(async function (snapshotsItem) {

            if (snapshotsItem.docs.length > 0) {
                snapshotsItem.docs.forEach((temData) => {
                    var item_data = temData.data();
                    database.collection('reports_help').doc(item_data.id).delete().then(function () {

                    });
                });
            }
        });
        await database.collection('review').where('userId', '==', userId).get().then(async function (snapshotsItem) {

            if (snapshotsItem.docs.length > 0) {
                snapshotsItem.docs.forEach((temData) => {
                    var item_data = temData.data();
                    database.collection('review').doc(item_data.id).delete().then(function () {

                    });
                });
            }
        });
        await database.collection('user_vehicle_information').where('userId', '==', userId).get().then(async function (snapshotsItem) {

            if (snapshotsItem.docs.length > 0) {
                snapshotsItem.docs.forEach((temData) => {
                    var item_data = temData.data();
                    database.collection('user_vehicle_information').doc(item_data.id).delete().then(function () {

                    });
                });
            }
        });
        await database.collection('user_verification').where('id', '==', userId).get().then(async function (snapshotsItem) {

            if (snapshotsItem.docs.length > 0) {
                snapshotsItem.docs.forEach((temData) => {
                    var item_data = temData.data();
                    database.collection('user_verification').doc(item_data.id).delete().then(function () {

                    });
                });
            }
        });
        await database.collection('wallet_transaction').where('userId', '==', userId).get().then(async function (snapshotsItem) {

            if (snapshotsItem.docs.length > 0) {
                snapshotsItem.docs.forEach((temData) => {
                    var item_data = temData.data();

                    database.collection('wallet_transaction').doc(item_data.id).delete().then(function () {

                    });
                });
            }
        });
        await database.collection('withdrawal_history').where('userId', '==', userId).get().then(async function (snapshotsItem) {

            if (snapshotsItem.docs.length > 0) {
                snapshotsItem.docs.forEach((temData) => {
                    var item_data = temData.data();

                    database.collection('withdrawal_history').doc(item_data.id).delete().then(function () {

                    });
                });
            }
        });

    }

    $(document).on("click", "a[name='user-delete']", async function (e) {

        if (confirm(deleteMsg)) {
            jQuery("#overlay").show();
            var id = this.id;
            await deleteDocumentWithImage('users',id,'profilePic');
            const getUser = deleteUserData(id);
                setTimeout(function () {
                    window.location.href = '{{ url()->current() }}';
                }, 7000);

        } else {
            return false;
        }

    });

    $(document).on("click", "input[name='isActive']", function (e) {
        var ischeck = $(this).is(':checked');
        var id = this.id;
        database.collection('users').doc(id).update({ 'isActive': ischeck ? true : false }).then(function (result) {
        });
    });
</script>

@endsection