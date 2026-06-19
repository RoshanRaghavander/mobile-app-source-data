<style>
    .price-counter-wrap{text-align:center;}
    .stopover-item .price-counter{margin:10px 0;display:inline-block;width:auto;border:1px solid var(--color-divider);padding:10px;border-radius:10px;}
    .stopover-item .price-counter span{min-width:120px;display:inline-block;text-align:center;}
    .price-counter{display:flex;align-items:center;justify-content:center;}
    .stopover-modal{display:none;position:fixed;top:0;left:0;width:100%;height:100%;background-color:rgba(0,0,0,0.5);z-index:1000;justify-content:center;align-items:center;}
    .stopover-content{background-color:black;padding:20px;border-radius:8px;width:80%;max-width:500px;}
    .close-modal{float:right;cursor:pointer;font-size:20px;}
    .verified{color:green;}
    .not-verified{color:red;}

    /* Price adjuster */
    .price-adjustment-container{border:1px solid var(--color-divider);border-radius:8px;padding:15px;margin-bottom:20px;background:rgba(0,0,0,0.03);}
    .price-control-row{display:flex;align-items:center;gap:10px;justify-content:center;}
    .price-btn{width:40px;height:40px;border-radius:6px;border:1px solid #ddd;background:#fff;cursor:pointer;font-weight:700;font-size:18px;}
    .price-input-container{position:relative;flex:1;max-width:220px;}
    .currency-prefix{position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#666;}
    .price-input{width:100%;padding:8px 8px 8px 44px;border:1px solid #ddd;border-radius:6px;text-align:center;font-size:16px;}
    .price-adjustment-info{text-align:center;margin-top:8px;}
    .price-increase{color:green}.price-decrease{color:red}
    /* Stopover Modal Styles - Matching the HTML design */
.stopover-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 28px;
}

/* left side */
.stop-left {
  display: flex;
  align-items: flex-start;
}

/* timeline */
.timeline {
  position: relative;
  margin-right: 14px;
}

.timeline::before {
  content: '';
  position: absolute;
  left: 6px;
  top: 8px;
  bottom: -8px;
  border-left: 2px dotted #cfcfcf;
}

/* dots */
.dot {
  width: 14px;
  height: 14px;
  border-radius: 50%;
  border: 2px solid #cfcfcf;
  background: white;
}

/* city text */
.city-group {
  line-height: 28px;
}

.city {
  font-weight: 500;
  color: #333;
}

/* right side */
.stop-right {
  display: flex;
  flex-direction: column;
  align-items: flex-end;
  gap: 6px;
}

.km {
  font-size: 14px;
  font-weight: 600;
  color: #555;
}

/* price */
.price-box {
  display: flex;
  align-items: center;
  gap: 12px;
}

.price {
  font-weight: 600;
  min-width: 80px;
  text-align: center;
}

/* plus minus button */
.price-btn {
  width: 34px;
  height: 34px;
  border-radius: 50%;
  border: 2px solid #2d7df6;
  color: #2d7df6;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 700;
  cursor: pointer;
  background: white;
  transition: all 0.2s ease;
}

.price-btn:hover:not(:disabled) {
  background: #2d7df6;
  color: white;
}

.price-btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
  border-color: #999;
  color: #999;
}

/* Modal content styling - match the HTML design */
.stopover-modal .modal-content {
  background-color: white;
  padding: 20px;
  border-radius: 12px;
  max-width: 600px;
  width: 90%;
}

.stopover-modal .modal-header {
  border-bottom: none;
  padding: 0 0 15px 0;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.stopover-modal .modal-header h3 {
  margin: 0;
  font-size: 1.25rem;
  font-weight: 600;
}

.stopover-modal .modal-close-btn {
  background: none;
  border: none;
  font-size: 24px;
  cursor: pointer;
  color: #666;
  padding: 0;
  line-height: 1;
}

.stopover-modal .modal-close-btn:hover {
  color: #333;
}

.stopover-modal .modal-body {
  padding: 0;
  max-height: 70vh;
  overflow-y: auto;
}
</style>

<div class="container">
  <h2>{{ __('lang.price_and_distance') }}</h2>

  <!-- Price adjuster -->
  <div class="price-adjustment-container">
    <div class="price-control-row">
      <button type="button" id="decrease-price" class="price-btn price-decrease">-</button>
      <div class="price-input-container">
        <span class="currency-prefix" id="currency-prefix">$</span>
        <input type="number" id="custom-price" class="price-input custom-price-input" step="any" min="0" readonly novalidate/>
      </div>
      <button type="button" id="increase-price" class="price-btn price-increase">+</button>
    </div>
    <div class="price-adjustment-info">
      <span id="price-adjustment-percentage">0%</span>
      <span>{{ __('lang.compared_to_recommended') }}</span>
    </div>
  </div>

  <div class="comman-detail">
    <div class="content">
        <div class="comman-detail-title d-flex align-items-center justify-content-between">
          <h3 class="mb-0">Pricing Details</h3>
          <div class="our-modal">
            <a href="#" id="stopover-prices-link" class="btn btn-primary">{{ __('lang.stopover_prices') }}</a>
          </div>
        </div>
    </div>
     <div class="page-content">
        <!-- Dynamic values -->
        <p id="price">{{ __('lang.price_per_seat') }}: $0.00</p>
        <!-- <p id="recommended-price">{{ __('lang.recommended_price_per_seat') }}: $0.00</p> -->
        <p id="total-distance">{{ __('lang.total_distance') }}: 0 km</p>
        <p id="price-per-km" class="mb-0">{{ __('lang.price_per_km') }}: $0.125</p>
      </div>
  </div>

  <div class="luggage-box comman-detail mt-3 border-0 pb-2 mb-2">
    <h3>{{ __('lang.luggage_allowed') }}</h3>
    <div class="luggage-box-group flex">
      <select id="luggage">
        <option value="1">{{ __('lang.bag_1') }}</option>
        <option value="2">{{ __('lang.bag_2') }}</option>
        <option value="3">{{ __('lang.bag_3') }}</option>
        <option value="4">{{ __('lang.bag_4') }}</option>
        <option value="5">{{ __('lang.bag_5') }}</option>
      </select>
    </div>
  </div>

  <div class="preferences comman-detail">
    <div class="flex gap-10 comman-detail-title mb-0 justify-between">
      <h3 class="mb-0">{{ __('lang.preferences') }}</h3>
      <a href="#" id="open-preferences-modal" class="btn btn-primary ml-2">{{ __('lang.change') }}</a>
    </div>
     <p id="prefs-summary" style="padding:15px;margin-bottom:0px;color:#666;"></p>
  </div>
 
  <p id="account-status" ></p>

  <div class="button-container" style="margin-top: 20px;">
    <button id="prevToStep3" class="btn btn-secondary">{{ __('lang.back') }}</button>
    <button id="submitRide" class="btn btn-primary">{{ __('lang.publish') }}</button>
  </div>
</div>

<!-- Stopover Modal -->
<div class="stopover-modal" id="stopover-modal">
  <div class="modal-content">
    <div class="modal-header">
      <h3 id="paymentModalTitle">{{ __('lang.stopover_prices') }}</h3>
      <button class="modal-close-btn close-modal">&times;</button>
    </div>
    <div class="modal-body">
      <div id="stopover-list"></div>
    </div>
  </div>
</div>

<!-- Preferences Modal -->
<div class="stopover-modal" id="preferences-modal">
  <div class="modal-content">
    <div class="modal-header">
      <h3>{{ __('lang.travel_preferences') }}</h3>
      <button class="modal-close-btn close-prefs">&times;</button>
      </div>
      <span id="prefs-save-msg" style="margin-left:8px;color:#666;"></span>
    <div class="modal-body">
      <form id="preferences-form">
        <div class="pref-group">
          <h4 style="margin:10px 0">{{ __('lang.chattiness') }}</h4>
          <label><input type="radio" name="chattiness" value="I love to chat"> {{ __('lang.chat_love') }}</label><br>
          <label><input type="radio" name="chattiness" value="I'm chatty when I feel comfortable"> {{ __('lang.chat_comfortable') }}</label><br>
          <label><input type="radio" name="chattiness" value="I'm the quiet type"> {{ __('lang.chat_quiet') }}</label>
        </div>

        <div class="pref-group" style="margin-top:14px">
          <h4 style="margin:10px 0">{{ __('lang.music') }}</h4>
          <label><input type="radio" name="music" value="It's all about the playlist!"> {{ __('lang.music_playlist') }}</label><br>
          <label><input type="radio" name="music" value="I'll jam depending on the moon"> {{ __('lang.music_mood') }}</label><br>
          <label><input type="radio" name="music" value="Silence is golden"> {{ __('lang.music_silence') }}</label>
        </div>

        <div class="pref-group" style="margin-top:14px">
          <h4 style="margin:10px 0">{{ __('lang.pets') }}</h4>
          <label><input type="radio" name="pets" value="Pet welcome. woof!"> {{ __('lang.pets_welcome') }}</label><br>
          <label><input type="radio" name="pets" value="I'll travel with pets depending on the animal"> {{ __('lang.pets_conditional') }}</label><br>
          <label><input type="radio" name="pets" value="I'd prefer not to travel with pet"> {{ __('lang.pets_no') }}</label>
        </div>

        <div class="pref-group" style="margin-top:14px">
          <h4 style="margin:10px 0">{{ __('lang.smoking') }}</h4>
          <label><input type="radio" name="smoking" value="I'm fine with smoking"> {{ __('lang.smoking_fine') }}</label><br>
          <label><input type="radio" name="smoking" value="Cigarette breaks outside the car are ok"> {{ __('lang.smoking_breaks_ok') }}</label><br>
          <label><input type="radio" name="smoking" value="No smoking, Please"> {{ __('lang.smoking_no') }}</label>
        </div>

        <!-- NEW: Save as default -->
        <div class="pref-group" style="margin-top:14px;display:flex;align-items:center;gap:8px">
          <label style="display:flex;align-items:center;gap:8px">
            <input type="checkbox" id="prefs-save-as-default">
            {{ __('lang.save_as_default') }}
          </label>          
        </div>

        <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:18px">
          <button type="button" class="btn btn-secondary" id="prefs-cancel-btn">{{ __('lang.cancel') }}</button>
          <button type="submit" class="btn btn-primary" id="prefs-save-btn">{{ __('lang.save_preferences') }}</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
/* Step 4 module – no conflict with global initStep4 */
(function () {
  // Bridge: use the same rideData object created in publishRide (let rideData)
  function RD() {
    try {
      if (window.rideData) return window.rideData;
      if (typeof rideData !== 'undefined') {
        window.rideData = rideData; // attach it so both files share one object
        return rideData;
      }
    } catch (_) {}
    window.rideData = window.rideData || {};
    return window.rideData;
  }

  const STATE = {
      distanceKm: 0,
      pricePerKm: 0.125,
      recommended: 0,
      userPrice: 0,
      controlsReady: false,
      initialized: false,
      priceVariationPercent: 10 // Default to 10% if not found in settings
  };

  const STEP = 10;

  function fmt(n, d=2) { return (isFinite(n) ? Number(n) : 0).toFixed(d); }

  function getSelectedVehicleId() {
    const el = document.getElementById('selectVehicle');
    return el && el.value ? el.value : null;
  }

  // Helpers
  const getAddr = (loc) =>
    loc?.formatted_address || loc?.address || loc?.name || loc?.description || '';

  const latOf = (g) => typeof g?.lat === 'function' ? g.lat() : g?.lat;
  const lngOf = (g) => typeof g?.lng === 'function' ? g.lng() : g?.lng;

  function haversineKm(lat1, lon1, lat2, lon2) {
    const R = 6371;
    const dLat = (lat2 - lat1) * Math.PI/180;
    const dLon = (lon2 - lon1) * Math.PI/180;
    const a = Math.sin(dLat/2)**2 +
              Math.cos(lat1*Math.PI/180)*Math.cos(lat2*Math.PI/180)*
              Math.sin(dLon/2)**2;
    return 2*R*Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
  }

  // Build segments if none were produced in Step 2 (one direct leg)
  function ensureSegmentsExist() {
    const r = RD();
    if (Array.isArray(r.stopOverList) && r.stopOverList.length) return r.stopOverList;

    if (r.pickupLocation?.geometry?.location && r.dropLocation?.geometry?.location) {
      const a = r.pickupLocation.geometry.location;
      const b = r.dropLocation.geometry.location;

      const lat1 = latOf(a), lon1 = lngOf(a);
      const lat2 = latOf(b), lon2 = lngOf(b);

      let meters = 0;
      if ([lat1,lon1,lat2,lon2].every(v => typeof v === 'number')) {
        // 1.25 factor to approximate road vs straight line
        meters = haversineKm(lat1, lon1, lat2, lon2) * 1000 * 1.25;
      } else {
        meters = Number(r.distance) || 50000;
      }

      const km = meters / 1000;
      const price = km * STATE.pricePerKm;

      r.stopOverList = [{
        start_address: getAddr(r.pickupLocation),
        end_address: getAddr(r.dropLocation),
        distance: { value: meters },
        price,
        recommendedPrice: price
      }];
      return r.stopOverList;
    }

    // If we truly have nothing, return empty so UI shows "No Stopovers"
    r.stopOverList = [];
    return r.stopOverList;
  }

  function sumStopoversDistanceKm() {
    const r = RD();
    if (!Array.isArray(r.stopOverList)) return 0;
    return r.stopOverList.reduce((s, leg) => s + ((Number(leg?.distance?.value) || 0) / 1000), 0);
  }

  async function ensureDistanceKm() {
    const r = RD();

    if (r.distance) { STATE.distanceKm = Number(r.distance) / 1000; return; }

    const sumKm = sumStopoversDistanceKm();
    if (sumKm > 0) { STATE.distanceKm = sumKm; return; }

    if (window.google && r.pickupLocation?.geometry?.location && r.dropLocation?.geometry?.location) {
      const svc = new google.maps.DirectionsService();
      const origin = new google.maps.LatLng(latOf(r.pickupLocation.geometry.location), lngOf(r.pickupLocation.geometry.location));
      const destination = new google.maps.LatLng(latOf(r.dropLocation.geometry.location), lngOf(r.dropLocation.geometry.location));
      STATE.distanceKm = await new Promise(resolve => {
        svc.route({ origin, destination, travelMode: google.maps.TravelMode.DRIVING }, (res, status) => {
          if (status === 'OK') {
            const legs = res?.routes?.[0]?.legs || [];
            const totalM = legs.reduce((m, l) => m + (Number(l?.distance?.value) || 0), 0);
            RD().distance = totalM;
            resolve(totalM / 1000);
          } else resolve(0);
        });
      });
      return;
    }

    STATE.distanceKm = 0;
  }

  async function loadPricePerKm() {
    try {
      const vehicleId = getSelectedVehicleId();
      if (!vehicleId) { STATE.pricePerKm = 0.125; return; }
      const snap = await db.collection('user_vehicle_information').doc(vehicleId).get();
      const perKm = snap?.data()?.vehicleType?.perKmCharges;
      STATE.pricePerKm = Number(perKm) > 0 ? Number(perKm) : 0.125;
    } catch { STATE.pricePerKm = 0.125; }
  }

 
  function computeRecommended() {
    const distanceKm = rideData.originalDirectDistanceKm || 0;
    
    // Calculate distance in the current display unit
    let displayDistance;
    if (currentDistanceType === 'miles') {
        displayDistance = distanceKm * 0.621371; // Convert km to miles
    } else {
        displayDistance = distanceKm;
    }
    
    // Round to nearest whole number to match display
    const roundedDisplayDistance = Math.round(displayDistance);
    
    // Calculate recommended price using displayed distance × price per km
    STATE.recommended = roundedDisplayDistance * STATE.pricePerKm;

    // If there are segment prices, prefer their sum
    const r = RD();
    if (Array.isArray(r.stopOverList) && r.stopOverList.length) {
        const totalSeg = r.stopOverList.reduce((s, seg) => s + (Number(seg.price) || 0), 0);
        STATE.userPrice = totalSeg > 0 ? totalSeg : STATE.recommended;
    } else if (!STATE.initialized) {
        STATE.userPrice = STATE.recommended;
    }
    STATE.initialized = true;
  }

  function updateUI() {
    
    // Update total distance with proper unit conversion
    const totalDistanceKm = rideData.originalDirectDistanceKm || 0;
    const formattedDistance = formatDistanceSync(totalDistanceKm);
    document.getElementById('total-distance').innerText =
        `{{ __('lang.total_distance') }}: ${formattedDistance}`;
    
    // Update price per km display (keep as is)
    document.getElementById('price-per-km').innerText =
        `{{ __('lang.price_per_km') }}: ${formatCurrencyWithSettings(STATE.pricePerKm, cachedCurrencySettings)}`;
    
    // Update price per seat (now correctly calculated)
    document.getElementById('price').innerText =
        `{{ __('lang.price_per_seat') }}: ${formatCurrencyWithSettings(STATE.recommended, cachedCurrencySettings)}`;
    
    // Update currency prefix
    const prefixEl = document.getElementById('currency-prefix');
    if (prefixEl && cachedCurrencySettings?.symbol) {
        prefixEl.innerText = cachedCurrencySettings.symbol;
    }
    
    const input = document.getElementById('custom-price');
    if (input && document.activeElement !== input) {
        input.value = Math.round(STATE.userPrice);
    }

    // Calculate min and max allowed prices based on percentage
    const variationAmount = STATE.recommended * (STATE.priceVariationPercent / 100);
    const minAllowed = STATE.recommended - variationAmount;
    const maxAllowed = STATE.recommended + variationAmount;
    
    // Store these for validation in controls
    STATE.minPrice = Math.max(0, minAllowed);
    STATE.maxPrice = maxAllowed;

    const pctEl = document.getElementById('price-adjustment-percentage');
    const pct = STATE.recommended > 0 ? ((STATE.userPrice - STATE.recommended) / STATE.recommended) * 100 : 0;
    pctEl.textContent = (pct > 0 ? '+' : '') + fmt(pct, 0) + '%';
    pctEl.className = pct > 0 ? 'price-increase' : (pct < 0 ? 'price-decrease' : '');

    // Calculate reachable limits using the same logic as stopovers
    const step = 10;
    
    // For min: allow one more decrement if we're close to the previous step
    const stepsFromRecommendedMin = Math.ceil((STATE.minPrice - STATE.recommended - step + 0.01) / step);
    const minReachable = STATE.recommended + (stepsFromRecommendedMin * step);
    
    // For max: allow one more increment if we're close to the next step
    const stepsFromRecommendedMax = Math.floor((STATE.maxPrice - STATE.recommended + step - 0.01) / step);
    const maxReachable = STATE.recommended + (stepsFromRecommendedMax * step);
    
    // Add visual indicator if price is at limits
    const decBtn = document.getElementById('decrease-price');
    const incBtn = document.getElementById('increase-price');
    
    if (decBtn) {
        decBtn.disabled = STATE.userPrice <= minReachable;
        decBtn.style.opacity = STATE.userPrice <= minReachable ? '0.5' : '1';
        decBtn.style.cursor = STATE.userPrice <= minReachable ? 'not-allowed' : 'pointer';
    }
    
    if (incBtn) {
        incBtn.disabled = STATE.userPrice >= maxReachable;
        incBtn.style.opacity = STATE.userPrice >= maxReachable ? '0.5' : '1';
        incBtn.style.cursor = STATE.userPrice >= maxReachable ? 'not-allowed' : 'pointer';
    }

    // Persist for submit
    const r = RD();
    r.customPrice = Math.round(STATE.userPrice);
    r.recommendedPrice = STATE.recommended;
    r.pricePerKm = STATE.pricePerKm;
    r.priceVariationPercent = STATE.priceVariationPercent;
    r.minPrice = STATE.minPrice;
    r.maxPrice = STATE.maxPrice;
    window.price = Math.round(STATE.userPrice);
  }
  function setupControls() {
      if (STATE.controlsReady) return;
      STATE.controlsReady = true;

      const dec = document.getElementById('decrease-price');
      const inc = document.getElementById('increase-price');
      const input = document.getElementById('custom-price');

      dec?.addEventListener('click', () => {
          const step = 10;
          const recommendedPrice = STATE.recommended;
          const minAllowed = STATE.minPrice;
          
          // Calculate steps from recommended price for minus (using ceil for negative steps)
          // This allows reaching the lowest multiple of 10 that's still >= minAllowed - step
          const stepsFromRecommended = Math.ceil((minAllowed - recommendedPrice - step + 0.01) / step);
          const minReachable = recommendedPrice + (stepsFromRecommended * step);
          
          const newPrice = (STATE.userPrice || 0) - step;
          
          if (newPrice >= minReachable) {
              STATE.userPrice = Math.round(newPrice);
          } else {
              STATE.userPrice = minReachable;
          }
          updateUI();
      });
      
      inc?.addEventListener('click', () => {
          const step = 10;
          const recommendedPrice = STATE.recommended;
          const maxAllowed = STATE.maxPrice;
          
          // Calculate steps from recommended price for plus
          const stepsFromRecommended = Math.floor((maxAllowed - recommendedPrice + step - 0.01) / step);
          const maxReachable = recommendedPrice + (stepsFromRecommended * step);
          
          const newPrice = (STATE.userPrice || 0) + step;
          
          if (newPrice <= maxReachable) {
              STATE.userPrice = Math.round(newPrice);
          } else {
              STATE.userPrice = maxReachable;
          }
          updateUI();
      });
      
      input?.addEventListener('input', () => {
          const v = parseFloat(input.value);
          if (!isNaN(v) && v >= 0) { 
              const step = 10;
              const minReachable = Math.ceil(STATE.minPrice / step) * step;              
             
              STATE.userPrice = Math.round(Math.max(minReachable, v));
              updateUI();
              input.setCustomValidity(''); 
          }
      });

      const vehicleSelect = document.getElementById('selectVehicle');
      vehicleSelect?.addEventListener('change', async () => {
          await loadPricePerKm();
          ensureSegmentsExist();
          const r = RD();
          (r.stopOverList || []).forEach(seg => {
              const meters = typeof seg.distance === 'number' ? seg.distance : Number(seg?.distance?.value) || 0;
              const km = meters / 1000;
              seg.recommendedPrice = km * STATE.pricePerKm;
              if (!seg.price || seg.price === 0) seg.price = seg.recommendedPrice;
          });
          await ensureDistanceKm();
          computeRecommended();
          updateUI();
      });
  }

// Helper: decide what to update depending on which input changed
function triggerPriceUpdate(inputElement) {
    const value = parseFloat(inputElement.value) || 0;

    if (inputElement.classList.contains('stopover-price')) {
        // Stopover segment changed
        const index = Number(inputElement.dataset.index);
        const r = RD();
        if (r.stopOverList?.[index]) {
            r.stopOverList[index].price = value;

            // Recalculate total user price
            const total = r.stopOverList.reduce((sum, leg) => {
                return sum + (parseFloat(leg.price) || 0);
            }, 0);

            STATE.userPrice = total;
            updateUI();
        }
    } else {
        // Main custom price changed
        STATE.userPrice = value;
        updateUI();
    }
}

  function setupStopoverModal() {
    const modal = document.getElementById('stopover-modal');
    const open = document.getElementById('stopover-prices-link');
    const close = document.querySelector('.close-modal');

    open.onclick = function(e) {
      e.preventDefault();
      ensureSegmentsExist(); // guarantee we have segments
      populateStopoverList();
      modal.style.display = 'flex';
    };
    close.onclick = function(){ modal.style.display = 'none'; };
    window.onclick = function(ev){ if (ev.target === modal) modal.style.display = 'none'; };
  }
 
  function populateStopoverList() {
   
    const list = document.getElementById('stopover-list');
    list.innerHTML = '';

    const segments = ensureSegmentsExist();
    if (!segments || !segments.length) {
        list.innerHTML = `<p>{{ __('lang.no_stopovers_available') }}</p>`;
        return;
    }

    const currentPricePerKm = STATE.pricePerKm;
 
    segments.forEach((seg, i) => {
        const meters = typeof seg?.distance === 'number' ? seg.distance : Number(seg?.distance?.value) || 0;
        const km = meters / 1000;
        
        // Calculate distance in current display unit
        let displayDistance;
        if (currentDistanceType === 'miles') {
            displayDistance = km * 0.621371; // Convert km to miles
        } else {
            displayDistance = km;
        }
        
        // Round to whole number
        const roundedDisplayDistance = Math.round(displayDistance);
        const roundedKm = Math.round(km);
        
        // Calculate recommended price using displayed distance × price per km
        const recommendedPrice = roundedDisplayDistance * currentPricePerKm;

        // IMPORTANT: Set the recommendedPrice in the segment
        seg.recommendedPrice = Math.round(recommendedPrice);

        // Get the current price for this segment
        let currentPrice = seg.price;
        if (typeof currentPrice !== 'number' || currentPrice === 0) {
            currentPrice = Math.round(recommendedPrice);
            seg.price = currentPrice;
        } else {
            currentPrice = Math.round(currentPrice);
        }
        
      
        
        // Rest of the function remains the same...
        const variationAmount = recommendedPrice * (STATE.priceVariationPercent / 100);
        const minAllowed = Math.max(0, recommendedPrice - variationAmount);
        const maxAllowed = recommendedPrice + variationAmount;

        const step = 10;

        const stepsFromRecommendedMin = Math.ceil((minAllowed - recommendedPrice - step + 0.01) / step);
        const minReachable = recommendedPrice + (stepsFromRecommendedMin * step);

        const stepsFromRecommendedMax = Math.floor((maxAllowed - recommendedPrice + step - 0.01) / step);
        const maxReachable = recommendedPrice + (stepsFromRecommendedMax * step);

        function extractCity(address) {
            if (!address) return 'Unknown';
            const parts = address.split(',').map(p => p.trim());
            if (parts.length >= 3) {
                return parts[parts.length - 3] || parts[parts.length - 2] || parts[0];
            } else if (parts.length === 2) {
                return parts[0];
            } else {
                return parts[0];
            }
        }

        const startCity = extractCity(seg.start_address);
        const endCity = extractCity(seg.end_address);

        const div = document.createElement('div');
        div.className = 'stopover-row';
        div.innerHTML = `
            <div class="stop-left">
                <div class="timeline">
                    <div class="dot"></div>
                    <br>
                    <div class="dot"></div>
                </div>
                <div class="city-group">
                    <div class="city">${startCity}</div>
                    <div class="city">${endCity}</div>
                </div>
            </div>
            <div class="stop-right">
                <div class="km">${roundedDisplayDistance} ${currentDistanceType}</div>
                <div class="price-box">
                    <div class="price-btn stopover-btn" data-index="${i}" data-min="${minReachable}" data-max="${maxReachable}" data-action="decrease">−</div>
                    <div class="price stopover-price" data-index="${i}">${formatCurrencyWithSettings(currentPrice, cachedCurrencySettings)}</div>
                    <div class="price-btn stopover-btn" data-index="${i}" data-min="${minReachable}" data-max="${maxReachable}" data-action="increase">+</div>
                </div>
            </div>
        `;
        list.appendChild(div);
    });


    // Add event listeners for stopover buttons
    document.querySelectorAll('.stopover-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const idx = Number(this.dataset.index);
        const priceDisplay = document.querySelector(`.stopover-price[data-index="${idx}"]`);
        if (!priceDisplay) return;
        
        // Get current price from display (remove currency symbol and parse)
        let currentText = priceDisplay.textContent;
        // Extract number from formatted price (e.g., "$ 555.00" -> 555)
        let current = parseFloat(currentText.replace(/[^0-9.-]+/g, '')) || 0;
        
        const step = 10;
        const min = parseFloat(this.dataset.min);
        const max = parseFloat(this.dataset.max);
        
        if (this.dataset.action === 'decrease') {
          // For decrease: ensure we don't go below min
          const newPrice = current - step;
          if (newPrice >= min) {
            current = Math.round(newPrice);
          } else {
            // If newPrice would be below min, go directly to min
            current = min;
          }
        } else if (this.dataset.action === 'increase') {
          // For increase: ensure we don't go above max
          const newPrice = current + step;
          if (newPrice <= max) {
            current = Math.round(newPrice);
          } else {
            // If newPrice would be above max, go directly to max
            current = max;
          }
        }
        
        // Update display with formatted price
        priceDisplay.textContent = formatCurrencyWithSettings(current, cachedCurrencySettings);
        
        // Update the segment price in rideData
        const r = RD();
        r.stopOverList[idx].price = current;
        
        // Update button states
        updateStopoverButtonStates();
      });
    });

    // Add disable logic for stopover buttons based on limits
    function updateStopoverButtonStates() {
      document.querySelectorAll('.stopover-btn').forEach(btn => {
        const idx = Number(btn.dataset.index);
        const priceDisplay = document.querySelector(`.stopover-price[data-index="${idx}"]`);
        if (!priceDisplay) return;
        
        let currentText = priceDisplay.textContent;
        let current = parseFloat(currentText.replace(/[^0-9.-]+/g, '')) || 0;
        
        const min = parseFloat(btn.dataset.min);
        const max = parseFloat(btn.dataset.max);
        
        if (btn.dataset.action === 'decrease') {
          // Disable if current is at or below min (can't go lower)
          btn.disabled = current <= min;
          btn.style.opacity = current <= min ? '0.5' : '1';
          btn.style.cursor = current <= min ? 'not-allowed' : 'pointer';
          btn.style.background = current <= min ? '#f0f0f0' : '';
          btn.style.color = current <= min ? '#999' : '#2d7df6';
        } else if (btn.dataset.action === 'increase') {
          // Disable if current is at or above max (can't go higher)
          btn.disabled = current >= max;
          btn.style.opacity = current >= max ? '0.5' : '1';
          btn.style.cursor = current >= max ? 'not-allowed' : 'pointer';
          btn.style.background = current >= max ? '#f0f0f0' : '';
          btn.style.color = current >= max ? '#999' : '#2d7df6';
        }
      });
    }

    // Call initially
    updateStopoverButtonStates();
  }

  // Small translations map for summary
  const TR = {
    chattiness: "{{ __('lang.chattiness') }}",
    chat_love: "{{ __('lang.chat_love') }}",
    chat_comfortable: "{{ __('lang.chat_comfortable') }}",
    chat_quiet: "{{ __('lang.chat_quiet') }}",
    music: "{{ __('lang.music') }}",
    music_playlist: "{{ __('lang.music_playlist') }}",
    music_mood: "{{ __('lang.music_mood') }}",
    music_silence: "{{ __('lang.music_silence') }}",
    pets: "{{ __('lang.pets') }}",
    pets_welcome: "{{ __('lang.pets_welcome') }}",
    pets_conditional: "{{ __('lang.pets_conditional') }}",
    pets_no: "{{ __('lang.pets_no') }}",
    smoking: "{{ __('lang.smoking') }}",
    smoking_fine: "{{ __('lang.smoking_fine') }}",
    smoking_breaks_ok: "{{ __('lang.smoking_breaks_ok') }}",
    smoking_no: "{{ __('lang.smoking_no') }}"
  };

  // Map stored values -> translation key (fallback to raw text if unknown)
  const PREF_VAL_KEYS = {
    chattiness: {
      "{{ __('lang.chat_love') }}": "chat_love",
      "{{ __('lang.chat_comfortable') }}": "chat_comfortable",
      "{{ __('lang.chat_quiet') }}": "chat_quiet"
    },
    music: {
      "{{ __('lang.music_playlist') }}": "music_playlist",
      "{{ __('lang.music_mood') }}": "music_mood",
      "{{ __('lang.music_silence') }}": "music_silence"
    },
    pets: {
      "{{ __('lang.pets_welcome') }}": "pets_welcome",
      "{{ __('lang.pets_conditional') }}": "pets_conditional",
      "{{ __('lang.pets_no') }}": "pets_no"
    },
    smoking: {
      "{{ __('lang.smoking_fine') }}": "smoking_fine",
      "{{ __('lang.smoking_breaks_ok') }}": "smoking_breaks_ok",
      "{{ __('lang.smoking_no') }}": "smoking_no"
    }
  };

  function localize(category, value) {
    const key = PREF_VAL_KEYS[category]?.[value];
    return key ? (TR[key] || value) : value;
  }

  function getRideData() { return (typeof window.rideData !== 'undefined') ? window.rideData : (window.rideData = {}); }

  function renderPreferencesSummary() {
    const r = getRideData();
    const p = r.travelPreference || {};

    const parts = [];
    if (p.chattiness) parts.push(`${TR.chattiness}: ${localize('chattiness', p.chattiness)}`);
    if (p.music)      parts.push(`${TR.music}: ${localize('music', p.music)}`);
    if (p.pets)       parts.push(`${TR.pets}: ${localize('pets', p.pets)}`);
    if (p.smoking)    parts.push(`${TR.smoking}: ${localize('smoking', p.smoking)}`);
    document.getElementById('prefs-summary').textContent = parts.length ? parts.join(' • ') : '';
  }

  // Helper: trouver l'UID Firebase côté client
  function getFirebaseUid() {
    try {
      return (
        window.firebaseUid ||
        window.currentUserId ||
        window.currentUser?.uid ||
        (window.firebase?.auth ? firebase.auth().currentUser?.uid : null) ||
        null
      );
    } catch (_) { return null; }
  }

  async function saveDefaultPreferences(data) {
    const uid = getFirebaseUid();
    if (!uid) throw new Error('Utilisateur non authentifié');
    // if (!window.db) throw new Error('Firestore indisponible');

    const ref = db.collection('users').doc(uid);
    try {
      // demandé: update(...)
      await ref.update({ travelPreference: data });
    } catch (e) {
      // si le doc n’existe pas, fallback en set merge
      await ref.set({ travelPreference: data }, { merge: true });
    }
  }

  function setupPreferencesModal() {
    const openBtn  = document.getElementById('open-preferences-modal');
    const modal    = document.getElementById('preferences-modal');
    const closeBtn = document.querySelector('.close-prefs');
    const cancel   = document.getElementById('prefs-cancel-btn');
    const form     = document.getElementById('preferences-form');
    const saveBtn  = document.getElementById('prefs-save-btn');
    const saveChk  = document.getElementById('prefs-save-as-default');
    const msgEl    = document.getElementById('prefs-save-msg');

    function clearMsg() { msgEl.textContent = ''; msgEl.style.color = '#666'; }
   
    function open() {
      clearMsg();
      saveChk.checked = false;
      
      // Get saved preferences
      const p = (getRideData().travelPreference) || {};
    
      
      // For each preference category
      ['chattiness', 'music', 'pets', 'smoking'].forEach(name => {
        const savedValue = p[name];
        if (!savedValue) return;
        
     
        
        // Try to find matching radio button
        const radioButtons = form.querySelectorAll(`input[name="${name}"]`);
        let found = false;
        
        radioButtons.forEach(radio => {
        
          // Check if the radio's value matches the saved value
          if (radio.value === savedValue) {
            radio.checked = true;
            found = true;
         
          }
        });
        
        if (!found) {
          console.log(`No exact match found for ${name} with value: "${savedValue}"`);
        }
      });
      
      modal.style.display = 'flex';
    }
    function close() { modal.style.display = 'none'; }

    openBtn?.addEventListener('click', (e) => { e.preventDefault(); open(); });
    closeBtn?.addEventListener('click', close);
    cancel?.addEventListener('click', (e) => { e.preventDefault(); close(); });
    window.addEventListener('click', (ev) => { if (ev.target === modal) close(); });
       
    form?.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearMsg();

        const chattiness = form.querySelector('input[name="chattiness"]:checked')?.value;
        const music      = form.querySelector('input[name="music"]:checked')?.value;
        const pets       = form.querySelector('input[name="pets"]:checked')?.value;
        const smoking    = form.querySelector('input[name="smoking"]:checked')?.value;

        // Keep validation with translation (same as old version)
        if (!chattiness || !music || !pets || !smoking) {
            msgEl.textContent = "{{ __('lang.please_select_all_preferences') }}";
            msgEl.style.color = 'red';
            return;
        }

        const data = {
            chattiness,
            music,
            pets,
            smoking
        };

        // Always save to user profile (Firestore)
        try {
            saveBtn.disabled = true;
            msgEl.textContent = "{{ __('lang.saving') }}";

            await saveDefaultPreferences(data);

            msgEl.textContent = "{{ __('lang.default_preferences_saved') }}";
            msgEl.style.color = 'green';
        } catch (err) {
            console.error("Preferences save failed:", err);
            msgEl.textContent = "{{ __('lang.saving_error') }}";
            msgEl.style.color = 'red';
            saveBtn.disabled = false;
            return; // keep modal open on error
        }

        // Save to current ride object (for this publication)
        const r = getRideData();
        r.travelPreference = data;
        renderPreferencesSummary();

        saveBtn.disabled = false;
        close();
    });
  }

  async function initNow() {
    await getCurrencySettings();
    await updateDistanceType();
    await loadPriceVariationSetting();
    const prefixEl = document.getElementById('currency-prefix');
    if (prefixEl && cachedCurrencySettings?.symbol) {
      prefixEl.textContent = cachedCurrencySettings.symbol;
    }
    await loadPricePerKm();
    ensureSegmentsExist();
    await ensureDistanceKm();
    computeRecommended();
    setupControls();
    setupStopoverModal();

    await loadUserPreferences();

    // NEW: preferences modal + summary
    setupPreferencesModal();
    renderPreferencesSummary();

    updateUI();
  }

  // Public API
  const Step4 = { init: () => { initNow(); } };
  window.Step4 = Step4;

  // Run when user navigates to Step 4
  document.addEventListener('DOMContentLoaded', () => {
    const nextBtn = document.getElementById('nextToStep4');
    nextBtn?.addEventListener('click', () => setTimeout(Step4.init, 100));
    const step4 = document.getElementById('step4');
    if (step4 && step4.classList.contains('active')) {
      setTimeout(Step4.init, 100);
    }
    const observer = new MutationObserver(() => {
      if (step4 && step4.classList.contains('active') && !STATE.initialized) {
        setTimeout(Step4.init, 50);
      }
    });
    if (step4) observer.observe(step4, { attributes: true, attributeFilter: ['class'] });
  });
  async function loadUserPreferences() {
    const uid = getFirebaseUid(); // Use your existing helper
    if (!uid) {
      console.log("No user ID found");
      return;
    }
    
    try {
     
      const userDoc = await db.collection('users').doc(uid).get();
      if (userDoc.exists) {
        const userData = userDoc.data();
        if (userData.travelPreference) {
          const r = getRideData();
          r.travelPreference = userData.travelPreference;
       
          renderPreferencesSummary(); // Update the summary display
        }
        const isVerified = userData.isVerify === true;
        updateVerificationStatus(isVerified);
      }
    } catch (err) {
      console.error("Error loading user preferences:", err);
    }
  }
  function updateVerificationStatus(isVerified) {
    const statusEl = document.getElementById('account-status');
    if (!statusEl) return;
    
     if (isVerified) {
        statusEl.innerHTML = `
            <button type="button" class="btn btn-success p-2 btn-sm" disabled>
                ✓ {{ __('lang.account_verified') }}
            </button>
        `;
        statusEl.className = 'verified';
    } else {
        statusEl.innerHTML = `
            <button type="button" id="verifyaccountbtn" class="btn btn-danger p-2 btn-sm">
                {{ __('lang.account_not_verified') }} 
            </button>
        `;
        statusEl.className = 'not-verified';
    }
  }
  async function loadPriceVariationSetting() {
      try {
          const settingsRef = db.collection('settings').doc('globalValue');
          const settingsSnap = await settingsRef.get();
          
          if (settingsSnap.exists) {
              const settings = settingsSnap.data();
              // Convert string to number, default to 10 if not valid
              const variation = parseFloat(settings.priceVariation);
              STATE.priceVariationPercent = !isNaN(variation) && variation > 0 ? variation : 10;
          }
      } catch (error) {
          console.error("Error loading price variation setting:", error);
          STATE.priceVariationPercent = 10; // Default fallback
      }
  }


})();

async function getCurrencySettings() {
  if (cachedCurrencySettings !== null) return cachedCurrencySettings;

  try {
    const snap = await db.collection('currency')
      .where('enable', '==', true)
      .limit(1)
      .get();

    if (!snap.empty) {
      cachedCurrencySettings = snap.docs[0].data();
    } else {
      cachedCurrencySettings = { symbol: '$', decimalDigits: 2, symbolAtRight: false };
    }
  } catch (err) {
    console.error("Currency settings load failed", err);
    cachedCurrencySettings = { symbol: '$', decimalDigits: 2, symbolAtRight: false };
  }

  return cachedCurrencySettings;
}

function formatCurrency(val) {
  const num = parseFloat(val) || 0;
  const cs = cachedCurrencySettings || { symbol: '$', decimalDigits: 2, symbolAtRight: false };

  const digits = Number(cs.decimalDigits) || 2;
  const formatted = num.toLocaleString('en-US', {
    minimumFractionDigits: digits,
    maximumFractionDigits: digits
  });

  return cs.symbolAtRight
    ? `${formatted}${cs.symbol}`
    : `${cs.symbol}${formatted}`;
}
// Add these functions near the top, after the other helper functions
async function getDistanceType() {
  try {
    const settingsRef = db.collection('settings').doc('globalKey');
    const settingsSnap = await settingsRef.get();
    
    if (settingsSnap.exists) {
      const settings = settingsSnap.data();
      return settings.distanceType === 'miles' ? 'miles' : 'km';
    }
    return 'km'; // Default to km if not found
  } catch (error) {
    console.error("Error loading distance type setting:", error);
    return 'km';
  }
}

// Convert km to miles
function kmToMiles(km) {
  return km * 0.621371;
}

// Format distance based on type
async function formatDistance(distanceKm) {
  const distanceType = await getDistanceType();
  const value = distanceType === 'miles' ? kmToMiles(distanceKm) : distanceKm;
  const unit = distanceType ;
  return `${Math.round(value)} ${unit}`;
}

// For synchronous calls where you need the value
let currentDistanceType = 'km';

async function updateDistanceType() {
  currentDistanceType = await getDistanceType();
}

function formatDistanceSync(distanceKm) {
  const value = currentDistanceType === 'miles' ? kmToMiles(distanceKm) : distanceKm;
  const unit = currentDistanceType ;
  return `${Math.round(value)} ${unit}`;
}
</script>