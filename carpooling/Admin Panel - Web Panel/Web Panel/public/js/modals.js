/**
 * Modal functionality for the RideShare application
 */

// Keep track of active modals
let activeModals = [];

// Function to open a modal
function openModal(modalId) {
  const modal = document.getElementById(modalId);
  if (!modal) return;
  
  // Add active class to show the modal
  modal.classList.add('active');
  document.body.style.overflow = 'hidden'; // Prevent background scrolling
  
  // Add to active modals array
  if (!activeModals.includes(modalId)) {
    activeModals.push(modalId);
  }
  
  // Focus the first focusable element
  const focusableElements = modal.querySelectorAll('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
  if (focusableElements.length > 0) {
    focusableElements[0].focus();
  }
  
  // Dispatch event
  const event = new CustomEvent('modal:opened', { detail: { modalId } });
  document.dispatchEvent(event);
  
  return modal;
}

// Function to close a modal
function closeModal(modalId) {
  const modal = document.getElementById(modalId);
  if (!modal) return;
  
  // Remove active class to hide the modal
  modal.classList.remove('active');
  
  // Remove from active modals array
  activeModals = activeModals.filter(id => id !== modalId);
  
  // Only enable scrolling if no modals are active
  if (activeModals.length === 0) {
    document.body.style.overflow = '';
  }
  
  // Dispatch event
  const event = new CustomEvent('modal:closed', { detail: { modalId } });
  document.dispatchEvent(event);
  
  return modal;
}

// Function to close all open modals
function closeAllModals() {
  // Make a copy of the array before iterating
  const modalsToClose = [...activeModals];
  
  modalsToClose.forEach(modalId => {
    closeModal(modalId);
  });
}

// Initialize modal functionality
function initModals() {
  // Find all modals
  const modals = document.querySelectorAll('.modal');
  
  modals.forEach(modal => {
    const modalId = modal.id;
    
    // Close button functionality
    const closeButtons = modal.querySelectorAll('.modal-close, .modal-close-btn');
    closeButtons.forEach(button => {
      button.addEventListener('click', () => closeModal(modalId));
    });
    
    // Close on background click
    modal.addEventListener('click', (event) => {
      if (event.target === modal) {
        closeModal(modalId);
      }
    });
    
    // Handle escape key
    modal.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        closeModal(modalId);
      }
    });
  });
  
  // Global escape key handler
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && activeModals.length > 0) {
      closeModal(activeModals[activeModals.length - 1]); // Close the most recent modal
    }
  });
  
  // Find all elements that should open modals
  const modalTriggers = document.querySelectorAll('[data-modal-target]');
  modalTriggers.forEach(trigger => {
    const targetModalId = trigger.getAttribute('data-modal-target');
    
    trigger.addEventListener('click', (event) => {
      event.preventDefault();
      openModal(targetModalId);
    });
  });
}

// Initialize on DOMContentLoaded
document.addEventListener('DOMContentLoaded', initModals);

// Expose modal functions globally
window.modalManager = {
  open: openModal,
  close: closeModal,
  closeAll: closeAllModals
};