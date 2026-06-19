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
                <h5 class="title">{{ __($page_title) }}</h5>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __("Thumbnail") }}</th>
                            <th>{{ __("Vendor") }}</th>
                            <th>{{ __("Service Name") }}</th>
                            <th>{{ __("Category") }}</th>
                            <th>{{ __("Price") }}</th>
                            <th>{{ __("Rejected Reason") }}</th>
                            <th>{{ __("Status") }}</th>
                            <th>{{ __("Action") }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($services as $key => $item)
                            <tr data-item="{{ $item->editData }}">
                                <td>
                                    <ul class="user-list">
                                        <li><img src="{{ get_image($item->thumbnail,'service') }}" alt="flag"></li>
                                    </ul>
                                </td>
                                <td><span>{{ $item->vendor->firstname }} {{ $item->vendor->lastname }}</span></td>
                                <td><span>{{ $item->service_name ?? 'N/A' }}</span></td>
                                <td><span>{{ $item->category->name ?? 'N/A'}}</span></td>
                                <td><span>{{ $item->price ?? 'N/A' }} {{ get_default_currency_code() }}</span></td>

                                <td> <span>{{ @$item->rejected_reason}}</span> </td>
                                <td>
                                    @if (@$item->status==1)
                                        <span class="badge badge--info">{{ __("Active") }}</span>
                                    @elseif(@$item->status==2)
                                        <span class="badge badge--warning">{{ __("Pending") }}</span>
                                    @elseif(@$item->status==6)
                                        <span class="badge badge--secondary ">{{ __("Disable") }}</span>
                                    @else
                                        <span class="badge badge--danger">{{ __("Rejected") }}</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($item->name != admin_role_const()::SUPER_ADMIN)
                                        @include('admin.components.link.edit-default',[
                                            'class'         => "edit-modal-button",
                                            'permission'    => "admin..update",
                                        ])
                                        @include('admin.components.link.info-default',[
                                            'href'          => setRoute('admin.service.details', $item->id),
                                            'permission'    => "admin.service.order.details",
                                    ])
                                    @endif
                                </td>
                            </tr>
                        @empty
                            @include('admin.components.alerts.empty',['colspan' => 9])
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{ $services->links() }}

    {{-- Edit Admin Role Modal --}}
    @include('admin.components.modals.edit-service')

@endsection

@push('script')
    <script>

        $(".service-delete-btn").click(function(){
            var oldData = JSON.parse($(this).parents("tr").attr("data-item"));
            var actionRoute =  "{{ setRoute('admin.service.delete') }}";
            var target      = oldData.id;
            var message     = "Are you sure to delete this category";

            openDeleteModal(actionRoute,target,message);

        });

        switcherAjax("{{ setRoute('admin.service.status.update') }}");

    </script>
@endpush
