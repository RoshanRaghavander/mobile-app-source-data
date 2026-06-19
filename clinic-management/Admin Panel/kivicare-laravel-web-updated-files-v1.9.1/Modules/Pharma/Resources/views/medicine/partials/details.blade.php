

<div class="card mb-3">
    <div class="card-body">
        <!-- Labels Row -->

        <div class="row mb-1 fw-semibold">
            <div class="col-md-4">{{ __('pharma::messages.name') }}:</div>
            <div class="col-md-4">{{ __('pharma::messages.contact_no') }}:</div>
            <div class="col-md-4">{{ __('pharma::messages.email') }}:</div>
        </div>
        <!-- Values Row -->
        <div class="row mb-3">
            <div class="col-md-4 fw-bold">{{ $suppliers->first_name }} {{ $suppliers->last_name }}</div>
            <div class="col-md-4 fw-bold">{{ $suppliers->contact_number }}</div>
            <div class="col-md-4 fw-bold">{{ $suppliers->email }}</div>
        </div>

        <!-- Second Label Row -->
        <div class="row mb-1 fw-semibold">
            <div class="col-md-4">{{ __('pharma::messages.payment_terms') }}:</div>
        </div>
        <!-- Second Value Row -->
        <div class="row">
            <div class="col-md-4 fw-bold">
                {{ $suppliers->payment_terms ? ($suppliers->payment_terms . ' ' . __('pharma::messages.days')) : '-' }}
            </div>

        </div>
    </div>
</div>


<h5 class="mt-5 mb-3">{{ __('pharma::messages.inventory_details') }}:</h5>
<div class="card">
    <div class="card-body">
        <!-- Labels Row -->
        <div class="row mb-1 fw-semibold">
            <div class="col-md-4">{{ __('pharma::messages.quantity') }}:</div>
            <div class="col-md-4">{{ __('pharma::messages.expiry_date') }}:</div>
            <div class="col-md-4">{{ __('pharma::messages.purchase_price') }}:</div>
        </div>
        <!-- Values Row -->
        <div class="row mb-3">
            <div class="col-md-4 fw-bold">{{ $medicine->quntity }}</div>
            <div class="col-md-4 fw-bold">
                @if (!empty($medicine->expiry_date))
                    {{ \Carbon\Carbon::parse($medicine->expiry_date)->format('Y-m-d') }}
                @else
                    -
                @endif
            </div>
            <div class="col-md-4 fw-bold">
                @if($medicine->purchase_price !== null && $medicine->purchase_price !== '')
                    {{ \Currency::format((float)$medicine->purchase_price) }}
                @else
                    -
                @endif
            </div>
        </div>

        <!-- Second Label Row -->
        <div class="row mb-1 fw-semibold">
            <div class="col-md-4">{{ __('pharma::messages.selling_price') }}:</div>
            <div class="col-md-4">{{ __('pharma::messages.stock_value') }}:</div>
            <div class="col-md-4">{{ __('pharma::messages.exclusive_tax') }}:</div>
        </div>
        <!-- Second Value Row -->   
        <div class="row">
            <div class="col-md-4 fw-bold">
                @if($medicine->selling_price !== null && $medicine->selling_price !== '')
                    {{ \Currency::format((float)$medicine->selling_price) }}
                @else
                    -
                @endif
            </div>
            <div class="col-md-4 fw-bold">
                @if($medicine->stock_value !== null && $medicine->stock_value !== '')
                    {{ \Currency::format((float)$medicine->stock_value) }}
                @else
                    -
                @endif
            </div>
            <div class="col-md-4 fw-bold">
                @if(!empty($taxesHtml))
                    {!! $taxesHtml !!}
                @else
                    -
                @endif
            </div>
        </div>
    </div>
</div>

<h5 class="mt-5 mb-3">{{ __('pharma::messages.other_details') }}</h5>
<div class="card mb-3">
    <div class="card-body">
        <!-- Labels Row -->
        <div class="row mb-1 fw-semibold">
            <div class="col-md-4">{{ __('pharma::messages.manufacturer') }}:</div>
            <div class="col-md-4">{{ __('pharma::messages.start_serial_no') }}:</div>
            <div class="col-md-4">{{ __('pharma::messages.end_serial_no') }}:</div>
        </div>
        <!-- Values Row -->
        <div class="row mb-3">

            <div class="col-md-4 fw-bold">{{ optional($medicine->manufacturer)->name ?? '-' }}</div>
            <div class="col-md-4 fw-bold">{{ $medicine->start_serial_no ?? '-' }}</div>
            <div class="col-md-4 fw-bold">{{ $medicine->end_serial_no ?? '-' }}</div>
        </div>

        <!-- Second Label Row -->
        <div class="row mb-1 fw-semibold">
            <div class="col-md-4">{{ __('pharma::messages.batch_no') }}:</div>

        </div>
        <!-- Second Value Row -->
        <div class="row">
            <div class="col-md-4 fw-bold">{{ $medicine->batch_no ?? '-' }}</div>

        </div>
    </div>
</div>

<style>
    hr {
        border: none;
        border-top: 1px solid grey;
    }
</style>
