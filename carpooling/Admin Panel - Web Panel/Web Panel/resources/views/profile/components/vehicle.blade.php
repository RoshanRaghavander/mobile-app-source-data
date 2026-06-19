<style>
  /* Vehicle Form Validation Styles */
  #vehicleForm .form-group {
    margin-bottom: 1rem;
    position: relative;
  }

  #vehicleForm .form-group.is-invalid .invalid-feedback {
    display: block !important;
  }

  #vehicleForm .form-group.is-invalid input,
  #vehicleForm .form-group.is-invalid select,
  #vehicleForm .form-group.is-invalid .file-upload {
    border-color: var(--danger-color, #dc3545) !important;
  }

  #vehicleForm .form-group.is-invalid .file-upload {
    background-color: rgba(220, 53, 69, 0.05);
  }

  #vehicleForm .invalid-feedback {
    display: none;
    color: var(--danger-color, #dc3545);
    font-size: 0.875rem;
    margin-top: 0.375rem;
    margin-bottom: 0.5rem;
    line-height: 1.4;
    width: 100%;
  }

  /* Show validation messages on submit attempt */
  #vehicleForm.was-validated .form-group.is-invalid .invalid-feedback {
    display: block !important;
  }

  /* Image preview validation */
  #vehicleForm .image-previews {
    min-height: 100px;
    margin-top: 0.5rem;
  }

  #vehicleForm .image-previews.has-error {
    border: 1px dashed var(--danger-color, #dc3545);
    background-color: rgba(220, 53, 69, 0.02);
    padding: 0.5rem;
    border-radius: 4px;
  }
</style>

<div class="profile-tab-content" id="vehiclesContent">
    <h2 class="section-title" id="vehicles">{{ __('lang.my_vehicles') }}</h2>
    <div class="vehicles-section">
        <div class="vehicle-list">
            <!-- Vehicles will be loaded dynamically here -->
        </div>
        <button class="btn btn-primary add-vehicle-btn" id="addVehicleBtn">
            {{ __('lang.add_new_vehicle') }}
        </button>
    </div>

    <div class="section-divider"></div>

    <h2 class="section-title" id="vehicleFormTitle">{{ __('lang.add_vehicle') }}</h2>
    <form id="vehicleForm" class="profile-form" novalidate>
        <div class="form-row">
            <div class="form-group">
                <label for="licensePlatNumber">{{ __('lang.license_plate_number') }} <span class="text-danger">*</span></label>
                <input type="text" id="licensePlatNumber" class="form-control" placeholder="{{ __('lang.eg_license_plate') }}" required>
                <div class="invalid-feedback">{{ __('lang.please_enter_license_plate_number') }}</div>
            </div>
            <div class="form-group">
                <label for="vehicleColor">{{ __('lang.vehicle_color') }} <span class="text-danger">*</span></label>
                <input type="text" id="vehicleColor" class="form-control" placeholder="{{ __('lang.eg_vehicle_color') }}" required>
                <div class="invalid-feedback">{{ __('lang.please_enter_vehicle_color') }}</div>
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="vehicleBrand">{{ __('lang.vehicle_brand') }} <span class="text-danger">*</span></label>
                <select id="vehicleBrand" class="form-control" required>
                    <option value="">{{ __('lang.select_brand') }}</option>
                    <!-- Options will be populated dynamically -->
                </select>
                <div class="invalid-feedback">{{ __('lang.please_select_vehicle_brand') }}</div>
            </div>
            <div class="form-group">
                <label for="vehicleModel">{{ __('lang.vehicle_model') }} <span class="text-danger">*</span></label>
                <select id="vehicleModel" class="form-control" required disabled>
                    <option value="">{{ __('lang.select_model') }}</option>
                    <!-- Options will be populated dynamically -->
                </select>
                <div class="invalid-feedback">{{ __('lang.please_select_vehicle_model') }}</div>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="vehicleType">{{ __('lang.vehicle_type') }} <span class="text-danger">*</span></label>
                <select id="vehicleType" class="form-control" required>
                    <option value="">{{ __('lang.select_type') }}</option>
                    <!-- Options will be populated dynamically -->
                </select>
                <div class="invalid-feedback">{{ __('lang.please_select_vehicle_type') }}</div>
            </div>
            <div class="form-group">
                <label for="vehicleRegistrationYear">{{ __('lang.registration_year') }} <span class="text-danger">*</span></label>
                <input type="text" id="vehicleRegistrationYear" class="form-control" placeholder="{{ __('lang.eg_year') }}" required>
                <div class="invalid-feedback">{{ __('lang.please_enter_registration_year') }}</div>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group full-width">
                <label>{{ __('lang.vehicle_images') }} <span class="text-danger">*</span></label>
                <div class="file-upload">
                    <input type="file" id="vehicleImages" accept="image/*" class="file-input" multiple>
                    <div class="upload-placeholder">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h7"></path>
                            <line x1="16" y1="5" x2="22" y2="5"></line>
                            <line x1="19" y1="2" x2="19" y2="8"></line>
                            <circle cx="9" cy="9" r="2"></circle>
                            <path d="M21 15l-3.086-3.086a2 2 0 0 0-2.828 0L6 21"></path>
                        </svg>
                        <span>{{ __('lang.click_or_drag_images') }}</span>
                        <span class="file-hint">{{ __('lang.image_upload_hint') }}</span>
                    </div>
                </div>
                <div class="invalid-feedback" id="imageValidationFeedback">{{ __('lang.image_required') }}</div>
                <div id="imagePreviews" class="image-previews gap-3 d-flex"></div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">{{ __('lang.save') }}</button>
            <button type="button" class="btn btn-secondary" id="cancelEditBtn" style="display: none;">
                {{ __('lang.cancel') }}
            </button>
        </div>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Make sure Firebase is available
    if (typeof firebase === 'undefined') {
        console.error('Firebase not loaded');
        return;
    }

    // Traductions pour JavaScript
    const translations = {
        select_brand: "{{ __('lang.select_brand') }}",
        select_model: "{{ __('lang.select_model') }}",
        select_type: "{{ __('lang.select_type') }}",
        loading_vehicles: "{{ __('lang.loading_vehicles') }}",
        no_vehicles_added: "{{ __('lang.no_vehicles_added') }}",
        error_loading_vehicles: "{{ __('lang.error_loading_vehicles') }}",
        edit_vehicle: "{{ __('lang.edit_vehicle') }}",
        update_vehicle: "{{ __('lang.update_vehicle') }}",
        add_vehicle: "{{ __('lang.add_vehicle') }}",
        delete_vehicle_confirm: "{{ __('lang.confirm_delete_vehicle') }}",
        saving: "{{ __('lang.saving') }}",
        updating: "{{ __('lang.updating') }}",
        vehicle_added_success: "{{ __('lang.vehicle_added_success') }}",
        vehicle_updated_success: "{{ __('lang.vehicle_updated_success') }}",
        fill_required_fields: "{{ __('lang.fill_required_fields') }}",
        error_saving_vehicle: "{{ __('lang.error_saving_vehicle') }}",
        remove_image_confirm: "{{ __('lang.confirm_remove_image') }}",
        error_removing_image: "{{ __('lang.error_removing_image') }}",
        image_required: "{{ __('lang.image_required') }}",
        please_enter_license_plate_number: "{{ __('lang.please_enter_license_plate_number') }}",
        please_enter_vehicle_color: "{{ __('lang.please_enter_vehicle_color') }}",
        please_select_vehicle_brand: "{{ __('lang.please_select_vehicle_brand') }}",
        please_select_vehicle_model: "{{ __('lang.please_select_vehicle_model') }}",
        please_select_vehicle_type: "{{ __('lang.please_select_vehicle_type') }}",
        please_enter_registration_year: "{{ __('lang.please_enter_registration_year') }}",
    };

    // Firebase collections
    const vehiclesCollection = firebase.firestore().collection('user_vehicle_information');
    const brandsCollection = firebase.firestore().collection('vehicle_brand');
    const modelsCollection = firebase.firestore().collection('vehicle_model');
    const typesCollection = firebase.firestore().collection('vehicle_type');
    
    // DOM elements
    const $vehicleForm = $('#vehicleForm');
    const $vehicleList = $('.vehicle-list');
    const $addVehicleBtn = $('#addVehicleBtn');
    const $cancelEditBtn = $('#cancelEditBtn');
    
    // Current editing vehicle ID
    let editingVehicleId = null;
    let currentImageUrls = [];
    let selectedFiles = []; // Store selected files here
    
    // Initialize the form
    function initVehicleForm() {
        populateBrands();
        populateTypes();
        setupImageUpload();
    }
    
  
    
    // Populate brands dropdown
    function populateBrands() {
        brandsCollection.where('enable', '==', true).get()
            .then((querySnapshot) => {
                const $brandSelect = $('#vehicleBrand');
                $brandSelect.empty().append(`<option value="">${translations.select_brand}</option>`);

                querySnapshot.forEach((doc) => {
                    const brand = { id: doc.id, ...doc.data() };
                    $brandSelect.append(`<option value='${JSON.stringify(brand)}'>${brand.name}</option>`);
                });
                
                // When brand changes, populate models
                $brandSelect.off('change').on('change', function() {
                    const $modelSelect = $('#vehicleModel');
                    $modelSelect.empty().append(`<option value="">${translations.select_model}</option>`).prop('disabled', true);
                    
                    const selectedBrand = $(this).val() ? JSON.parse($(this).val()) : null;
                    if (!selectedBrand || !selectedBrand.id) return;
                    
                    modelsCollection.where('brandId', '==', selectedBrand.id)
                        .where('enable', '==', true)
                        .get()
                        .then((querySnapshot) => {
                            querySnapshot.forEach((doc) => {
                                const model = { id: doc.id, ...doc.data() };
                                $modelSelect.append(`<option value='${JSON.stringify(model)}'>${model.name}</option>`);
                            });
                            $modelSelect.prop('disabled', false);
                        })
                        .catch((error) => {
                            console.error('Error loading models:', error);
                        });
                });
            })
            .catch((error) => {
                console.error('Error loading brands:', error);
            });
    }
    
    // Populate types dropdown
    function populateTypes() {
        typesCollection.where('enable', '==', true).get()
            .then((querySnapshot) => {
                const $typeSelect = $('#vehicleType');
                $typeSelect.empty().append(`<option value="">${translations.select_type}</option>`);
                
                querySnapshot.forEach((doc) => {
                    const type = { id: doc.id, ...doc.data() };
                    $typeSelect.append(`<option value='${JSON.stringify(type)}'>${type.name}</option>`);
                });
            })
            .catch((error) => {
                console.error('Error loading types:', error);
            });
    }
    
    // Setup image upload preview
    function setupImageUpload() {
        // Reset selected files
        selectedFiles = [];
        
        // Handle file selection
        $('#vehicleImages').off('change').on('change', function(e) {
            const newFiles = Array.from(e.target.files);
            
            // Add new files to our collection
            newFiles.forEach(newFile => {
                // Check for duplicates (by name and size)
                const isDuplicate = selectedFiles.some(existingFile => 
                    existingFile.name === newFile.name && existingFile.size === newFile.size
                );
                
                if (!isDuplicate) {
                    selectedFiles.push(newFile);
                }
            });
            
            // Update the file input with all selected files
            updateFileInput(selectedFiles);
            
            // Show previews
            updatePreviews(selectedFiles);
            
            // Reset the file input so the same file can be selected again
            this.value = '';
        });
        
        // Function to update file input with all files
        function updateFileInput(files) {
            const dataTransfer = new DataTransfer();
            files.forEach(file => dataTransfer.items.add(file));
            $('#vehicleImages')[0].files = dataTransfer.files;
        }
        
        // Function to update previews
        function updatePreviews(files) {
            const $previews = $('#imagePreviews');
            
            // Remove only new image previews (not existing ones)
            $previews.find('.new-image-preview').remove();
            
            files.forEach((file, index) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    $previews.append(`
                        <div class="image-preview new-image-preview w-25" data-file-name="${file.name}" data-file-index="${index}">
                             <button type="button" class="btn btn-icon remove-new-image" data-file-name="${file.name}" style="float: right;position: absolute;right: 10px;top: 10px;">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <line x1="18" y1="6" x2="6" y2="18"></line>
                                    <line x1="6" y1="6" x2="18" y2="18"></line>
                                </svg>
                            </button>
                            <img src="${e.target.result}" alt="Preview">
                           
                        </div>
                    `);
                };
                reader.readAsDataURL(file);
            });
        }
        
        // Remove new image preview
        $('#imagePreviews').off('click', '.remove-new-image').on('click', '.remove-new-image', function() {
            const fileName = $(this).data('file-name');
            
            // Remove from selectedFiles array
            selectedFiles = selectedFiles.filter(file => file.name !== fileName);
            
            // Update file input
            updateFileInput(selectedFiles);
            
            // Remove the preview
            $(this).closest('.image-preview').remove();
        });
    }
    
    // Function to render a vehicle card
    function renderVehicleCard(vehicle) {
        // Get first image or placeholder
        const firstImage = vehicle.vehicleImages && vehicle.vehicleImages.length > 0 
            ? vehicle.vehicleImages[0] 
            : 'https://images.pexels.com/photos/170811/pexels-photo-170811.jpeg?auto=compress&cs=tinysrgb&w=800';
        
        return `
            <div class="vehicle-card" data-id="${vehicle.id}">
                <div class="vehicle-image">
                    <img src="${firstImage}" alt="${vehicle.vehicleBrand.name} ${vehicle.vehicleModel.name}">
                </div>
                <div class="vehicle-details">
                    <h3 class="vehicle-title">${vehicle.vehicleBrand.name} ${vehicle.vehicleModel.name}</h3>
                    <div class="vehicle-specs">
                        <span class="vehicle-spec">
                            <i class="fa fa-car mr-1"></i>
                            ${vehicle.vehicleType.name}
                        </span>
                        <span class="vehicle-spec">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <path d="M12 16v-4"></path>
                                <path d="M12 8h.01"></path>
                            </svg>
                            ${vehicle.licensePlatNumber}
                        </span>
                        <span class="vehicle-spec">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="3" y="4" width="18" height="16" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            ${vehicle.vehicleRegistrationYear}
                        </span>
                    </div>
                </div>
                <div class="vehicle-actions">
                    <button class="btn btn-icon vehicle-edit" aria-label="Edit vehicle">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"></path>
                            <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"></path>
                        </svg>
                    </button>
                    <button class="btn btn-icon vehicle-delete" aria-label="Delete vehicle">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <polyline points="3 6 5 6 21 6"></polyline>
                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                            <line x1="10" y1="11" x2="10" y2="17"></line>
                            <line x1="14" y1="11" x2="14" y2="17"></line>
                        </svg>
                    </button>
                </div>
            </div>
        `;
    }
    
    // Function to load vehicles for the current user
    function loadVehicles() {
        $vehicleList.empty().html(`<p class="loading">${translations.loading_vehicles}</p>`);
        
        vehiclesCollection.where('userId', '==', firebaseUid).get()
            .then((querySnapshot) => {
                $vehicleList.empty();
                if (querySnapshot.empty) {
                    $vehicleList.html(`<p class="no-vehicles">${translations.no_vehicles_added}</p>`);
                    return;
                }
                
                querySnapshot.forEach((doc) => {
                    const vehicle = {
                        id: doc.id,
                        ...doc.data()
                    };
                    $vehicleList.append(renderVehicleCard(vehicle));
                });
                
                // Attach event handlers to the newly created elements
                attachVehicleEventHandlers();
            })
            .catch((error) => {
                console.error('Error loading vehicles:', error);
                $vehicleList.html(`<p class="error">${translations.error_loading_vehicles}</p>`);
            });
    }
    
    // Function to attach event handlers to vehicle cards
    function attachVehicleEventHandlers() {
        // First, remove any existing event handlers to prevent duplicates
        $('.vehicle-edit').off('click');
        $('.vehicle-delete').off('click');
        
        // Edit vehicle button
        $('.vehicle-edit').on('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            const $card = $(this).closest('.vehicle-card');
            const vehicleId = $card.data('id');
            
            vehiclesCollection.doc(vehicleId).get()
                .then((doc) => {
                    if (doc.exists) {
                        const vehicle = doc.data();
                        editingVehicleId = vehicleId;
                       
                        
                        // CRITICAL FIX: Store the current image URLs properly
                        currentImageUrls = vehicle.vehicleImages || [];
                       
                        
                        // Fill the form with vehicle data
                        $('#licensePlatNumber').val(vehicle.licensePlatNumber);
                        $('#vehicleColor').val(vehicle.vehicleColor);
                        $('#vehicleRegistrationYear').val(vehicle.vehicleRegistrationYear);
                        
                        // Clear the file input and selected files
                        $('#vehicleImages').val('');
                        selectedFiles = [];
                        
                        // Select brand
                        const $brandSelect = $('#vehicleBrand');
                        let brandFound = false;
                        
                        $brandSelect.find('option').each(function() {
                            try {
                                const optionValue = $(this).val();
                                if (optionValue) {
                                    const brandData = JSON.parse(optionValue);
                                    if (brandData.id === vehicle.vehicleBrand.id) {
                                        $(this).prop('selected', true);
                                        brandFound = true;
                                        return false; // break the loop
                                    }
                                }
                            } catch (e) {
                                // Skip invalid JSON
                            }
                        });
                        
                        if (brandFound) {
                            // Trigger change to load models
                            $brandSelect.trigger('change');
                            
                            // Wait for models to load and then select the correct model
                            setTimeout(() => {
                                const $modelSelect = $('#vehicleModel');
                                $modelSelect.find('option').each(function() {
                                    try {
                                        const optionValue = $(this).val();
                                        if (optionValue) {
                                            const modelData = JSON.parse(optionValue);
                                            if (modelData.id === vehicle.vehicleModel.id) {
                                                $(this).prop('selected', true);
                                                return false; // break the loop
                                            }
                                        }
                                    } catch (e) {
                                        // Skip invalid JSON
                                    }
                                });
                            }, 500);
                        }
                        
                        // Select type
                        const $typeSelect = $('#vehicleType');
                        $typeSelect.find('option').each(function() {
                            try {
                                const optionValue = $(this).val();
                                if (optionValue) {
                                    const typeData = JSON.parse(optionValue);
                                    if (typeData.id === vehicle.vehicleType.id) {
                                        $(this).prop('selected', true);
                                        return false; // break the loop
                                    }
                                }
                            } catch (e) {
                                // Skip invalid JSON
                            }
                        });
                        
                        // Show existing images
                        const $previews = $('#imagePreviews');
                        $previews.empty();
                        
                        if (currentImageUrls.length > 0) {
                            currentImageUrls.forEach((url, index) => {
                                $previews.append(`
                                    <div class="image-preview existing-image w-25" data-image-index="${index}">
                                        <button type="button" class="btn btn-icon remove-existing-image" data-url="${url}" style="float: right;position: absolute;right: 10px;top: 10px;">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                                <line x1="6" y1="6" x2="18" y2="18"></line>
                                            </svg>
                                        </button>
                                        <img src="${url}" alt="Preview">
                                        
                                    </div>
                                `);
                            });
                        }
                        
                        // Change form title and button text
                        $('#vehicleFormTitle').text(translations.edit_vehicle);
                        $vehicleForm.find('button[type="submit"]').text(translations.update_vehicle);
                        $cancelEditBtn.show();
                        
                        // Scroll to form
                        $('html, body').animate({
                            scrollTop: $vehicleForm.offset().top - 20
                        }, 500);
                    }
                })
                .catch((error) => {
                    console.error('Error getting vehicle:', error);
                  
                });
        });
        
        // Delete vehicle button
        $('.vehicle-delete').on('click', function() {
            const $card = $(this).closest('.vehicle-card');
            const vehicleId = $card.data('id');
            
            if (confirm(translations.delete_vehicle_confirm)) {
                vehiclesCollection.doc(vehicleId).delete()
                    .then(() => {
                        $card.remove();
                        if ($vehicleList.children().length === 0) {
                            $vehicleList.html(`<p class="no-vehicles">${translations.no_vehicles_added}</p>`);
                        }
                        showMessage('{{trans("lang.vehicle_deleted_successfully")}}', 'success');
                    })
                    .catch((error) => {
                        console.error('Error deleting vehicle:', error);
                         showMessage('{{trans("lang.error_deleting_vehicle")}}', 'error');
                    });
            }
        });
    }
    
    // Function to upload files to Firebase Storage
    async function uploadFiles(files, pathPrefix) {
        const uploadPromises = [];
        
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            const filePath = `${pathPrefix}/${Date.now()}_${file.name}`;
            const storageRef = firebase.storage().ref();
            const fileRef = storageRef.child(filePath);
            
            uploadPromises.push(
                fileRef.put(file).then(snapshot => snapshot.ref.getDownloadURL())
            );
        }
        
        return Promise.all(uploadPromises);
    }
    
    // Function to delete files from Firebase Storage
    function deleteFile(url) {
        const storageRef = firebase.storage().refFromURL(url);
        return storageRef.delete();
    }
    
    // Image validation function
    function validateImages() {
        const hasNewImages = selectedFiles.length > 0;
        const hasExistingImages = currentImageUrls.length > 0;
        
       
        
        // For new vehicles: require at least one image
        if (!editingVehicleId && !hasNewImages) {
             showMessage('{{trans("lang.image_required")}}', 'danger');
            return false;
        }
        
        // For editing vehicles: require at least one image (either existing or new)
        if (editingVehicleId && !hasExistingImages && !hasNewImages) {
            showMessage('{{trans("lang.image_required")}}', 'danger');
            return false;
        }
        
        return true;
    }
    
    // Form submission handler   
    $vehicleForm.off('submit').on('submit', async function(e) {
        e.preventDefault();
        e.stopPropagation();
        
      
        
        // Validate form first
        if (!validateVehicleForm()) {
            return;
        }
        
        // Get form values
        const licensePlatNumber = $('#licensePlatNumber').val().trim();
        const vehicleColor = $('#vehicleColor').val().trim();
        const vehicleRegistrationYear = $('#vehicleRegistrationYear').val().trim();
        
        // Get selected brand, model, and type objects
        let selectedBrand = null;
        let selectedModel = null;
        let selectedType = null;
        
        try {
            selectedBrand = $('#vehicleBrand').val() ? JSON.parse($('#vehicleBrand').val()) : null;
            selectedModel = $('#vehicleModel').val() ? JSON.parse($('#vehicleModel').val()) : null;
            selectedType = $('#vehicleType').val() ? JSON.parse($('#vehicleType').val()) : null;
        } catch (e) {
            console.error('Error parsing selected values:', e);
            showMessage('{{trans("lang.fill_required_fields")}}', 'danger');
            return;
        }
        
        // Double-check validation
        if (!licensePlatNumber || !vehicleColor || !vehicleRegistrationYear || 
            !selectedBrand || !selectedBrand.id || !selectedModel || !selectedModel.id || !selectedType || !selectedType.id) {
            showMessage('{{trans("lang.fill_required_fields")}}', 'danger');
            return;
        }

        try {
            // Disable submit button
            const $submitBtn = $vehicleForm.find('button[type="submit"]');
            $submitBtn.prop('disabled', true).text(editingVehicleId ? translations.updating : translations.saving);
            
            // Prepare vehicle data
            const vehicleData = {
                userId: firebaseUid,
                licensePlatNumber: licensePlatNumber,
                vehicleColor: vehicleColor,
                vehicleRegistrationYear: vehicleRegistrationYear,
                vehicleBrand: selectedBrand,
                vehicleModel: selectedModel,
                vehicleType: selectedType,
                updatedAt: firebase.firestore.FieldValue.serverTimestamp()
            };
            
          
            
            if (selectedFiles.length > 0) {
                const newImageUrls = await uploadFiles(selectedFiles, `vehicles/${firebaseUid}/images`);
              
                vehicleData.vehicleImages = [...currentImageUrls, ...newImageUrls];
            } else {
                vehicleData.vehicleImages = currentImageUrls;
            }
          
            
            const isUpdate = editingVehicleId !== null;
            const vehicleId = editingVehicleId;
            
            if (isUpdate) {
                await vehiclesCollection.doc(vehicleId).update(vehicleData);
              
            } else {
                vehicleData.createdAt = firebase.firestore.FieldValue.serverTimestamp();
                const docRef = await vehiclesCollection.add(vehicleData);
             
            }
            
            // Reset form
            resetVehicleForm();
            
            // Reload vehicles
            await loadVehicles();
            
            // Show success message
            const successMessage = isUpdate ? translations.vehicle_updated_success : translations.vehicle_added_success;
            showMessage(successMessage, 'success');
            
        } catch (error) {
            console.error('Error saving vehicle:', error);
            showMessage(translations.error_saving_vehicle + ': ' + error.message, 'danger');
        } finally {
            const $submitBtn = $vehicleForm.find('button[type="submit"]');
            $submitBtn.prop('disabled', false).text(editingVehicleId ? translations.update_vehicle : translations.add_vehicle);
        }
    });
    
    
    // Cancel edit button
    $cancelEditBtn.off('click').on('click', function() {
        resetVehicleForm();
    });    
   
    function resetVehicleForm() {
        $vehicleForm[0].reset();
        $vehicleForm.removeClass('was-validated');
        $('.form-group').removeClass('is-invalid');
        $('#imagePreviews').empty().removeClass('has-error');
        $('#imageValidationFeedback').hide();
        
        $('#vehicleModel').empty().append(`<option value="">${translations.select_model}</option>`).prop('disabled', true);
        
        // Reset the file input and selected files
        $('#vehicleImages').val('');
        selectedFiles = [];
        
        editingVehicleId = null;
        currentImageUrls = [];
        $('#vehicleFormTitle').text(translations.add_vehicle);
        $vehicleForm.find('button[type="submit"]').text(translations.add_vehicle);
        $cancelEditBtn.hide();
    }
    
    // Remove existing image
    $('#imagePreviews').off('click', '.remove-existing-image').on('click', '.remove-existing-image', async function() {
        const imageUrl = $(this).data('url');
        
        if (confirm(translations.remove_image_confirm)) {
            try {
                // Remove from Firebase Storage
                await deleteFile(imageUrl);
                
                // Remove from currentImageUrls array
                currentImageUrls = currentImageUrls.filter(url => url !== imageUrl);
                
                // Update preview
                $(this).closest('.image-preview').remove();
                
            } catch (error) {
                console.error('Error removing image:', error);
                showMessage(translations.error_removing_image, 'danger');
            }
        }
    });
    
    // Add vehicle button click handler
    $addVehicleBtn.off('click').on('click', function() {
        resetVehicleForm();
        $('html, body').animate({
            scrollTop: $vehicleForm.offset().top - 20
        }, 500);
    });
    
    // Initialize the form and load vehicles
    initVehicleForm();
    loadVehicles();

    function validateVehicleForm() {
        let isValid = true;
        let firstInvalidField = null;
        
        // Remove all previous validation states
        $('.form-group').removeClass('is-invalid');
        $('#vehicleForm').removeClass('was-validated');
        $('#imagePreviews').removeClass('has-error');
        
        // Validate license plate
        const $licensePlate = $('#licensePlatNumber');
        if (!$licensePlate.val().trim()) {
            $licensePlate.closest('.form-group').addClass('is-invalid');
            isValid = false;
            if (!firstInvalidField) firstInvalidField = $licensePlate;
        }
        
        // Validate color
        const $vehicleColor = $('#vehicleColor');
        if (!$vehicleColor.val().trim()) {
            $vehicleColor.closest('.form-group').addClass('is-invalid');
            isValid = false;
            if (!firstInvalidField) firstInvalidField = $vehicleColor;
        }
        
        // Validate brand
        const $vehicleBrand = $('#vehicleBrand');
        if (!$vehicleBrand.val()) {
            $vehicleBrand.closest('.form-group').addClass('is-invalid');
            isValid = false;
            if (!firstInvalidField) firstInvalidField = $vehicleBrand;
        }
        
        // Validate model
        const $vehicleModel = $('#vehicleModel');
        if (!$vehicleModel.val() || $vehicleModel.prop('disabled')) {
            $vehicleModel.closest('.form-group').addClass('is-invalid');
            isValid = false;
            if (!firstInvalidField) firstInvalidField = $vehicleModel;
        }
        
        // Validate type
        const $vehicleType = $('#vehicleType');
        if (!$vehicleType.val()) {
            $vehicleType.closest('.form-group').addClass('is-invalid');
            isValid = false;
            if (!firstInvalidField) firstInvalidField = $vehicleType;
        }
        
        // Validate registration year
        const $regYear = $('#vehicleRegistrationYear');
        if (!$regYear.val().trim()) {
            $regYear.closest('.form-group').addClass('is-invalid');
            isValid = false;
            if (!firstInvalidField) firstInvalidField = $regYear;
        }
        
        // Validate images
        const hasNewImages = selectedFiles.length > 0;
        const hasExistingImages = currentImageUrls.length > 0;
        
        if (!editingVehicleId && !hasNewImages) {
            // New vehicle - needs at least one image
            $('#imageValidationFeedback').show();
            $('#imagePreviews').addClass('has-error');
            isValid = false;
            if (!firstInvalidField) firstInvalidField = $('#vehicleImages');
        } else if (editingVehicleId && !hasExistingImages && !hasNewImages) {
            // Edit mode - needs at least one image
            $('#imageValidationFeedback').show();
            $('#imagePreviews').addClass('has-error');
            isValid = false;
            if (!firstInvalidField) firstInvalidField = $('#vehicleImages');
        } else {
            $('#imageValidationFeedback').hide();
            $('#imagePreviews').removeClass('has-error');
        }
        
        // Add was-validated class to show validation styles
        $('#vehicleForm').addClass('was-validated');
        
        return isValid;
    }
});


</script>
