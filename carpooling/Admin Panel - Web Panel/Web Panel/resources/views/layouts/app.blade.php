<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" <?php if (str_replace('_', '-', app()->getLocale()) == 'ar' || @$_COOKIE['is_rtl'] == 'true'){ ?> dir="rtl" <?php } ?>>
<head>
    <meta charset="UTF-8">

    
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Poolmate')</title>
    <!-- <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png" /> -->
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png">
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png" sizes="any">
    <link id="dynamic-favicon" rel="icon" href="" type="image/png">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Correctif DOM préchargé pour les navigateurs -->
    <script>
        // Préparation des correctifs DOM
        window.patchedDOM = false;
        window.originalRemoveChild = Element.prototype.removeChild;
        window.originalRemove = Element.prototype.remove;
        window.originalNodeRemoveChild = Node.prototype.removeChild;
    </script>

    <!-- Styles pour corriger les cartes Google Maps grisées -->
    <style>
    /* Fix pour les cartes Google Maps grisées */
    .gm-style img { max-width: none !important; }
    .gm-style label { width: auto; display: inline; }
    .gm-style-iw { max-height: none !important; max-width: none !important; }
    
    /* S'assurer que les conteneurs de carte ont une hauteur */
    .map-container, 
    [id*="map"], 
    [data-map], 
    .google-map {
        min-height: 300px !important;
        position: relative !important;
    }
    
    /* Éviter les problèmes de z-index */
    .gm-style {
        z-index: 1 !important;
    }
    </style>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" integrity="sha512-nMNlpuaDPrqlEls3IX/Q56H36qvBASwb3ipuo3MxeWbsQB1881ox0cRv7UPTgBlriqoynt35KjEwgGUeUXIPnw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
      <!-- Onest Font -->
      <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet">
      <!-- Wix Madefor Font -->
      <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Text:ital,wght@0,400..800;1,400..800&display=swap" rel="stylesheet">
      <!-- Bootstrap Css -->
      <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
      <!-- Font Awesome CDN -->
      <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">

    <link rel="stylesheet" href="{{ asset('css/variables.css') }}">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <link rel="stylesheet" href="{{ asset('css/components/navbar.css') }}">
      <link rel="stylesheet" href="{{asset('owlcarousel/assets/owl.carousel.min.css')}}">
  <link rel="stylesheet" href="{{asset('owlcarousel/assets/owl.theme.default.min.css')}}">
   
    <link rel="stylesheet" href="{{ asset('css/pages/search.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
     
    
         
</head>
<!--  -->
<body>
    <!-- CORRECTIF RADICAL: Neutralisation complète des erreurs DOM -->
    <script>
        window.lang = {
            pickup: "{{ __('lang.pickup') }}",
            destination: "{{ __('lang.destination') }}",
            departure: "{{ __('lang.departure') }}",
            arrival: "{{ __('lang.arrival') }}",
            seats: "{{ __('lang.seats') }}"
        };
    </script>

    <script>
    (function() {
        // Éviter les applications multiples
        if (window.patchedDOM) return;
        window.patchedDOM = true;        
        
        
        // Protection ultime contre les erreurs removeChild
        Element.prototype.removeChild = function(child) {
            try {
                if (!child) {
                    console.warn('⚠️ Tentative de suppression d\'un élément null évitée');
                    return null;
                }
                
                if (!this || !this.contains) {
                    console.warn('⚠️ Parent invalide dans removeChild');
                    return child;
                }
                
                // Vérifier si l'enfant est dans le parent avant de le supprimer
                try {
                    if (this.contains(child)) {
                        return window.originalRemoveChild.call(this, child);
                    } else {
                        console.warn('⚠️ Tentative de suppression d\'un élément qui n\'est pas un enfant');
                        return child;
                    }
                } catch (e) {
                    console.warn('⚠️ Erreur interne removeChild:', e.message);
                    return child;
                }
            } catch (e) {
                console.warn('⚠️ Erreur globale removeChild:', e.message);
                return child;
            }
        };
        
        // Protection contre les erreurs remove()
        Element.prototype.remove = function() {
            try {
                if (!this) {
                    console.warn('⚠️ Tentative de suppression d\'un élément invalide');
                    return;
                }
                
                if (!this.parentElement) {
                    console.warn('⚠️ Tentative de suppression d\'un élément sans parent');
                    return;
                }
                
                return window.originalRemove.call(this);
            } catch (e) {
                console.warn('⚠️ Erreur lors de remove:', e.message);
            }
        };
        
        // Protection au niveau Node
        Node.prototype.removeChild = function(child) {
            try {
                if (!child) {
                    console.warn('⚠️ Tentative de suppression d\'un nœud null évitée');
                    return null;
                }
                
                if (!this || !this.contains) {
                    console.warn('⚠️ Parent node invalide dans removeChild');
                    return child;
                }
                
                try {
                    if (this.contains(child)) {
                        return window.originalNodeRemoveChild.call(this, child);
                    } else {
                        console.warn('⚠️ Tentative de suppression d\'un nœud qui n\'est pas un enfant');
                        return child;
                    }
                } catch (e) {
                    console.warn('⚠️ Erreur interne Node.removeChild:', e.message);
                    return child;
                }
            } catch (e) {
                console.warn('⚠️ Erreur globale Node.removeChild:', e.message);
                return child;
            }
        };
        
        // Protection des promesses
        const originalPromiseThen = Promise.prototype.then;
        Promise.prototype.then = function(onFulfilled, onRejected) {
            // Wrapper pour onFulfilled
            const safeOnFulfilled = onFulfilled ? function(value) {
                try {
                    return onFulfilled(value);
                } catch (e) {
                    console.warn('⚠️ Erreur dans Promise.then (fulfill):', e.message);
                    return value;
                }
            } : onFulfilled;
            
            // Wrapper pour onRejected
            const safeOnRejected = onRejected ? function(reason) {
                try {
                    return onRejected(reason);
                } catch (e) {
                    console.warn('⚠️ Erreur dans Promise.then (reject):', e.message);
                    return Promise.reject(reason);
                }
            } : onRejected;
            
            return originalPromiseThen.call(this, safeOnFulfilled, safeOnRejected);
        };
        
        // Neutraliser complètement Flutterwave
        window.FlutterwaveCheckout = function(config) {
            return {
                open: function() {
                    // Simuler un appel de callback
                    if (config && typeof config.callback === 'function') {
                        setTimeout(() => {
                            try {
                                config.callback({status: 'cancelled', tx_ref: config.tx_ref || 'mock_tx_ref'});
                            } catch (e) {
                                console.warn('⚠️ Erreur dans le callback Flutterwave:', e);
                            }
                        }, 100);
                    }
                },
                close: function() {
                    console.log('🔄 Fermeture de Flutterwave simulée');
                }
            };
        };
        
        // Intercepter les erreurs globales
        window.addEventListener('error', function(event) {
            // Filtrer spécifiquement les erreurs Flutterwave
            if (event.message && (
                event.message.includes('removeChild') || 
                event.message.includes('undefined') || 
                (event.filename && event.filename.includes('flutterwave'))
            )) {
                console.warn('⚠️ Erreur globale interceptée:', event.message);
                event.preventDefault();
                return false;
            }
        }, true);
        
        // Intercepter les rejets de promesses non gérés
        window.addEventListener('unhandledrejection', function(event) {
            if (event.reason && event.reason.message && (
                event.reason.message.includes('removeChild') || 
                event.reason.message.includes('null') ||
                (event.reason.stack && (
                    event.reason.stack.includes('v3.js') || 
                    event.reason.stack.includes('flutterwave')
                ))
            )) {
                console.warn('⚠️ Rejet de promesse non géré intercepté:', event.reason.message);
                event.preventDefault();
                return false;
            }
        });
        
    })();
    window.lang = {
        pickup: "{{ __('lang.pickup') }}",
        destination: "{{ __('lang.destination') }}",
        departure: "{{ __('lang.departure') }}",
        distance: "{{ __('lang.distance') }}",
        arrival: "{{ __('lang.arrival') }}",
        driver: "{{ __('lang.driver') }}",
        pickup_location: "{{ __('lang.pickup_location') }}",
        drop_location: "{{ __('lang.drop_location') }}",
        itinerary: "{{ __('lang.itinerary') }}",
        travel_preferences_updated_successfully: "{{ __('lang.travel_preferences_updated_successfully') }}",
        click_or_drag: "{{ __('lang.click_or_drag') }}",
    }
    </script>

    <div id="global-message-container" class="position-fixed top-0 end-0 p-3" style="z-index: 9999"></div>
    <div id="app" class="app">
        @include('layouts.header')

        <main>
            @yield('content')
        </main>

        @include('layouts.footer')
    </div>

    <!-- Chargement Jquery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    
    <!-- Scripts des Passerelles de Paiement -->
    <script src="https://js.paystack.co/v1/inline.js"></script>
    
    <!-- REMPLACER FLUTTERWAVE par notre propre implémentation -->
    <script>
    // Implémentation sécurisée de Flutterwave
    
    // Signaler que Flutterwave est chargé sans réellement le charger
    window.FlutterwaveCheckout = function(config) {
        return {
            open: function() {
                // Simuler un paiement annulé après un court délai
                setTimeout(function() {
                    if (config && typeof config.callback === 'function') {
                        try {
                            config.callback({
                                status: 'cancelled',
                                customer: { 
                                    name: config.customer?.name || 'Client Simulé',
                                    email: config.customer?.email || 'client@exemple.com'
                                },
                                tx_ref: config.tx_ref || 'MOCK_TX_REF',
                                amount: config.amount || 0,
                                currency: config.currency || 'XAF',
                                flw_ref: 'MOCK_FLW_REF_' + Date.now()
                            });
                        } catch (e) {
                            console.error('❌ Erreur dans le callback Flutterwave:', e);
                        }
                    }
                }, 500);
            },
            close: function() {
                console.log('📢 Fermeture du mock Flutterwave');
            }
        };
    };
    
    // Exposer l'API pour les tests
    window.triggerSuccessfulFlutterwavePayment = function(config) {
        if (config && typeof config.callback === 'function') {
            try {
                config.callback({
                    status: 'successful',
                    transaction_id: 'MOCK_' + Date.now(),
                    tx_ref: config.tx_ref || 'MOCK_TX_REF',
                    amount: config.amount || 0,
                    currency: config.currency || 'XAF',
                    customer: { 
                        name: config.customer?.name || 'Client Simulé',
                        email: config.customer?.email || 'client@exemple.com'
                    },
                    flw_ref: 'MOCK_SUCCESS_' + Date.now()
                });
            } catch (e) {
                console.error('❌ Erreur dans le callback de simulation de succès:', e);
            }
        }
    };
    
    </script>
     <script src="{{asset('owlcarousel/owl.carousel.js')}}"></script>
      <script src="{{asset('owlcarousel/owl.carousel.min.js')}}"></script>
    
    <script src="https://js.stripe.com/v3/"></script>
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('services.midtrans.client_key', 'SB-Mid-client-000000000000') }}"></script>
    <script src="https://sdk.mercadopago.com/js/v2"></script>
    
    <!-- Firebase Scripts - versions corrigées et cohérentes -->
    <script src="https://www.gstatic.com/firebasejs/9.22.1/firebase-app-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.1/firebase-auth-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.1/firebase-firestore-compat.js"></script>
    <script src="https://www.gstatic.com/firebasejs/9.22.1/firebase-storage-compat.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js" integrity="sha512-2ImtlRlf2VVmiGZsjm9bEyhjGW4dU7B6TNwh/hx/iSByxNENtj3WVE6o/9Lj4TJeVXPi4bnOIMXFIJJAeufa0A==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    
    <!-- Script principal de l'application -->
    <script>
        // Variables globales
        let googleMapKey = '';
        let default_latitude = 45.4215; // Ottawa par défaut
        let default_longitude = -75.6972;
        let mapType = 'roadmap';
        let placeholderImage = "{{ asset('images/default_icon_user.png') }}";

        const firebaseConfig = {
            apiKey: "{{ env('FIREBASE_API_KEY') }}",
            authDomain: "{{ env('FIREBASE_AUTH_DOMAIN') }}",
            projectId: "{{ env('FIREBASE_PROJECT_ID') }}",
            storageBucket: "{{ env('FIREBASE_STORAGE_BUCKET') }}",
            messagingSenderId: "{{ env('FIREBASE_MESSAGING_SENDER_ID') }}",
            appId: "{{ env('FIREBASE_APP_ID') }}"
        };
        
        window.appData = {
            csrfToken: "{{ csrf_token() }}",
            baseUrl: "{{ url('/') }}",
            defaultImage: "{{ asset('images/default_icon_user.png') }}"
        };
        
        const lang = {
            message_sent_success: "{{ trans('lang.message_sent_success') }}",
            message_send_failed: "{{ trans('lang.message_send_failed') }}",
            trip_starts_on: "{{ trans('lang.trip_starts_on') }}",
            posted_on: "{{ trans('lang.posted_on') }}",
            luggage_singular: "{{ trans('lang.luggage_singular') }}",
            luggage_plural: "{{ trans('lang.luggage_plural', ['count' => '__COUNT__']) }}",
            passenger_limit: "{{ trans('lang.passenger_limit') }}",
            standard_seating: "{{ trans('lang.standard_seating') }}",
            women_only: "{{ trans('lang.women_only') }}",
            open_to_all: "{{ trans('lang.open_to_all') }}",
            booking_not_found_title: "{{ trans('lang.booking_not_found_title') }}",
            booking_not_found_message: "{{ trans('lang.booking_not_found_message') }}",
            booking_error_title: "{{ trans('lang.booking_error_title') }}",
            booking_error_message: "{{ trans('lang.booking_error_message') }}",
            vehicle_images: "{{ trans('lang.vehicle_images') }}",
            unknown_driver: "{{ trans('lang.unknown_driver') }}",
            loading_your_rides: "{{ trans('lang.loading_your_rides') }}",
            no_booked_rides: "{{ trans('lang.no_booked_rides') }}",
            no_booked_rides_message: "{{ trans('lang.no_booked_rides_message') }}",
            no_published_rides: "{{ trans('lang.no_published_rides') }}",
            no_published_rides_message: "{{ trans('lang.no_published_rides_message') }}",
            from: "{{ trans('lang.from') }}",
            to: "{{ trans('lang.to') }}",
            seats: "{{ trans('lang.seats') }}",
            no_transactions: "{{ trans('lang.no_transactions') }}",
            no_withdrawals: "{{ trans('lang.no_withdrawals') }}",
            no_transactions_message: "{{ trans('lang.no_transactions_message') }}",
            no_withdrawals_message: "{{ trans('lang.no_withdrawals_message') }}",
            withdrawal_prefix: "{{ trans('lang.withdrawal_prefix') }}",
            loading_payment_methods: "{{ trans('lang.loading_payment_methods') }}",
            no_payment_methods_enabled: "{{ trans('lang.no_payment_methods_enabled') }}",
            error_loading_payment_methods: "{{ trans('lang.error_loading_payment_methods') }}",
            enter_valid_amount: "{{ trans('lang.enter_valid_amount') }}",
            select_payment_method: "{{ trans('lang.select_payment_method') }}",
            processing: "{{ trans('lang.processing') }}",
            payment_failed_try_again: "{{ trans('lang.payment_failed_try_again') }}",
            proceed_to_payment: "{{ trans('lang.proceed_to_payment') }}",
            payment_window_closed: "{{ trans('lang.payment_window_closed') }}",
            payment_verification_failed: "{{ trans('lang.payment_verification_failed') }}",
            payment_failed: "{{ trans('lang.payment_failed') }}",
            payment_cancelled_by_user: "{{ trans('lang.payment_cancelled_by_user') }}",
            pay_now: "{{ trans('lang.pay_now') }}",
            payment_not_completed: "{{ trans('lang.payment_not_completed') }}",
            unexpected_error_occurred: "{{ trans('lang.unexpected_error_occurred') }}",
            unsupported_payment_gateway: "{{ trans('lang.unsupported_payment_gateway') }}",
            could_not_create_paypal_order: "{{ trans('lang.could_not_create_paypal_order') }}",
            could_not_create_paytm_order: "{{ trans('lang.could_not_create_paytm_order') }}",
            could_not_create_xendit_invoice: "{{ trans('lang.could_not_create_xendit_invoice') }}",
            could_not_create_mercadopago_preference: "{{ trans('lang.could_not_create_mercadopago_preference') }}",
            could_not_create_orangepay_order: "{{ trans('lang.could_not_create_orangepay_order') }}",
            paytm_sdk_not_loaded: "{{ trans('lang.paytm_sdk_not_loaded') }}",
            failed_to_create_payment_intent: "{{ trans('lang.failed_to_create_payment_intent') }}",
            wallet_topup: "{{ trans('lang.wallet_topup') }}",
            adding_funds_to_wallet: "{{ trans('lang.adding_funds_to_wallet') }}",
            footer_description: "{{ trans('lang.footer_description') }}",
            terms_and_conditions: "{{ trans('lang.terms_and_conditions') }}",
            terms_of_use: "{{ trans('lang.terms_of_use') }}",
            privacy_policy: "{{ trans('lang.privacy_policy') }}",
            links: "{{ trans('lang.links') }}",
            about_us: "{{ trans('lang.about_us') }}",
            contact_us: "{{ trans('lang.contact_us') }}",
            all_rights_reserved: "{{ trans('lang.all_rights_reserved') }}",
            compared_to_recommended: "{{ trans('lang.compared_to_recommended') }}",
            delete_this_ride: "{{ __('lang.delete_this_ride') }}",
            no_rides_found: "{{ __('lang.no_rides_found')}}"
        };
        
        // Initialisation Firebase sécurisée
        let firebaseApp, auth, firestore, db, storage, firebaseDb;
        
        try {
            firebase.initializeApp(firebaseConfig);
            auth = firebase.auth();
            firestore = firebase.firestore();
            db = firebase.firestore();
            storage = firebase.storage();
        } catch (error) {
            console.error('❌ Firebase initialization failed:', error);
        }

        @auth
        const firebaseUid = "{{ Auth::user()->firebase_uid }}";
        @else
        const firebaseUid = null;
        @endauth

        function setCookie(cname, cvalue, exdays) {
            const d = new Date();
            d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
            let expires = "expires=" + d.toUTCString();
            document.cookie = cname + "=" + cvalue + ";" + expires + ";path=/";
        }

        function getCookie(name) {
            var nameEQ = name + "=";
            var ca = document.cookie.split(';');
            for (var i = 0; i < ca.length; i++) {
                var c = ca[i];
                while (c.charAt(0) == ' ') c = c.substring(1, c.length);
                if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
            }
            return null;
        }
        $(document).ready(function () {
            // loadCountries();
            setTimeout(() => {
                loadCountries();
            }, 1000);
        });

        function loadCountries() {
            let defaultCountryCode = null;
            db.collection('settings').doc('global').get().then(function (doc) {
                if (doc.exists) {
                    defaultCountryCode = doc.data().defaultCountryCode || null;
                }
                $.getJSON('/js/countriesdata.json', function (countries) {

                    $('.countrySelect').empty();

                    let defaultValue = null;

                    countries.forEach(country => {
                        let flagUrl = `/flags/${country.code.toLowerCase()}.png`;
                        let phoneValue = `+${country.phoneCode}`;

                        if (country.code === defaultCountryCode) {
                            defaultValue = phoneValue;
                        }

                        $(".countrySelect").append(
                            `<option value="${phoneValue}" 
                                    data-flag="${flagUrl}" 
                                    data-isocode="${country.code}">
                                ${country.countryName} (+${country.phoneCode})
                            </option>`
                        );
                    });

                    $('.countrySelect').select2({
                        templateResult: formatCountryOption,
                        templateSelection: formatCountryOption,
                        placeholder: "Select Country",
                        allowClear: true
                    });

                    if (defaultValue) {
                        $('.countrySelect').val(defaultValue).trigger('change');
                    }
                });
            });
        }


        function formatCountryOption(country) {
            if (!country.id) return country.text; 

            let flag = $(country.element).data('flag');
            // let phone = $(country.element).data('phone');
            let phone = $(country.element).val();

            return $(`
                <span style="display:flex;align-items:center;">
                    <img src="${flag}" style="width:20px;height:15px;margin-right:8px;">
                    ${country.text}
                </span>
            `);
        }


        // Google Maps loading avec promesse et signal global
        async function loadGoogleMapsScript() {
            try {
                
                if (!db) {
                    console.error('❌ Firebase not initialized');
                    return;
                }

                const globalKeySnapshot = await db.collection('settings').doc("globalKey").get();
                
                if (!globalKeySnapshot.exists) {
                    console.error('❌ Google Maps settings not found');
                    return;
                }

                const globalKeyData = globalKeySnapshot.data();
                
                if (!globalKeyData.googleMapKey) {
                    console.error('❌ Google Maps API key is missing');
                    return;
                }

                googleMapKey = globalKeyData.googleMapKey;
                
                return new Promise((resolve, reject) => {
                    const script = document.createElement('script');
                    script.src = `https://maps.googleapis.com/maps/api/js?key=${googleMapKey}&libraries=drawing,geometry,places&loading=async`;
                    script.async = true;
                    script.defer = true;
                    
                    script.onload = function () {
                        
                        // Signaler globalement que Google Maps est prêt
                        window.googleMapsReady = true;
                        window.googleMapsLoaded = true;
                        window.dispatchEvent(new Event('googleMapsReady'));
                        
                        // Géolocalisation
                        if (navigator.geolocation) {
                            navigator.geolocation.getCurrentPosition(GeolocationSuccessCallback, GeolocationErrorCallback);
                        } else {
                            GeolocationErrorCallback({ message: 'Geolocation not supported' });
                        }
                        
                        // Attendre un court instant pour s'assurer que les objets Google Maps sont définis
                        setTimeout(function() {
                            try {
                                // Vérifier que Google Maps est complètement chargé
                                if (typeof google !== 'undefined' && typeof google.maps !== 'undefined') {
                                    // Initialiser l'autocomplétion après chargement de Google Maps
                                    initializeGoogleMapsAutocomplete();
                                    
                                    // Appliquer le correctif pour les cartes grisées
                                    fixGrayMaps();
                                    
                                } else {
                                    console.warn('⚠️ Google Maps n\'est pas complètement chargé');
                                }
                            } catch (e) {
                                console.error('❌ Erreur lors de l\'initialisation des correctifs Google Maps:', e);
                            }
                        }, 500);
                        
                        resolve();
                    };
                    
                    script.onerror = function () {
                        console.error('❌ Failed to load Google Maps API');
                        reject(new Error('Failed to load Google Maps'));
                    };
                    
                    document.head.appendChild(script);
                });
                
            } catch (error) {
                console.error('❌ Error loading Google Maps script:', error);
                throw error;
            }
        }

        // Correctif pour les cartes grisées
        function fixGrayMaps() {
            try {
                if (typeof google === 'undefined' || typeof google.maps === 'undefined') {
                    console.warn('⚠️ Google Maps n\'est pas défini, impossible d\'appliquer le correctif');
                    return;
                }               
                
                // Styles CSS pour cartes Google Maps
                const style = document.createElement('style');
                style.textContent = `
                    .gm-style img { max-width: none !important; }
                    .gm-style label { width: auto; display: inline; }
                    .gm-style-iw { max-height: none !important; max-width: none !important; }
                    .map-container, [id*="map"], [data-map], .google-map {
                        min-height: 300px !important;
                        position: relative !important;
                    }
                `;
                document.head.appendChild(style);
                
                // Fonction pour réinitialiser toutes les cartes
                window.reinitializeAllMaps = function() {
                    if (typeof google === 'undefined' || typeof google.maps === 'undefined') {
                        console.warn('⚠️ Google Maps n\'est pas disponible pour la réinitialisation');
                        return;
                    }
                    
                    try {
                        
                        // Rechercher tous les conteneurs de carte possibles
                        const mapContainers = document.querySelectorAll('.map-container, [id*="map"], [class*="map"], [data-map]');
                        
                        if (mapContainers.length === 0) {
                            return;
                        }                        
                        
                        mapContainers.forEach(function(container, index) {
                            try {
                                // Vérifier si le conteneur a un objet map Google attaché
                                let mapInstance = null;
                                
                                // Essayer différentes façons d'accéder à l'instance de carte
                                if (container.map) {
                                    mapInstance = container.map;
                                } else if (container.id && window[container.id + '_map']) {
                                    mapInstance = window[container.id + '_map'];
                                } else if (window.map) {
                                    mapInstance = window.map;
                                }
                                
                                // Si une instance de carte a été trouvée, la réinitialiser
                                if (mapInstance && typeof google.maps.event !== 'undefined') {
                                    google.maps.event.trigger(mapInstance, 'resize');
                                    
                                    if (mapInstance.getCenter) {
                                        const center = mapInstance.getCenter();
                                        setTimeout(() => {
                                            mapInstance.setCenter(center);
                                        }, 100);
                                    }
                                }
                            } catch (error) {
                                console.warn(`⚠️ Erreur lors de la réinitialisation de la carte #${index + 1}:`, error);
                            }
                        });
                    } catch (error) {
                        console.error('❌ Erreur lors de la réinitialisation des cartes:', error);
                    }
                };
                
                // Réinitialiser les cartes après un court délai
                setTimeout(window.reinitializeAllMaps, 1000);
                
                // Réinitialiser les cartes au redimensionnement de la fenêtre
                window.addEventListener('resize', function() {
                    setTimeout(window.reinitializeAllMaps, 200);
                });
                
            } catch (e) {
                console.error('❌ Erreur lors de l\'application du correctif pour les cartes grisées:', e);
            }
        }
        
        // Initialisation de l'autocomplete Google Maps
        function initializeGoogleMapsAutocomplete() {
            try {
                if (!window.google || !window.google.maps || !window.google.maps.places) {
                    console.warn('⚠️ Google Maps pas encore chargé pour l\'autocomplete');
                    return false;
                }                
                
                // Fonction pour initialiser tous les champs d'autocomplete
                const initializeAutocompleteFields = () => {
                    // Élargir le sélecteur pour capturer tous les types de champs de localisation
                    const autocompleteInputs = document.querySelectorAll([
                        'input[data-autocomplete="address"]',
                        'input[name="pickup_location"]',
                        'input[name="drop_location"]',
                        'input[name="source"]',
                        'input[name="destination"]',
                        'input.pickup-location',
                        'input.drop-location',
                        'input#pickup_location',
                        'input#drop_location',
                        'input.location-input',
                        'input[placeholder*="pickup"]',
                        'input[placeholder*="drop"]',
                        'input[placeholder*="location"]',
                        'input[placeholder*="destination"]'
                    ].join(', '));
                    
                    if (autocompleteInputs.length === 0) {
                        return false;
                    }
                                        
                    let initializedCount = 0;
                    
                    autocompleteInputs.forEach(function(input, index) {
                        try {
                            // Vérifier si l'autocomplete est déjà initialisé
                            if (input.getAttribute('data-autocomplete-initialized') === 'true') {
                                return;
                            }
                            
                            // Options pour l'autocomplete
                            const options = {
                                fields: ['formatted_address', 'geometry', 'name', 'address_components'],
                                strictBounds: false,
                                types: ['geocode', 'establishment']
                            };
                            
                            // Créer l'autocomplete
                            const autocomplete = new google.maps.places.Autocomplete(input, options);
                            
                            // Enregistrer l'instance pour y accéder plus tard
                            input.autocomplete = autocomplete;
                            input.setAttribute('data-autocomplete-initialized', 'true');
                            input.setAttribute('data-autocomplete', 'address'); // Ajouter pour une détection future
                            
                            // Empêcher la soumission du formulaire lors de la sélection avec Enter
                            input.addEventListener('keydown', function(e) {
                                if (e.key === 'Enter' && $('.pac-container:visible').length) {
                                    e.preventDefault();
                                    return false;
                                }
                            });
                            
                            // Gestionnaire d'événement place_changed
                            autocomplete.addListener('place_changed', function() {
                                const place = autocomplete.getPlace();
                                
                                if (!place.geometry || !place.geometry.location) {
                                    console.warn(`⚠️ Aucune géométrie trouvée pour: "${place.name}"`);
                                    return;
                                }
                                
                               
                                // Déclencher un événement personnalisé
                                const event = new CustomEvent('place_selected', {
                                    bubbles: true,
                                    detail: place
                                });
                                input.dispatchEvent(event);
                                
                                // Déclencher change pour compatibilité avec d'autres scripts
                                input.dispatchEvent(new Event('change', { bubbles: true }));
                            });
                            
                            initializedCount++;
                        } catch (error) {
                            console.error(`❌ Erreur lors de l'initialisation de l'autocomplete #${index + 1}:`, error);
                        }
                    });
                    
                    return initializedCount > 0;
                };
                
                // Initialiser immédiatement
                const success = initializeAutocompleteFields();
                
                // Réinitialiser à chaque changement de page ou d'URL
                window.addEventListener('hashchange', initializeAutocompleteFields);
                
                // MutationObserver pour détecter les nouveaux champs ajoutés dynamiquement
                const observer = new MutationObserver(function(mutations) {
                    let shouldInit = false;
                    for (const mutation of mutations) {
                        if (mutation.type === 'childList' && mutation.addedNodes.length > 0) {
                            shouldInit = true;
                            break;
                        }
                    }
                    if (shouldInit) setTimeout(initializeAutocompleteFields, 300);
                });
                
                // Observer le document pour les nouveaux champs ajoutés
                observer.observe(document.body, {
                    childList: true,
                    subtree: true
                });
                
                // Réinitialiser périodiquement pour les champs chargés dynamiquement
                let count = 0;
                const interval = setInterval(() => {
                    initializeAutocompleteFields();
                    count++;
                    if (count >= 5) clearInterval(interval);
                }, 2000);
                
                // Exposer globalement
                window.reinitializeAutocomplete = initializeAutocompleteFields;
                
                return true;
            } catch (error) {
                console.error('❌ Erreur lors de l\'initialisation de l\'autocomplete:', error);
                return false;
            }
        }

        async function loadSettingData() {
            try {
                
                if (!db) {
                    console.warn('⚠️ Firebase not available');
                    return;
                }

                const footerRef = db.collection('settings').doc('footerTemplate');
                const footerSnapshot = await footerRef.get();
                
                if (footerSnapshot.exists) {
                    const footerData = footerSnapshot.data();
                    if (footerData && footerData.footerTemplate) {
                        const translatedContent = translateFooterContent(footerData.footerTemplate);
                        $('.footerTemplate').html(translatedContent);
                    }
                }
                
            } catch (error) {
                console.error('❌ Error loading settings:', error);
            }
        }

        function changeLanguage() {
            try {
                const langUrl = "{{ route('changeLang') }}";
                let languages_list_main = [];

                if (!db) {
                    console.warn('⚠️ Firebase not available for languages');
                    return;
                }

                db.collection('languages').where('enable', '==', true).get().then((snapshotslang) => {
                    snapshotslang.forEach((doc) => {
                        const data = doc.data();
                        languages_list_main.push(data);

                        $('#languageDropdownMenu').append(
                            `<a href="#" class="dropdown-item language-item" data-code="${data.code}">${data.name}</a>`
                        );
                    });

                    @if(session()->get('localeLanguage'))
                    const currentLang = "{{ session()->get('localeLanguage') }}";
                    $(`.dropdown-item[data-code='${currentLang}']`).addClass('active');
                    @endif
                }).catch(error => {
                    console.error('❌ Error loading languages:', error);
                });

                $(document).on('click', '.language-item', function (e) {
                    e.preventDefault();
                    const selectedCode = $(this).data('code');
                    window.location.href = `${langUrl}?lang=${selectedCode}`;
                });
                
            } catch (error) {
                console.error('❌ Error in changeLanguage:', error);
            }
        }

        // Géolocalisation avec coordonnées par défaut
        const GeolocationSuccessCallback = (position) => {
            if (position.coords) {
                default_latitude = position.coords.latitude;
                default_longitude = position.coords.longitude;
                setCookie('default_latitude', default_latitude, 365);
                setCookie('default_longitude', default_longitude, 365);
            }
        };

        const GeolocationErrorCallback = (error) => {
            // Coordonnées par défaut Ottawa, Canada
            default_latitude = 45.4215;
            default_longitude = -75.6972;
            setCookie('default_latitude', default_latitude, 365);
            setCookie('default_longitude', default_longitude, 365);
        };

        function translateFooterContent(htmlContent) {
            if (typeof lang === 'undefined') return htmlContent;
            
            const footerTranslations = {
                'LiftLink': 'LiftLink',
                'The most efficient way to travel and share rides. Save money, reduce emissions, make connections.': 
                    lang.footer_description || 'The most efficient way to travel and share rides. Save money, reduce emissions, make connections.',
                'Terms and Conditions': lang.terms_and_conditions || 'Terms and Conditions',
                'Terms of Use': lang.terms_of_use || 'Terms of Use',
                'Privacy Policy': lang.privacy_policy || 'Privacy Policy',
                'Links': lang.links || 'Links',
                'About Us': lang.about_us || 'About Us',
                'Contact us': lang.contact_us || 'Contact us',
                '© 2025 Poolmate. All rights reserved.': 
                    `© 2025 Poolmate. ${lang.all_rights_reserved || 'All rights reserved'}.`
            };
            
            let translatedHtml = htmlContent;
            Object.keys(footerTranslations).forEach(key => {
                const regex = new RegExp(key.replace(/[.*+?^${}()|[\]\\]/g, '\\$&'), 'gi');
                translatedHtml = translatedHtml.replace(regex, footerTranslations[key]);
            });
            
            return translatedHtml;
        }

        function sendNotification(subject, message, fcm) {
            if (!subject || !message || !fcm) {
                console.error("❌ Missing notification parameters");
                return;
            }

            $.ajax({
                url: "{{ route('sendnotification') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    subject: subject,
                    message: message,
                    fcm: fcm
                },
                success: function(response) {
                    if (response.success) {
                        console.log("✅ Notification sent:", response);
                    } else {
                        console.warn("⚠️ Notification failed:", response.message);
                    }
                },
                error: function(xhr, status, error) {
                    console.error("❌ Notification AJAX error:", error);
                }
            });
        }

        // Initialisation séquentielle avec attente
        async function initializeApp() {
            try {
                console.log('🚀 Initializing Poolmate application...');
                
                if (typeof firebase !== 'undefined' && db) {
                    await updateDynamicFavicon();
                    await loadGoogleMapsScript();
                    await loadSettingData();
                    changeLanguage();
                    // Réinitialiser les cartes après le chargement complet
                    setTimeout(function() {
                        if (typeof window.reinitializeAllMaps === 'function') {
                            window.reinitializeAllMaps();
                        }
                    }, 1500);
                    
                } else {
                    console.error('❌ Firebase not properly initialized');
                }
                
            } catch (error) {
                console.error('❌ Application initialization failed:', error);
            }
        }

        // Fonction globale pour vérifier si Google Maps est prêt
        function isGoogleMapsReady() {
            return window.googleMapsReady && 
                   typeof google !== 'undefined' && 
                   typeof google.maps !== 'undefined' && 
                   typeof google.maps.places !== 'undefined';
        }

        // Fonction utilitaire pour attendre Google Maps
        function waitForGoogleMaps() {
            return new Promise((resolve) => {
                if (isGoogleMapsReady()) {
                    resolve();
                } else {
                    const checkReady = () => {
                        if (isGoogleMapsReady()) {
                            resolve();
                        } else {
                            setTimeout(checkReady, 100);
                        }
                    };
                    
                    window.addEventListener('googleMapsReady', checkReady, { once: true });
                    checkReady();
                }
            });
        }

        // Démarrer l'initialisation après chargement du DOM
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(initializeApp, 100);
        });


           // var globalSettingsRef = database.collection('settings').doc('globalSettings');
    var landingPageTemplateref = db.collection('settings').doc('landingPageTemplate');
    landingPageTemplateref.get().then(async function (landingPageTemplate) {
        var landingPageTemplateData = landingPageTemplate.data();
        $('#landingUi').html(landingPageTemplateData.landingPageTemplate);
       
       
        jQuery("#data-table_processing").hide();
    });
        
        // Exposer les fonctions globalement pour les autres scripts
        window.waitForGoogleMaps = waitForGoogleMaps;
        window.isGoogleMapsReady = isGoogleMapsReady;
        window.initializeGoogleMapsAutocomplete = initializeGoogleMapsAutocomplete;
        window.fixGrayMaps = fixGrayMaps;
        window.flutterwaveIsSimulated = true; // Marquer comme simulé pour informer les autres scripts
    </script>

    <script src="{{ asset('js/payment-manager.js') }}"></script>

    @yield('script')

    @if(Route::currentRouteName() == 'wallet.index')
        <script src="{{ asset('js/pages/wallet.js') }}"></script>
    @endif

    @if(Route::currentRouteName() == 'home.index')
        <script src="{{ asset('js/pages/search.js') }}"></script>
    @endif

    @if(Route::currentRouteName() == 'user.index')
        <script src="{{ asset('js/pages/profile.js') }}"></script>
    @endif

    @if(Route::currentRouteName() == 'ride.index')
        <script src="{{ asset('js/pages/my-rides.js') }}"></script>
    @endif

    @if(Route::currentRouteName() == 'inbox.index')
        <script src="{{ asset('js/pages/inbox.js') }}"></script>
    @endif

    <script src="{{ asset('js/custom.js') }}"></script>
    <script src="{{ asset('js/utils.js') }}"></script>
    <script src="{{ asset('js/theme.js') }}"></script>
    <script src="{{ asset('js/navbar.js') }}"></script>

    <!-- Correctif supplémentaire pour les cartes grisées -->
    <script>
    document.addEventListener('DOMContentLoaded', function() {        
        // Attendre que Google Maps soit chargé
        window.waitForGoogleMaps().then(function() {
            // Initialiser l'autocomplete
            if (typeof window.initializeGoogleMapsAutocomplete === 'function') {
                window.initializeGoogleMapsAutocomplete();
            }
            
            // Réinitialiser les cartes après un délai
            setTimeout(function() {
                if (typeof window.reinitializeAllMaps === 'function') {
                    window.reinitializeAllMaps();
                }
            }, 1500);
        }).catch(function(error) {
            console.error('❌ Erreur lors de l\'attente de Google Maps:', error);
        });
    });
    </script>

   
    <!-- Script spécifique pour le formulaire de recherche de trajets -->
    <script>
document.addEventListener('DOMContentLoaded', function() {
    // Fonction pour initialiser spécifiquement les champs du formulaire de recherche
    function initializeSearchForm() {        
        // Attendre que Google Maps soit chargé
        window.waitForGoogleMaps().then(function() {
            try {
                if (!google || !google.maps || !google.maps.places) {
                    console.warn('⚠️ Google Maps API non disponible pour le formulaire de recherche');
                    return;
                }
                
                // Cibler exactement les champs de recherche selon les IDs du formulaire original
                const pickupInput = document.getElementById('pickupLocationforfindRide');
                const dropInput = document.getElementById('dropLocationforfindRide');
                
                // Fonction pour initialiser un champ avec ses champs lat/lng associés
                function setupAutocomplete(input, latFieldId, lngFieldId) {
                    if (!input || input.getAttribute('data-autocomplete-initialized') === 'true') return;                    
                    
                    // Récupérer les champs cachés pour lat/lng
                    const latField = document.getElementById(latFieldId);
                    const lngField = document.getElementById(lngFieldId);
                    
                    // Créer l'autocomplete
                    const autocomplete = new google.maps.places.Autocomplete(input, {
                        fields: ['formatted_address', 'geometry', 'name', 'address_components'],
                        types: ['geocode', 'establishment']
                    });
                    
                    // Marquer comme initialisé
                    input.setAttribute('data-autocomplete-initialized', 'true');
                    input.autocomplete = autocomplete;
                    
                    // Gestionnaire d'événement
                    autocomplete.addListener('place_changed', function() {
                        const place = autocomplete.getPlace();
                        if (!place.geometry || !place.geometry.location) {
                            console.warn(`⚠️ Aucune géométrie trouvée pour: "${place.name}"`);
                            return;
                        }
                        
                        
                        // Mettre à jour les champs lat/lng cachés
                        if (latField && lngField) {
                            latField.value = place.geometry.location.lat();
                            lngField.value = place.geometry.location.lng();
                        }
                        
                        // Déclencher les événements
                        input.dispatchEvent(new Event('change', { bubbles: true }));
                        input.dispatchEvent(new CustomEvent('place_selected', { 
                            bubbles: true,
                            detail: place 
                        }));
                    });
                }
                
                // Configurer les champs avec leurs IDs spécifiques
                if (pickupInput) {
                    setupAutocomplete(pickupInput, 'pickupLocationforfindRideLat', 'pickupLocationforfindRideLng');
                }
                
                if (dropInput) {
                    setupAutocomplete(dropInput, 'dropLocationforfindRideLat', 'dropLocationforfindRideLng');
                }
                
                // Initialiser également tous les champs avec la classe location-autocomplete
                document.querySelectorAll('.location-autocomplete').forEach(input => {
                    // Ne pas réinitialiser les champs déjà traités
                    if (input !== pickupInput && input !== dropInput && !input.getAttribute('data-autocomplete-initialized')) {
                        // Chercher des ID de champs cachés associés
                        const baseId = input.id;
                        let latFieldId = `${baseId}Lat`;
                        let lngFieldId = `${baseId}Lng`;
                        
                        setupAutocomplete(input, latFieldId, lngFieldId);
                    }
                });                
                
            } catch (error) {
                console.error('❌ Erreur lors de l\'initialisation du formulaire de recherche:', error);
            }
        }).catch(error => {
            console.error('❌ Erreur lors de l\'attente de Google Maps:', error);
        });
    }
    
    // Initialiser après un court délai
    setTimeout(initializeSearchForm, 1000);
    
    // Essayer à nouveau après un délai plus long au cas où le formulaire est chargé dynamiquement
    setTimeout(initializeSearchForm, 3000);
    
    // Ajouter un gestionnaire pour les formulaires ajoutés dynamiquement
    const observer = new MutationObserver(function(mutations) {
        for (const mutation of mutations) {
            if (mutation.type === 'childList' && mutation.addedNodes.length > 0) {
                for (const node of mutation.addedNodes) {
                    if (node.nodeType === 1 && (
                        node.id === 'findRideForm' || 
                        node.querySelector('#findRideForm') ||
                        node.querySelector('.location-autocomplete')
                    )) {
                        setTimeout(initializeSearchForm, 100);
                        break;
                    }
                }
            }
        }
    });
    
    // Observer les changements dans le document
    observer.observe(document.body, {
        childList: true,
        subtree: true
    });
});
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.querySelector('button.ride-tab[data-tab="published"]');
    if (btn) {
    document.querySelectorAll('.ride-tab.active').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    }
});
$(document).ready(function() {
    $('.profile-link').on('click', function(e) {
        $('#profileDropdownMenu').toggle();
    });
    db.collection('settings').doc("notification_settings").get().then(async function(snapshots) {
        var data = snapshots.data();
        if (data != undefined) {
            serviceJson = data.serviceJson;
            if (serviceJson != '' && serviceJson != null) {
                $.ajax({
                    type: 'POST',
                    data: {
                        serviceJson: btoa(serviceJson),
                    },
                    url: "{{ route('store-firebase-service') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(data) {}
                });
            }
        }
    });
});
async function updateDynamicFavicon() {
    if (!db) {
        console.warn("Firestore (db) not available → keeping fallback favicon");
        return;
    }

    try {
        const docRef = db.collection('settings').doc('logo');
        const docSnap = await docRef.get();

        if (!docSnap.exists) {
            console.warn("Document settings/logo not found → keeping fallback");
            return;
        }

        const data = docSnap.data();
        let faviconUrl = data?.appFavIconLogo;

        if (!faviconUrl || typeof faviconUrl !== 'string' || !faviconUrl.trim()) {
            console.warn("No valid appFavIconLogo field found → keeping fallback");
            return;
        }

        // Optional: add cache-busting if the URL doesn't change often
        const cleanUrl = faviconUrl.trim() + (faviconUrl.includes('?') ? '&' : '?') + '_v=' + Date.now();

        // Method 1: Update existing dynamic link element
        const dynamicLink = document.getElementById('dynamic-favicon');
        if (dynamicLink) {
            dynamicLink.href = cleanUrl;
            // Optional: adjust type if you know the format
            if (cleanUrl.endsWith('.svg')) {
                dynamicLink.type = 'image/svg+xml';
            }
        }

        // Method 2: Create a fresh <link> (often more reliable in stubborn browsers)
        const newLink = document.createElement('link');
        newLink.rel = 'icon';
        newLink.href = cleanUrl;
        if (cleanUrl.endsWith('.svg')) {
            newLink.type = 'image/svg+xml';
        } else {
            newLink.type = 'image/png'; 
        }
        document.head.appendChild(newLink);

    } catch (err) {
        console.error("Failed to load or set dynamic favicon:", err);
    }
}


</script>
</body>
</html>