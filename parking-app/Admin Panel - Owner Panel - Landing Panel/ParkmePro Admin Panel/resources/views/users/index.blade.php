@extends('layouts.app')







@section('content')





<div class="page-wrapper">

    <div class="row page-titles">

        <div class="col-md-5 align-self-center">

            <h3 class="text-themecolor">{{trans('lang.user_plural')}}</h3>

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

        <div class="admin-top-section">

            <div class="row">

                <div class="col-12">

                    <div class="d-flex top-title-section pb-4 justify-content-between">

                        <div class="d-flex top-title-left align-self-center">

                            <span class="icon mr-3"><img src="{{ asset('images/users.png') }}"></span>

                            <h3 class="mb-0">{{trans('lang.user_plural')}}</h3>

                            <span class="counter ml-3 total_count"></span>

                        </div>

                        <div class="d-flex top-title-right align-self-center">

                            <div class="select-box pl-3">

                                <select class="form-control type_selector type">



                                    <option value="all">{{trans('lang.all')}}</option>



                                    <option value="customer">{{trans('lang.customer')}}</option>



                                    <option value="watchman">{{trans('lang.security')}}</option>



                                    <option value="owner">{{trans('lang.owner')}}</option>



                                </select>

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

                                <h3 class="text-dark-2 mb-2 h4">{{trans('lang.user_table')}}</h3>

                                <p class="mb-0 text-dark-2">{{trans('lang.users_table_text')}}</p>

                            </div>



                        </div>

                        <div class="card-body">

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



                                            <th>{{trans('lang.user_info')}}</th>



                                            <th>{{trans('lang.email')}}</th>



                                            <th>{{trans('lang.phone')}}</th>



                                            <th>{{trans('lang.role')}}</th>



                                            <th>{{trans('lang.login_type')}}</th>



                                            <th>{{trans('lang.date')}}</th>



                                            <th>{{trans('lang.active')}}</th>



                                            <th>{{trans('lang.dashboard_total_orders')}}</th>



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







    var database=firebase.firestore();



    var defaultImg="{{ asset('/images/default_user.png') }}";



    var placeholderImage='';

    var fieldConfig='';

    $('.type').select2({

        placeholder: '{{trans("lang.all")}}',

        minimumResultsForSearch: Infinity,

        allowClear: true

    });

    $('select').on("select2:unselecting",function(e) {

        var self=$(this);

        setTimeout(function() {

            self.select2('close');

        },0);

    });







    $(document).ready(function() {


        $(document.body).on('click','.redirecttopage',function() {



            var url=$(this).attr('data-url');



            window.location.href=url;



        });



        jQuery("#data-table_processing").show();







        $(document).on('click','.dt-button-collection .dt-button',function() {

            $('.dt-button-collection').hide();

            $('.dt-button-background').hide();

        });

        $(document).on('click',function(event) {

            if(!$(event.target).closest('.dt-button-collection, .dt-buttons').length) {

                $('.dt-button-collection').hide();

                $('.dt-button-background').hide();

            }

        });

        fieldConfig={

            columns: [

                {key: 'fullName',header: "{{trans('lang.user_info')}}"},

                {key: 'email',header: "{{trans('lang.email')}}"},

                {key: 'createdAt',header: "{{trans('lang.date')}}"},

            ],

            fileName: "{{trans('lang.user_table')}}",

        };



        getData();

        const urlParams = new URLSearchParams(window.location.search);
        const roleType = ['customer', 'security', 'owner'].find(param => urlParams.has(param)) || null;

        if(roleType) { 
            if(roleType){
                $('.type').val(roleType).trigger('change');
            }
        }


    });







    async function getData(type="") {



        $('#userTable').DataTable().destroy();



        $('#append_list1').empty();







        var ref=database.collection('users');
        const urlParams = new URLSearchParams(window.location.search);
        const roleType = ['today_customer'].find(param => urlParams.has(param)) || null;

        if(roleType && type == '' && roleType == 'today_customer') { 
            $('.type_selector').val('customer');
            const todayDate = new Date();
            todayDate.setHours(0, 0, 0, 0);
            ref=ref.where('role','==','customer').where('createdAt', '>=', firebase.firestore.Timestamp.fromDate(todayDate));
        }

        if(type && type != 'all') {  
            ref=ref.where('role','==',type);
        }
        ref=ref.orderBy('createdAt','desc');







        const table=$('#userTable').DataTable({



            pageLength: 10, 



            processing: false, 



            serverSide: true, 



            responsive: true,



            ajax: async function(data,callback,settings) {



                const start=data.start;



                const length=data.length;



                const searchValue=data.search.value.toLowerCase();



                const orderColumnIndex=data.order[0].column;



                const orderDirection=data.order[0].dir;







                const orderableColumns=['','fullName','email','phone','role','loginType','createdAt','','','']; 







                const orderByField=orderableColumns[orderColumnIndex]; 







                if(searchValue.length>=3||searchValue.length===0) {



                    $('#overlay').show();



                }







                await ref.get().then(async function(querySnapshot) {



                    if(querySnapshot.empty) {



                        $('.total_count').text(0);



                        console.error("No data found in Firestore.");



                        $('#overlay').hide(); 



                        callback({



                            draw: data.draw,



                            recordsTotal: 0,



                            filteredData:[], 



                            recordsFiltered: 0,



                            data: [] 



                        });



                        return;



                    }







                    let records=[];



                    let filteredRecords=[];







                    await Promise.all(querySnapshot.docs.map(async (doc) => {



                        let childData=doc.data();



                        childData.id=doc.id; 



                        childData.phone=(childData.countryCode? '+'+(childData.countryCode.includes('+')? childData.countryCode.slice(1)+'-':childData.countryCode+'-'):'')+childData.phoneNumber;



                        childData.loginType=(childData.hasOwnProperty('loginType')? ((childData.loginType=="emailPassword")? "email":childData.loginType):'');



                        childData.role=childData.role? (childData.role=="security"? "Watchman":childData.role):"";



                        if(searchValue) {



                            var date='';



                            var time='';



                            if(childData.hasOwnProperty("createdAt")) {



                                try {



                                    date=childData.createdAt.toDate().toDateString();



                                    time=childData.createdAt.toDate().toLocaleTimeString('en-US');



                                } catch(err) {



                                }



                            }



                            var createdAt=date+' '+time;



                            if(



                                (childData.fullName&&childData.fullName.toString().toLowerCase().includes(searchValue))||



                                (childData.email&&childData.email.toString().toLowerCase().includes(searchValue))||



                                (childData.phone&&childData.phone.toString().toLowerCase().includes(searchValue))||



                                (childData.loginType&&childData.loginType.toString().toLowerCase().includes(searchValue))||



                                (childData.role&&childData.role.toString().toLowerCase().includes(searchValue))



                                ||(createdAt&&createdAt.toString().toLowerCase().indexOf(searchValue)>-1)||(childData.phoneNumber&&childData.phoneNumber.toString().toLowerCase().includes(searchValue))||(childData.role&&childData.role.toString().toLowerCase().includes(searchValue))||(childData.loginType&&childData.loginType.toString().toLowerCase().includes(searchValue))



                            ) {



                                filteredRecords.push(childData);



                            }



                        } else {



                            filteredRecords.push(childData);



                        }



                    }));







                    filteredRecords.sort((a,b) => {



                        let aValue=a[orderByField];



                        let bValue=b[orderByField];



                        if(orderByField==='createdAt') {



                            aValue=a[orderByField]? new Date(a[orderByField].toDate()).getTime():0;



                            bValue=b[orderByField]? new Date(b[orderByField].toDate()).getTime():0;



                        } else {



                            aValue=a[orderByField]? a[orderByField].toString().toLowerCase().trim():'';



                            bValue=b[orderByField]? b[orderByField].toString().toLowerCase().trim():''



                        }



                        if(orderDirection==='asc') {



                            return (aValue>bValue)? 1:-1;



                        } else {



                            return (aValue<bValue)? 1:-1;



                        }







                    });







                    const totalRecords=filteredRecords.length;



                    $('.total_count').text(totalRecords);



                    const paginatedRecords=filteredRecords.slice(start,start+length);







                    await Promise.all(paginatedRecords.map(async (childData) => {



                        var getData=await buildHTML(childData);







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



                }).catch(function(error) {



                    console.error("Error fetching data from Firestore:",error);



                    $('#overlay').hide();



                    callback({



                        draw: data.draw,



                        recordsTotal: 0,



                        filteredData:[],



                        recordsFiltered: 0,



                        data: [] 



                    });



                });



            },



            order: [6,'desc'],



            columnDefs: [



                {



                    orderable: false,



                    targets: [0,7,8,9],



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

                    text: '<i class="mdi mdi-cloud-download"></i> Export as',

                    className: 'btn btn-info',

                    buttons: [

                        {

                            extend: 'excelHtml5',

                            text: 'Export Excel',

                            action: function(e,dt,button,config) {

                                exportData(dt,'excel',fieldConfig);

                            }

                        },

                        {

                            

                            extend: 'pdfHtml5',

                            text: 'Export PDF',

                            action: function(e,dt,button,config) {

                             

                                exportData(dt,'pdf',fieldConfig);

                            }

                        },

                        {

                            extend: 'csvHtml5',

                            text: 'Export CSV',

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

        table.columns.adjust().draw();





        function debounce(func,wait) {



            let timeout;



            const context=this;



            return function(...args) {



                clearTimeout(timeout);



                timeout=setTimeout(() => func.apply(context,args),wait);



            };



        }







        $('#search-input').on('input',debounce(function() {



            const searchValue=$(this).val();



            if(searchValue.length>=3) {



                $('#overlay').show();



                table.search(searchValue).draw();



            } else if(searchValue.length===0) {



                $('#overlay').show();



                table.search('').draw();



            }



        },300));







    }







    async function buildHTML(val) {



        var html=[];







        const total_booking=await getTotalBooking(val.id);







        newdate='';



        var id=val.id;



        var route1='{{route("users.edit", ":id")}}';



        route1=route1.replace(':id',id);







        var trroute1='';



        trroute1=trroute1.replace(':id',id);







        var userview='{{route("users.view", ":id")}}';



        userview=userview.replace(':id',id);




        var chatViewRoute = "{{ route('users.chat', ':id') }}".replace(':id',id);


        html.push('<td class="delete-all"><input type="checkbox" id="is_open_'+id+'" class="is_open" dataId="'+id+'"><label class="col-3 control-label"\n'+



            'for="is_open_'+id+'" ></label></td>');



        if(val.profilePic==''||val.profilePic==null) {



            html.push('<img class="rounded" style="width:50px" src="'+defaultImg+'" alt="image">'+'<a href="'+userview+'">'+val.fullName+'</a>');



        } else {



            html.push('<img class="rounded" style="width:50px" src="'+val.profilePic+'" alt="image">'+'<a href="'+userview+'">'+val.fullName+'</a>');



        }





        html.push(shortEmail(val.email));



        html.push("+"+EditPhoneNumber(val.phone.slice(1)));







        html.push(val.role);



        html.push(val.loginType);


let unreadHtml = '';








        var date='';



        var time='';



        if(val.hasOwnProperty("createdAt")) {



            try {



                date=val.createdAt.toDate().toDateString();



                time=val.createdAt.toDate().toLocaleTimeString('en-US');



            } catch(err) {







            }



            html.push('<td class="dt-time">'+date+' '+time+'</td>');



        } else {



            html.push('');



        }



        if(val.isActive) {



            html.push('<label class="switch"><input type="checkbox" checked id="'+val.id+'" name="isActive"><span class="slider round"></span></label>');



        } else {



            html.push('<label class="switch"><input type="checkbox" id="'+val.id+'" name="isActive"><span class="slider round"></span></label>');



        }



        html.push('<td class="total_booking_'+val.id+'">'+total_booking+'</td>');



        html.push('<span class="action-btn"><a href="'+userview+'"><i class="mdi mdi-eye"></i></a><a href="'+route1+'"><i class="mdi mdi-lead-pencil"></i></a><a id="'+val.id+'" class="delete-btn" name="user-delete" href="javascript:void(0)"><i class="mdi mdi-delete"></i></a></span><a href="' + chatViewRoute + '" class="chat-message" style="position: relative; display: inline-block;"><i class="mdi mdi-wechat mdi-24px"></i>' + unreadHtml +'</a>');



        return html;



    }







    async function getTotalBooking(userId) {



        var total=0;



        var booking=0;



        await database.collection('booked_parking_order').where('userVehicle.userId','==',userId).get().then(async function(snapShots) {



            booking=snapShots.docs.length;



        });



        total=parseInt(booking);



        return total;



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



                $('#userTable .is_open:checked').each(async function() {



                    var dataId=$(this).attr('dataId');



                    await deleteDocumentWithImage('users',dataId,'profilePic');



                    deleteCount++;



                    const getUser=deleteUserData(dataId);



                    if(deleteCount===totalCount) {



                        setTimeout(function() {



                            window.location.reload();



                        },100);



                    }



                });



            } else {



                return false;



            }



        } else {



            alert("{{trans('lang.select_delete_alert')}}");



        }



    });







    async function deleteUserData(userId) {







        var dataObject={"data": {"uid": userId}};



        var projectId='<?php echo env('FIREBASE_PROJECT_ID') ?>';



        jQuery.ajax({



            url: 'https://us-central1-'+projectId+'.cloudfunctions.net/deleteUser',



            method: 'POST',



            crossDomain: true,



            contentType: "application/json; charset=utf-8",



            data: JSON.stringify(dataObject),



            success: function(data) {



                console.log('Delete user success:',data.result);



            },



            error: function(xhr,status,error) {



                var responseText=JSON.parse(xhr.responseText);



                console.log('Delete user error:',responseText.error);



            }



        });



    }







    $(document).on("click","a[name='user-delete']",async function(e) {



        if(confirm("{{trans('lang.delete_alert')}}")) {



            jQuery("#overlay").show();



            var id=this.id;



            await deleteDocumentWithImage('users',id,'profilePic');



            const getUser=deleteUserData(id);



            setTimeout(function() {



                window.location.href='{{ url()->current() }}';



            },7000);



        } else {



            return false;



        }



    });







    $(document).on("click","input[name='isActive']",function(e) {



        var ischeck=$(this).is(':checked');



        var id=this.id;



        database.collection('users').doc(id).update({'isActive': ischeck? true:false}).then(function(result) {



        });



    });







    $(document).on('change','.type',function() {



        var type=$(this).val();



        jQuery("#overlay").show();



        getData(type);



    });







</script>







@endsection