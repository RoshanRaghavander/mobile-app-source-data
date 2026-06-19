<h3>{{ __('lang.add_stopover_heading') }}</h3>

<div class="map-container" style="height: 300px; margin-bottom: 20px;">
  <div id="stopoverMap" style="height: 100%;"></div>
</div>

<div id="suggestionsContainer" style="display: none; margin-bottom: 20px;"></div>

<div class="add-city-container">
  <input type="text" id="addCityInput" placeholder="{{ __('lang.search_city') }}">

</div>

<div id="locationsContainer" style="margin: 20px 0;"></div>

<div class="button-container">
  <button id="prevToStep1" class="btn btn-secondary">{{ __('lang.back') }}</button>
  <button id="nextToStep3" class="btn btn-primary">{{ __('lang.next') }}</button>
</div>
