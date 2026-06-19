@extends('frontend::layouts.master')

@section('title', __('frontend.my_appointments'))

@section('content')
@include('frontend::components.section.breadcrumb')
    <div class="list-page section-spacing px-0">
        <div class="page-title" id="page_title">
            <div class="container">
            <div class="row gy-2">
                    <div class="col-xl-7 col-lg-9 filter">
                        <div class="d-flex flex-lg-row flex-column gap-3 align-items-lg-center">
                            <!-- <h6 class="m-0 flex-shrink-0">{{ __('frontend.filter_by') }}</h6> -->
                            
                        </div>
                    </div>
                    <div class="col-xl-2 d-xl-block d-none"></div>
                    <div class="col-lg-3">
                        <div class="d-flex align-items-center p-2 rounded section-bg">
                            <div class="icon ps-2">
                                <i class="ph ph-magnifying-glass align-middle"></i>
                            </div>
                            <input type="text" id="datatable-search"
                                class="form-control px-2 py-2 h-auto border-0 focus:ring-0" placeholder="{{ __('messages.search') }}...">
                        </div>
                    </div>
                </div>
                <div class="tab-content mt-5">
                    <div class="tab-pane active p-0 all-appointments" id="all-medicine">
                        <div id="shimmer-loader" class="d-flex gap-3 flex-wrap p-4 shimmer-loader">
                            @for ($i = 0; $i < 8; $i++)
                                @include('frontend::components.card.shimmer_medicine_card')
                            @endfor
                        </div>
                        <div id="medicine-list" class="m-0 d-none">
                            <!-- Medicine cards will be loaded here -->
                        </div>
                        <div id="no-data" class="d-none text-center p-5">
                            <h6>{{ __('messages.no_record_found') }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
  


    <!-- rate us modal -->
    <x-frontend::section.review />
@endsection

@push('after-styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
@endpush

@push('after-scripts')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <!-- Add Axios CDN -->
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <script type="text/javascript" defer>
        (function() {
            let encounterId = @json(optional($encounter)->id ?? null);
            const searchInput = document.getElementById('datatable-search');
            const medicineList = document.getElementById('medicine-list');
            const shimmerLoader = document.getElementById('shimmer-loader');
            const noData = document.getElementById('no-data');

            document.addEventListener('DOMContentLoaded', (event) => {
                let activeTab = "all-medicine"; // Default active tab
                loadMedicines(activeTab); // Load for the default tab
            });

            function loadMedicines(activeTab) {
                if (!shimmerLoader || !medicineList || !noData) return;

                shimmerLoader.classList.remove('d-none');
                medicineList.classList.add('d-none');
                noData.classList.add('d-none');

                axios.get('{{ route('medicine.index_data') }}', {
                    params: {
                        filter: {
                            activeTab: activeTab,
                            encounterId: encounterId,
                            search: searchInput.value
                        }
                    }
                })
                .then(response => {
                    shimmerLoader.classList.add('d-none');
                    const data = response.data.data;
                    
                    if (data && data.length > 0) {
                        let html = '';
                        data.forEach(item => {
                            html += item.card;
                        });
                        medicineList.innerHTML = html;
                        medicineList.classList.remove('d-none');
                    } else {
                        noData.classList.remove('d-none');
                    }
                })
                .catch(error => {
                    console.error('Error fetching medicines:', error);
                    shimmerLoader.classList.add('d-none');
                    noData.classList.remove('d-none');
                });
            }

            // Search listener with debounce
            let searchTimer;
            if (searchInput) {
                searchInput.addEventListener('keyup', function () {
                    clearTimeout(searchTimer);
                    searchTimer = setTimeout(() => {
                        loadMedicines("all-medicine");
                    }, 500);
                });
            }

            // Initialize Toastr
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "3000"
            };
        })();
    </script>
@endpush
