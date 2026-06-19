<div class="profile-tab-content active" id="accountContent">
  <h2 class="section-title">{{ __('lang.account_information') }}</h2>
  <form id="accountForm" class="profile-form" method="POST" action="{{ route('user.update') }}">
    @csrf
    <div class="form-row">
      <div class="form-group">
        <label for="firstName">{{ __('lang.first_name') }}</label>
        <input type="text" id="firstName" name="first_name" value="{{ $userData['firstName'] ?? '' }}" required>
      </div>
      <div class="form-group">
        <label for="lastName">{{ __('lang.last_name') }}</label>
        <input type="text" id="lastName" name="last_name" value="{{ $userData['lastName'] ?? '' }}" required>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label for="email">{{ __('lang.email') }}</label>
        <input type="email" id="email" name="email" value="{{ $userData['email'] ?? '' }}" required {{ $userData['loginType'] !== 'email' ? 'readonly' : '' }}>
      </div>
      <div class="form-group">
        <label for="phone">{{ __('lang.phone_number') }}</label>
        <input type="tel" id="phone" name="phone_number" value="{{ $userData['phoneNumber'] ?? '' }}" required readonly>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label for="dateOfBirth">{{ __('lang.date_of_birth') }}</label>
        <input type="date" id="dateOfBirth" name="date_of_birth" value="{{ isset($userData['dateOfBirth']) ? date('Y-m-d', strtotime($userData['dateOfBirth'])) : '' }}">
      </div>
      <div class="form-group">
        <label for="gender">{{ __('lang.gender') }}</label>
        <select id="gender" name="gender">
          <option value="Ms./Mrs." {{ ($userData['gender'] ?? '') === 'Ms./Mrs.' ? 'selected' : '' }}>{{trans('lang.ms/mrs')}}</option>
          <option value="Mr." {{ ($userData['gender'] ?? '') === 'Mr.' ? 'selected' : '' }}>{{trans('lang.mr')}}</option>         
          <option value="I’d rather not say" {{ ($userData['gender'] ?? '') === "I’d rather not say" ? 'selected' : '' }}>{{trans("lang.i_d_rather_not_say")}}</option>
        </select>
      </div>
    </div>
    <div class="form-row">
      <div class="form-group full-width">
        <label for="bio">{{ __('lang.bio') }}</label>
        <textarea id="bio" name="bio" rows="3">{{ $userData['bio'] ?? '' }}</textarea>
      </div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">{{ __('lang.save_changes') }}</button>
    </div>
  </form>

  @if($userData['loginType'] === 'email')
  <div class="section-divider"></div>

  <h2 class="section-title">{{ __('lang.security_settings') }}</h2>
  <form id="securityForm" class="profile-form" method="POST" action="{{ route('user.update-password') }}">
    @csrf
    <div class="form-row">
      <div class="form-group">
        <label for="currentPassword">{{ __('lang.current_password') }}</label>
        <input type="password" id="currentPassword" name="current_password" placeholder="{{ __('lang.enter_current_password') }}">
      </div>
      <div class="form-group">
        <label for="newPassword">{{ __('lang.new_password') }}</label>
        <input type="password" id="newPassword" name="new_password" placeholder="{{ __('lang.enter_new_password') }}">
      </div>
    </div>
    <div class="form-row">
      <div class="form-group">
        <label for="confirmPassword">{{ __('lang.confirm_new_password') }}</label>
        <input type="password" id="confirmPassword" name="new_password_confirmation" placeholder="{{ __('lang.confirm_new_password') }}">
      </div>
      <div class="form-group blank-spacer"></div>
    </div>
    <div class="form-actions">
      <button type="submit" class="btn btn-primary">{{ __('lang.update_password') }}</button>
    </div>
  </form>
  @endif
</div>

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <script>
    $(document).ready(function() {
          // Tab switching functionality
          $('.profile-tab').on('click', function() {
            // Remove active class from all tabs and content
            $('.profile-tab').removeClass('active');
            $('.profile-tab-content').removeClass('active');
            
            // Add active class to clicked tab and corresponding content
            $(this).addClass('active');
            const tabId = $(this).data('tab');
            $(`#${tabId}Content`).addClass('active');
          });

            // Account form submission
          $('#accountForm').on('submit', function(e) {
              e.preventDefault();
              
              const formData = new FormData(this);
              
              // Convert FormData to object for debugging
              const formDataObj = {};
              formData.forEach((value, key) => formDataObj[key] = value);
             
              
              // JavaScript object instead of PHP array
              const firebaseData = {
                  firstName: formDataObj['first_name'],
                  lastName: formDataObj['last_name'],
                  email: formDataObj['email'],
                  phoneNumber: formDataObj['phone_number'],
                  dateOfBirth: formDataObj['date_of_birth'] || null,
                  gender: formDataObj['gender'] || '',
                  bio: formDataObj['bio'] || '',
              };
              
              // Client-side Firestore update (assuming Firebase is initialized)
              if (firebase && firebase.firestore) {
                  if (firebaseUid) {
                      firebase.firestore().collection('users').doc(firebaseUid).update(firebaseData)
                          .then(() => console.log('Firestore updated successfully'))
                          .catch(error => console.error('Error updating Firestore:', error));
                  }
              }
              
              $.ajax({
                  url: $(this).attr('action'),
                  type: 'POST',
                  data: formData,
                  processData: false,
                  contentType: false,
                  headers: {
                      'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                  },
                  success: function(response) {
                      // alert(response.message);
                      showMessage(response.message, 'success');
                      // Optionally update the UI without reload
                  },
                  error: function(xhr) {
                      const errorMsg = xhr.responseJSON && xhr.responseJSON.message 
                          ? xhr.responseJSON.message 
                          : '{{trans("lang.failed_to_update_profile_please_try_again")}}';
                      alert(errorMsg);
                  }
              });
          });   

      @if($userData['loginType'] === 'email')
        // Security form submission
        $('#securityForm').on('submit', function(e) {
          e.preventDefault();
          
          const formData = new FormData(this);
          
          $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
              'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            success: function(response) {
               showMessage('{{trans("lang.password_updated_successfully")}}', 'success');
              $('#securityForm')[0].reset();
            },
            error: function(xhr) {
              const errorMsg = xhr.responseJSON && xhr.responseJSON.message 
                ? xhr.responseJSON.message 
                : '{{trans("lang.failed_to_update_password")}}';
               showMessage(errorMsg, 'danger');
            }
          });
        });
      @endif
    });
  </script>
