<div class="card mt-4">
    <div class="card-body">
        <div class="d-flex justify-content-between py-2">
            <div>
                @if (!empty($inclusiveTaxes))
                    {{ __('pharma::messages.medicine_total') }}
                @else
                    {{ __('pharma::messages.sub_total') }}
                @endif
            </div>
            <div class="fw-semibold">{{ \Currency::format($totalMedicinePrice) }}</div>
        </div>

        @php
            $exclusiveTaxesArray = decodeIfJson($exclusiveTaxes ?? null);
            if (!is_array($exclusiveTaxesArray)) {
                $exclusiveTaxesArray = [];
            }
        @endphp

        @if (!empty($exclusiveTaxesArray))
            <div class="d-flex justify-content-between py-2 mt-3">
                <strong>{{ __('pharma::messages.tax') }}</strong>
            </div>

            @foreach ($exclusiveTaxesArray as $tax)
                @include('pharma::prescription.partials.tax_item', ['tax' => $tax, 'baseAmount' => $totalMedicinePrice])
            @endforeach
        @endif


        <div class="d-flex justify-content-between mt-3 pt-3 fs-5 border-top">
            <strong>{{ __('pharma::messages.grand_total') }}</strong>
            <strong class="text-danger">{{ \Currency::format($totalAmount) }}</strong>
        </div>
    </div>
</div>
