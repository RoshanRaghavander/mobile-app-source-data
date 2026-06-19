@extends('layouts.app')





@section('content')

<div class="page-wrapper">

    <div class="row page-titles">

        <div class="col-md-5 align-self-center">

            <h3 class="text-themecolor">{{trans('lang.languages')}}</h3>

        </div>

        <div class="col-md-7 align-self-center">

            <ol class="breadcrumb">

                <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">{{trans('lang.dashboard')}}</a></li>

                <li class="breadcrumb-item active">{{trans('lang.languages')}}</li>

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
                            <span class="icon mr-3"><img src="{{ asset('images/language.png') }}"></span>
                            <h3 class="mb-0">{{trans('lang.languages')}}</h3>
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
                                <h3 class="text-dark-2 mb-2 h4">{{trans('lang.languages')}}</h3>
                                <p class="mb-0 text-dark-2">{{trans('lang.language_table_text')}}</p>
                            </div>
                            <div class="card-header-right d-flex align-items-center">
                                <div class="card-header-btn mr-3">
                                    <a class="btn-primary btn rounded-full"
                                        href="{!! route('settings.languages.save') !!}"><i
                                            class="mdi mdi-plus mr-2"></i>{{trans('lang.language_create')}}</a>
                                </div>
                            </div>
                        </div>


                        <div class="card-body">

                        </div>

                        <div class="table-responsive m-t-10">

                            <table id="languageTable"
                                class="display nowrap table table-hover table-striped table-bordered table table-striped no-footer dataTable dtr-inline collapsed"
                                cellspacing="0" width="100%">

                                <thead>

                                    <tr>

                                        <th class="delete-all"><input type="checkbox" id="is_active"><label
                                                class="col-3 control-label" for="is_active"><a id="deleteAll"
                                                    class="do_not_delete" href="javascript:void(0)"><i
                                                        class="mdi mdi-delete"></i> {{trans('lang.all')}}</a></label>

                                        </th>

                                        

                                        <th>{{trans('lang.name')}}</th>

                                        <th>{{trans('lang.code')}}</th>

                                        <th>{{trans('lang.active')}}</th>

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

@endsection





@section('scripts')



<script type="text/javascript">

    var database=firebase.firestore();



    var ref=database.collection('languages');

    var placeholderImage="{{ asset('/images/default_user.png') }}";

    var append_list='';



    $(document).ready(function() {



        jQuery("#overlay").show();



        append_list=document.getElementById('append_list1');

        append_list.innerHTML='';



        ref.get().then(async function(snapshots) {



            var html='';

            html=await buildHTML(snapshots);
            $('.total_count').html(snapshots.docs.length)
            if(html!='') {

                append_list.innerHTML=html;

            }

            var table = $('#languageTable').DataTable({

                order: [[1,'asc']],

                columnDefs: [

                    {orderable: false,targets: [0,3,4]},

                ],

               "language": datatableLang,

            });
            table.on('search.dt', function() {
                    var filteredCount = table.rows({ search: 'applied' }).count();
                    $('.total_count').text(filteredCount);  // Update count
                });


            jQuery("#overlay").hide();

        });

    });



    async function buildHTML(snapshots) {

        var html='';

        await Promise.all(snapshots.docs.map(async (listval) => {

            var val=listval.data();

            var getData=await getListData(val);

            html+=getData;

        }));

        return html;

    }



    function getListData(val) {

        var html='';



        html=html+'<tr>';

        newdate='';

        var id=val.id;

        var route1='{{route("settings.languages.save",":id")}}';

        route1=route1.replace(':id',id);

        html=html+'<td class="delete-all"><input type="checkbox" id="is_open_'+id+'" class="is_open" dataId="'+id+'"><label class="col-3 control-label"\n'+

            'for="is_open_'+id+'" ></label></td>';

        if(val.image==''||val.image==null) {

            var image=placeholderImage;

        } else {

            var image=val.image;

        }

        ImageHtml='<img  onerror="this.onerror=null;this.src=\''+placeholderImage+'\'" src="'+image+'" class="rounded" style="width:50px" >';


        html=html+'<td>'+ImageHtml+'<a href="'+route1+'">'+val.name+'</a></td>';



        html=html+'<td>'+val.code+'</td>';



        if(val.enable) {

            html=html+'<td><label class="switch"><input type="checkbox" checked id="'+val.id+'" name="isSwitch"><span class="slider round"></span></label></td>';

        } else {

            html=html+'<td><label class="switch"><input type="checkbox" id="'+val.id+'" name="isSwitch"><span class="slider round"></span></label></td>';

        }



        html=html+'<td><span class="action-btn"><a href="'+route1+'"><i class="mdi mdi-lead-pencil"></i></a><a id="'+val.id+'" class="delete-btn" name="lang-delete" href="javascript:void(0)"><i class="mdi mdi-delete"></i></a></span></td>';



        html=html+'</tr>';



        return html;

    }



    $("#is_active").click(function() {

        $("#languageTable .is_open").prop('checked',$(this).prop('checked'));

    });



    $("#deleteAll").click(function() {

        if($('#languageTable .is_open:checked').length) {

            if(confirm("{{trans('lang.selected_delete_alert')}}")) {

                jQuery("#overlay").show();

                var deleteCount=0;

                var totalCount=$('#languageTable .is_open:checked').length;

                $('#languageTable .is_open:checked').each(async function() {

                    var dataId=$(this).attr('dataId');

                    await deleteDocumentWithImage('languages',dataId,'image');

                    deleteCount++;

                    if(deleteCount===totalCount) {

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



    $(document).on("click","input[name='isSwitch']",function(e) {

        var ischeck=$(this).is(':checked');

        var id=this.id;

        if(ischeck) {

            database.collection('languages').doc(id).update({

                'enable': true

            }).then(function(result) {

            });

        } else {

            database.collection('languages').doc(id).update({'enable': false});

            database.collection('languages').where('enable',"==",true).get().then(function(snapshots) {

                if(snapshots.docs.length>0) {

                } else {

                    database.collection('languages').doc(id).update({'enable': true});

                    alert("{{trans('lang.language_switch_alert')}}");

                    $("#"+id).prop('checked',true);



                }

            });

        }

    });



    $(document).on("click","a[name='lang-delete']",async function(e) {

        var id=this.id;

        if(confirm("{{trans('lang.delete_alert')}}")) {

            await deleteDocumentWithImage('languages',id,'image');

            window.location.href='{{ url()->current() }}';

        } else {

            return false;

        }

    });



</script>



@endsection