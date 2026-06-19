<div class="profile-tab-content active" id="preferencesContent">
    <h2 class="section-title">{{ __('lang.travel_preferences') }}</h2>
    
    <form id="preferencesForm" class="profile-form">
        <div class="preferences-intro">
            <h3>{{ __('lang.plan_dream_trip') }}</h3>
            <p class="subtitle">{{ __('lang.wanderlust_subtitle') }}</p>
        </div>

        <div class="preferences-container">

            {{-- Chattiness --}}
            <div class="preference-category">
                <h4 class="category-title">
                    {{ __('lang.chattiness') }}
                </h4>
                <div class="options-group">
                    <label class="option-item">
                        <input type="radio" name="chattiness" value="I love to chat">
                        <span class="option-checkmark"></span>
                        <span class="option-label">{{ __('lang.chat_love') }}</span>
                    </label>
                    <label class="option-item">
                        <input type="radio" name="chattiness" value="I'm chatty when I feel comfortable">
                        <span class="option-checkmark"></span>
                        <span class="option-label">{{ __('lang.chat_comfortable') }}</span>
                    </label>
                    <label class="option-item">
                        <input type="radio" name="chattiness" value="I'm the quiet type">
                        <span class="option-checkmark"></span>
                        <span class="option-label">{{ __('lang.chat_quiet') }}</span>
                    </label>
                </div>
            </div>

            {{-- Smoking --}}
            <div class="preference-category">
                <h4 class="category-title">
                    {{ __('lang.smoking') }}
                </h4>
                <div class="options-group">
                    <label class="option-item">
                        <input type="radio" name="smoking" value="I'm fine with smoking">
                        <span class="option-checkmark"></span>
                        <span class="option-label">{{ __('lang.smoking_fine') }}</span>
                    </label>
                    <label class="option-item">
                        <input type="radio" name="smoking" value="Cigarette breaks outside the car are ok">
                        <span class="option-checkmark"></span>
                        <span class="option-label">{{ __('lang.smoking_breaks_ok') }}</span>
                    </label>
                    <label class="option-item">
                        <input type="radio" name="smoking" value="No smoking, Please">
                        <span class="option-checkmark"></span>
                        <span class="option-label">{{ __('lang.smoking_no') }}</span>
                    </label>
                </div>
            </div>

            {{-- Music --}}
            <div class="preference-category">
                <h4 class="category-title">
                    {{ __('lang.music') }}
                </h4>
                <div class="options-group">
                    <label class="option-item">
                        <input type="radio" name="music" value="It's all about the playlist!">
                        <span class="option-checkmark"></span>
                        <span class="option-label">{{ __('lang.music_playlist') }}</span>
                    </label>
                    <label class="option-item">
                        <input type="radio" name="music" value="I'll jam depending on the moon">
                        <span class="option-checkmark"></span>
                        <span class="option-label">{{ __('lang.music_mood') }}</span>
                    </label>
                    <label class="option-item">
                        <input type="radio" name="music" value="Silence is golden">
                        <span class="option-checkmark"></span>
                        <span class="option-label">{{ __('lang.music_silence') }}</span>
                    </label>
                </div>
            </div>

            {{-- Pets --}}
            <div class="preference-category">
                <h4 class="category-title">
                    {{ __('lang.pets') }}
                </h4>
                <div class="options-group">
                    <label class="option-item">
                        <input type="radio" name="pets" value="Pet welcome. woof!">
                        <span class="option-checkmark"></span>
                        <span class="option-label">{{ __('lang.pets_welcome') }}</span>
                    </label>
                    <label class="option-item">
                        <input type="radio" name="pets" value="I'll travel with pets depending on the animal">
                        <span class="option-checkmark"></span>
                        <span class="option-label">{{ __('lang.pets_conditional') }}</span>
                    </label>
                    <label class="option-item">
                        <input type="radio" name="pets" value="I'd prefer not to travel with pet">
                        <span class="option-checkmark"></span>
                        <span class="option-label">{{ __('lang.pets_no') }}</span>
                    </label>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ __('lang.save_preferences') }}</button>
        </div>
    </form>
</div>


<style>
.preferences-intro .subtitle {
    color: var(--color-text-primary);
    margin-bottom: 24px;
    font-size: 15px;
}

.preferences-container {
    display: flex;
    flex-direction: column;
    gap: 24px;
}

.preference-category {
    background: var(--color-background);
    border-radius: 10px;
    padding: 16px 20px;
    border: 1px solid var(--color-border);
}

.category-title {
    display: flex;
    align-items: center;
    gap: 10px;
    font-size: 17px;
    font-weight: 500;
    color: var(--color-text-primary);
    margin-bottom: 16px;
}

.category-icon {
    color: var(--color-text-primary);
}

.options-group {
    display: flex;
    flex-direction: column;
    gap: 12px;
}

.option-item {
    display: flex;
    align-items: center;
    position: relative;
    padding-left: 32px;
    cursor: pointer;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
    user-select: none;
}

.option-item input {
    position: absolute;
    opacity: 0;
    cursor: pointer;
}

.option-checkmark {
    position: absolute;
    left: 0;
    height: 20px;
    width: 20px;
    background-color: #fff;
    border: 2px solid #cbd5e0;
    border-radius: 50%;
    transition: all 0.2s;
}

.option-item:hover input ~ .option-checkmark {
    border-color: #a0aec0;
}

.option-item input:checked ~ .option-checkmark {
    background-color: #4299e1;
    border-color: #4299e1;
}

.option-checkmark:after {
    content: "";
    position: absolute;
    display: none;
}

.option-item input:checked ~ .option-checkmark:after {
    display: block;
}

.option-item .option-checkmark:after {
    top: 4px;
    left: 4px;
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: white;
}

.option-label {
    color: var(--color-text-secondary);
    font-size: 15px;
    transition: color 0.2s;
}

.option-item:hover .option-label,
.option-item input:checked ~ .option-label {
    color: var(--color-text-primary);
}

.form-actions {
    margin-top: 30px;
    display: flex;
    justify-content: flex-end;
}

.btn-primary {
    background-color: #4299e1;
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 6px;
    font-weight: 500;
    cursor: pointer;
    transition: background-color 0.2s;
}

.btn-primary:hover {
    background-color: #3182ce;
}
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
 $(document).ready(function() {
    // Handle form submission
      $('#preferencesForm').on('submit', function(e) {
          e.preventDefault();
          
          // Get selected preferences (only one per category)
          const preferences = {
              chattiness: $('input[name="chattiness"]:checked').val(),
              smoking: $('input[name="smoking"]:checked').val(),
              music: $('input[name="music"]:checked').val(),
              pets: $('input[name="pets"]:checked').val()
          };
          
          // Save to Firebase
          db.collection('users').doc(firebaseUid).update({
              'travelPreference': preferences
          }).then(() => {
              showToast('{{trans("lang.preferences_saved_successfully")}}');
          }).catch((error) => {
              console.error('Error saving preferences: ', error);
              showToast('{{trans("lang.error_saving_preferences")}}', 'error');
          });
      });
      
      // Load existing preferences
      function loadExistingPreferences() {
          db.collection('users').doc(firebaseUid).get().then((doc) => {
              if (doc.exists && doc.data().travelPreference) {
                  const pref = doc.data().travelPreference;
                  
                  // Check radio buttons based on saved preferences
                  checkRadio('chattiness', pref.chattiness);
                  checkRadio('smoking', pref.smoking);
                  checkRadio('music', pref.music);
                  checkRadio('pets', pref.pets);
              }
          });
      }
      
      // Helper function to check radio buttons
      function checkRadio(name, value) {
          if (!value) return;
          $(`input[name="${name}"][value="${value}"]`).prop('checked', true);
      }
      // Load existing preferences when page loads
      loadExistingPreferences();
  });
</script>