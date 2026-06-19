 
 <style>

    
.passenger-count {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 20px;
}

.passenger-count .count {
  width: 40px;
  text-align: center;
  font-size: 18px;
  font-weight: bold;
  border: 1px solid #ccc;
  border-radius: 6px;
  padding: 5px;
  background-color: #f9f9f9; /* use #222 for dark mode */
  color: #333; /* #fff for dark mode */
}

.passenger-count .increment,
.passenger-count .decrement {
  font-size: 20px;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  border: 1px solid #ccc;
  background-color: #eaeaea; /* #333 for dark mode */
  color: #000; /* #fff for dark mode */
  cursor: pointer;
  transition: background 0.2s;
}

.passenger-count .increment:hover,
.passenger-count .decrement:hover {
  background-color: #ddd; /* #444 for dark mode */
}

 </style>
<h3>{{ __('lang.passenger_question') }}</h3>

<div class="passenger-count">
  <button class="decrement">-</button>
  <div class="count">1</div>
  <button class="increment">+</button>
</div>

<h4>{{ __('lang.passenger_options') }}</h4>

<div class="form-check">
  <input class="form-check-input" type="checkbox" id="twoPassengerMaxInBack">
  <label class="form-check-label" for="twoPassengerMaxInBack">
    {{ __('lang.max_2_passengers') }}
  </label>
</div>

<div class="form-check">
  <input class="form-check-input" type="checkbox" id="womenOnly">
  <label class="form-check-label" for="womenOnly">
    {{ __('lang.women_only') }}
  </label>
</div>

<div class="button-container" style="margin-top: 20px;">
  <button id="prevToStep2" class="btn btn-secondary">{{ __('lang.back') }}</button>
  <button id="nextToStep4" class="btn btn-primary">{{ __('lang.next') }}</button>
</div>
