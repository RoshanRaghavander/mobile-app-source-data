<style>
  .ride-results-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
    flex-wrap: wrap;
  }
  .ride-results-controls { display: flex; gap: 15px; align-items: center; flex-wrap: wrap; }
  .search-control { min-width: 250px; }
  .sort-control { display: flex; align-items: center; gap: 10px; }
  .ride-results-list { display: grid; gap: 15px; }
  .ride-card {
    border: 1px solid var(--color-divider);
    border-radius: 8px;
    padding: 15px;
    display: flex;
    flex-direction: column;
    transition: all .3s ease;
  }
  .ride-card:hover { box-shadow: 0 4px 8px rgba(0,0,0,.1); transform: translateY(-2px); }
  .ride-card-header { display: flex; justify-content: space-between; margin-bottom: 10px; flex-wrap: wrap; }
  .ride-card-footer { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; }
  .ride-location { min-width: 200px; }
  .ride-time { min-width: 200px; font-size: var(--font-size-sm); color: var(--color-text-secondary); margin-bottom: var(--space-1); }
  .ride-price { font-size: 1.2em; font-weight: bold; color: var(--color-text-primary); }
  .ride-seats { display: flex; align-items: center; gap: 5px; }
  .book-btn { padding: 8px 20px; background:#3498db; color:#fff; border:none; border-radius:4px; cursor:pointer; transition:.3s; }
  .book-btn:hover { background:#2980b9; }
  .ride-card-body-inner {
    display:flex; gap:20px; margin-bottom:15px; flex-wrap:wrap;
    justify-content:space-between; border:1px solid var(--color-divider); padding:10px;
  }
  .sort-control label{min-width:65px;}
  /* Verification badge styles (ADDED) */
  .driver-verify-badge{display:inline-flex;align-items:center;gap:4px;padding:2px 6px;border-radius:12px;font-size:11px;font-weight:600;line-height:1;background:#6b7280;color:#fff}
  .driver-verify-badge.verified{background:#059669}
  .driver-verify-badge.unverified{background:#6b7280}
  .ride-driver h4{display:inline-flex;align-items:center;gap:8px;margin:0}
  @media (max-width:768px){
    .ride-results-header { flex-direction:column; align-items:flex-start; gap:10px; }
    .ride-card-body { flex-direction:column; gap:10px; }
  }
</style>

<!-- Find Ride Tab Content -->
<div id="find-ride-tab" class="tab-content active">
  <form id="findRideForm" class="search-form">
    <div class="form-row">
      <div class="form-group">
        <label for="pickupLocationforfindRide">{{ __('lang.pickup_location') }}<span class="text-danger">*</span></label>
        <div class="input-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="10" r="3"/><path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 7 8 11.7z"/></svg>
          <input type="text" id="pickupLocationforfindRide" class="location-autocomplete" placeholder="{{ __('lang.enter_pickup_location') }}" >
          <div class="invalid-feedback">{{ __('lang.please_enter_pickup_location') }}</div>
          <input type="hidden" id="pickupLocationforfindRideLat">
          <input type="hidden" id="pickupLocationforfindRideLng">
        </div>
      </div>
      <div class="form-group">
        <label for="dropLocationforfindRide">{{ __('lang.drop_location') }}<span class="text-danger">*</span></label>
        <div class="input-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="10" r="3"/><path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 7 8 11.7z"/></svg>
          <input type="text" id="dropLocationforfindRide" class="location-autocomplete" placeholder="{{ __('lang.enter_drop_location') }}" >
          <div class="invalid-feedback">{{ __('lang.please_enter_drop_location') }}</div>
          <input type="hidden" id="dropLocationforfindRideLat">
          <input type="hidden" id="dropLocationforfindRideLng">
        </div>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label for="pickupDate">{{ __('lang.pickup_date') }}<span class="text-danger">*</span></label>
        <div class="input-icon">
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
          <input type="date" id="pickupDate" >
          <div class="invalid-feedback">{{ __('lang.please_enter_pickup_date') }}</div>
        </div>
      </div>
       <div class="form-group">
        <label for="seats">{{ __('lang.number_of_seats') }}</label>
        <div class="input-icon">
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          <select id="seats" >
            <option value="1">{{ __('lang.seat_1') }}</option>
            <option value="2">{{ __('lang.seat_2') }}</option>
            <option value="3">{{ __('lang.seat_3') }}</option>
            <option value="4">{{ __('lang.seat_4') }}</option>
            <option value="5">{{ __('lang.seat_5') }}</option>
            <option value="6">{{ __('lang.seat_6') }}</option>
            <option value="7">{{ __('lang.seat_7') }}</option>
            <option value="8">{{ __('lang.seat_8') }}</option>
          </select>
          <div class="invalid-feedback">{{ __('lang.please_select_number_of_seats') }}</div>
        </div>
      </div>
     
    </div>
    <div class="form-row">
     
    </div>
    <div class="form-row">
      <div class="form-group button-group">
        <button type="submit" class="btn btn-primary">{{ __('lang.search_rides') }}</button>
      </div>
    </div>
  </form>
</div>

<!-- OPTIONAL container if the small displayMatchingRides() snippet is used -->
<div id="matchingRides" style="display:none;"></div>

<!-- Results container (assumed existing somewhere in parent layout) -->
<div id="ride-results-container" style="display:none;">
  <div id="no-rides-message" style="display:none;">{{ __('lang.no_rides_found') }}</div>
  <div id="ride-results-list" class="ride-results-list"></div>
</div>

@section('findRide-script')
<script>
  
  let directionsService = null;
  let distanceMatrixService = null; // ADD THIS LINE

  // Initialize Google Directions service
  function initDirectionsService() {
    if (typeof google !== 'undefined' && google.maps && !directionsService) {
      directionsService = new google.maps.DirectionsService();
    }
  }

// ADD THIS NEW FUNCTION
// Initialize Google Distance Matrix service
function initDistanceMatrix() {
  if (typeof google !== 'undefined' && google.maps && !distanceMatrixService) {
    distanceMatrixService = new google.maps.DistanceMatrixService();
  }
}


  $(document).ready(() => { 
    setTimeout(() => initAutocompleteForFindRIde(), 4000);
    // Add this line
    setTimeout(() => limitYearInput(), 1000);
    initDistanceMatrix();
  });

function limitYearInput() {
  const rideDateInput = document.getElementById('pickupDate');

  if (rideDateInput) {
      const today = new Date();
      rideDateInput.min = today.toISOString().split('T')[0];
      rideDateInput.max = '2035-12-31';

      rideDateInput.setAttribute('maxlength', '10');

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
}
let cachedCurrencySettings = null;

function initAutocompleteForFindRIde() {
  if (typeof google === 'object' && typeof google.maps === 'object') {
    const pickupLocationforfindRideInput = document.getElementById('pickupLocationforfindRide');
    const dropLocationforfindRideInput = document.getElementById('dropLocationforfindRide');
    const pickupFindRideAutocomplete = new google.maps.places.Autocomplete(pickupLocationforfindRideInput);
    const dropFindRideAutocomplete = new google.maps.places.Autocomplete(dropLocationforfindRideInput);
    pickupFindRideAutocomplete.addListener('place_changed', function() {
      const place = pickupFindRideAutocomplete.getPlace();
      if (place.geometry) {
        document.getElementById('pickupLocationforfindRideLat').value = place.geometry.location.lat();
        document.getElementById('pickupLocationforfindRideLng').value = place.geometry.location.lng();
      }
    });
    dropFindRideAutocomplete.addListener('place_changed', function() {
      const place = dropFindRideAutocomplete.getPlace();
      if (place.geometry) {
        document.getElementById('dropLocationforfindRideLat').value = place.geometry.location.lat();
        document.getElementById('dropLocationforfindRideLng').value = place.geometry.location.lng();
      }
    });
  }
}

// Helper function to mark field invalid (used in validation)
function markFieldInvalid(elementId, show = true) {
    const $input = $('#' + elementId);
    if (!$input.length) return;

    const $feedback = $input.next('.invalid-feedback');

    if (show) {
        $input.addClass('is-invalid');
        $input.closest('.form-group').addClass('is-invalid');
        $feedback.css('display', 'block');
    } else {
        $input.removeClass('is-invalid');
        $input.closest('.form-group').removeClass('is-invalid');
        $feedback.css('display', 'none');
    }
}


let isSearchingRide = false;
document.getElementById('findRideForm').addEventListener('submit', async function(e) {
  e.preventDefault();
  
  // Prevent spam / double/triple clicks
  if (isSearchingRide) {
    return;
  }

  isSearchingRide = true;
  
  // Reset previous validation states
  $('.is-invalid').removeClass('is-invalid');
  $('.form-group').removeClass('is-invalid');
  $('.invalid-feedback').css('display', 'none');

  // Get form values
  const pickupText = document.getElementById('pickupLocationforfindRide').value.trim();
  const dropText   = document.getElementById('dropLocationforfindRide').value.trim();

  const pickupLat  = parseFloat(document.getElementById('pickupLocationforfindRideLat').value);
  const pickupLng  = parseFloat(document.getElementById('pickupLocationforfindRideLng').value);
  const dropLat    = parseFloat(document.getElementById('dropLocationforfindRideLat').value);
  const dropLng    = parseFloat(document.getElementById('dropLocationforfindRideLng').value);

  const pickupDate = document.getElementById('pickupDate').value;
  const seatsStr   = document.getElementById('seats').value;
  const seatsNeeded = seatsStr ? parseInt(seatsStr) : NaN;

  let isValid = true;

  // Validate fields
  if (!pickupText || isNaN(pickupLat) || isNaN(pickupLng)) {
    markFieldInvalid('pickupLocationforfindRide');
    isValid = false;
  }

  if (!dropText || isNaN(dropLat) || isNaN(dropLng)) {
    markFieldInvalid('dropLocationforfindRide');
    isValid = false;
  }

  if (!pickupDate) {
    markFieldInvalid('pickupDate');
    isValid = false;
  }

  if (isNaN(seatsNeeded) || seatsNeeded < 1) {
    markFieldInvalid('seats');
    isValid = false;
  }

  if (!isValid) {
    isSearchingRide = false;
    const firstError = $('.is-invalid').first();
    if (firstError.length) {
      $('html, body').animate({
        scrollTop: firstError.offset().top - 120
      }, 400);
    }
    return;
  }

  try {
    const currentUser = firebase.auth().currentUser;
    if (!currentUser) {      
      showMessage("{{ __('lang.please_login_to_search_rides') }}", 'danger');
      isSearchingRide = false;
      return;
    }

    const settingsDoc = await db.collection('settings').doc('globalValue').get();
    
    if (settingsDoc.exists && settingsDoc.data().verifyBooking === true) {
      const userDoc = await db.collection('users').doc(currentUser.uid).get();
      
      if (!userDoc.exists || userDoc.data().isVerify !== true) {
        showMessage("{{ __('lang.you_need_to_verify_first_before_searching_ride') }}", 'warning');
        isSearchingRide = false;
        return;
      }
    }
    
    // Get radius settings for display and filtering
    const radiusSettings = await getRadiusSettings();
    const radiusValue = radiusSettings.radius;
    const distanceType = radiusSettings.distanceType;
    const displayRadius = formatDistance(radiusValue, distanceType);
    
    // Clear previous results
    const resultsList = document.getElementById('ride-results-list');
    const noRidesMsg = document.getElementById('no-rides-message');
    const container = document.getElementById('ride-results-container');
    
    if (resultsList) {
      resultsList.innerHTML = '';
    }
    if (noRidesMsg) {
      noRidesMsg.style.display = 'none';
    }
    if (container) {
      container.style.display = 'none';
    }
    
    // Show loading indicator
    const loadingDiv = document.createElement('div');
    loadingDiv.id = 'search-loading';
    loadingDiv.className = 'text-center p-4';
    loadingDiv.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>';
    
    if (container) {
      container.style.display = 'block';
      container.appendChild(loadingDiv);
    }
    
    // Get current date and time for comparison
    const now = new Date();
    
    const snapshots = await db.collection('booking')
      .where('createdBy', '!=', currentUser.uid)
      .where('status', '==', 'placed')
      .where('publish', '==', true)   
      .get();

    // Remove loading indicator
    if (loadingDiv && loadingDiv.parentNode) {
      loadingDiv.parentNode.removeChild(loadingDiv);
    }

    const matchingRides = [];
    
    for (const snapshot of snapshots.docs) {
      const data = snapshot.data();
      if(!data || Object.keys(data).length===0) continue;

      // Check if ride is in the past
      const departureDateTime = data.departureDateTime.toDate();
      
      if (departureDateTime < now) {
        continue;
      }

      if (data.status === 'completed') {
        continue;
      }

      const availableSeats = data.totalSeat - data.bookedSeat;
      if(availableSeats < seatsNeeded) continue;

      const rideDate = departureDateTime.toISOString().split('T')[0];
      if(rideDate !== pickupDate) continue;
      try {
        const bookedUserRef = db.collection('booking').doc(snapshot.id).collection('bookedUser').doc(currentUser.uid);
        const bookedUserDoc = await bookedUserRef.get();
        
        if (bookedUserDoc.exists) {
          const bookingStatus = bookedUserDoc.data().status;          
          if (bookingStatus === 'rejected') {
            console.log(`User ${currentUser.uid} was rejected for ride ${snapshot.id}, skipping...`);
            continue;
          }
        }
      } catch (error) {
        console.error(`Error checking bookedUser for ride ${snapshot.id}:`, error);
      }

      // Find best pickup match
      let bestPickupIndex = -1;
      let bestPickupDistance = Infinity;
      
      if (data.stopOverList?.length) {
        for (let i = 0; i < data.stopOverList.length; i++) {
          const stop = data.stopOverList[i];
          const distance = getDistanceBetweenPoints(
            pickupLat, pickupLng, 
            stop.start_location.lat, stop.start_location.lng
          );
          
          if (distance <= radiusSettings.radius && distance < bestPickupDistance) {
            bestPickupDistance = distance;
            bestPickupIndex = i;
          }
        }
      }
      
      if (bestPickupIndex === -1) continue;
      
      const matchedPickupLocationIndex = bestPickupIndex;
      const pickupDistance = bestPickupDistance;
      
      // Find best drop match (must be >= pickup index)
      let bestDropIndex = -1;
      let bestDropDistance = Infinity;
      
      if (data.stopOverList?.length) {
        for (let i = matchedPickupLocationIndex; i < data.stopOverList.length; i++) {
          const stop = data.stopOverList[i];
          const distance = getDistanceBetweenPoints(
            dropLat, dropLng, 
            stop.end_location.lat, stop.end_location.lng
          );
          
          
          if (distance <= radiusSettings.radius && distance < bestDropDistance) {
            bestDropDistance = distance;
            bestDropIndex = i;
          }
        }
      }
      
      if (bestDropIndex === -1) continue;
      
      const matchedDropLocationIndex = bestDropIndex;
      const dropDistance = bestDropDistance;
      
      // Add to matching rides
      matchingRides.push({
        id: snapshot.id,
        matchedPickupLocationIndex,
        matchedDropLocationIndex,
        pickupDistance,
        dropDistance,
        seatsNeeded,
        radiusUsed: radiusSettings.radius,
        distanceType: radiusSettings.distanceType,
        ...data
      });
    }
    
    // Clear results again before displaying new ones
    if (resultsList) {
      resultsList.innerHTML = '';
    }
    
    // Display the results with radius information
    await displayVerifiedRides(matchingRides, radiusSettings);
    
    // Show radius info in results header
    const resultsHeader = document.querySelector('.ride-results-header');
    if (resultsHeader && matchingRides.length > 0) {
      let radiusInfo = resultsHeader.querySelector('.radius-info');
      if (!radiusInfo) {
        radiusInfo = document.createElement('div');
        radiusInfo.className = 'radius-info';
        radiusInfo.style.fontSize = '12px';
        radiusInfo.style.color = '#6b7280';
        radiusInfo.style.marginTop = '5px';
        radiusInfo.style.padding = '8px 12px';
        radiusInfo.style.backgroundColor = '#f3f4f6';
        radiusInfo.style.borderRadius = '6px';
        radiusInfo.style.marginBottom = '15px';
        resultsHeader.insertBefore(radiusInfo, resultsHeader.firstChild);
      }
      radiusInfo.innerHTML = `<i class="fas fa-map-marker-alt"></i> {{ __('lang.searching_within') }} ${displayRadius} ${distanceType} {{ __('lang.of_your_locations') }}`;
    }

  } catch (err) {
    console.error('Error searching rides:', err);
    showMessage('{{trans("lang.error_while_searching_for_rides")}}', 'danger');
    
    const container = document.getElementById('ride-results-container');
    if (container) {
      container.style.display = 'none';
    }
  } finally {
    setTimeout(() => {
      isSearchingRide = false;
    }, 1000);
  }
});
function isSameCity(lat1, lng1, lat2, lng2) {
    if (typeof lat1 !== 'number' || typeof lat2 !== 'number') return false;
    return getDistanceBetweenPoints(lat1, lng1, lat2, lng2) <= 10;
}

function getDistanceBetweenPoints(lat1,lng1,lat2,lng2){
  const R=6371;
  const dLat=deg2rad(lat2-lat1);
  const dLng=deg2rad(lng2-lng1);
  const a=Math.sin(dLat/2)*Math.sin(dLat/2)+Math.cos(deg2rad(lat1))*Math.cos(deg2rad(lat2))*Math.sin(dLng/2)*Math.sin(dLng/2);
  return R*2*Math.atan2(Math.sqrt(a),Math.sqrt(1-a));
}
function deg2rad(d){return d*(Math.PI/180);}

$(document).ready(()=>{ setTimeout(()=>initAutocompleteForFindRIde(),4000); });

/* -------- Snippet demandé (affichage simple + badge) -------- */
async function displayMatchingRides(rides){
  const list = document.getElementById('matchingRides');
  if(!list) return;
  list.innerHTML = '';
  for(const ride of rides){
    let driverIsVerify = false;
    let driverName = '';
    try{
      const u = await db.collection('users').doc(ride.createdBy).get();
      if(u.exists){
        const ud = u.data();
        driverIsVerify = !!ud.isVerify;
        driverName = ((ud.firstName||'')+' '+(ud.lastName||'')).trim() || ud.name || '{{ __('lang.driver') }}';
      }
    }catch(e){}
    const badgeHtml = `<span class="driver-verify-badge ${driverIsVerify?'verified':'unverified'}">${driverIsVerify?'{{ __('lang.verified') }}':'{{ __('lang.unverified') }}'}</span>`;
    list.insertAdjacentHTML('beforeend', `
      <div class="ride-card">
        <div class="ride-card-header flex items-center gap-2">
          <span class="driver-name font-semibold">${driverName}</span>
          ${badgeHtml}
        </div>
        <div style="font-size:12px;color:#6b7280;">{{ __('lang.result_preview') ?? '' }}</div>
      </div>
    `);
  }
}

async function displayVerifiedRides(rides, radiusSettings = null){
  const container = document.getElementById('ride-results-container');
  const list = document.getElementById('ride-results-list');
  const noRidesMessage = document.getElementById('no-rides-message');

  if(!container || !list) return;

  // Clear the list first
  list.innerHTML = '';

  if(rides.length === 0){
    container.style.display = 'block';
    if(noRidesMessage) {
      noRidesMessage.style.display = 'block';
    }
    return;
  }
  
  container.style.display = 'block';
  if(noRidesMessage) {
    noRidesMessage.style.display = 'none';
  }

  // Sort rides by departure time
  rides.sort((a,b)=> a.departureDateTime.toDate() - b.departureDateTime.toDate());
  
  // Render the rides
  await renderRides(rides, radiusSettings);
}
async function getCurrencySettings() {
  if (cachedCurrencySettings) {
    return cachedCurrencySettings;
  }
  
  try {
    const currencySnapshot = await db.collection('currency')
      .where('enable', '==', true)
      .limit(1)
      .get();
    
    if (!currencySnapshot.empty) {
      cachedCurrencySettings = currencySnapshot.docs[0].data();
    }
  } catch (error) {
    console.error('Error fetching currency settings:', error);
  }
  
  return cachedCurrencySettings;
}

function formatCurrencyWithSettings(val, currencySettings) {
  const numValue = parseFloat(val) || 0;
  
  if (currencySettings) {
    const decimalDigits = currencySettings.decimalDigits || 2;
    const symbol = currencySettings.symbol || '$';
    const symbolAtRight = currencySettings.symbolAtRight || false;
    
    // Format number with correct decimal places
    const formattedNumber = numValue.toLocaleString('en-US', {
      minimumFractionDigits: decimalDigits,
      maximumFractionDigits: decimalDigits
    });
    
    // Add symbol based on position
    if (symbolAtRight) {
      return `${formattedNumber}${symbol}`;
    } else {
      return `${symbol}${formattedNumber}`;
    }
  } else {
    // Fallback
    return '$' + numValue.toFixed(2);
  }
}

async function renderRides(rides, radiusSettings = null) {
  const list = document.getElementById('ride-results-list');
  if (!list) return;
  list.innerHTML = '';
  
  // Get currency settings once
  const currencySettings = await getCurrencySettings();
  
  // If radiusSettings not provided, fetch them
  if (!radiusSettings) {
    radiusSettings = await getRadiusSettings();
  }

  // Show loading indicator for distance calculations
  const loadingDiv = document.createElement('div');
  loadingDiv.id = 'distance-loading';
  loadingDiv.className = 'text-center p-4';
  loadingDiv.innerHTML = '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Calculating distances...</span></div><p style="margin-top:10px;">Calculating accurate ride prices...</p>';
  list.appendChild(loadingDiv);

  // Use for...of loop for async operations
  const ridesWithDistances = [];
  
  for (const ride of rides) {
    let actualDistance = 0;
    let distanceSource = 'straight-line';
    
    // Get the actual pickup location coordinates (where user will board)
    const pickupLat = ride.stopOverList[ride.matchedPickupLocationIndex].start_location.lat;
    const pickupLng = ride.stopOverList[ride.matchedPickupLocationIndex].start_location.lng;
    
    // Get the actual drop location coordinates (where user will alight)
    const dropLat = ride.stopOverList[ride.matchedDropLocationIndex].end_location.lat;
    const dropLng = ride.stopOverList[ride.matchedDropLocationIndex].end_location.lng;
  
    try {
      // Use Directions API to get actual road distance between the two locations
      actualDistance = await getRoadDistance(pickupLat, pickupLng, dropLat, dropLng);
      distanceSource = 'road';
    } catch (error) {
      console.error("Error getting road distance:", error);
      // Fallback to straight-line distance
      actualDistance = getDistanceBetweenPoints(pickupLat, pickupLng, dropLat, dropLng);
      distanceSource = 'straight-line';
    }
    
    ridesWithDistances.push({
      ...ride,
      actualDistance,
      distanceSource
    });
  }
  
  // Remove loading indicator
  if (loadingDiv && loadingDiv.parentNode) {
    loadingDiv.parentNode.removeChild(loadingDiv);
  }
  
  // Helper function to calculate price from stopover legs
  function calculatePriceFromStopovers(ride, pickupIndex, dropIndex, isFullRoute, bookingPricePerSeat) {
    // Check if the ride has stopOverList with prices
    if (!ride.stopOverList || ride.stopOverList.length === 0) {
      return null;
    }
    
    const legs = ride.stopOverList;
    let totalPrice = 0;
    let totalRecommendedPrice = 0;
    
    // Sum prices from pickupIndex to dropIndex (inclusive)
    for (let i = pickupIndex; i <= dropIndex; i++) {
      const leg = legs[i];
      
      // Try to get price from the leg
      let legPrice = 0;
      if (leg.price !== undefined && leg.price !== null) {
        legPrice = parseFloat(leg.price);
      }
      
      let legRecommendedPrice = 0;
      if (leg.recommendedPrice !== undefined && leg.recommendedPrice !== null) {
        legRecommendedPrice = parseFloat(leg.recommendedPrice);
      }
      
      totalPrice += legPrice;
      totalRecommendedPrice += legRecommendedPrice;
    }
    
    // Check if this is a full route (starting from first stop, ending at last stop)
    const isFullRouteCheck = pickupIndex === 0 && dropIndex === legs.length - 1;
    
    if (isFullRouteCheck) {
      // For full route, use the booking's pricePerSeat
      return {
        price: parseFloat(bookingPricePerSeat) || 0,
        recommendedPrice: parseFloat(bookingPricePerSeat) || 0,
        isFullRoute: true
      };
    } else {
      // For partial routes, use the summed prices from stopovers
      return {
        price: totalPrice,
        recommendedPrice: totalRecommendedPrice,
        isFullRoute: false
      };
    }
  }
  
  // Render each ride with calculated distances
  for (const ride of ridesWithDistances) {
    const card = document.createElement('div');
    card.className = 'ride-card';

    const departureDate = ride.departureDateTime.toDate();
    
    const formattedDateTime = departureDate.toLocaleString('en-US', {
      month: 'short',
      day: 'numeric',
      year: 'numeric',
      hour: 'numeric',
      minute: '2-digit',
      hour12: true
    });

    const availableSeats = ride.totalSeat - ride.bookedSeat;
    
    // Get per km charges from vehicle type (for fallback)
    let perKmCharge = 0;
    
    // Check different possible paths to perKmCharges
    if (ride.vehicleType) {
      if (ride.vehicleType.perKmCharges) {
        perKmCharge = parseFloat(ride.vehicleType.perKmCharges);
      } else if (ride.vehicleType.per_km_charges) {
        perKmCharge = parseFloat(ride.vehicleType.per_km_charges);
      }
    } else if (ride.vehicleInformation && ride.vehicleInformation.vehicleType) {
      const vt = ride.vehicleInformation.vehicleType;
      if (vt.perKmCharges) {
        perKmCharge = parseFloat(vt.perKmCharges);
      } else if (vt.per_km_charges) {
        perKmCharge = parseFloat(vt.per_km_charges);
      }
    }
    
    // Get booking's original price per seat
    const bookingPricePerSeat = parseFloat(ride.pricePerSeat) || 0;

    // Calculate price using the same logic as Flutter app
    const isFullRoute = ride.matchedPickupLocationIndex === 0 && 
                        ride.matchedDropLocationIndex === ride.stopOverList.length - 1;

    let calculatedPricePerSeat = 0;
    let usingStopoverPrice = false;

    // Try to calculate from stopover prices first
    const stopoverPriceResult = calculatePriceFromStopovers(
      ride, 
      ride.matchedPickupLocationIndex, 
      ride.matchedDropLocationIndex,
      isFullRoute,
      bookingPricePerSeat
    );

    if (stopoverPriceResult && stopoverPriceResult.price > 0) {
      calculatedPricePerSeat = stopoverPriceResult.price;
      usingStopoverPrice = true;
    } else {
      // Fallback to distance-based calculation if stopover prices aren't available
      if (ride.actualDistance > 0 && perKmCharge > 0) {
        const roundedDistance = Math.round(ride.actualDistance);
        calculatedPricePerSeat = roundedDistance * perKmCharge;
      } else {
        calculatedPricePerSeat = bookingPricePerSeat;
      }
    }
    
    // Determine if this is a partial trip
    const isPartialTrip = !(ride.matchedPickupLocationIndex === 0 && 
                            ride.matchedDropLocationIndex === ride.stopOverList.length - 1);

    // Fetch driver data
    let driverIsVerify = false;
    let driverName = '{{ __('lang.driver') }}';
    try {
      const userdoc = await db.collection('users').doc(ride.createdBy).get();
      if (userdoc.exists) {
        const ud = userdoc.data();
        driverIsVerify = !!ud.isVerify;
        driverName = ((ud.firstName || '') + ' ' + (ud.lastName || '')).trim() || ud.name || driverName;
      }
    } catch (e) {}

    const formattedPrice = formatCurrencyWithSettings(calculatedPricePerSeat, currencySettings);
    
    // Format distances
    const distanceFormatted = formatDistance(ride.actualDistance, ride.distanceType || radiusSettings.distanceType);
    const pickupDistanceFormatted = formatDistance(ride.pickupDistance, ride.distanceType || radiusSettings.distanceType);
    const dropDistanceFormatted = formatDistance(ride.dropDistance, ride.distanceType || radiusSettings.distanceType);
    const distanceUnit = ride.distanceType || radiusSettings.distanceType;

    const badgeHtml = `<span class="driver-verify-badge ${driverIsVerify ? 'verified' : 'unverified'}">${driverIsVerify ? '{{ __('lang.verified') }}' : '{{ __('lang.unverified') }}'}</span>`;
    const rideShowUrl = "{{ route('rides.show', ['id' => '__ID__']) }}";
    const urlWithParams = rideShowUrl.replace('__ID__', ride.id) +
      `?pickupIndex=${ride.matchedPickupLocationIndex}` +
      `&dropIndex=${ride.matchedDropLocationIndex}` +
      `&pickupDistance=${ride.pickupDistance}` +
      `&dropDistance=${ride.dropDistance}` +
      `&seatsNeeded=${ride.seatsNeeded}` +
      `&calculatedPrice=${calculatedPricePerSeat}` +
      `&distance=${ride.actualDistance}` +
      `&priceSource=${usingStopoverPrice ? 'stopover' : 'distance'}` +
      `&isFullRoute=${isFullRoute}`;

    // Get vehicle name
    let vehicleName = '';
    if (ride.vehicleType) {
      vehicleName = ride.vehicleType.name || '';
    } else if (ride.vehicleInformation && ride.vehicleInformation.vehicleType) {
      vehicleName = ride.vehicleInformation.vehicleType.name || '';
    }

    card.innerHTML = `
      <div class="ride-card-header">
        <div class="ride-driver">
          <h4>${driverName} ${badgeHtml}</h4>
          ${ride.carModel ? `<span style="font-size:12px;color:#6b7280;">${ride.carModel}</span>` : ''}
        </div>
        <div class="ride-price">
          ${formattedPrice} {{ __('lang.per_seat') }}         
        </div>
      </div>
      <div class="ride-card-body">
        <div class="ride-card-body-inner">
          <div class="ride-location">
            <div class="ride-loc-list">
              <div class="location-time">{{ __('lang.pickup') }}</div>
              <p>${ride.stopOverList[ride.matchedPickupLocationIndex].start_address}</p>
            </div>
            <div class="ride-loc-list">
              <div class="location-time">{{ __('lang.destination') }}</div>
              <p>${ride.stopOverList[ride.matchedDropLocationIndex].end_address}</p>             
            </div>
          </div>
          <div class="ride-datetime">
            <div class="location-date-time"><strong>{{ __('lang.date') }}:</strong> ${formattedDateTime}</div>
          </div>
        </div>
      </div>
      <div class="ride-card-footer">
        <div class="ride-seats">
          <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
            <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
          </svg>
          ${availableSeats} {{ __('lang.seat') }}${availableSeats !== 1 ? 's' : ''} {{ __('lang.available') }}
        </div>
        <div class="bk-btn">
          <a href="${urlWithParams}" class="btn btn-primary">{{ __('lang.book_now') }}</a>
        </div>
      </div>
    `;
    list.appendChild(card);
  }
}
document.addEventListener('click', async function(e) {
    const bookLink = e.target.closest('.bk-btn a.btn.btn-primary');
    if (!bookLink) return;

    e.preventDefault();
    e.stopPropagation();          

  
    const href = bookLink.href;


    const url = new URL(href, window.location.origin);
    const rideId = url.pathname.split('/').filter(Boolean).pop() || null;

    if (!rideId) {
        console.warn("No ride ID found in URL");
        window.location.href = href;
        return;
    }



    try {
        const currentUser = firebase.auth().currentUser;
        if (!currentUser) {
            showMessage("{{ __('lang.please_login_to_book') }}", 'danger');
            return;
        }

        const userSnap = await db.collection('users').doc(currentUser.uid).get();
        if (!userSnap.exists) {
            showMessage("{{ __('lang.user_not_found') }}", 'danger');
            return;
        }

        const gender = (userSnap.data().gender || '').trim();
       
        const isFemale = [
            'Ms.', 'Mrs.', 'Miss', 'ms.', 'mrs.', 'miss',
            'Ms',  'Mrs',  'Miss', 'ms',  'mrs',  'miss',
            'Female', 'female', 'Woman', 'woman'
        ].includes(gender) || gender.includes('Ms') || gender.includes('Mrs') || gender.includes('Miss');

        const rideSnap = await db.collection('booking').doc(rideId).get();
        if (!rideSnap.exists) {
            showMessage("{{ __('lang.ride_no_longer_available') }}", 'warning');
            return;
        }

        const rideData = rideSnap.data();
     

        if (rideData.womenOnly === true && !isFemale) {
            showMessage("{{ __('lang.this_ride_is_reserved_for_women_only') }}", 'warning');   
            return;
        }

        window.location.href = href;

    } catch (err) {
        console.error("Guard failed:", err);
        alert("Error checking ride rules. Booking anyway.");
        window.location.href = href;
    }
});
// Add these functions BEFORE the event listener (at the top of your script section, after your existing helper functions)

async function getRadiusSettings() {
  try {
    const settingsDoc = await db.collection('settings').doc('globalValue').get();
    const globalKeyDoc = await db.collection('settings').doc('globalKey').get();
    
    let radius = 5; // Default radius in km
    let distanceType = 'km'; // Default distance type
    
    if (settingsDoc.exists && settingsDoc.data().radius) {
      radius = parseFloat(settingsDoc.data().radius);
     
    }
    
    if (globalKeyDoc.exists && globalKeyDoc.data().distanceType) {
      distanceType = globalKeyDoc.data().distanceType;
    }
    
    return { radius, distanceType };
  } catch (error) {
    console.error('Error fetching radius settings:', error);
    return { radius: 5, distanceType: 'km' };
  }
}

function formatDistance(distanceInKm, distanceType) {
  if (distanceType === 'miles') {
    return (distanceInKm * 0.621371).toFixed(2);
  }
  return distanceInKm.toFixed(2);
}

async function isWithinRadius(lat1, lng1, lat2, lng2) {
  if (typeof lat1 !== 'number' || typeof lat2 !== 'number') return false;
  const settings = await getRadiusSettings();
  const distance = getDistanceBetweenPoints(lat1, lng1, lat2, lng2);
  return distance <= settings.radius;
}
async function getRoadDistance(originLat, originLng, destLat, destLng) {
  return new Promise((resolve, reject) => {
    // Try Directions API first (more reliable)
    if (typeof google !== 'undefined' && google.maps && google.maps.DirectionsService) {
      const directionsService = new google.maps.DirectionsService();
      const origin = new google.maps.LatLng(originLat, originLng);
      const destination = new google.maps.LatLng(destLat, destLng);
      
      directionsService.route(
        {
          origin: origin,
          destination: destination,
          travelMode: google.maps.TravelMode.DRIVING,
        },
        (response, status) => {
          if (status === 'OK' && response.routes && response.routes[0]) {
            const distanceInKm = response.routes[0].legs[0].distance.value / 1000;
            resolve(distanceInKm);
          } else {
            console.warn("Directions API failed, trying Distance Matrix");
            // Fallback to Distance Matrix
            if (distanceMatrixService) {
              const originLatLng = new google.maps.LatLng(originLat, originLng);
              const destLatLng = new google.maps.LatLng(destLat, destLng);
              
              distanceMatrixService.getDistanceMatrix(
                {
                  origins: [originLatLng],
                  destinations: [destLatLng],
                  travelMode: google.maps.TravelMode.DRIVING,
                },
                (matrixResponse, matrixStatus) => {
                  if (matrixStatus === 'OK') {
                    const result = matrixResponse.rows[0].elements[0];
                    if (result.status === 'OK') {
                      const distanceInKm = result.distance.value / 1000;
                      resolve(distanceInKm);
                    } else {
                      const straightDistance = getDistanceBetweenPoints(originLat, originLng, destLat, destLng);
                      resolve(straightDistance);
                    }
                  } else {
                    const straightDistance = getDistanceBetweenPoints(originLat, originLng, destLat, destLng);
                    resolve(straightDistance);
                  }
                }
              );
            } else {
              const straightDistance = getDistanceBetweenPoints(originLat, originLng, destLat, destLng);
              resolve(straightDistance);
            }
          }
        }
      );
    } else if (distanceMatrixService) {
      // Fallback to Distance Matrix if Directions not available
      const origin = new google.maps.LatLng(originLat, originLng);
      const destination = new google.maps.LatLng(destLat, destLng);
      
      distanceMatrixService.getDistanceMatrix(
        {
          origins: [origin],
          destinations: [destination],
          travelMode: google.maps.TravelMode.DRIVING,
        },
        (response, status) => {
          if (status === 'OK') {
            const results = response.rows[0].elements[0];
            if (results.status === 'OK') {
              const distanceInKm = results.distance.value / 1000;
              resolve(distanceInKm);
            } else {
              const straightDistance = getDistanceBetweenPoints(originLat, originLng, destLat, destLng);
              resolve(straightDistance);
            }
          } else {
            const straightDistance = getDistanceBetweenPoints(originLat, originLng, destLat, destLng);
            resolve(straightDistance);
          }
        }
      );
    } else {
      // Final fallback
      const straightDistance = getDistanceBetweenPoints(originLat, originLng, destLat, destLng);
      resolve(straightDistance);
    }
  });
}

</script>
@endsection