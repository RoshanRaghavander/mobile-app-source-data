/**
 * Utility functions for the RideShare application
 */

// Format a date string or timestamp
function formatDate(date, options = {}) {
  if (!date) return '';
  
  const dateObj = typeof date === 'string' ? new Date(date) : date;
  
  // Default options for date formatting
  const defaultOptions = {
    timeFormat: 'short', // 'short', 'medium', 'none'
    dateFormat: 'medium', // 'short', 'medium', 'long', 'full', 'none'
    separator: ', '
  };
  
  // Merge provided options with defaults
  const mergedOptions = { ...defaultOptions, ...options };
  
  const { timeFormat, dateFormat, separator } = mergedOptions;
  
  let formattedString = '';
  
  // Format date part
  if (dateFormat !== 'none') {
    let dateOptions = {};
    
    switch (dateFormat) {
      case 'short':
        dateOptions = { month: 'numeric', day: 'numeric', year: '2-digit' };
        break;
      case 'medium':
        dateOptions = { month: 'short', day: 'numeric', year: 'numeric' };
        break;
      case 'long':
        dateOptions = { month: 'long', day: 'numeric', year: 'numeric' };
        break;
      case 'full':
        dateOptions = { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' };
        break;
    }
    
    formattedString += dateObj.toLocaleDateString(undefined, dateOptions);
  }
  
  // Add separator if both date and time are included
  if (dateFormat !== 'none' && timeFormat !== 'none') {
    formattedString += separator;
  }
  
  // Format time part
  if (timeFormat !== 'none') {
    let timeOptions = {};
    
    switch (timeFormat) {
      case 'short':
        timeOptions = { hour: 'numeric', minute: '2-digit', hour12: true };
        break;
      case 'medium':
        timeOptions = { hour: 'numeric', minute: '2-digit', second: '2-digit', hour12: true };
        break;
    }
    
    formattedString += dateObj.toLocaleTimeString(undefined, timeOptions);
  }
  
  return formattedString;
}

  window.currencySettings = {
    symbol: '₹',
    symbolAtRight: false,
    decimalDigits: 2,
    loaded: false
  };

window.formatCurrency = function(price) {
  const s = window.currencySettings;
  const parsed = parseFloat(price);
  if (isNaN(parsed)) return 'Invalid';

  const isNegative = parsed < 0;
  const absValue = Math.abs(parsed).toFixed(s.decimalDigits ?? 2);

  const formatted = s.symbolAtRight
    ? `${absValue}${s.symbol}`
    : `${s.symbol}${absValue}`;

  return isNegative ? `-${formatted}` : formatted;
};


  db.collection('currency').get().then(snapshot => {
    snapshot.forEach(doc => {
      const data = doc.data();
      if (data.enable === true) {
        window.currencySettings = {
          symbol: data.symbol,
          symbolAtRight: data.symbolAtRight,
          decimalDigits: data.decimalDigits,
          loaded: true
        };
        $('.currency-symbol').html(data.symbol);
      }
    });
  });

// Generate a random ID
function generateId(length = 8) {
  const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
  let result = '';
  
  for (let i = 0; i < length; i++) {
    const randomIndex = Math.floor(Math.random() * characters.length);
    result += characters.charAt(randomIndex);
  }
  
  return result;
}

// Truncate text
function truncateText(text, maxLength = 50) {
  if (!text) return '';
  if (text.length <= maxLength) return text;
  
  return text.substring(0, maxLength) + '...';
}

// Save data to localStorage
function saveToLocalStorage(key, data) {
  try {
    const serializedData = JSON.stringify(data);
    localStorage.setItem(key, serializedData);
    return true;
  } catch (error) {
    console.error('Error saving to localStorage:', error);
    return false;
  }
}

// Get data from localStorage
function getFromLocalStorage(key, defaultValue = null) {
  try {
    const serializedData = localStorage.getItem(key);
    if (serializedData === null) return defaultValue;
    return JSON.parse(serializedData);
  } catch (error) {
    console.error('Error getting from localStorage:', error);
    return defaultValue;
  }
}

// Debounce function for limiting how often a function is called
function debounce(func, wait = 300) {
  let timeout;
  
  return function executedFunction(...args) {
    const later = () => {
      clearTimeout(timeout);
      func(...args);
    };
    
    clearTimeout(timeout);
    timeout = setTimeout(later, wait);
  };
}

// Format a distance in kilometers
function formatDistance(distance) {
  if (distance === undefined || distance === null) return '';
  
  if (distance < 1) {
    // Convert to meters if less than 1 km
    const meters = Math.round(distance * 1000);
    return `${meters} m`;
  } else if (distance < 10) {
    // Show one decimal place for short distances
    return `${distance.toFixed(1)} km`;
  } else {
    // Round to nearest km for longer distances
    return `${Math.round(distance)} km`;
  }
}

// Add event listener with automatic cleanup
function addEventListenerWithCleanup(element, event, handler) {
  if (!element) return () => {}; // Return no-op cleanup if element doesn't exist
  
  element.addEventListener(event, handler);
  
  // Return a cleanup function
  return () => {
    element.removeEventListener(event, handler);
  };
}

// Capitalize first letter of each word
function capitalizeWords(text) {
  if (!text) return '';
  
  return text
    .split(' ')
    .map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase())
    .join(' ');
}

// Handle API errors (for simulated API calls)
function handleApiError(error) {
  console.error('API Error:', error);
  
  // Show user-friendly error notification
  showNotification({
    type: 'error',
    message: 'Something went wrong. Please try again.',
    duration: 5000
  });
  
  // Rethrow for further handling if needed
  throw error;
}

// Show notification (to be implemented with actual UI component)
function showNotification({ type = 'info', message, duration = 3000 }) {
  // This is a placeholder for a real notification system
  console.log(`[${type.toUpperCase()}] ${message}`);
  
  // Here we would typically create and show a notification element
  // For now, we'll use alert for demonstration purposes
  if (type === 'error') {
    alert(`Error: ${message}`);
  }
}

// Export all utility functions
window.utils = {
  formatDate,
  formatCurrency,
  generateId,
  truncateText,
  saveToLocalStorage,
  getFromLocalStorage,
  debounce,
  formatDistance,
  addEventListenerWithCleanup,
  capitalizeWords,
  handleApiError,
  showNotification
};