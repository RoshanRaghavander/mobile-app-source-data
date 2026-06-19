 @extends('backend.layouts.app')
@section('title')
    {{ __('appointment.assign_test_case_list') }}
@endsection
@section('content')
    <div class="table-content mb-5">
        <x-backend.section-header>
            <div class="d-flex flex-wrap gap-3">
                @if (auth()->user()->can('delete_encounter') || auth()->user()->hasRole(['admin', 'demo_admin']))
                    <x-backend.quick-action url="{{ route('backend.encounter.assign-test-case-bulk-action') }}">
                        <div class="">
                            <select name="action_type" class="select2 form-select col-12" id="quick-action-type" style="width:100%">
                                <option value="">{{ __('messages.no_action') }}</option>
                                @if (auth()->user()->can('delete_encounter') || auth()->user()->hasRole(['admin', 'demo_admin']))
                                    <option value="delete">{{ __('messages.delete') }}</option>
                                @endif
                            </select>
                        </div>
                    </x-backend.quick-action>
                @endif
                <div>
                    <button type="button" class="btn btn-primary" data-modal="export">
                        <i class="ph ph-export me-1"></i> {{ __('messages.export') }}
                    </button>
                </div>
            </div>
            <x-slot name="toolbar">
                <div>
                    <div class="datatable-filter rounded border">
                        <select name="column_payment_status" id="column_payment_status" class="select2 form-control" data-filter="select" style="width: 100%">
                            <option value="">{{ __('messages.all') }}</option>
                            <option value="0">{{ __('messages.unpaid') }}</option>
                            <option value="1">{{ __('messages.paid') }}</option>
                        </select>
                    </div>
                </div>
                <div>
                    <div class="datatable-filter rounded border">
                        <select name="column_test_case_status" id="column_test_case_status" class="select2 form-control" data-filter="select" style="width: 100%">
                            <option value="">{{ __('messages.all') }}</option>
                            <option value="0">{{ __('appointment.pending') }}</option>
                            <option value="1">{{ __('appointment.in_progress') }}</option>
                            <option value="2">{{ __('appointment.completed') }}</option>
                        </select>
                    </div>
                </div>
                <div class="input-group flex-nowrap rounded border">
                    <span class="input-group-text" id="addon-wrapping"><i class="fa-solid fa-magnifying-glass"></i></span>
                    <input type="text" class="form-control dt-search" placeholder="{{ __('messages.search') }}..." aria-describedby="addon-wrapping">
                </div>
            </x-slot>
        </x-backend.section-header>
        <table id="datatable" class="table table-responsive">
        </table>
    </div>
@endsection
@push('after-styles')
<link rel="stylesheet" href="{{ mix('modules/appointment/style.css') }}">
<link rel="stylesheet" href="{{ asset('vendor/datatable/datatables.min.css') }}">
<style>
    .select2-dropdown {
        z-index: 9999;
    }
    .select2-container {
        width: 100% !important;
    }
</style>
@endpush

@push('after-scripts')
<script src="{{ mix('modules/appointment/script.js') }}"></script>
<script src="{{ asset('js/form-modal/index.js') }}" defer></script>
<script src="{{ asset('vendor/datatable/datatables.min.js') }}"></script>

<script type="text/javascript" defer>
const columns = [
    {
        name: 'check',
        data: 'check',
        title: '<input type="checkbox" class="form-check-input" name="select_all_table" id="select-all-table" onclick="selectAllTable(this)">',
        width: '0%',
        exportable: false,
        orderable: false,
        searchable: false,
    },
    {
        data: 'id',
        name: 'id',
        title: "{{ __('appointment.lbl_id') }}",
        searchable: false,
        orderable: true
    },
    {
        data: 'encounter_id',
        name: 'encounter_id',
        title: "{{ __('appointment.encounter_id') }}",
        orderable: true,
        searchable: false
    },
    {
        data: 'patient_name',
        name: 'patient_name',
        title: "{{ __('appointment.lbl_patient_name') }}",
        orderable: false,
        searchable: true
    },
    {
        data: 'clinic_name',
        name: 'clinic_name',
        title: "{{ __('appointment.lbl_clinic') }}",
        orderable: false,
        searchable: true
    },
    {
        data: 'lab_name',
        name: 'lab_name',
        title: "{{ __('appointment.lbl_lab_name') }}",
        orderable: true,
        searchable: true
    },
    {
        data: 'labortarist_name',
        name: 'labortarist_name',
        title: "{{ __('appointment.labortarist') }}",
        orderable: false,
        searchable: true
    },
    {
        data: 'test_case_name',
        name: 'test_case_name',
        title: "{{ __('appointment.lbl_test_case') }}",
        orderable: true,
        searchable: true
    },
    {
        data: 'price',
        name: 'price',
        title: "{{ __('appointment.price') }}",
        orderable: true,
        searchable: false
    },
    {
        data: 'payment_status',
        name: 'payment_status',
        title: "{{ __('appointment.lbl_payment_status') }}",
        orderable: true,
        searchable: false,
        width: '150px'
    },
    {
        data: 'test_case_status',
        name: 'test_case_status',
        title: "{{ __('appointment.test_case_status') }}",
        orderable: true,
        searchable: false,
        width: '150px'
    }
];

const actionColumn = [{
    data: 'action',
    name: 'action',
    title: "{{ __('messages.action') }}",
    orderable: false,
    searchable: false,
    width: '150px',
    className: 'text-center',
    render: function(data, type, row) {
        let deleteUrl = "{{ route('backend.encounter.delete-test-case', ':id') }}".replace(':id', row.id);
        let html = '<div class="d-flex gap-2 align-items-center justify-content-center w-100" style="min-width: 120px;">';
        
        // Lab Report View Button
        if (row.lab_report) {
            html += row.lab_report;
        } else {
            html += '<span style="width: 20px; display: inline-block;"></span>';
        }
        
        // Upload Button
        html += '<button type="button" class="btn text-info p-0 btn-upload-lab-report d-flex align-items-center justify-content-center" style="font-size: 16px;" data-id="' + row.id + '" data-encounter-id="' + row.encounter_id + '" data-bs-toggle="tooltip" title="{{ __("messages.upload") }} Lab Report"><i class="ph ph-file-arrow-up"></i></button>';
        
        // Delete Button
        html += '<a href="' + deleteUrl + '" id="delete-test-case-' + row.id + '" class="btn text-danger p-0 d-flex align-items-center justify-content-center" style="font-size: 16px;" data-type="ajax" data-method="DELETE" data-token="{{ csrf_token() }}" data-bs-toggle="tooltip" title="{{ __("messages.delete") }}" data-confirm="{{ __("messages.are_you_sure?") }}"><i class="ph ph-trash"></i></a>';
        
        html += '</div>';
        return html;
    }
}];

let finalColumns = [...columns, ...actionColumn];

document.addEventListener('DOMContentLoaded', (event) => {
    initDatatable({
        url: '{{ route("backend.encounter.assign-test-case-list-datatable") }}',
        finalColumns,
        orderColumn: [[1, 'desc']],
        advanceFilter: () => {
            return {
                payment_status: $('#column_payment_status').val(),
                test_case_status: $('#column_test_case_status').val()
            };
        },
        drawCallback: () => {
            $('.payment-status-select, .test-case-status-select').each(function() {
                if (!$(this).hasClass('select2-hidden-accessible')) {
                    $(this).select2({
                        width: '100%',
                        minimumResultsForSearch: Infinity,
                        allowClear: false
                    });
                }
            });
        }
    });

    let isUpdatingPaymentStatus = false;
    $(document).on('select2:select', '.payment-status-select', function(e) {
        if (isUpdatingPaymentStatus) return;
        const testCaseId = $(this).data('id');
        const status = $(this).val();
        const $select = $(this);
        if (!testCaseId || status === undefined || status === null) {
            window.errorSnackbar && window.errorSnackbar('{{ __("appointment.invalid_data_provided") }}');
            window.renderedDataTable.ajax.reload(null, false);
            return;
        }
        isUpdatingPaymentStatus = true;
        $select.prop('disabled', true);
        $.ajax({
            url: "{{ route('backend.encounter.update-payment-status', ':id') }}".replace(':id', testCaseId),
            type: "POST",
            data: { status: parseInt(status), _token: '{{ csrf_token() }}' },
            success: function(response) {
                isUpdatingPaymentStatus = false;
                $select.prop('disabled', false);
                if (response.status) {
                    window.successSnackbar && window.successSnackbar(response.message || '{{ __("appointment.payment_status_updated") }}');
                    window.renderedDataTable.ajax.reload(null, false);
                } else {
                    window.errorSnackbar && window.errorSnackbar(response.message || '{{ __("appointment.failed_to_update_payment_status") }}');
                    window.renderedDataTable.ajax.reload(null, false);
                }
            },
            error: function() {
                isUpdatingPaymentStatus = false;
                $select.prop('disabled', false);
                window.errorSnackbar && window.errorSnackbar('{{ __("appointment.an_unexpected_error_occurred") }}');
                window.renderedDataTable.ajax.reload(null, false);
            }
        });
    });
    let isUpdatingTestCaseStatus = false;
    $(document).on('select2:select', '.test-case-status-select', function(e) {
        if (isUpdatingTestCaseStatus) return;
        const testCaseId = $(this).data('id');
        const status = $(this).val();
        const $select = $(this);
        if (!testCaseId || status === undefined || status === null) {
            window.errorSnackbar && window.errorSnackbar('{{ __("appointment.invalid_data_provided") }}');
            window.renderedDataTable.ajax.reload(null, false);
            return;
        }
        isUpdatingTestCaseStatus = true;
        $select.prop('disabled', true);
        $.ajax({
            url: "{{ route('backend.encounter.update-test-case-status', ':id') }}".replace(':id', testCaseId),
            type: "POST",
            data: { status: parseInt(status), _token: '{{ csrf_token() }}' },
            success: function(response) {
                isUpdatingTestCaseStatus = false;
                $select.prop('disabled', false);
                if (response.status) {
                    window.successSnackbar && window.successSnackbar(response.message || '{{ __("appointment.test_case_status_updated") }}');
                    window.renderedDataTable.ajax.reload(null, false);
                } else {
                    window.errorSnackbar && window.errorSnackbar(response.message || '{{ __("appointment.failed_to_update_test_case_status") }}');
                    window.renderedDataTable.ajax.reload(null, false);
                }
            },
            error: function() {
                isUpdatingTestCaseStatus = false;
                $select.prop('disabled', false);
                window.errorSnackbar && window.errorSnackbar('{{ __("appointment.an_unexpected_error_occurred") }}');
                window.renderedDataTable.ajax.reload(null, false);
            }
        });
    });

    $(document).on('change', '.payment-status-select', function(e) {
        if (!$(this).hasClass('select2-hidden-accessible')) {
            $(this).trigger('select2:select');
        }
    });

    $(document).on('change', '.test-case-status-select', function(e) {
        if (!$(this).hasClass('select2-hidden-accessible')) {
            $(this).trigger('select2:select');
        }
    });

    $(document).on('ajaxSuccess', function(event, xhr, settings) {
        if (settings.url?.includes('delete-test-case') && xhr.status === 200 && xhr.responseJSON?.status) {
            setTimeout(() => window.renderedDataTable.ajax.reload(null, false), 1000);
        }
    });

    $(document).on('click', '.btn-upload-lab-report', function() {
        const $modal = $('#uploadLabReportModal');
        $modal.data('test-case-id', $(this).data('id'));
        $modal.data('encounter-id', $(this).data('encounter-id'));
        $modal.modal('show');
    });

    $('#uploadLabReportForm').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        const testCaseId = parseInt($('#uploadLabReportModal').data('test-case-id').toString().replace('#', ''), 10);
        const encounterId = parseInt($('#uploadLabReportModal').data('encounter-id').toString().replace('#', ''), 10);
        
        if (isNaN(testCaseId) || isNaN(encounterId)) {
            window.errorSnackbar && window.errorSnackbar('{{ __("appointment.invalid_encounter_or_test_case_id") }}');
            return;
        }
        
        formData.append('encounter_id', encounterId);
        formData.append('test_case_id', testCaseId);
        formData.append('_token', '{{ csrf_token() }}');
        
        const $submitBtn = $('#uploadLabReportSubmitBtn');
        $submitBtn.prop('disabled', true).text('{{ __("appointment.uploading") }}');
        
        $.ajax({
            url: "{{ route('backend.encounter.save-lab-report') }}",
            type: "POST",
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $submitBtn.prop('disabled', false).text('{{ __("appointment.upload") }}');
                if (response.status) {
                    window.successSnackbar && window.successSnackbar(response.message || '{{ __("appointment.lab_report_uploaded_successfully") }}');
                    $('#uploadLabReportModal').modal('hide');
                    $('#uploadLabReportForm')[0].reset();
                    window.renderedDataTable.ajax.reload(null, false);
                } else {
                    window.errorSnackbar && window.errorSnackbar(response.message || '{{ __("appointment.failed_to_upload_lab_report") }}');
                }
            },
            error: function(xhr) {
                $submitBtn.prop('disabled', false).text('{{ __("appointment.upload") }}');
                const errorMessage = xhr.responseJSON?.message || '{{ __("appointment.an_unexpected_error_occurred") }}';
                window.errorSnackbar && window.errorSnackbar(errorMessage);
            }
        });
    });

    function resetQuickAction() {
        const actionValue = $('#quick-action-type').val();
        if (actionValue != '') {
            $('#quick-action-apply').removeAttr('disabled');
            $('.quick-action-field').addClass('d-none');
        } else {
            $('#quick-action-apply').attr('disabled', true);
            $('.quick-action-field').addClass('d-none');
        }
    }

    $('#quick-action-type').change(function() {
        resetQuickAction();
    });

    $('.select2').select2({
        placeholder: function() {
            $(this).data('placeholder');
        },
        allowClear: false
    });

    $('#column_payment_status, #column_test_case_status').select2({
        allowClear: false,
        placeholder: '{{ __('messages.all') }}'
    });
});
</script>

<div class="modal fade" id="uploadLabReportModal" tabindex="-1" aria-labelledby="uploadLabReportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="uploadLabReportModalLabel">{{ __('appointment.upload_lab_report') }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('messages.close') }}"></button>
            </div>
            <form id="uploadLabReportForm">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="report_name" class="form-label">{{ __('appointment.report_name') }}</label>
                        <input type="text" class="form-control" id="report_name" name="name" required>
                    </div>
                    <div class="mb-3">
                        <label for="report_file" class="form-label">{{ __('appointment.report_file') }}</label>
                        <input type="file" class="form-control" id="report_file" name="lab_report" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required>
                        <small class="text-muted">{{ __('appointment.accepted_formats') }}</small>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">{{ __('messages.cancel') }}</button>
                    <button type="submit" class="btn btn-primary" id="uploadLabReportSubmitBtn">{{ __('appointment.upload') }}</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endpush