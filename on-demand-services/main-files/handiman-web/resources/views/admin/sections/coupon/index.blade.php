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
    ], 'active' => __("Coupon")])
@endsection

@section('content')
    <div class="table-area">
        <div class="table-wrapper">
            <div class="table-header">
                <h5 class="title">{{ __("All Coupons") }}</h5>
                <div class="table-btn-area">
                    @include('admin.components.link.add-default',[
                        'href'          => "#coupon-add",
                        'class'         => "modal-btn",
                        'text'          => "Add New",
                        'permission'    => "admin.coupon.store",
                    ])
                </div>
            </div>
            <div class="table-responsive">
                <table class="custom-table">
                    <thead>
                        <tr>
                            <th>{{ __("SL") }}</th>
                            <th>{{ __("Coupon Code") }}</th>
                            <th>{{ __("Coupon Amount") }}</th>
                            <th>{{ __("Count") }}</th>
                            <th>{{ __("Coupon Used") }}</th>
                            <th>{{ __("Valid Date") }}</th>
                            <th>{{ __("Status") }}</th>
                            <th>{{ __("Action") }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($coupon as $key => $item)
                            <tr data-item="{{ $item->editData }}">
                                <td>{{ $key + $coupon->firstItem() }}</td>
                                <td><span>{{ $item->code ?? 'N/A' }}</span></td>
                                <td><span>${{ number_format($item->amount) ?? 'N/A'}}</span></td>
                                <td><span>{{ $item->coupon_count ?? 'N/A'}}</span></td>
                                <td><span>{{ $item->coupon_used ?? 'N/A'}}</span></td>
                                <td><span>{{ $item->valid_date ?? 'N/A' }}</span></td>

                                <td>
                                    @include('admin.components.form.switcher',[
                                        'name'          => 'coupon_status',
                                        'value'         => $item->status,
                                        'options'       => [__('Enable') => 1,__('Disable') => 0],
                                        'onload'        => true,
                                        'data_target'   => $item->id,
                                        'permission'    => "admin.coupon.status.update",
                                    ])
                                </td>
                                {{-- <td>{{ $item->assignRole->count() }}</td> --}}
                                <td>
                                    @if ($item->name != admin_role_const()::SUPER_ADMIN)
                                        @include('admin.components.link.edit-default',[
                                            'class'         => "edit-modal-button",
                                            'permission'    => "admin.coupon.update",
                                        ])
                                        @include('admin.components.link.delete-default',[
                                            'class'         => "coupon-delete-btn",
                                            'permission'    => "admin.coupon.delete",
                                        ])
                                    @endif
                                </td>
                            </tr>
                        @empty
                            @include('admin.components.alerts.empty',['colspan' => 8])
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{ $coupon->links() }}

    {{-- Add Admin coupon Modal --}}
    @include('admin.components.modals.add-coupon')

    {{-- Edit Admin coupon Modal --}}
    @include('admin.components.modals.edit-coupon')

@endsection

@push('script')
    <script>

        $(".coupon-delete-btn").click(function(){
            var oldData = JSON.parse($(this).parents("tr").attr("data-item"));
            var actionRoute =  "{{ setRoute('admin.coupon.delete') }}";
            var target      = oldData.id;
            var message     = "Are you sure to delete this coupon";

            openDeleteModal(actionRoute,target,message);

        });

        switcherAjax("{{ setRoute('admin.coupon.status.update') }}");

    </script>
@endpush
