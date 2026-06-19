@extends('frontend::layouts.master')

@push('after-styles')
    <link rel="stylesheet" href="{{ mix('modules/constant/style.css') }}">
@endpush

@section('content')
@include('frontend::components.section.breadcrumb')

<div class="list-page section-spacing-bottom px-0">
    <div class="page-title" id="page_title">
        <div class="container">
            <div class="tab-content mt-5">
                <div class="tab-pane active p-0 all-appointments" id="all-appointments">
                    <div id="shimmer-loader" class="d-flex gap-3 flex-wrap p-4 shimmer-loader">
                        @for ($i = 0; $i < 8; $i++)
                            @include('frontend::components.card.shimmer_appointment_card')
                        @endfor
                    </div>
                    <div id="notification-list" class="m-0 d-none">
                        <!-- Notification cards will be loaded here -->
                    </div>
                    <div id="no-data" class="d-none text-center p-5">
                        <h6>{{ __('messages.no_record_found') }}</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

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
            const notificationList = document.getElementById('notification-list');
            const shimmerLoader = document.getElementById('shimmer-loader');
            const noData = document.getElementById('no-data');

            document.addEventListener('DOMContentLoaded', (event) => {
                loadNotifications();
            });

            function loadNotifications() {
                if (!shimmerLoader || !notificationList || !noData) return;
                
                shimmerLoader.classList.remove('d-none');
                notificationList.classList.add('d-none');
                noData.classList.add('d-none');

                axios.get('{{ route('user-notifications.index_data') }}')
                .then(response => {
                    shimmerLoader.classList.add('d-none');
                    const data = response.data.data;
                    
                    if (data && data.length > 0) {
                        let html = '<div class="row gy-4 row-cols-1">';
                        data.forEach(item => {
                            html += item.card;
                        });
                        html += '</div>';
                        notificationList.innerHTML = html;
                        notificationList.classList.remove('d-none');
                    } else {
                        noData.classList.remove('d-none');
                    }
                })
                .catch(error => {
                    console.error('Error fetching notifications:', error);
                    shimmerLoader.classList.add('d-none');
                    noData.classList.remove('d-none');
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