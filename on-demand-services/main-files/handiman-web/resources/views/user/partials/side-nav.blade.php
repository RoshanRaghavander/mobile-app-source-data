@php
 $current_url = URL::current();
@endphp
<div class="sidebar">
    <div class="sidebar-inner">
        <div class="sidebar-menu-inner-wrapper">
            {{-- <a class="site-logo site-title" href="{{ setRoute('index') }}">
                <img src="{{ get_logo($basic_settings) }}"  data-white_img="{{ get_logo($basic_settings,'white') }}"
                data-dark_img="{{ get_logo($basic_settings,'dark') }}"
                    alt="site-logo">
            </a> --}}
            <div class="sidebar-logo">
                <a href="{{ url('/') }}" class="sidebar-main-logo">
                    <img src="{{ get_logo($basic_settings) }}" data-white_img="{{ get_logo($basic_settings,'white') }}"
                    data-dark_img="{{ get_logo($basic_settings,'dark') }}" alt="logo">
                </a>
                <button class="sidebar-menu-bar">
                    <i class="fas fa-exchange-alt"></i>
                </button>
            </div>
            <div class="sidebar-menu-wrapper">
                <ul class="sidebar-menu">
                    <li class="sidebar-menu-item">
                        <a href="{{ route('user.dashboard') }}">
                            <i class="menu-icon fas fa-th-large"></i>
                            <span class="menu-title">{{ __("Dashboard") }}</span>
                        </a>
                    </li>

                    <li class="sidebar-menu-item">
                        <a href="javascript:void(0)">
                            <i class="menu-icon fas fa-shopping-bag"></i>
                            <span class="menu-title">{{ __("History") }}</span>
                            <div class="sidebar-item-badge">
                                <span class="badge"><i class="las la-angle-right"></i></span>
                            </div>
                        </a>
                        <ul class="sidebar-submenu">
                            <li class="nav-item @if ($current_url == url('user/transaction/service/order/status')) active @endif">
                                <a  href="{{ route('user.transaction.service.order.status') }}">
                                    <i class="fas fa-broom"></i><span class="title">{{ __("Service") }}</span>
                                </a>
                            </li>
                            <li class="nav-item @if ($current_url == url('user/order/pickup')) active @endif">
                                <a href="{{ route('user.order.pickup') }}">
                                    <i class="fas fa-crosshairs"></i><span class="title">{{ __("Pickup") }}</span>
                                </a>
                            </li>
                            <li class="nav-item @if ($current_url == url('user/order/delivery')) active @endif">
                                <a href="{{ route('user.order.delivery') }}">
                                    <i class="fas fa-paper-plane"></i><span class="title">{{ __("Delivery") }}</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="sidebar-menu-item">
                        <a href="{{ route('user.my.address') }}">
                            <i class="menu-icon fas fa-map-marked-alt"></i>
                            <span class="menu-title">{{ __("My Address") }}</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="{{ route('user.security.google.2fa') }}">
                            <i class="menu-icon fas fa-qrcode"></i>
                            <span class="menu-title">{{ __("2FA Security") }}</span>
                        </a>
                    </li>
                    <li class="sidebar-menu-item">
                        <a href="javascript:void(0)" class="logout-btn">
                            <i class="menu-icon fas fa-sign-out-alt"></i>
                            <span class="menu-title">{{ __("Logout") }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="sidebar-doc-box bg_img" data-background="{{ get_image('frontend/images/element/support.jpg') }}">
            <div class="sidebar-doc-icon">
                <i class="las la-headset"></i>
            </div>
            <div class="sidebar-doc-content">
                <h4 class="title">{{ __("Help Center") }}</h4>
                <p>{{ __("How can we help you?") }}</p>
                <div class="sidebar-doc-btn">
                    <a href="{{ route('user.support.ticket.index') }}" class="btn--base w-100">{{ __("Get Support") }}</a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- this modal code have frontend/main.js --}}
@push('script')
    <script>

        $(".logout-btn").click(function(){

        var actionRoute =  "{{ setRoute('user.logout') }}";
        var target      = 1;
        var logout = `{{ __("Logout") }}`;
        var sureText = '{{ __("ru sure to") }}';
        var message     = `${sureText} <strong>${logout}</strong>?`;

        openAlertModal(actionRoute,target,message,logout,"POST");
        });



    </script>
@endpush
