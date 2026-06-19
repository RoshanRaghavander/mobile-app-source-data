@extends('layouts.app')



@section('content')


<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">{{trans('lang.facility_plural')}}</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">{{trans('lang.dashboard')}}</a></li>
                <li class="breadcrumb-item active">{{trans('lang.facility_plural')}}</li>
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
                        <span class="icon mr-3"><img src="{{ asset('images/setting-two.png') }}"></span>
                        <h3 class="mb-0">{{trans('lang.facility_plural')}}</h3>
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
                            <h3 class="text-dark-2 mb-2 h4">{{trans('lang.facilities_table')}}</h3>
                            <p class="mb-0 text-dark-2">{{trans('lang.facilities_table_text')}}</p>
                        </div>
                        <div class="card-header-right d-flex align-items-center">
                            <div class="card-header-btn mr-3"> 
                                <a class="btn-primary btn rounded-full" href="{!! url('/parking-facilities/save') !!}"><i class="mdi mdi-plus mr-2"></i>{{trans('lang.facilties_create')}}</a>
                            </div>
                        </div>             
                        </div>
                        <div class="card-body">
                                <div class="table-responsive m-t-10">
                                    <table id="facilityTable"
                                        class="display nowrap table table-hover table-striped table-bordered table table-striped"
                                        cellspacing="0" width="100%">
                                        <thead>
                                        <tr>
                                            
                                            <th class="delete-all"><input type="checkbox" id="is_active"><label class="col-3 control-label" for="is_active"><a id="deleteAll"
                                            class="do_not_delete" href="javascript:void(0)"><i class="mdi mdi-delete"></i> {{trans('lang.all')}}</a></label></th>
                                    

                                            <th>{{trans('lang.facility_info')}}</th>

                                            <th>{{trans('lang.status')}}</th>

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



        var defaultImg = "{{ asset('/images/default_user.png') }}";

        var offest = 1;

        var pagesize = 10;

        var end = null;

        var endarray = [];

        var start = null;

        var user_number = [];



        var ref = database.collection('facilities');



        var append_list = '';

        

        $(document.body).on('click', '.redirecttopage', function () {

            var url = $(this).attr('data-url');

            window.location.href = url;

        });



        $(document).ready(function () {





            var inx = parseInt(offest) * parseInt(pagesize);

            jQuery("#overlay").show();



            append_list = document.getElementById('append_list1');

            append_list.innerHTML = '';

            ref.get().then(async function (snapshots) {



                html = '';

                if (snapshots.docs.length > 0) {

                    html = await buildHTML(snapshots);

                }



                jQuery("#overlay").hide();

                if (html != '') {

                    append_list.innerHTML = html;

                    start = snapshots.docs[snapshots.docs.length - 1];

                    endarray.push(snapshots.docs[0]);

                    $('.total_count').text(snapshots.docs.length); 

                    if (snapshots.docs.length < pagesize) {

                        jQuery("#data-table_paginate").hide();

                    }

                }
                else
                {
                    $('.total_count').text(0); 
                }

                var table =  $('#facilityTable').DataTable({

                    order: [[1, 'asc']],

                    columnDefs: [

                        {orderable: false, targets: [0,2,3]},

                    ],

                   "language": datatableLang,

                    responsive: true

                });
                table.on('search.dt', function() {
                    var filteredCount = table.rows({ search: 'applied' }).count();
                    $('.total_count').text(filteredCount);  
                });

            });



        });



        async function buildHTML(snapshots) {



            var html = '';

            await Promise.all(snapshots.docs.map(async (listval) => {

                var val = listval.data();

                var getData = await getListData(val);

                html += getData;



            }));

            return html;

        }



        function getListData(val) {

            var html = '';

            html = html + '<tr>';

            newdate = '';

            var id = val.id;

            var route1 = '{{route("parking-facilities.save",":id")}}';

            route1 = route1.replace(':id', id);



            html = html + '<td class="delete-all"><input type="checkbox" id="is_open_' + id + '" class="is_open" dataId="' + id + '"><label class="col-3 control-label"\n' +

                'for="is_open_' + id + '" ></label></td>';



            if (val.image == '' || val.image == null) {



                html = html + '<td><img class="rounded" style="width:50px" src="' + defaultImg + '" alt="image"><a href="' + route1 + '">' + val.name + '</a></td>';

            } else {

                html = html + '<td><img class="rounded" style="width:50px" src="' + val.image + '" alt="image"><a href="' + route1 + '">' + val.name + '</a></td>';

            }

            if (val.isEnable) {

                html = html + '<td><label class="switch"><input type="checkbox" checked id="' + val.id + '" name="isSwitch"><span class="slider round"></span></label></td>';

            } else {

                html = html + '<td><label class="switch"><input type="checkbox" id="' + val.id + '" name="isSwitch"><span class="slider round"></span></label></td>';

            }



            html = html + '<td><span class="action-btn"><a href="' + route1 + '"><i class="mdi mdi-lead-pencil"></i></a><a id="' + val.id + '" name="facility-delete" class="delete-btn" href="javascript:void(0)"><i class="mdi mdi-delete"></i></a></span></td>';



            html = html + '</tr>';

            return html;

        }





        $("#is_active").click(function () {

            $("#facilityTable .is_open").prop('checked', $(this).prop('checked'));

        });



        $("#deleteAll").click(function () {

            if ($('#facilityTable .is_open:checked').length) {

                if (confirm("{{trans('lang.selected_delete_alert')}}")) {

                    jQuery("#overlay").show();

                    var deleteCount = 0;

                    var totalCount = $('#facilityTable .is_open:checked').length;

                    $('#facilityTable .is_open:checked').each(async function () {

                        var dataId = $(this).attr('dataId');

                        await deleteDocumentWithImage('facilities',dataId,'image');

                            deleteCount++;  

                            if (deleteCount === totalCount) {                                

                                window.location.reload();

                            } 

                    });

                } else {

                    return false;

                }

            } else {

                alert("{{trans('lang.select_delete_alert')}}");

            }

        });



        $(document).on("click", "a[name='facility-delete']", async function (e) {

            if (confirm("{{trans('lang.delete_alert')}}")) {

                var id = this.id;

                await deleteDocumentWithImage('facilities',id,'image');

                window.location.href = '{{ url()->current() }}';

            } else {

                return false;

            }

        });



        $(document).on("click", "input[name='isSwitch']", function (e) {

            var ischeck = $(this).is(':checked');

            var id = this.id;

            database.collection('facilities').doc(id).update({'isEnable': ischeck ? true : false}).then(function (result) {

            });

        });



    </script>



@endsection

