@extends('layouts.app')

@section('content')

<div class="page-wrapper">

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">{{trans('lang.currency_table')}}</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">{{trans('lang.dashboard')}}</a></li>
                <li class="breadcrumb-item active">{{trans('lang.currency_table')}}</li>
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
                            <span class="icon mr-3"><img src="{{ asset('images/currency.png') }}"></span>
                            <h3 class="mb-0">{{trans('lang.currency_plural')}}</h3>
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
                                <h3 class="text-dark-2 mb-2 h4">{{trans('lang.currency_table')}}</h3>
                                <p class="mb-0 text-dark-2">{{trans('lang.currency_table_text')}}</p>
                            </div>
                            <div class="card-header-right d-flex align-items-center">
                                <div class="card-header-btn mr-3">
                                    <a class="btn-primary btn rounded-full" href="{{route('currency.create')}}"><i
                                            class="mdi mdi-plus mr-2"></i>{{trans('lang.currency_create')}}</a>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            <div id="data-table_processing" class="dataTables_processing panel panel-default"
                                style="display: none;">{{trans('lang.processing')}}
                            </div>

                            <div class="table-responsive m-t-10">
                                <table id="taxTable"
                                    class="display nowrap table table-hover table-striped table-bordered table table-striped"
                                    cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th class="delete-all"><input type="checkbox" id="is_active"><label
                                                    class="col-3 control-label" for="is_active"><a id="deleteAll"
                                                        class="do_not_delete" href="javascript:void(0)"><i
                                                            class="mdi mdi-delete"></i> {{trans('lang.all')}}</a></label>
                                            </th>

                                            <th>{{trans('lang.currency_name')}}</th>
                                            <th>{{trans('lang.currency_symbol')}}</th>
                                            <th>{{trans('lang.currency_code')}}</th>
                                            <th>{{trans('lang.symbole_at_right')}}</th>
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
</div>
@endsection

@section('scripts')


<script type="text/javascript">

    var database=firebase.firestore();


    var offest=1;
    var pagesize=10;
    var end=null;
    var endarray=[];
    var start=null;
    var user_number=[];

    var ref=database.collection('currency');

    var append_list='';

    $(document).ready(function() {

        $(document.body).on('click','.redirecttopage',function() {
            var url=$(this).attr('data-url');
            window.location.href=url;
        });

        var inx=parseInt(offest)*parseInt(pagesize);
        jQuery("#overlay").show();


        append_list=document.getElementById('append_list1');
        append_list.innerHTML='';
        ref.get().then(async function(snapshots) {

            html='';
            if(snapshots.docs.length>0) {
                html=await buildHTML(snapshots);
            }
            $('.total_count').html(snapshots.docs.length);
            jQuery("#overlay").hide();
            if(html!='') {
                append_list.innerHTML=html;
                start=snapshots.docs[snapshots.docs.length-1];
                endarray.push(snapshots.docs[0]);

                if(snapshots.docs.length<pagesize) {
                    jQuery("#data-table_paginate").hide();
                }
            }

            var table = $('#taxTable').DataTable({
                order: [[1,'asc']],
                columnDefs: [
                    {orderable: false,targets: [0,4,5,6]},
                ],
               "language": datatableLang,
            });
            table.on('search.dt', function() {
                    var filteredCount = table.rows({ search: 'applied' }).count();
                    $('.total_count').text(filteredCount);  // Update count
                });
        });


    });


    async function buildHTML(snapshots) {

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

        var id=val.id;
        var route1='{{route("currency.edit",":id")}}';
        route1=route1.replace(':id',id);

        html=html+'<td class="delete-all" class="do_not_delete"><input type="checkbox" id="is_open_'+id+'" class="is_open" dataId="'+id+'"><label class="col-3 control-label"\n'+
            'for="is_open_'+id+'" ></label></td>';
        html=html+'<td><a href="'+route1+'">'+(val.name? val.name:val.symbol)+'</a></td>';
        html=html+'<td>'+val.symbol+'</td>';
        html=html+'<td>'+(val.code? val.code:'')+'</td>';


        if(val.symbolAtRight) {
            html=html+'<td><span class="badge badge-success">Yes</span></td>';
        } else {
            html=html+'<td><span class="badge badge-danger">No</span></td>';
        }

        if(val.enable) {
            html=html+'<td><label class="switch"><input type="checkbox" checked id="'+val.id+'" name="isSwitch"><span class="slider round"></span></label></td>';
        } else {
            html=html+'<td><label class="switch"><input type="checkbox" id="'+val.id+'" name="isSwitch"><span class="slider round"></span></label></td>';
        }

        html=html+'<td><span class="action-btn"><a href="'+route1+'"><i class="mdi mdi-lead-pencil"></i></a><a id="'+val.id+'" name="currency-delete" class="delete-btn" href="javascript:void(0)"><i class="mdi mdi-delete"></i></a></span></td>';

        html=html+'</tr>';
        return html;
    }

    $("#is_active").click(function() {
        $("#taxTable .is_open").prop('checked',$(this).prop('checked'));
    });

    $("#deleteAll").click(function() {
        if($('#taxTable .is_open:checked').length) {
            if(confirm("{{trans('lang.selected_delete_alert')}}")) {
                jQuery("#overlay").show();
                var deleteCount=0;
                var totalCount=$('#taxTable .is_open:checked').length;
                $('#taxTable .is_open:checked').each(function() {
                    var dataId=$(this).attr('dataId');
                    database.collection('currency').doc(dataId).delete().then(function() {
                        deleteCount++;
                        if(deleteCount===totalCount) {
                            window.location.reload();
                        }
                    });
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
            database.collection('currency').doc(id).update({'enable': true}).then(function(result) {

            });
            database.collection('currency').where('enable',"==",true).get().then(function(snapshots) {
                var activeCurrency=snapshots.docs[0].data();
                var activeCurrencyId=activeCurrency.id;
                database.collection('currency').doc(activeCurrencyId).update({'enable': false});

                $("#append_list1 tr").each(function() {
                    $(this).find(".switch #"+activeCurrencyId).prop('checked',false);
                });
            });
        } else {
            database.collection('currency').where('enable',"==",true).get().then(function(snapshots) {
                var activeCurrency=snapshots.docs[0].data();
                var activeCurrencyId=activeCurrency.id;
                if(snapshots.docs.length==1&&activeCurrencyId==id) {
                    alert("{{trans('lang.currency_delete_alert')}}");
                    $("#"+id).prop('checked',true);
                    return false;
                } else {
                    database.collection('currency').doc(id).update({'enable': false}).then(function(result) {
                    });
                }
            });
        }

    });

    $(document).on("click","a[name='currency-delete']",function(e) {
        if(confirm("{{trans('lang.delete_alert')}}")) {
            var id=this.id;
            jQuery("#overlay").show();
            database.collection('currency').doc(id).delete().then(function(result) {
                window.location.href='{{ url()->current() }}';
            });
        } else {
            return false;
        }
    });

</script>

@endsection