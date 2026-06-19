/**
 * Profile page functionality for the RideShare application
 */

// DOM Elements
let profileTabs;
let profileTabContents;
let accountForm;
let securityForm;
let vehicleForm;
let preferencesForm;
let addVehicleBtn;
let addPaymentMethodBtn;
let addWithdrawalMethodBtn;
let paymentMethodType;
let withdrawalMethodType;
let addPaymentModal;
let addWithdrawalModal;
let addPaymentSubmitBtn;
let addWithdrawalSubmitBtn;

// Current state
const state = {
  activeTab: 'account'
};

// Function to initialize the page
function initProfilePage() {
  // Get DOM elements
  profileTabs = document.querySelectorAll('.profile-tab');
  profileTabContents = document.querySelectorAll('.profile-tab-content');
  accountForm = document.getElementById('accountForm');
  securityForm = document.getElementById('securityForm');
  vehicleForm = document.getElementById('vehicleForm');
  preferencesForm = document.getElementById('preferencesForm');
  addVehicleBtn = document.getElementById('addVehicleBtn');
  addPaymentMethodBtn = document.getElementById('addPaymentMethodBtn');
  addWithdrawalMethodBtn = document.getElementById('addWithdrawalMethodBtn');
  paymentMethodType = document.getElementById('paymentMethodType');
  withdrawalMethodType = document.getElementById('withdrawalMethodType');
  addPaymentModal = document.getElementById('addPaymentModal');
  addWithdrawalModal = document.getElementById('addWithdrawalModal');
  addPaymentSubmitBtn = document.getElementById('addPaymentSubmitBtn');
  addWithdrawalSubmitBtn = document.getElementById('addWithdrawalSubmitBtn');
  
  // Set up event listeners
  initEventListeners();
  
  // Initialize tabs
  initTabs();
  
  // Check hash for direct tab access
  checkHashForTab();
}

// Function to initialize event listeners
function initEventListeners() {
  // Profile tab clicks
  profileTabs.forEach(tab => {
    tab.addEventListener('click', () => {
      const tabName = tab.getAttribute('data-tab');
      handleTabChange(tabName);
    });
  });

  
  if (securityForm) {
    securityForm.addEventListener('submit', (e) => {
      e.preventDefault();
      handleSecurityFormSubmit();
    });
  }
  
  if (vehicleForm) {
    vehicleForm.addEventListener('submit', (e) => {
      e.preventDefault();
      handleVehicleFormSubmit();
    });
  }
  
  if (preferencesForm) {
    preferencesForm.addEventListener('submit', (e) => {
      e.preventDefault();
      handlePreferencesFormSubmit();
    });
  }
  
  // Add Vehicle button
  if (addVehicleBtn) {
    addVehicleBtn.addEventListener('click', () => {
      // Scroll to vehicle form
      document.getElementById('vehicles').scrollIntoView({
        behavior: 'smooth'
      });
    });
  }
  
  // Add Payment Method button
  if (addPaymentMethodBtn) {
    addPaymentMethodBtn.addEventListener('click', () => {
      openModal(addPaymentModal);
    });
  }
  
  // Add Withdrawal Method button
  if (addWithdrawalMethodBtn) {
    addWithdrawalMethodBtn.addEventListener('click', () => {
      openModal(addWithdrawalModal);
    });
  }
  
  // Payment Method Type change
  if (paymentMethodType) {
    paymentMethodType.addEventListener('change', () => {
      handlePaymentMethodTypeChange();
    });
  }
  
  // Withdrawal Method Type change
  if (withdrawalMethodType) {
    withdrawalMethodType.addEventListener('change', () => {
      handleWithdrawalMethodTypeChange();
    });
  }
  
  // Add Payment Submit button
  if (addPaymentSubmitBtn) {
    addPaymentSubmitBtn.addEventListener('click', (e) => {
      e.preventDefault();
      handleAddPaymentMethod();
    });
  }
  
  // Add Withdrawal Submit button
  if (addWithdrawalSubmitBtn) {
    addWithdrawalSubmitBtn.addEventListener('click', (e) => {
      e.preventDefault();
      handleAddWithdrawalMethod();
    });
  }
  
  // File inputs
  const fileInputs = document.querySelectorAll('.file-input');
  fileInputs.forEach(input => {
    input.addEventListener('change', (e) => {
      handleFileInputChange(e);
    });
  });
  
  
  // Vehicle action buttons
  const vehicleEditButtons = document.querySelectorAll('.vehicle-edit');
  vehicleEditButtons.forEach(button => {
    button.addEventListener('click', (e) => {
      e.stopPropagation();
      const vehicleCard = button.closest('.vehicle-card');
      const vehicleModel = vehicleCard.querySelector('.vehicle-title').textContent;
      handleEditVehicle(vehicleModel);
    });
  });
  
  const vehicleDeleteButtons = document.querySelectorAll('.vehicle-delete');
  vehicleDeleteButtons.forEach(button => {
    button.addEventListener('click', (e) => {
      e.stopPropagation();
      const vehicleCard = button.closest('.vehicle-card');
      const vehicleModel = vehicleCard.querySelector('.vehicle-title').textContent;
      handleDeleteVehicle(vehicleModel);
    });
  });
  
  // Upload buttons
  const uploadButtons = document.querySelectorAll('.upload-btn');
  uploadButtons.forEach(button => {
    button.addEventListener('click', () => {
      handleTabChange('verification');
      document.getElementById('documentType').focus();
    });
  });
}

// Function to handle tab change
function handleTabChange(tabName) {
  // Update active tab
  state.activeTab = tabName;
  
  // Update URL hash
  window.location.hash = tabName;
  
  // Update UI
  profileTabs.forEach(tab => {
    if (tab.getAttribute('data-tab') === tabName) {
      tab.classList.add('active');
    } else {
      tab.classList.remove('active');
    }
  });
     
  profileTabContents.forEach(content => {
    if (content.id === `${tabName}Content`) {
      content.classList.add('active');
    } else {
      content.classList.remove('active');
    }
  });
}

// Function to handle account form submit

// Function to handle security form submit
function handleSecurityFormSubmit() {
  // In a real app, this would be an API call
  // For demo, we'll just show an alert
  
  const currentPassword = document.getElementById('currentPassword').value;
  const newPassword = document.getElementById('newPassword').value;
  const confirmPassword = document.getElementById('confirmPassword').value;
  
  // Validate passwords
  if (!currentPassword) {
    // alert('Please enter your current password.');
    showMessage('Please enter your current password.', 'danger');
    return;
  }
  
  if (!newPassword) {
    // alert('Please enter a new password.');
    showMessage('Please enter a new password.', 'danger');
    return;
  }
  
  if (newPassword !== confirmPassword) {
    // alert('New password and confirm password do not match.');
    showMessage('New password and confirm password do not match.', 'danger');
    return;
  }
  
  // alert('Password updated successfully.');
  showMessage('Password updated successfully.', 'success');
  
  // Clear form
  document.getElementById('currentPassword').value = '';
  document.getElementById('newPassword').value = '';
  document.getElementById('confirmPassword').value = '';
}


// Function to handle vehicle form submit
function handleVehicleFormSubmit() {
  // In a real app, this would be an API call
  // For demo, we'll just show an alert
  
  const vehicleMake = document.getElementById('vehicleMake').value;
  const vehicleModel = document.getElementById('vehicleModel').value;
  const vehicleYear = document.getElementById('vehicleYear').value;
  const vehicleType = document.getElementById('vehicleType').value;
  const licensePlate = document.getElementById('licensePlate').value;
  const vehicleImage = document.getElementById('vehicleImage').value;
  const registrationDoc = document.getElementById('registrationDoc').value;
  
  // Validate inputs
  if (!vehicleMake || !vehicleModel || !vehicleYear || !licensePlate) {
    alert('Please fill in all required fields.');
    return;
  }
  
  if (!vehicleImage) {
    alert('Please upload an image of your vehicle.');
    return;
  }
  
  if (!registrationDoc) {
    alert('Please upload your vehicle registration document.');
    return;
  }
  
  alert(`${vehicleMake} ${vehicleModel} added successfully. It will be verified within 48 hours.`);
  
  // Clear form
  document.getElementById('vehicleMake').value = '';
  document.getElementById('vehicleModel').value = '';
  document.getElementById('vehicleYear').value = '';
  document.getElementById('licensePlate').value = '';
  document.getElementById('vehicleImage').value = '';
  document.getElementById('registrationDoc').value = '';
}

// Function to handle preferences form submit
function handlePreferencesFormSubmit() {
  // In a real app, this would be an API call
  // For demo, we'll just show an alert
  
  // alert(window.lang.travel_preferences_updated_successfully);
}

// Function to handle file input change
function handleFileInputChange(event) {
  const input = event.target;
  const fileName = input.files[0]?.name || 'No file selected';
  
  // Update placeholder text
  const uploadPlaceholder = input.nextElementSibling;
  const placeholderText = uploadPlaceholder.querySelector('span:not(.file-hint)');
  
  if (placeholderText) {
    if (input.files.length > 0) {
      placeholderText.textContent = fileName;
    } else {
      placeholderText.textContent = window.lang.click_or_drag;
    }
  }
}


// Function to open a modal
function openModal(modal) {
  if (!modal) return;
  
  modal.classList.add('active');
  document.body.style.overflow = 'hidden'; // Prevent background scrolling
}

// Function to close a modal
function closeModal(modal) {
  if (!modal) return;
  
  modal.classList.remove('active');
  document.body.style.overflow = ''; // Re-enable scrolling
}

// Function to check hash for tab
function checkHashForTab() {
  // Get hash from URL
  const hash = window.location.hash.substring(1);
  
  // If hash is empty or not a valid tab, use default
  if (!hash || !document.querySelector(`.profile-tab[data-tab="${hash}"]`)) {
    handleTabChange(state.activeTab);
    return;
  }
  
  // Set active tab
  handleTabChange(hash);
}

// Function to initialize tabs
function initTabs() {
  // Set default active tab
  handleTabChange(state.activeTab);
}

// Initialize on DOMContentLoaded
document.addEventListener('DOMContentLoaded', initProfilePage);