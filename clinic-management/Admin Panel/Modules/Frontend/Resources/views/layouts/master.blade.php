<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light"
    dir="{{ session()->has('dir') ? session()->get('dir') : 'ltr' }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="base-url" content="{{ env('APP_URL') }}">
    <link rel="icon" type="image/png" href="{{ asset(setting('logo')) }}">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset(setting('favicon')) }}">

    <title> @yield('title') </title>

    <meta name="description" content="{{ $description ?? '' }}">
    <meta name="keywords" content="{{ $keywords ?? '' }}">
    <meta name="author" content="{{ $author ?? '' }}">
    <meta name="data_table_limit" content="{{ setting('data_table_limit') }}">
    <meta name="baseUrl" content="{{ url('/') }}" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter+Tight:ital,wght@0,100..900;1,100..900&family=Kalam:wght@300;400;700&display=swap"
        rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('iconly/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('phosphor-icons/regular/style.css') }}">
    <link rel="stylesheet" href="{{ asset('phosphor-icons/fill/style.css') }}">
    <link rel="shortcut icon" href="{{ asset(setting('favicon')) }}">
    <link rel="icon" type="image/ico" href="{{ asset(setting('favicon')) }}" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('modules/frontend/style.css') }}">

    @include('frontend::components.partials.head.plugins')

    @stack('after-styles')

</head>

<body>
    @include('frontend::layouts.header')

    @yield('content')

    @include('frontend::layouts.footer')

    @include('frontend::components.partials.scripts.plugins')

    <div id="back-to-top" style="display: none;" class="animate__animated animate__fadeIn">
            <a class="p-0 btn btn-primary btn-md position-fixed top" id="top" href="#top">
                <i class="ph ph-caret-up align-middle"></i>
            </a>
    </div>

    <script src="{{ mix('modules/frontend/script.js') }}"></script>
    <script src="{{ mix('js/backend-custom.js') }}"></script>
    <script src="{{ asset('js/app.js') }}"></script>
    
    {{-- Select2 Script - Load from CDN to ensure it's available globally --}}
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script>
        const currencyFormat = (amount) => {
            const DEFAULT_CURRENCY = JSON.parse(@json(json_encode(Currency::getDefaultCurrency(true))))
            const noOfDecimal = DEFAULT_CURRENCY.no_of_decimal
            const decimalSeparator = DEFAULT_CURRENCY.decimal_separator
            const thousandSeparator = DEFAULT_CURRENCY.thousand_separator
            const currencyPosition = DEFAULT_CURRENCY.currency_position
            const currencySymbol = DEFAULT_CURRENCY.currency_symbol
            return formatCurrency(amount, noOfDecimal, decimalSeparator, thousandSeparator, currencyPosition,currencySymbol)
        }
        window.currencyFormat = currencyFormat
        window.defaultCurrencySymbol = @json(Currency::defaultSymbol())
        
        // Global Select2 initialization function - Initializes all .select2 elements automatically
        window.initializeSelect2 = function(selector = '.select2') {
            if (typeof jQuery === 'undefined' || typeof $.fn.select2 === 'undefined') {
                console.warn('jQuery or Select2 not loaded yet');
                return false;
            }
            
            $(selector).filter('select').each(function() {
                const $el = $(this);
                
                // Skip if already initialized
                if ($el.hasClass('select2-hidden-accessible')) {
                    return;
                }
                
                // Skip if inside Vue component or multiselect
                if ($el.closest('[data-v-]').length || $el.closest('.multiselect').length) {
                    return;
                }
                
                try {
                    // Get custom options from data attributes
                    const isMultiple = $el.prop('multiple');
                    const placeholder = $el.data('placeholder') || $el.attr('placeholder') || $el.find('option[value=""]').text() || 'Select an option';
                    const allowClear = $el.data('allow-clear') !== undefined ? $el.data('allow-clear') : true;
                    const minimumResultsForSearch = $el.data('minimum-results-for-search') !== undefined ? $el.data('minimum-results-for-search') : 0;
                    const dropdownParent = $el.closest('.modal,.offcanvas').length ? $el.closest('.modal,.offcanvas') : $(document.body);
                    
                    $el.select2({
                        width: '100%',
                        allowClear: allowClear,
                        placeholder: placeholder,
                        minimumResultsForSearch: minimumResultsForSearch,
                        closeOnSelect: !isMultiple,
                        dropdownParent: dropdownParent,
                        language: {
                            noResults: function() {
                                return "{{ __('messages.no_result_found') }}";
                            },
                            searching: function() {
                                return "{{ __('messages.searching') }}";
                            }
                        }
                    });
                } catch (e) {
                    console.warn('Select2 initialization failed for', $el.attr('id') || $el.attr('name'), e);
                }
            });
            
            // Initialize .select2-tag elements
            $('.select2-tag').filter('select').each(function() {
                const $el = $(this);
                if (!$el.hasClass('select2-hidden-accessible')) {
                    try {
                        $el.select2({
                            tags: true,
                            width: '100%',
                            allowClear: true,
                            minimumResultsForSearch: 0
                        });
                    } catch (e) {
                        console.warn('Select2-tag initialization failed for', $el.attr('id') || $el.attr('name'), e);
                    }
                }
            });
            
            return true;
        };
        
        // Auto-initialize Select2 when DOM is ready
        $(document).ready(function() {
            // Wait a bit for Select2 to be fully loaded
            setTimeout(function() {
                window.initializeSelect2();
            }, 100);
        });
        
        // Re-initialize Select2 for dynamically added elements (modals, AJAX content, etc.)
        $(document).on('shown.bs.modal', '.modal', function() {
            window.initializeSelect2($(this).find('.select2'));
        });
        
        $(document).on('shown.bs.offcanvas', '.offcanvas', function() {
            window.initializeSelect2($(this).find('.select2'));
        });
    </script>
    @stack('after-scripts')
</body>
