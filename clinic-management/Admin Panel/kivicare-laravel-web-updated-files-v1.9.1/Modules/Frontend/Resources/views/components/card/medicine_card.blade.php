<div class="d-flex flex-column gap-3 mb-3">
    @foreach ($prescriptions as $prescription)
        <div class="appointments-card section-bg rounded p-5">
            <div class="d-flex justify-content-between align-items-center gap-4 flex-wrap">
                <div class="d-flex align-items-center gap-3">
                    <h5 class="mb-0">{{ $prescription->medicine->name ?? '-' }}</h5>
                </div>
                <div class="d-flex align-items-center">
                    <span class="fw-semibold text-primary font-size-18">{{ \Currency::format($prescription->total_amount ?? 0) }}</span>
                </div>
            </div>

            @if ($prescription->instruction)
                <div class="mt-3">
                     <p class="mb-0 font-size-14 text-muted">{{ $prescription->instruction }}</p>
                </div>
            @endif

            <div class="appointments-card-content border-top border-bottom mt-4 py-4">
                <div class="row gy-3">
                    <div class="col-md-4 col-sm-6">
                        <div class="row gy-1">
                             <div class="col-12">
                                 <p class="mb-0 text-secondary font-size-14">{{ __('frontend.dosage') }}</p>
                             </div>
                             <div class="col-12">
                                 <h6 class="mb-0">{{ $prescription->medicine->dosage ?? '-' }}</h6>
                             </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                         <div class="row gy-1">
                             <div class="col-12">
                                 <p class="mb-0 text-secondary font-size-14">{{ __('frontend.frequency') }}</p>
                             </div>
                             <div class="col-12">
                                 <h6 class="mb-0">{{ $prescription->frequency ?? '-' }}</h6>
                             </div>
                        </div>
                    </div>
                    <div class="col-md-4 col-sm-6">
                         <div class="row gy-1">
                             <div class="col-12">
                                 <p class="mb-0 text-secondary font-size-14">{{ __('frontend.duration') }}</p>
                             </div>
                             <div class="col-12">
                                 <h6 class="mb-0">{{ $prescription->duration ?? '-' }} {{ __('frontend.days') }}</h6>
                             </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>