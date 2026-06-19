@extends('layouts.app')


@section('content')
<div class="page-wrapper">
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">{{trans('lang.inquiry')}}</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{url('/dashboard')}}">{{trans('lang.dashboard')}}</a></li>
                <li class="breadcrumb-item active">{{trans('lang.inquiry')}}</li>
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
                            <span class="icon mr-3"><img src="{{ asset('images/faq.png') }}"></span>
                            <h3 class="mb-0">{{trans('lang.inquiry')}}</h3>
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
                                <h3 class="text-dark-2 mb-2 h4">{{trans('lang.inquiry')}}</h3>
                                <p class="mb-0 text-dark-2">{{trans('lang.inquiry_table_text')}}</p>
                            </div>

                        </div>
                        <div class="card-body">
                            <div class="table-responsive m-t-10">
                                <table id="inquiryTable"
                                    class="display  table table-hover table-striped table-bordered table table-striped"
                                    cellspacing="0" width="100%">
                                    <thead>
                                        <tr>
                                            <th>{{trans('lang.user')}}</th>
                                            <th>{{trans('lang.email')}}</th>
                                            <th>{{trans('lang.phone')}}</th>
                                            <th>{{trans('lang.message')}}</th>
                                            <th>{{trans('lang.createdAt')}}</th>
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

    var ref=database.collection('inquiry');
    var append_list='';

    $(document).ready(function() {

        jQuery("#overlay").show();

        const table=$('#inquiryTable').DataTable({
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

                const orderableColumns=['name','email','phone','message','createdAt','']; 

                const orderByField=orderableColumns[orderColumnIndex]; 

                if(searchValue.length>=3||searchValue.length===0) {
                    $('#overlay').show();
                }

                await ref.get().then(async function(querySnapshot) {
                    if(querySnapshot.empty) {
                        $('.total_count').html('0');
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

                    let records=[];
                    let filteredRecords=[];

                    await Promise.all(querySnapshot.docs.map(async (doc) => {
                        let childData=doc.data();
                        childData.id=doc.id;                            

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
                                (childData.name&&childData.name.toString().toLowerCase().includes(searchValue))||
                                (childData.email&&childData.email.toString().toLowerCase().includes(searchValue))
                                ||(createdAt&&createdAt.toString().toLowerCase().indexOf(searchValue)>-1)||(childData.phone&&childData.phone.toString().toLowerCase().includes(searchValue))||(childData.message&&childData.message.toString().toLowerCase().includes(searchValue))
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
                    $('.total_count').html(totalRecords);
                    const paginatedRecords=filteredRecords.slice(start,start+length);

                    await Promise.all(paginatedRecords.map(async (childData) => {
                        var getData=await buildHTML(childData);

                        records.push(getData);
                    }));

                    $('#overlay').hide(); 
                    callback({
                        draw: data.draw,
                        recordsTotal: totalRecords, 
                        recordsFiltered: totalRecords, 
                        data: records 
                    });
                }).catch(function(error) {
                    console.error("Error fetching data from Firestore:",error);
                    $('#overlay').hide(); 
                    callback({
                        draw: data.draw,
                        recordsTotal: 0,
                        recordsFiltered: 0,
                        data: [] 
                    });
                });
            },
            order: [4,'desc'],
            columnDefs: [
                {
                    orderable: false,
                    targets: [5],
                },
                {
                    type: 'date',
                    render: function(data) {
                        return data;
                    },
                    targets: [4],
                }

            ],
           "language": datatableLang,
        });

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
    });

    function buildHTML(val) {
        var html=[];

        var id=val.id;
        var route1='{{route("settings.inquiry.show",":id")}}';
        route1=route1.replace(':id',id);

        html.push(val.name);

        html.push(shortEmail(val.email));
        html.push(EditPhoneNumber(val.phone));

        html.push((val.message).substr(0,20)+'...');
        var date='';
        var time='';
        if(val.hasOwnProperty("createdAt")) {
            date=val.createdAt.toDate().toDateString();
            time=val.createdAt.toDate().toLocaleTimeString('en-US');

        }
        html.push('<span class="dt-time">'+date+' '+time+'</span>');
        html.push('<span class="action-btn"><a href="'+route1+'"><i class="mdi mdi-eye"></i></a></span>');

        return html;
    }

</script>

@endsection