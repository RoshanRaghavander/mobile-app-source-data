<nav class="navbar-wrapper">
    <div class="dashboard-title-part">
        <div class="left">
            <div class="icon">
                <button class="sidebar-menu-bar">
                    <i class="fas fa-exchange-alt"></i>
                </button>
            </div>
            @yield('breadcrumb')
        </div>
        <div class="right">
            @if (request()->routeIs('user.transaction.index'))
                <form class="header-search-wrapper">
                    <div class="position-relative">
                        <input class="form-control" type="text" name="search" placeholder="Ex: Transaction" aria-label="Search">
                        <span class="las la-search"></span>
                    </div>
                </form>
            @endif


            <div class="header-push-wrapper">
                <button class="push-icon">
                    <i class="las la-bell"></i>
                </button>
                <div class="push-wrapper">
                    <div class="push-header">
                        <h5 class="title">{{ __("Notification") }}</h5>
                    </div>
                    <ul class="push-list">
                        @forelse (get_user_notifications() as $item)

                        <li>
                            <div class="thumb">
                                <img src="{{ auth()->user()->userImage }}" data-background="{{ auth()->user()->userImage }}" alt="user">
                            </div>
                            <div class="content">
                                <div class="title-area">
                                    <h5 class="title">{{ __(@$item->message->title) }}</h5>
                                    <span class="time">{{ @$item->created_at->diffForHumans() }}</span>
                                </div>
                                <span class="sub-title">{{ __(@$item->message->message) }}</span>
                            </div>
                        </li>
                        @empty
                            <span class="m-2">{{ __("No Notification Found") }}</span>
                        @endforelse

                    </ul>
                </div>
            </div>
            <div class="header-user-wrapper">
                <div class="header-user-thumb">
                    <a href="{{ route('user.profile.index') }}"><img src="{{ auth()->user()->userImage }}" alt="client"></a>
                </div>
            </div>
        </div>
    </div>
</nav>
