<div id="publish-ride-tab" class="tab-content">
  <!-- Progress bar -->
  <div class="progressbar" id="stepProgressBar">
    <div class="progress-step active">@lang('lang.step_1')</div>
    <div class="progress-step">@lang('lang.step_2')</div>
    <div class="progress-step">@lang('lang.step_3')</div>
    <div class="progress-step">@lang('lang.step_final')</div>
  </div>

  <!-- Step 1 -->
  <div class="step-container active" id="step1">
    @include('home_component.publish_ride_component.step1')
  </div>
  <div class="step-container" id="step2">
    @include('home_component.publish_ride_component.step2')
  </div>
  <div class="step-container" id="step3">
    @include('home_component.publish_ride_component.step3')
  </div>
  <!-- Final Step -->
  <div class="step-container" id="step4">
    @include('home_component.publish_ride_component.step4')
  </div>
</div>

@section('publishRide-script')

<script>
let currentStep = 1;
let intervalHoursForPublish = 0; 
let activeRideOverlapWarning = null;
let lastToastTime = 0;
function showStep(step) {
  // Use jQuery safely - ensure it's loaded
  if (typeof $ !== 'undefined') {
    $('.step-container').removeClass('active');
    $('#step' + step).addClass('active');

    $('.progress-step').each(function (index) {
      const i = index + 1;
      if (i < step) {
        $(this).addClass('completed').removeClass('active');
      } else if (i === step) {
        $(this).addClass('active').removeClass('completed');
      } else {
        $(this).removeClass('active completed');
      }
    });
  } else {
    // Fallback to vanilla JS if jQuery isn't loaded
    document.querySelectorAll('.step-container').forEach(el => el.classList.remove('active'));
    const targetStep = document.getElementById('step' + step);
    if (targetStep) targetStep.classList.add('active');

    document.querySelectorAll('.progress-step').forEach((el, index) => {
      const i = index + 1;
      if (i < step) {
        el.classList.add('completed');
        el.classList.remove('active');
      } else if (i === step) {
        el.classList.add('active');
        el.classList.remove('completed');
      } else {
        el.classList.remove('active', 'completed');
      }
    });
  }

  currentStep = step;
  
  // Trigger map resize when step changes
  setTimeout(() => {
    if (typeof google !== 'undefined' && pickupMap && dropMap) {
    
      google.maps.event.trigger(pickupMap, 'resize');
      google.maps.event.trigger(dropMap, 'resize');
      
      if (pickupMarker) pickupMap.setCenter(pickupMarker.getPosition());
      if (dropMarker) dropMap.setCenter(dropMarker.getPosition());
    }
  }, 100);
}

let stopoverMap, stopoverMarkers = [];
let stopoverList = [];
// let directionsService;
let directionsRenderer;

let pickupMap, dropMap, pickupMarker, dropMarker;
let pickupPlace, dropPlace;
let rideData = {};

// State variables for initialization
let mapsInitialized = false;
let initializationAttempts = 0;
const maxInitializationAttempts = 10;

// Fonction pour attendre que Google Maps soit prêt
function waitForGoogleMapsReady() {
  return new Promise((resolve) => {
    if (window.googleMapsReady && typeof google !== 'undefined' && 
        typeof google.maps !== 'undefined' && 
        typeof google.maps.places !== 'undefined') {
     
      resolve();
    } else {
      const checkReady = () => {
        if (window.googleMapsReady && typeof google !== 'undefined' && 
            typeof google.maps !== 'undefined' && 
            typeof google.maps.places !== 'undefined') {
          resolve();
        } else {
          setTimeout(checkReady, 100);
        }
      };
      
      // Écouter l'événement personnalisé aussi
      window.addEventListener('googleMapsReady', () => {
        setTimeout(checkReady, 100);
      }, { once: true });
      
      checkReady();
    }
  });
}

function initAutocompleteAndMaps() {
  initializationAttempts++;

  // Check if Google Maps API is available
  if (typeof google === 'undefined' || typeof google.maps === 'undefined' || typeof google.maps.places === 'undefined') {
    console.warn('❌ Google Maps API not loaded yet');
    if (initializationAttempts < maxInitializationAttempts) {
      setTimeout(initAutocompleteAndMaps, 500);
    } else {
      console.error('❌ Failed to load Google Maps after maximum attempts');
 
      showMessage('{{ __('lang.google_maps_failed_to_load') }}', 'danger');
    }
    return;
  }

  // Check if DOM elements exist
  const pickupMapEl = document.getElementById('pickupMap');
  const dropMapEl = document.getElementById('dropMap');
  const pickupInput = document.getElementById('ride-pickupLocation');
  const dropInput = document.getElementById('ride-dropLocation');

  if (!pickupMapEl || !dropMapEl || !pickupInput || !dropInput) {
    console.warn('❌ Required DOM elements not found');
    if (initializationAttempts < maxInitializationAttempts) {
      setTimeout(initAutocompleteAndMaps, 300);
    }
    return;
  }

  try {
    // Get default center coordinates
    const userLat = getCookie('default_latitude');
    const userLng = getCookie('default_longitude');
    const defaultCenter = { lat: 45.4215, lng: -75.6972 };
    const centerLocation = (userLat && userLng) ? 
      { lat: parseFloat(userLat), lng: parseFloat(userLng) } : 
      defaultCenter;

    // Clear containers but don't add buttons yet
    pickupMapEl.innerHTML = '';
    dropMapEl.innerHTML = '';

    // Set container styles
    pickupMapEl.style.cssText = 'height: 250px !important; width: 100% !important; display: block !important; visibility: visible !important; position: relative !important; background: white !important; border: 1px solid #ddd; border-radius: 4px; margin-top: 10px;';
    dropMapEl.style.cssText = 'height: 250px !important; width: 100% !important; display: block !important; visibility: visible !important; position: relative !important; background: white !important; border: 1px solid #ddd; border-radius: 4px; margin-top: 10px;';

    // Enhanced map options
    const mapOptions = {
      zoom: 10,
      mapTypeId: google.maps.MapTypeId.ROADMAP,
      disableDefaultUI: false,
      zoomControl: true,
      streetViewControl: false,
      fullscreenControl: false,
      gestureHandling: 'cooperative',
      backgroundColor: '#f8f9fa',
      styles: [
        {
          featureType: "poi.business",
          stylers: [{ visibility: "off" }]
        }
      ]
    };

    // Create maps
    pickupMap = new google.maps.Map(pickupMapEl, { 
      ...mapOptions,
      center: centerLocation
    });
    
    const dropCenter = { ...centerLocation, lat: centerLocation.lat + 0.01 };
    dropMap = new google.maps.Map(dropMapEl, { 
      ...mapOptions,
      center: dropCenter
    });

    // Add current location buttons AFTER maps are created
    addLocationButton(pickupMapEl, 'pickup');
    addLocationButton(dropMapEl, 'drop');

    // Wait for maps to render before adding markers
    setTimeout(() => {
      // Custom marker icons
      const pickupIcon = {
        url: 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(`
          <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="#10B981" stroke="white" stroke-width="2">
            <circle cx="12" cy="10" r="3"/>
            <path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 6.9 8 11.7z"/>
          </svg>
        `),
        scaledSize: new google.maps.Size(32, 32),
        anchor: new google.maps.Point(16, 32)
      };

      const dropIcon = {
        url: 'data:image/svg+xml;charset=UTF-8,' + encodeURIComponent(`
          <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="#EF4444" stroke="white" stroke-width="2">
            <circle cx="12" cy="10" r="3"/>
            <path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 6.9 8 11.7z"/>
          </svg>
        `),
        scaledSize: new google.maps.Size(32, 32),
        anchor: new google.maps.Point(16, 32)
      };

      // Create markers
      pickupMarker = new google.maps.Marker({ 
        position: centerLocation, 
        map: pickupMap, 
        draggable: true,
        title: 'Pickup Location',
        icon: pickupIcon
      });
      
      dropMarker = new google.maps.Marker({ 
        position: dropCenter, 
        map: dropMap, 
        draggable: true,
        title: 'Drop Location',
        icon: dropIcon
      });

      // Autocomplete options
      const autocompleteOptions = {
        types: ['geocode'],
        fields: ['place_id', 'geometry', 'name', 'formatted_address']
      };

      const pickupAutocomplete = new google.maps.places.Autocomplete(pickupInput, autocompleteOptions);
      const dropAutocomplete = new google.maps.places.Autocomplete(dropInput, autocompleteOptions);

      // Pickup autocomplete listener
      pickupAutocomplete.addListener('place_changed', () => {
        pickupPlace = pickupAutocomplete.getPlace();
        if (!pickupPlace.geometry) {
          console.warn('Pickup place has no geometry');
          return;
        }

        const location = pickupPlace.geometry.location;
        pickupMap.setCenter(location);
        pickupMap.setZoom(13);
        pickupMarker.setPosition(location);

        rideData.pickupLocation = {
          geometry: {
            location: {
              lat: location.lat(),
              lng: location.lng()
            }
          },
          address: pickupPlace.formatted_address,
          name: pickupPlace.formatted_address || '',
          place_id: pickupPlace.place_id,
          isArrived: null
        };
        rideData.pickUpAddress = pickupPlace.formatted_address;
        if (rideData.dropLocation?.geometry?.location) {
          calculateAndStoreOriginalDirectDistance();
        }
      });

      // Drop autocomplete listener
      dropAutocomplete.addListener('place_changed', () => {
        dropPlace = dropAutocomplete.getPlace();
        if (!dropPlace.geometry) {
          console.warn('Drop place has no geometry');
          return;
        }

        const location = dropPlace.geometry.location;
        dropMap.setCenter(location);
        dropMap.setZoom(13);
        dropMarker.setPosition(location);

        rideData.dropLocation = {
          geometry: {
            location: {
              lat: location.lat(),
              lng: location.lng()
            }
          },
          address: dropPlace.formatted_address,
          name: dropPlace.formatted_address || '',
          place_id: dropPlace.place_id,
          isArrived: null
        };
        rideData.dropAddress = dropPlace.formatted_address;
        if (rideData.pickupLocation?.geometry?.location) {
          calculateAndStoreOriginalDirectDistance();
        }
      });

      // Pickup marker drag
      pickupMarker.addListener('dragend', () => {
        const pos = pickupMarker.getPosition();
        const lat = pos.lat();
        const lng = pos.lng();

        rideData.pickupLocation = rideData.pickupLocation || {};
        rideData.pickupLocation.geometry = {
          location: { lat, lng }
        };

        const geocoder = new google.maps.Geocoder();
        geocoder.geocode({ location: pos }, (results, status) => {
          if (status === 'OK' && results[0]) {
            const addr = results[0].formatted_address;
            pickupInput.value = addr;
            rideData.pickupLocation.address = addr;
            rideData.pickupLocation.name = results[0].address_components?.[0]?.long_name || '';
            rideData.pickUpAddress = addr;   
          } else {
            pickupInput.value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            rideData.pickupLocation.address = pickupInput.value;
            rideData.pickUpAddress = pickupInput.value;
            console.warn('Reverse geocoding failed', status);
          }
        });
        if (rideData.dropLocation?.geometry?.location) {
          calculateAndStoreOriginalDirectDistance();
        }
      });

      // Drop marker drag
      dropMarker.addListener('dragend', () => {
        const pos = dropMarker.getPosition();
        const lat = pos.lat();
        const lng = pos.lng();

        rideData.dropLocation = rideData.dropLocation || {};
        rideData.dropLocation.geometry = {
          location: { lat, lng }
        };

        const geocoder = new google.maps.Geocoder();
        geocoder.geocode({ location: pos }, (results, status) => {
          if (status === 'OK' && results[0]) {
            const addr = results[0].formatted_address;
            dropInput.value = addr;
            rideData.dropLocation.address = addr;
            rideData.dropLocation.name = addr || '';
            rideData.dropAddress = addr;
          } else {
            dropInput.value = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
            rideData.dropLocation.address = dropInput.value;
            rideData.dropAddress = dropInput.value;
            console.warn('Reverse geocoding failed', status);
          }
        });

        if (rideData.pickupLocation?.geometry?.location) {
          calculateAndStoreOriginalDirectDistance();
        }
      });

      // Initialize directions service
      directionsService = new google.maps.DirectionsService();
      directionsRenderer = new google.maps.DirectionsRenderer({
        suppressMarkers: false,
        polylineOptions: {
          strokeColor: '#3B82F6',
          strokeWeight: 4,
          strokeOpacity: 0.8
        }
      });

      // Initialize stopover map if element exists
      const stopoverMapEl = document.getElementById('stopoverMap');
      if (stopoverMapEl) {
        stopoverMap = new google.maps.Map(stopoverMapEl, { 
          center: centerLocation, 
          zoom: 10,
          ...mapOptions
        });
        directionsRenderer.setMap(stopoverMap);
      }

      mapsInitialized = true;

      // Final resize to ensure proper rendering
      setTimeout(() => {
        google.maps.event.trigger(pickupMap, 'resize');
        google.maps.event.trigger(dropMap, 'resize');
        pickupMap.setCenter(centerLocation);
        dropMap.setCenter(dropCenter);
      }, 300);

    }, 200);

  } catch (error) {
    console.error('❌ Error initializing Google Maps:', error);
    alert('Error initializing maps. Please refresh the page.');
  }
}

// Helper function to add location button
function addLocationButton(mapContainer, type) {
  const button = document.createElement('button');
  button.type = 'button';
  button.className = 'map-current-location-btn';
  button.id = type + 'CurrentLocationBtn';
  button.setAttribute('onclick', `getCurrentLocationForMap('${type}')`);
  button.title = '{{ __('lang.use_current_location') }}';
  button.innerHTML = `
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0369a1" stroke-width="2.5">
      <circle cx="12" cy="12" r="10"/>
      <circle cx="12" cy="12" r="3" fill="#0369a1"/>
    </svg>
  `;
  mapContainer.appendChild(button);
}

// All other functions remain the same...
function getRouteDetails(callback) {
  const service = new google.maps.DirectionsService();
  service.route({
    origin: rideData.pickupLocation.geometry.location,
    destination: rideData.dropLocation.geometry.location,
    travelMode: google.maps.TravelMode.DRIVING
  }, function (result, status) {
    if (status === google.maps.DirectionsStatus.OK) {
      const leg = result.routes[0].legs[0];
      rideData.distance = leg.distance.value;
      rideData.estimatedTime = leg.duration.text;
      callback();
    } else {
  
      showMessage("{{ __('lang.unable_to_calculate_distance_and_time') }}", 'danger');
    }
  });
}

function loadUserVehicles() {
  if (typeof auth === 'undefined') {
    console.warn('Firebase auth not available');
    return;
  }
  
  auth.onAuthStateChanged(user => {
    if (user) {
      db.collection('user_vehicle_information').where('userId', '==', user.uid).get()
        .then(snapshot => {
          const selectElement = document.getElementById('selectVehicle');
          if (selectElement) {
            snapshot.forEach(doc => {
              const v = doc.data();
              const option = document.createElement('option');
              option.value = doc.id;
              option.textContent = `${v.vehicleBrand?.name || ''} ${v.vehicleModel?.name || ''} (${v.licensePlatNumber || ''})`;
              selectElement.appendChild(option);
            });
          }
        })
        .catch(error => console.error('Error loading vehicles:', error));
    }
  });
}

function addStopover(place) {
  if (!place.geometry) return;
  
  const stopOver = {
    geometry: {
      location: {
        lat: place.geometry.location.lat(),
        lng: place.geometry.location.lng()
      }
    },
    address: place.formatted_address,
    name: place.name || '',
    place_id: place.place_id,
    isArrived: false
  };
  
  rideData.stopOver = rideData.stopOver || [];
  rideData.stopOver.push(stopOver);
  
  const marker = new google.maps.Marker({
    position: place.geometry.location,
    map: stopoverMap,
    title: place.name || 'stopOver'
  });
  stopoverMarkers.push(marker);
  
  updateRouteWithStopovers();
  updateLocationsUI();
}

function updateRouteWithStopovers() {
  if (!rideData.pickupLocation || !rideData.dropLocation) return;
  
  const waypoints = (rideData.stopOver || []).map(stop => ({
    location: new google.maps.LatLng(stop.geometry.location.lat, stop.geometry.location.lng),
    stopover: true
  }));
  
  const request = {
    origin: new google.maps.LatLng(
      rideData.pickupLocation.geometry.location.lat,
      rideData.pickupLocation.geometry.location.lng
    ),
    destination: new google.maps.LatLng(
      rideData.dropLocation.geometry.location.lat,
      rideData.dropLocation.geometry.location.lng
    ),
    waypoints: waypoints,
    travelMode: google.maps.TravelMode.DRIVING
  };
  
  directionsService.route(request, (response, status) => {
    if (status === 'OK') {
      directionsRenderer.setDirections(response);
      processRouteLegs(response);
    } else {
      console.error('Directions request failed due to ' + status);
    }
  });
}

function processRouteLegs(response) {
  rideData.stopOverList = [];
  const legs = response.routes[0].legs;
  
  legs.forEach(leg => {
    rideData.stopOverList.push({
      distance: leg.distance,
      duration: leg.duration,
      start_address: leg.start_address,
      start_location: {
        lat: leg.start_location.lat(),
        lng: leg.start_location.lng()
      },
      end_address: leg.end_address,
      end_location: {
        lat: leg.end_location.lat(),
        lng: leg.end_location.lng()
      }
    });
  });
  
  updateTotalDistanceAndTime();
}

function updateTotalDistanceAndTime() {
  if (!rideData.stopOverList || rideData.stopOverList.length === 0) return;
  
  let totalDistance = 0;
  let totalDuration = 0;
  
  rideData.stopOverList.forEach(leg => {
    totalDistance += leg.distance.value;
    totalDuration += leg.duration.value;
  });
  
  rideData.distance = totalDistance;
  rideData.estimatedTime = secondsToHms(totalDuration);
}

function secondsToHms(d) {
  d = Number(d);
  const h = Math.floor(d / 3600);
  const m = Math.floor(d % 3600 / 60);
  
  const hDisplay = h > 0 ? h + (h === 1 ? " hour " : " hours ") : "";
  const mDisplay = m > 0 ? m + (m === 1 ? " minute" : " minutes") : "";
  return hDisplay + mDisplay;
}

function updateLocationsUI() {
  const locationsContainer = document.getElementById('locationsContainer');
  if (!locationsContainer) return;
  
  locationsContainer.innerHTML = '';
  
  // Add pickup location
  const pickupDiv = document.createElement('div');
  pickupDiv.className = 'location-item';
  pickupDiv.innerHTML = `
    <div class="location-marker pickup-marker"></div>
    <div class="location-text">${rideData.pickupLocation.name || rideData.pickupLocation.address}</div>
  `;
  locationsContainer.appendChild(pickupDiv);
  
  // Add stopovers
  if (rideData.stopOver && rideData.stopOver.length > 0) {
    rideData.stopOver.forEach((stop, index) => {
      const stopDiv = document.createElement('div');
      stopDiv.className = 'location-item';
      stopDiv.innerHTML = `
        <div class="location-marker stopover-marker"></div>
        <div class="location-text">${stop.name || stop.address}</div>
        <button class="remove-stopover" data-index="${index}" style="font-size:30px;">×</button>
      `;
      locationsContainer.appendChild(stopDiv);
    });
  }
  
  // Add drop location
  const dropDiv = document.createElement('div');
  dropDiv.className = 'location-item';
  dropDiv.innerHTML = `
    <div class="location-marker drop-marker"></div>
    <div class="location-text">${rideData.dropLocation.name || rideData.dropLocation.address}</div>
  `;
  locationsContainer.appendChild(dropDiv);
  
  // Add event listeners for remove buttons
  document.querySelectorAll('.remove-stopover').forEach(btn => {
    btn.addEventListener('click', (e) => {
      const index = parseInt(e.target.dataset.index);
      removeStopover(index);
    });
  });
}

function removeStopover(index) {
  if (!rideData.stopOver || index >= rideData.stopOver.length) return;
  
  if (stopoverMarkers[index]) {
    stopoverMarkers[index].setMap(null);
    stopoverMarkers.splice(index, 1);
  }
  
  rideData.stopOver.splice(index, 1);
  updateRouteWithStopovers();
  updateLocationsUI();
}

function initStep2() {
  const addCityInput = document.getElementById('addCityInput');
  if (addCityInput) {
    // CORRIGÉ: Pas de restriction géographique
    const autocomplete = new google.maps.places.Autocomplete(addCityInput, {
      // Supprimé componentRestrictions: { country: 'ca' }
    });
    autocomplete.addListener('place_changed', () => {
      const place = autocomplete.getPlace();
      addStopover(place);
      addCityInput.value = '';
    });
  }
  
  showSuggestedStopovers();
  
  if (rideData.pickupLocation && rideData.dropLocation) {
    updateRouteWithStopovers();
    updateLocationsUI();
  }
}

function showSuggestedStopovers() {
  const suggestionsContainer = document.getElementById('suggestionsContainer');
  if (!suggestionsContainer) return;
  
  suggestionsContainer.innerHTML = '';
  
  // CORRIGÉ: Suggestions internationales plus variées
  const suggestions = [
    { name: "New York, NY, USA", place_id: "ChIJOwg_06VPwokRYv534QaPC8g", lat: 40.7128, lng: -74.0060 },
    { name: "Toronto, ON, Canada", place_id: "ChIJpTvG15DL1IkRd8S0KlIApink", lat: 43.6532, lng: -79.3832 },
    { name: "Montreal, QC, Canada", place_id: "ChIJDbdkHFQayUwR7-8fITgxTmU", lat: 45.5017, lng: -73.5673 },
    { name: "London, UK", place_id: "ChIJdd4hrwug2EcRmSrV3Vo6llI", lat: 51.5074, lng: -0.1278 },
    { name: "Paris, France", place_id: "ChIJD7fiBh9u5kcRYJSMaMOCCwQ", lat: 48.8566, lng: 2.3522 },
    { name: "Kingston, ON, Canada", place_id: "ChIJKfn0sFnZ1kwRCGhzUEjKKJM", lat: 44.2312, lng: -76.4860 }
  ];
  
  suggestions.forEach(suggestion => {
    const suggestionDiv = document.createElement('div');
    suggestionDiv.className = 'suggestion-item';
    suggestionDiv.textContent = suggestion.name;
    suggestionDiv.addEventListener('click', () => {
      const place = {
        name: suggestion.name,
        place_id: suggestion.place_id,
        geometry: {
          location: {
            lat: () => suggestion.lat,
            lng: () => suggestion.lng
          }
        },
        formatted_address: suggestion.name
      };
      addStopover(place);
    });
    suggestionsContainer.appendChild(suggestionDiv);
  });
}

function initStep3() {
  const MAX_PASSENGERS = 8;
  
  // Find elements once (better performance)
  const countEl = document.querySelector('.passenger-count .count');
  const incrementBtn = document.querySelector('.passenger-count .increment');
  const decrementBtn = document.querySelector('.passenger-count .decrement');

  if (!countEl || !incrementBtn || !decrementBtn) return;

  function updateCountUI(newCount) {
    countEl.textContent = newCount;
    rideData.totalSeat = newCount.toString();

    // Visual feedback: disable buttons at limits
    incrementBtn.disabled = newCount >= MAX_PASSENGERS;
    decrementBtn.disabled = newCount <= 0;

    // Optional: change appearance when disabled
    incrementBtn.style.opacity = newCount >= MAX_PASSENGERS ? '0.5' : '1';
    decrementBtn.style.opacity = newCount <= 0 ? '0.5' : '1';
  }

  // Initialize from rideData if exists (useful when coming back)
  let current = parseInt(rideData.totalSeat || countEl.textContent) || 0;
  updateCountUI(current);

  incrementBtn.addEventListener('click', () => {
    let count = parseInt(countEl.textContent) || 0;
    if (count < MAX_PASSENGERS) {
      count++;
      updateCountUI(count);
    }
  });

  decrementBtn.addEventListener('click', () => {
    let count = parseInt(countEl.textContent) || 0;
    if (count > 0) {
      count--;
      updateCountUI(count);
    }
  });
}

function initStep4() {
  console.log('Step 4 initialized');
}

// CORRIGÉ: Enhanced document ready avec attente de Google Maps
document.addEventListener('DOMContentLoaded', async function() {

  
  try {
    // Attendre que Google Maps soit prêt
    await waitForGoogleMapsReady();
   
    initAutocompleteAndMaps();
  } catch (error) {
    console.error('❌ Error waiting for Google Maps:', error);
    alert('Erreur lors du chargement de Google Maps. Veuillez actualiser la page.');
  }

  // Load user vehicles
  loadUserVehicles();
  await getIntervalHoursFromSettings();

  const rideDateInput = document.getElementById('rideDate');
  const rideTimeInput = document.getElementById('rideTime');

  if (rideDateInput) {
      const today = new Date();
      rideDateInput.min = today.toISOString().split('T')[0];
      rideDateInput.max = '2035-12-31';

      rideDateInput.setAttribute('maxlength', '10');

      rideDateInput.addEventListener('change', updateTimeRestrictions);
      rideTimeInput.addEventListener('change', validateDateTime);
    
      // Initial check when page loads
      updateTimeRestrictions();

      // 1. Clean garbage characters
      rideDateInput.addEventListener('input', () => {
          let v = rideDateInput.value.replace(/[^0-9-]/g, '');

          if (v.length > 10) v = v.slice(0, 10);

          const parts = v.split('-');
          if (parts[0] && parts[0].length > 4) {
              parts[0] = parts[0].slice(0, 4);
              v = parts.join('-');
          }

          rideDateInput.value = v;
      });

      // 2. Smart year validation - allows building year up to 4 digits
      rideDateInput.addEventListener('keydown', (e) => {
          // Allow all control/navigation keys
          if (e.ctrlKey || e.metaKey ||
              ['Backspace','Delete','ArrowLeft','ArrowRight','ArrowUp','ArrowDown','Tab','Enter'].includes(e.key)) {
              return;
          }

          // Only block extra numeric keys
          if (!/[0-9]/.test(e.key)) return;

          const before = rideDateInput.value;
          const pos = rideDateInput.selectionStart ?? 0;
          
          // Get the current year part (before any dashes)
          const yearPart = before.split('-')[0] || '';
          
          // Check if we're typing in the year section (positions 0-3 for 4-digit year)
          const isTypingInYear = pos < 4 || (pos === 4 && before[4] === '-');
          
          if (isTypingInYear) {
              // Count actual digits in year part (excluding any dashes)
              const yearDigits = yearPart.replace(/\D/g, '').length;
              
              // If we already have 4 digits AND we're trying to add another digit
              if (yearDigits >= 4) {
                  // But allow replacement of existing digits
                  const selectionStart = rideDateInput.selectionStart;
                  const selectionEnd = rideDateInput.selectionEnd;
                  
                  // If text is selected, allow replacement
                  if (selectionStart !== selectionEnd) {
                      return;
                  }
                  
                  // If cursor is at position 4 (after 4th digit) and trying to type, block
                  if (pos >= 4) {
                      e.preventDefault();
                  }
              }
          }
      });

      // 3. Optional: minimal auto-fix on blur
      rideDateInput.addEventListener('blur', () => {
          let v = rideDateInput.value.trim();

          // Only year → add today's month/day
          if (/^\d{4}$/.test(v)) {
              const now = new Date();
              const month = String(now.getMonth() + 1).padStart(2, '0');
              const day = String(now.getDate()).padStart(2, '0');
              rideDateInput.value = `${v}-${month}-${day}`;
          }

          // Remove invalid formats
          if (v && !/^\d{4}-\d{2}-\d{2}$/.test(v)) {
              // If it's a 4-digit year with partial month, clear it
              if (/^\d{4}-\d{0,2}$/.test(v) || /^\d{4}-\d{2}-\d{0,2}$/.test(v)) {
                  // Keep it, let user complete
              } else {
                  rideDateInput.value = '';
              }
          }
      });

      // 4. Add paste event handler to clean pasted dates
      rideDateInput.addEventListener('paste', (e) => {
          e.preventDefault();
          const pastedText = (e.clipboardData || window.clipboardData).getData('text');
          
          // Try to extract a valid date
          const cleaned = pastedText.replace(/[^0-9-]/g, '');
          const parts = cleaned.split('-').filter(p => p.length > 0);
          
          if (parts.length >= 1) {
              let year = parts[0].substring(0, 4);
              let month = parts.length >= 2 ? parts[1].substring(0, 2).padStart(2, '0') : '01';
              let day = parts.length >= 3 ? parts[2].substring(0, 2).padStart(2, '0') : '01';
              
              // Validate ranges
              month = Math.min(12, Math.max(1, parseInt(month) || 1)).toString().padStart(2, '0');
              
              // Get max days for month
              const maxDays = new Date(parseInt(year), parseInt(month), 0).getDate();
              day = Math.min(maxDays, Math.max(1, parseInt(day) || 1)).toString().padStart(2, '0');
              
              rideDateInput.value = `${year}-${month}-${day}`;
          }
      });
  }
  

  // Navigation event listeners
  const addEventListenerSafe = (id, callback) => {
    const element = document.getElementById(id);
    if (element) {
      element.addEventListener('click', callback);
    }
  };

  addEventListenerSafe('nextToStep2',  async function() {
    const settingsDoc = await db.collection('settings').doc('globalValue').get();
    const currentUser = firebase.auth().currentUser;
    if (settingsDoc.exists && settingsDoc.data().verifyPublish === true) {
      const userDoc = await db.collection('users').doc(currentUser.uid).get();
      if (!userDoc.exists || userDoc.data().isVerify !== true) {
        showMessage("{{ __('lang.you_need_to_verify_first_before_publishing_ride') }}", 'warning');
        return;
      }
    }

    if (!rideData.pickupLocation || !rideData.dropLocation) {
 
      showMessage('{{ __('lang.please_select_pickup_and_drop_locations') }}', 'danger');
      return;
    }
    const selectVehicle = document.getElementById('selectVehicle');
    if (!selectVehicle || !selectVehicle.value) {
      showMessage('{{trans('lang.select_vehicle')}}', 'danger');
      return;
    }
    const rideDateEl = document.getElementById('rideDate');
    const rideTimeEl = document.getElementById('rideTime');

    if (!rideDateEl || !rideTimeEl) {
        showMessage("{{trans('lang.date_time_fields_not_found_please_contact_support')}}", 'danger');
        return;
    }

    const dateVal = rideDateEl.value.trim();
    const timeVal = rideTimeEl.value.trim();

    if (!dateVal) {
        showMessage('{{ __('lang.please_select_ride_date') }}', 'danger');
        rideDateEl.focus();
        return;
    }

    if (!timeVal) {
        showMessage('{{ __('lang.please_select_ride_time') }}', 'danger');
        rideTimeEl.focus();
        return;
    }
    
    showStep(2);
    initStep2();
  });
  
  addEventListenerSafe('nextToStep3', () => {
    showStep(3);
    initStep3();
  });
  
  addEventListenerSafe('nextToStep4', () => {
    if (!rideData.totalSeat || parseInt(rideData.totalSeat) <= 0) {
      showMessage('{{ __('lang.please_select_at_least_one_passenger') }}', 'danger');
      return;
    }
    showStep(4);
    initStep4();
  });

  addEventListenerSafe('prevToStep1', () => showStep(1));
  addEventListenerSafe('prevToStep2', () => showStep(2));
  addEventListenerSafe('prevToStep3', () => showStep(3));

  addEventListenerSafe('submitRide', async () => {
    const rideDate = document.getElementById('rideDate')?.value;
    const rideTime = document.getElementById('rideTime')?.value;
    const selectedVehicleId = document.getElementById('selectVehicle')?.value;

    if (!rideData.pickupLocation || !rideData.dropLocation || !rideDate || !rideTime || !selectedVehicleId) {
      showMessage('{{ __('lang.please_fill_all_required_fields') }}', 'danger');
      return;
    }

    const twoPassengerMaxInBack = document.getElementById('twoPassengerMaxInBack');
    const womenOnly = document.getElementById('womenOnly');
    
    rideData.twoPassengerMaxInBack = twoPassengerMaxInBack ? twoPassengerMaxInBack.checked : false;
    rideData.womenOnly = womenOnly ? womenOnly.checked : false;

    const datetime = new Date(`${rideDate}T${rideTime}`);
    rideData.departureDateTime = firebase.firestore.Timestamp.fromDate(datetime);
    rideData.vehicleId = selectedVehicleId;

    const user = auth.currentUser;
    if (!user) {
      showMessage('{{ __('lang.you_must_be_logged_in_to_publish_a_ride') }}', 'danger');
      return;
    }

    rideData.createdBy = user.uid;
    rideData.createdAt = firebase.firestore.FieldValue.serverTimestamp();

    try {
      const vehicleDoc = await db.collection('user_vehicle_information').doc(selectedVehicleId).get();
      if (!vehicleDoc.exists) {
        showMessage("{{ __('lang.vehicle_information_not_found') }}", 'danger');
        return;
      }

      rideData.vehicleInformation = vehicleDoc.data();

      const userRefDoc = await db.collection('users').doc(firebaseUid).get();
      if (!userRefDoc.exists) {
        showMessage("{{ __('lang.user_not_found') }}", 'danger');
        return;
      }

      const userRefDocData = userRefDoc.data();
      const accountVerified = userRefDocData.isVerify || false;

      getRouteDetails(async () => {
        const selectedLuggage = document.getElementById('luggage')?.value;
        delete rideData.minPrice;
        delete rideData.maxPrice;
        delete rideData.originalDirectDistanceKm;
        delete rideData.originalDirectDistanceMeters;
        delete rideData.pricePerKm;
        delete rideData.priceVariationPercent;
        delete rideData.customPrice;
        delete rideData.recommendedPrice;
        let stopOverArray = [];
        if (rideData.stopOver && Array.isArray(rideData.stopOver) && rideData.stopOver.length > 0) {
          stopOverArray = rideData.stopOver;
        }
        const rideDataToSubmit = {
          pricePerSeat: (typeof price !== 'undefined' ? price : 0).toString(),
          luggageAllowed: selectedLuggage,
          stopOver: stopOverArray, 
          stopOverList: (rideData.stopOverList || []).map(stop => ({
            ...stop,
            price: stop.price?.toString() || "0",
            recommendedPrice: stop.recommendedPrice?.toString() || "0"
          })),
          driverVerify: accountVerified,
          bookedSeat: "0",
          bookedUserId: [],
          cancelledUserId: [],
          publish: true,
          status: "placed"
        };

        rideData = {
          ...rideData,
          ...rideDataToSubmit,
          distance: rideData.distance?.toString() || "0",
        };

        const bookingId = crypto.randomUUID();
        rideData.id = bookingId;

        await db.collection('booking').doc(bookingId).set(rideData);
        localStorage.setItem('activeRideTab', 'published');
        window.location.href = '/ride';
      });

    } catch (error) {
      console.error("Error publishing ride:", error);

      showMessage("{{ __('lang.error_publishing_ride') }}", 'danger');
    }
  });

  
});
function calculateAndStoreOriginalDirectDistance() {
    if (!rideData.pickupLocation?.geometry?.location || 
        !rideData.dropLocation?.geometry?.location) {
        return;
    }

    // Skip if we already have it (prevents overwriting)
    if (rideData.originalDirectDistanceMeters) {
        return;
    }

    const origin = rideData.pickupLocation.geometry.location;
    const dest   = rideData.dropLocation.geometry.location;

    const service = new google.maps.DirectionsService();

    service.route({
        origin: origin,
        destination: dest,
        travelMode: google.maps.TravelMode.DRIVING,
        // Important: NO waypoints → this is the direct route
    }, (result, status) => {
        if (status === google.maps.DirectionsStatus.OK) {
            const route = result.routes[0];
            const leg = route.legs[0];

            // Store in meters (most precise)
            rideData.originalDirectDistanceMeters = leg.distance.value;
            
            // Optional: also store in km for easier display later
            rideData.originalDirectDistanceKm = leg.distance.value / 1000;


        } else {
            console.warn("Could not calculate direct distance:", status);
            // Fallback: haversine (less accurate but better than nothing)
            const dist = haversineKm(
                origin.lat(), origin.lng(),
                dest.lat(),   dest.lng()
            );
            rideData.originalDirectDistanceMeters = dist * 1000;
            rideData.originalDirectDistanceKm = dist;
        }
    });
}
   document.getElementById('btnAddVehicle').addEventListener('click', function() {
    // Just redirect with the right hash
    localStorage.setItem('navigateToVehicles', 'true');
    // window.location.href = '{{ route("user.index") }}#vehicles';  
});
$(document).on('click', '#verifyaccountbtn', function(e) {
    e.preventDefault(); // important if inside <a>
    localStorage.setItem('navigateToVerification', 'true');
    window.location.href = "{{ route('user.index') }}"; // no hash needed
});
function updateTimeRestrictions() {
  const dateInput = document.getElementById('rideDate');
  const timeInput = document.getElementById('rideTime');
  
  if (!dateInput || !timeInput) return;
  
  const selectedDate = dateInput.value;
  const today = new Date().toISOString().split('T')[0];
  
  // If selected date is today, restrict time to future only
  if (selectedDate === today) {
    const now = new Date();
    const currentHours = String(now.getHours()).padStart(2, '0');
    const currentMinutes = String(now.getMinutes()).padStart(2, '0');
    const currentTime = `${currentHours}:${currentMinutes}`;
    
    // Set min attribute to current time + 1 minute (to allow immediate future times)
    timeInput.min = currentTime;
    
    // If current selected time is in the past, clear it
    if (timeInput.value && timeInput.value < currentTime) {
      timeInput.value = '';
      showMessage('{{ __('lang.past_time_not_allowed') }}','danger');
    }
  } else {
    // For future dates, remove time restriction
    timeInput.removeAttribute('min');
  }
}

// Function to get current location for map
function getCurrentLocationForMap(type) {
  if (!navigator.geolocation) {
    showMessage('{{ __('lang.geolocation_not_supported') }}', 'danger');
    return;
  }

  // Get the button
  const button = document.getElementById(`${type}CurrentLocationBtn`);
  
  // Add loading state
  button.classList.add('loading');
  button.disabled = true;

  // Change icon to show loading
  button.innerHTML = `
    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0369a1" stroke-width="2">
      <circle cx="12" cy="12" r="10"/>
      <path d="M12 6v6l4 2"/>
    </svg>
  `;

  const successCallback = (position) => {
    const latitude = position.coords.latitude;
    const longitude = position.coords.longitude;
    const location = { lat: latitude, lng: longitude };
    
    // Reset button
    button.classList.remove('loading');
    button.disabled = false;
    button.innerHTML = `
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0369a1" stroke-width="2.5">
        <circle cx="12" cy="12" r="10"/>
        <circle cx="12" cy="12" r="3" fill="#0369a1"/>
      </svg>
    `;

    // Update map and marker based on type
    if (type === 'pickup' && pickupMap && pickupMarker) {
      // Center map on current location with animation
      pickupMap.panTo(location);
      pickupMap.setZoom(15);
      
      // Update marker position with animation
      pickupMarker.setPosition(location);
      
      // Add a temporary pulse effect on the map
      const pulseCircle = new google.maps.Circle({
        strokeColor: '#10B981',
        strokeOpacity: 0.8,
        strokeWeight: 2,
        fillColor: '#10B981',
        fillOpacity: 0.2,
        map: pickupMap,
        center: location,
        radius: 50,
        animation: google.maps.Animation.DROP
      });
      
      // Remove pulse circle after animation
      setTimeout(() => {
        pulseCircle.setMap(null);
      }, 1000);
      
      // Get address from coordinates
      reverseGeocodeForMap(latitude, longitude, type, location);
      
    } else if (type === 'drop' && dropMap && dropMarker) {
      // Center map on current location with animation
      dropMap.panTo(location);
      dropMap.setZoom(15);
      
      // Update marker position with animation
      dropMarker.setPosition(location);
      
      // Add a temporary pulse effect on the map
      const pulseCircle = new google.maps.Circle({
        strokeColor: '#EF4444',
        strokeOpacity: 0.8,
        strokeWeight: 2,
        fillColor: '#EF4444',
        fillOpacity: 0.2,
        map: dropMap,
        center: location,
        radius: 50,
        animation: google.maps.Animation.DROP
      });
      
      // Remove pulse circle after animation
      setTimeout(() => {
        pulseCircle.setMap(null);
      }, 1000);
      
      // Get address from coordinates
      reverseGeocodeForMap(latitude, longitude, type, location);
    }
  };

  const errorCallback = (error) => {
    // Reset button
    button.classList.remove('loading');
    button.disabled = false;
    button.innerHTML = `
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0369a1" stroke-width="2.5">
        <circle cx="12" cy="12" r="10"/>
        <circle cx="12" cy="12" r="3" fill="#0369a1"/>
      </svg>
    `;

    let errorMessage = '{{ __('lang.error_getting_location') }}';
    switch(error.code) {
      case error.PERMISSION_DENIED:
        errorMessage = '{{ __('lang.location_permission_denied') }}';
        break;
      case error.POSITION_UNAVAILABLE:
        errorMessage = '{{ __('lang.location_unavailable') }}';
        break;
      case error.TIMEOUT:
        errorMessage = '{{ __('lang.location_timeout') }}';
        break;
    }
    showMessage(errorMessage, 'danger');
  };

  // Get current position with high accuracy
  navigator.geolocation.getCurrentPosition(successCallback, errorCallback, {
    enableHighAccuracy: true,
    timeout: 10000,
    maximumAge: 0
  });
}

// Function to reverse geocode for map
function reverseGeocodeForMap(lat, lng, type, location) {
  const input = type === 'pickup' ? document.getElementById('ride-pickupLocation') : document.getElementById('ride-dropLocation');
  
  if (typeof google === 'undefined' || typeof google.maps === 'undefined') {
    // Fallback if Google Maps not loaded
    const coords = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
    input.value = coords;
    updateRideData(type, location, coords);
    return;
  }

  const geocoder = new google.maps.Geocoder();
  const latlng = { lat: parseFloat(lat), lng: parseFloat(lng) };

  geocoder.geocode({ location: latlng }, (results, status) => {
    if (status === 'OK' && results[0]) {
      const address = results[0].formatted_address;
      input.value = address;
      updateRideData(type, location, address);
      
      // Show success message
      showMessage(`{{ __('lang.location_set') }}: ${address}`, 'success');
    } else {
      // Fallback to coordinates if reverse geocoding fails
      const coords = `${lat.toFixed(6)}, ${lng.toFixed(6)}`;
      input.value = coords;
      updateRideData(type, location, coords);
      showMessage(`{{ __('lang.location_set_to_coordinates') }}: ${coords}`, 'info');
    }
  });
}

// Function to update rideData
function updateRideData(type, location, address) {
  const locationData = {
    geometry: {
      location: {
        lat: location.lat,
        lng: location.lng
      }
    },
    address: address,
    name: address,
    place_id: 'current_location_' + Date.now(),
    isArrived: null // This will be set to true when the driver arrives at this location during the ride
  };

  if (type === 'pickup') {
    rideData.pickupLocation = locationData;
    rideData.pickUpAddress = address;
  } else {
    rideData.dropLocation = locationData;
    rideData.dropAddress = address;
  }

  // Calculate distance if both locations are set
  if (rideData.pickupLocation?.geometry?.location && rideData.dropLocation?.geometry?.location) {
    calculateAndStoreOriginalDirectDistance();
  }
}
// Function to get interval hours from settings
async function getIntervalHoursFromSettings() {
  try {
    // Try to get from localStorage first (for performance)
    const cachedInterval = localStorage.getItem('intervalHoursForPublishNewRide');
    if (cachedInterval) {
      intervalHoursForPublish = parseInt(cachedInterval);
      return intervalHoursForPublish;
    }

    // If not in localStorage, fetch from Firebase globalValue document
    const settingsDoc = await db.collection('settings').doc('globalValue').get();
    if (settingsDoc.exists) {
      const settings = settingsDoc.data();
      intervalHoursForPublish = parseInt(settings.intervalHoursForPublishNewRide) || 1;
      localStorage.setItem('intervalHoursForPublishNewRide', intervalHoursForPublish.toString());
      return intervalHoursForPublish;
    }
    
    return 1; // Default to 1 hour if not set
  } catch (error) {
    console.error("Error getting interval hours:", error);
    return 1; // Default to 1 hour on error
  }
}

// Function to check for overlapping rides (exactly like Flutter code)
async function checkForOverlappingRides(selectedDateTime) {
  const user = auth.currentUser;
  if (!user) return { hasOverlap: false, newPublishRideActive: [], oldPublishRideActive: [] };

  try {
    // Get interval hours
    await getIntervalHoursFromSettings();
    
    // Get estimated duration from rideData (if available)
    const estimatedDuration = rideData.estimatedTime ? 
      convertEstimatedTimeToMinutes(rideData.estimatedTime) : 30;
    
    // Query all active/published rides for the current user
    const ridesSnapshot = await db.collection('booking')
      .where('createdBy', '==', user.uid)
      .where('publish', '==', true)
      .where('status', 'in', ['placed', 'onGoing']) // Only active/published rides
      .get();

    const listOfRide = [];
    ridesSnapshot.forEach(doc => {
      const ride = doc.data();
      if (ride.departureDateTime) {
        listOfRide.push(ride);
      }
    });

    // Step 1: Check if selected date/time falls within any existing ride's interval + duration
    const newPublishRideActive = listOfRide.filter(ride => {
      const rideDepartureTime = ride.departureDateTime.toDate();
      
      // Calculate interval departure time = selectedDate + intervalHours
      const intervalDepartureTime = new Date(selectedDateTime.getTime() + 
        (intervalHoursForPublish * 60 * 60 * 1000));
      
      // Calculate interval duration time = intervalDepartureTime + ride duration
      const rideDurationMinutes = ride.estimatedTime ? 
        convertEstimatedTimeToMinutes(ride.estimatedTime) : 30;
      const intervalDurationTime = new Date(intervalDepartureTime.getTime() + 
        (rideDurationMinutes * 60 * 1000));     
      
      
      // Check if ride departure time is between selectedDate and intervalDurationTime
      return rideDepartureTime >= selectedDateTime && 
             rideDepartureTime < intervalDurationTime;
    });

    // Step 2: Check if any existing ride's interval + duration overlaps with selected date/time
    const oldPublishRideActive = listOfRide.filter(ride => {
      const rideDepartureTime = ride.departureDateTime.toDate();
      
      // Calculate interval departure time from existing ride
      const intervalDepartureTime = new Date(rideDepartureTime.getTime() + 
        (intervalHoursForPublish * 60 * 60 * 1000));
      
      // Calculate duration end time
      const rideDurationMinutes = ride.estimatedTime ? 
        convertEstimatedTimeToMinutes(ride.estimatedTime) : 30;
      const durationEndTime = new Date(intervalDepartureTime.getTime() + 
        (rideDurationMinutes * 60 * 1000));     
      
      
      // Check if selected date/time is between existing ride's departure and duration end
      return selectedDateTime >= rideDepartureTime && 
             selectedDateTime < durationEndTime;
    }); 

    return {
      hasOverlap: newPublishRideActive.length > 0 || oldPublishRideActive.length > 0,
      newPublishRideActive: newPublishRideActive,
      oldPublishRideActive: oldPublishRideActive
    };

  } catch (error) {
    console.error("Error checking for overlapping rides:", error);
    return { hasOverlap: false, newPublishRideActive: [], oldPublishRideActive: [] };
  }
}

// Helper function to convert estimated time string to minutes
function convertEstimatedTimeToMinutes(estimatedTime) {
  if (!estimatedTime) return 30; // Default 30 minutes
  
  let totalMinutes = 0;
  
  // Parse strings like "2 hours 30 minutes" or "45 minutes"
  const hourMatch = estimatedTime.match(/(\d+)\s*hour/);
  const minuteMatch = estimatedTime.match(/(\d+)\s*minute/);
  
  if (hourMatch) {
    totalMinutes += parseInt(hourMatch[1]) * 60;
  }
  
  if (minuteMatch) {
    totalMinutes += parseInt(minuteMatch[1]);
  }
  
  return totalMinutes || 30; // Default to 30 minutes if parsing fails
}

// Update the validateDateTime function
async function validateDateTime() {
  const dateInput = document.getElementById('rideDate');
  const timeInput = document.getElementById('rideTime');
  
  if (!dateInput || !timeInput || !dateInput.value || !timeInput.value) return false;
  
  const selectedDate = dateInput.value;
  const selectedTime = timeInput.value;
  const today = new Date().toISOString().split('T')[0];
  
  // Basic validation
  if (selectedDate === today) {
    const now = new Date();
    const currentHours = String(now.getHours()).padStart(2, '0');
    const currentMinutes = String(now.getMinutes()).padStart(2, '0');
    const currentTime = `${currentHours}:${currentMinutes}`;
    
    if (selectedTime < currentTime) {
      showMessage('{{ __('lang.past_time_not_allowed') }}', 'danger');
      timeInput.value = '';
      hideOverlapWarning();
      return false;
    }
  }
  
  if (selectedDate < today) {
    showMessage('{{ __('lang.past_date_not_allowed') }}', 'danger');
    dateInput.value = '';
    timeInput.value = '';
    hideOverlapWarning();
    return false;
  }

  // Check for overlapping rides
  const selectedDateTime = new Date(`${selectedDate}T${selectedTime}`);
  const overlapResult = await checkForOverlappingRides(selectedDateTime);  
  
  if (overlapResult.hasOverlap) {
    if (overlapResult.newPublishRideActive.length > 0 || overlapResult.oldPublishRideActive.length > 0) {
      const now = Date.now();
      if (now - lastToastTime > 500) {
        lastToastTime = now;
        showMessage("{{trans('lang.you_cannot_create_a_new_ride_at_the_selected_time_of_the_periods_because_previous_ride_is_active_at_that_time')}}",'danger')
      }
      // Clear the time input
      timeInput.value = '';
      
      return false;
    }
  } 
  
  return true;
}

// Add this function to check when date/time changes
async function onDateTimeChange() {
  const isValid = await validateDateTime();
  if (!isValid) {
    // Optionally disable the next button
    const nextBtn = document.getElementById('nextToStep2');
    if (nextBtn) {
      nextBtn.disabled = true;
    }
  } else {
    const nextBtn = document.getElementById('nextToStep2');
    if (nextBtn) {
      nextBtn.disabled = false;
    }
  }
}


</script>

@endsection