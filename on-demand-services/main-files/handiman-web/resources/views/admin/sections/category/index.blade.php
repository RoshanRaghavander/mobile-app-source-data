@extends('admin.layouts.master')

@push('css')
<link rel="stylesheet" href="{{ asset('backend/css/fontawesome-iconpicker.css') }}">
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
                <h5 class="title">{{ $page_title }}</h5>
                <div class="table-btn-area">
                    @include('admin.components.link.add-default',[
                        'href'          => "#role-add",
                        'class'         => "modal-btn",
                        'text'          => __("Add New"),
                        'permission'    => "admin.admins.role.store",
                    ])
                </div>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __("SL") }}</th>
                            <th>{{ __("Category Name") }}</th>
                            <th>{{ __("Create By") }}</th>
                            <th>{{ __("Home") }}</th>
                            <th>{{ __("Status") }}</th>
                            <th>{{ __("Action") }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $key => $item)
                            <tr data-item="{{ $item->editData }}">
                                <td>{{ $key + $categories->firstItem() }}</td>
                                <td><span>{{ $item->name }}</span></td>
                                <td><span>{{ $item->admin->firstname }} {{ $item->admin->lastname }}</span></td>
                                <td>
                                    @if ($item->home==1)
                                        <span class="badge badge--success">{{ __("Yes") }}</span>
                                    @else
                                        <span class="badge badge--danger">{{ __("No") }}</span>
                                    @endif
                                </td>

                                <td>
                                    @include('admin.components.form.switcher',[
                                        'name'          => 'category_status',
                                        'value'         => $item->status,
                                        'options'       => [__('Enable') => 1,__('Disable') => 0],
                                        'onload'        => true,
                                        'data_target'   => $item->id,
                                        'permission'    => "admin.category.status.update",
                                    ])
                                </td>

                                <td>
                                    @if ($item->name != admin_role_const()::SUPER_ADMIN)
                                        @include('admin.components.link.edit-default',[
                                            'class'         => "edit-modal-button",
                                            'permission'    => "admin.admins.role.update",
                                        ])
                                        @include('admin.components.link.delete-default',[
                                            'class'         => "category-delete-btn",
                                            'permission'    => "admin.category.delete",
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
    {{ $categories->links() }}

    {{-- Add Admin Role Modal --}}
    @include('admin.components.modals.add-category',[
        'state' => $state,
    ])

    {{-- Edit Admin Role Modal --}}
    @include('admin.components.modals.edit-category',[
        'state' => $state,
    ])

@endsection

@push('script')
    <script src="{{ asset('backend/js/fontawesome-iconpicker.js') }}"></script>
        <script>
            // icon picker
            $('.icp-auto').iconpicker();

            $(".category-delete-btn").click(function(){
                var oldData = JSON.parse($(this).parents("tr").attr("data-item"));
                var actionRoute =  "{{ setRoute('admin.category.delete') }}";
                var target      = oldData.id;
                var message     = "Are you sure to delete this category";

                openDeleteModal(actionRoute,target,message);
            });


            switcherAjax("{{ setRoute('admin.category.status.update') }}");

    </script>
@endpush
