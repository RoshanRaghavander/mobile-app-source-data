@extends('admin.layouts.master')

@push('css')
    <style>
        .fileholder {
            min-height: 194px !important;
        }

        .fileholder-files-view-wrp.accept-single-file .fileholder-single-file-view,.fileholder-files-view-wrp.fileholder-perview-single .fileholder-single-file-view{
            height: 150px !important;
        }
    </style>
@endpush

@section('page-title')
    @include('admin.components.page-title',['title' => __($page_title)])
@endsection

@section('breadcrumb')
    @include('admin.components.breadcrumb',['breadcrumbs' => [
        [
            'name'  => __("Dashboard"),
            'url'   => setRoute("admin.dashboard"),
        ]
    ], 'active' => __("Cites")])
@endsection

@section('content')
    <div class="table-area">
        <div class="table-wrapper">
            <div class="table-header">
                <h5 class="title">{{ __("All States") }}</h5>
                <div class="table-btn-area">
                    @include('admin.components.link.add-default',[
                        'href'          => "#city-add",
                        'class'         => "modal-btn",
                        'text'          => __("Add New"),
                        'permission'    => "admin.city.store",
                    ])
                </div>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __("SL") }}</th>
                            <th>{{ __("City") }}</th>
                            <th>{{ __("State") }}</th>
                            <th>{{ __("Create By") }} </th>
                            <th>{{ __("Status") }}</th>
                            <th>{{ __("Action") }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($city as $key => $item)
                            <tr data-item="{{ $item->editData }}">
                                <td>{{ $key + $city->firstItem() }}</td>
                                <td><span>{{ $item->name }}</span></td>
                                <td><span>{{ $item->state->name }}  </span></td>
                                <td><span> {{ $item->admin->firstname }} {{ $item->admin->lastname }}</span></td>
                                <td>
                                    @include('admin.components.form.switcher',[
                                        'name'          => 'city_status',
                                        'value'         => $item->status,
                                        'options'       => [__('Enable') => 1,__('Disable') => 0],
                                        'onload'        => true,
                                        'data_target'   => $item->id,
                                        'permission'    => "admin.city.update",
                                    ])
                                </td>
                                {{-- <td>{{ $item->assignRole->count() }}</td> --}}
                                <td>
                                    @if ($item->name != admin_role_const()::SUPER_ADMIN)
                                        @include('admin.components.link.edit-default',[
                                            'class'         => "edit-modal-button",
                                            'permission'    => "admin.city.update",
                                        ])
                                        @include('admin.components.link.delete-default',[
                                            'class'         => "city-delete-btn",
                                            'permission'    => "admin.city.delete",
                                        ])
                                    @endif
                                </td>
                            </tr>
                        @empty
                            @include('admin.components.alerts.empty',['colspan' => 6])
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{ $city->links() }}

    {{-- Add Admin Role Modal --}}
    @include('admin.components.modals.add-city',[
        'state' => $state,
    ])

    {{-- Edit Admin Role Modal --}}
    @include('admin.components.modals.edit-city',[
        'state' => $state,
    ])

@endsection

@push('script')
    <script>

        $(".city-delete-btn").click(function(){
            var oldData = JSON.parse($(this).parents("tr").attr("data-item"));
            var actionRoute =  "{{ setRoute('admin.city.delete') }}";
            var target      = oldData.id;
            var message     = '{{ __("Are you sure to delete this State") }}';
            var remove     = '{{ __("Remove") }}'

            openDeleteModal(actionRoute,target,message,remove);

        });

        // $(".city-delete-btn").click(function(){
        //     var oldData = JSON.parse($(this).parents("tr").attr("data-item"));
        //     var actionRoute =  "{{ setRoute('admin.city.delete') }}";
        //     var target      = oldData.id;
        //     var message     = "Are you sure to delete this City";

        //     openDeleteModal(actionRoute,target,message);

        // });

        switcherAjax("{{ setRoute('admin.city.status.update') }}");

    </script>
@endpush
