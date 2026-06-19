<style>
  #pickupMap, #dropMap {
    height: 250px !important;
    width: 100% !important;
    margin-top: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    background: #f8f9fa;
    position: relative !important;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
  }
  
  /* Force Google Maps elements to be visible */
  #pickupMap > div,
  #dropMap > div,
  #pickupMap .gm-style,
  #dropMap .gm-style {
    width: 100% !important;
    height: 100% !important;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
  }
  
  /* Mobile responsive styles */
  @media (max-width: 768px) {
    #pickupMap, #dropMap {
      height: 200px !important;
    }
  }
  
  /* Loading state */
  .map-loading {
    background: #f8f9fa;
    color: #6c757d;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
  }
  
  .map-loading::before {
    content: "🗺️";
    margin-right: 8px;
  }
 
/* Add to your style section */
/* Add to your style section */
.map-current-location-btn {
  transition: all 0.3s ease;
  opacity: 0.9;
  z-index: 1000 !important;
  position: absolute !important;
  background: white !important;
  border: 2px solid #fff !important;
  border-radius: 50% !important;
  width: 40px !important;
  height: 40px !important;
  display: flex !important;
  align-items: center !important;
  justify-content: center !important;
  cursor: pointer !important;
  box-shadow: 0 2px 6px rgba(0,0,0,0.3) !important;
  top: 20px !important;  /* Changed from bottom: 20px to top: 20px */
  right: 10px !important;
}

.map-current-location-btn:hover {
  transform: scale(1.1);
  opacity: 1;
  box-shadow: 0 3px 10px rgba(0,0,0,0.4) !important;
}

.map-current-location-btn:active {
  transform: scale(0.95);
}

.map-current-location-btn.loading {
  opacity: 0.7;
  pointer-events: none;
  animation: mapPulse 1.5s infinite;
}

.map-current-location-btn.loading svg {
  animation: rotate 1s linear infinite;
}

@keyframes mapPulse {
  0% { box-shadow: 0 0 0 0 rgba(3, 105, 161, 0.7); }
  70% { box-shadow: 0 0 0 10px rgba(3, 105, 161, 0); }
  100% { box-shadow: 0 0 0 0 rgba(3, 105, 161, 0); }
}

@keyframes rotate {
  from { transform: rotate(0deg); }
  to { transform: rotate(360deg); }
}

/* Ensure the button stays above the map */
.gm-style {
  position: relative !important;
}

.gm-style > button {
  z-index: 1000 !important;
}
</style>

<form id="publishRideFormStep1" class="search-form" onsubmit="return false;">
  
  <div class="form-group">
    <label for="ride-pickupLocation">{{ __('lang.pickup_location') }}</label>
    <div class="input-icon">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="10" r="3"/>
        <path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 7 8 11.7z"/>
      </svg>
      <input type="text" 
            id="ride-pickupLocation" 
            class="location-input" 
            placeholder="{{ __('lang.enter_pickup_location') }}" 
            autocomplete="off"
            >
    </div>
    <!-- Map container for pickup location - button will be added by JavaScript -->
    <div id="pickupMap" class="map-loading" style="position: relative;">
      {{ __('lang.loading_pickup_map') }}
    </div>
  </div>

  <!-- Update the drop location form group -->
  <div class="form-group">
    <label for="ride-dropLocation">{{ __('lang.drop_location') }}</label>
    <div class="input-icon">
      <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="10" r="3"/>
        <path d="M12 21.7C17.3 17 20 13 20 10a8 8 0 1 0-16 0c0 3 2.7 7 8 11.7z"/>
      </svg>
      <input type="text" 
            id="ride-dropLocation" 
            class="location-input" 
            placeholder="{{ __('lang.enter_drop_location') }}" 
            autocomplete="off"
            >
    </div>
    <!-- Map container for drop location - button will be added by JavaScript -->
    <div id="dropMap" class="map-loading" style="position: relative;">
      {{ __('lang.loading_drop_map') }}
    </div>
  </div>
  <div class="form-row">
    <div class="form-group">
      <label for="rideDate">{{ __('lang.date') }}</label>
      <input 
        type="date" 
        id="rideDate" 
        name="ride_date" 
        placeholder="DD-MM-YYYY"
        pattern="(0[1-9]|[12][0-9]|3[01])-(0[1-9]|1[012])-(19|20)\d{2}"
        inputmode="numeric"
        maxlength="10"
        
        onchange="updateTimeRestrictions()"
      >
    </div>
    <div class="form-group">
      <label for="rideTime">{{ __('lang.time') }}</label>
      <input 
        type="time" 
        id="rideTime" 
        
        onchange="validateDateTime()"
      >
    </div>
  </div>

  <div class="form-row" style="position: relative !important">
    <div class="form-group">
      <label for="selectVehicle">{{ __('lang.select_vehicle') }}</label>
      <select id="selectVehicle" >
        <option value="">{{ __('lang.select_your_vehicle') }}</option>
      </select>
    </div>
    <div class="" style="margin-bottom: 0;">
        <label style="visibility: hidden; display: block;">.</label> <!-- spacer to align button -->
        <button type="button" id="btnAddVehicle" class="btn btn-primary">
          <a href="{{ route("user.index") }}#vehicles" target="_blank" style="color: #fff; text-decoration: none;">
          {{ __('lang.add_vehicle') }}
          </a>
        </button>
    </div>
    <span style="color: #0369a1; padding: 10px 16px; border-radius: 8px; font-size: 14px; font-family: sans-serif; position: absolute; bottom: -36px; left: 0px;">
      {{ __('lang.vehicle_note') }}
    </span>
  </div>

  <div class="form-row">
    <div class="form-group button-group">
      <button type="button" id="nextToStep2" class="btn btn-primary">{{ __('lang.next') }}</button>
    </div>
  </div>
</form>