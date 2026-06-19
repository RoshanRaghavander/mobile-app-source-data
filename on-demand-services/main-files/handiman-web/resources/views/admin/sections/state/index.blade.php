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
    ], 'active' => __("Admin Care")])
@endsection

@section('content')
    <div class="table-area">
        <div class="table-wrapper">
            <div class="table-header">
                <h5 class="title">{{ __("All States") }}</h5>
                <div class="table-btn-area">
                    @include('admin.components.link.add-default',[
                        'href'          => "#state-add",
                        'class'         => "modal-btn",
                        'text'          => __("Add New"),
                        'permission'    => "admin.state.store",
                    ])
                </div>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __("SL") }}</th>
                            <th>{{ __("State") }}</th>
                            <th>{{ __("Create By") }}</th>
                            <th>{{ __("Status") }}</th>
                            <th>{{ __("Action") }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($services as $key => $item)
                            <tr data-item="{{ $item->editData }}">
                                <td>{{ $key + $services->firstItem() }}</td>
                                <td><span>{{ $item->name }}</span></td>
                                <td><span> {{ $item->admin->firstname }} {{ $item->admin->lastname }}</span></td>
                                <td>
                                    @include('admin.components.form.switcher',[
                                        'name'          => 'state_status',
                                        'value'         => $item->status,
                                        'options'       => [__('Enable') => 1,__('Disable') => 0],
                                        'onload'        => true,
                                        'data_target'   => $item->id,
                                        'permission'    => "admin.state.update",
                                    ])
                                </td>
                                {{-- <td>{{ $item->assignRole->count() }}</td> --}}
                                <td>
                                    @if ($item->name != admin_role_const()::SUPER_ADMIN)
                                        @include('admin.components.link.edit-default',[
                                            'class'         => "edit-modal-button",
                                            'permission'    => "admin.state.update",
                                        ])
                                        @include('admin.components.link.delete-default',[
                                            'class'         => "state-delete-btn",
                                            'permission'    => "admin.state.delete",
                                        ])
                                    @endif
                                </td>
                            </tr>
                        @empty
                            @include('admin.components.alerts.empty',['colspan' => 5])
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{ $services->links() }}

    {{-- Add Admin Role Modal --}}
    @include('admin.components.modals.add-state')

    {{-- Edit Admin Role Modal --}}
    @include('admin.components.modals.edit-state')

@endsection

@push('script')
    <script>

        $(".state-delete-btn").click(function(){
            var oldData = JSON.parse($(this).parents("tr").attr("data-item"));
            var actionRoute =  "{{ setRoute('admin.state.delete') }}";
            var target      = oldData.id;
            var message     = '{{ __("Are you sure to delete this State") }}';
            var remove     = '{{ __("Remove") }}'

            openDeleteModal(actionRoute,target,message,remove);

        });

        switcherAjax("{{ setRoute('admin.state.status.update') }}");

    </script>
@endpush
