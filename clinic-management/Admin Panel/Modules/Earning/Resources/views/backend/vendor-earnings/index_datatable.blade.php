@extends('backend.layouts.app')

@section('title') {{ __($module_title) }} @endsection

@section('content')
    <div class="table-content mb-5">
        <table id="datatable" class="table table-responsive"></table>
    </div>
    <div data-render="app">
        <view-commissions-offcanvas></view-commissions-offcanvas>
        <earning-form-offcanvas 
            create-title="{{ __('Create') }} {{ __($module_title) }}"
            edit-title="{{ __('Create') }} {{ __('Staff Payout') }}" 
            commission-type="laboratory_commission">
        </earning-form-offcanvas>
    </div>
@endsection

@push('after-styles')
    <link rel="stylesheet" href="{{ mix('modules/earning/style.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/datatable/datatables.min.css') }}">
@endpush

@push('after-scripts')
<script src="{{ mix('modules/earning/script.js') }}"></script>
<script src="{{ asset('js/form-offcanvas/index.js') }}" defer></script>
<script src="{{ asset('js/form-modal/index.js') }}" defer></script>
<script src="{{ asset('vendor/datatable/datatables.min.js') }}"></script>

<script type="text/javascript" defer>
        const isMultiVendor = {{ isset($isMultiVendor) && $isMultiVendor ? 'true' : 'false' }};

        const columns = [
            {
                data: 'user_id',
                name: 'user_id',
                title: "{{ __('earning.lbl_name') }}",
                orderable: true,
                searchable: true
            },

            {
                data: 'total_service_amount',
                name: 'total_service_amount',
                title: "{{ __('earning.lbl_total_earning') }} <small class='text'>(no exclusive tax added)</small>",
                orderable: false,
                searchable: false
            },
            {
                data: 'total_commission_earn',
                name: 'total_commission_earn',
                title: "{{ __('earning.lbl_total_commission') }}",
                orderable: false,
                searchable: false
            },
            {
                data: 'admin_earnings',
                name: 'admin_earnings',
                title: "{{ __('earning.lbl_admin_earnings') }}",
                orderable: false,
                searchable: false
            },
            @if(isset($isMultiVendor) && $isMultiVendor)
            {
                data: 'clinicadmin_earning',
                name: 'clinicadmin_earning',
                title: "{{ __('earning.clinicadmin_earning') }}",
                orderable: false,
                searchable: false
            },
            @endif

            {
                data: 'updated_at',
                name: 'updated_at',
                title: "{{ __('service.lbl_update_at') }}",
                orderable: true,
                visible: false
            }
        ];

        const actionColumn = [{
            data: 'action',
            name: 'action',
            orderable: false,
            searchable: false,
            title: "{{ __('service.lbl_action') }}",
            width: '5%'
        }];

        const customFieldColumns = JSON.parse(@json($columns));
        const finalColumns = [...columns, ...customFieldColumns, ...actionColumn];

        document.addEventListener('DOMContentLoaded', function() {
            initDatatable({
                url: '{{ route("backend.$module_name.index_data") }}',
                finalColumns,
                orderColumn: [[1, "desc"]],
                advanceFilter: function() {
                    return {};
                }
            });
        });
    </script>
@endpush
