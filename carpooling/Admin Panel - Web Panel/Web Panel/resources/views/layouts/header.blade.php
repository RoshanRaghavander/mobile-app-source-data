 <header class="section-header">
  <div class="row align-items-center">
    <nav class="navbar navbar-expand-lg">
      <div class="container navbar-container">
        <a href="{{ route('home.index') }}" class="navbar-logo">
          <span class="logo-icon">
            <img src="{{ asset('images/logo.png') }}" alt="{{ __('lang.logo_alt') }}" class="favicon-img">
          </span>
          <!-- <span class="logo-text">LiftLink</span> -->
        </a>
        <div class="navbar-menu navbar-collapse d-flex justify-content-center">
            @if (Route::has('login'))
                        @auth
          <a href="{{ route('home.index') }}" class="navbar-link {{ Route::currentRouteName() == 'home.index' ? 'active' : '' }}">{{ __('lang.home') }}</a>
          <a href="{{ route('ride.index') }}" class="navbar-link {{ Route::currentRouteName() == 'ride.index' ? 'active' : '' }}">{{ __('lang.my_rides') }}</a>
          <a href="{{ route('wallet.index') }}" class="navbar-link {{ Route::currentRouteName() == 'wallet.index' ? 'active' : '' }}">{{ __('lang.wallet') }}</a>
          <a href="{{ route('inbox.index') }}" class="navbar-link {{ Route::currentRouteName() == 'inbox.index' ? 'active' : '' }}">{{ __('lang.inbox') }}</a>
                @endauth
                @endif
        </div>
        <div class="navbar-actions">
          <button class="btn-icon theme-toggle" id="themeToggle" aria-label="{{ __('lang.toggle_dark_mode') }}">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-sun"><circle cx="12" cy="12" r="5"></circle><line x1="12" y1="1" x2="12" y2="3"></line><line x1="12" y1="21" x2="12" y2="23"></line><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"></line><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"></line><line x1="1" y1="12" x2="3" y2="12"></line><line x1="21" y1="12" x2="23" y2="12"></line><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"></line><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"></line></svg>
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="icon-moon"><path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"></path></svg>
          </button>
          <div class="dropdown">
            <button class="btn-icon lang-selector" aria-label="{{ __('lang.select_language') }}">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><line x1="2" y1="12" x2="22" y2="12"></line><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
            </button>
        <div class="dropdown-menu" id="languageDropdownMenu">
            <!-- Languages will be appended here dynamically -->
          </div>

          </div>
          <div class="dropdown">
            <button class="btn-icon lang-selector" aria-label="{{ __('lang.select_language') }}">
              <a class="btn-icon profile-link {{ Route::currentRouteName() == 'user.index' ? 'active' : '' }}" aria-label="{{ __('lang.profile') }}">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
              </a>
            </button>
            <div class="profile-menu-main" id="profileDropdownMenu" style="display: none">
              @if (Route::has('login'))
                        @auth
                            <a href="{{ route('user.index') }}" class="dropdown-item inline-block p-2 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                                {{ __('lang.profile') }}
                            </a>
                              <!-- Authentication -->
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <a href="route('logout')" class="dropdown-item inline-block p-2 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal" onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('lang.log_out') }}
                                </a>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="dropdown-item inline-block p-2 dark:text-[#EDEDEC] text-[#1b1b18] border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-sm leading-normal">
                              {{ __('lang.log_in') }}
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}" class="dropdown-item inline-block p-2 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-sm leading-normal">
                                    {{ __('lang.register') }}
                                </a>
                            @endif
                        @endauth
                @endif
                <div class="cms-pages-menu"></div>
            </div>
          </div>
        </div>
        <button class="navbar-toggle" id="navbarToggle" aria-label="{{ __('lang.toggle_navigation') }}">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="12" x2="21" y2="12"></line><line x1="3" y1="6" x2="21" y2="6"></line><line x1="3" y1="18" x2="21" y2="18"></line></svg>
        </button>
      </div>
    </nav>
  </div>
</header> 