/**
 * Theme handling functionality for the RideShare application
 */

// Theme key for localStorage
const THEME_KEY = 'rideshare_theme';

// Available themes
const THEMES = {
  LIGHT: 'light',
  DARK: 'dark'
};

// Function to get the current theme
function getCurrentTheme() {
  // Check localStorage first
  const savedTheme = localStorage.getItem(THEME_KEY);
  if (savedTheme) {
    return savedTheme;
  }
  
  // Check for user's system preference
  if (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
    return THEMES.DARK;
  }
  
  // Default to light theme
  return THEMES.LIGHT;
}

// Function to set theme
function setTheme(theme) {
  // Validate theme
  if (theme !== THEMES.LIGHT && theme !== THEMES.DARK) {
    console.error('Invalid theme:', theme);
    return;
  }
  
  // Set data-theme attribute on document
  document.documentElement.setAttribute('data-theme', theme);
  
  // Save to localStorage
  localStorage.setItem(THEME_KEY, theme);
  
  // Update UI if needed
  updateThemeUI(theme);
}

// Function to toggle between light and dark themes
function toggleTheme() {
  const currentTheme = getCurrentTheme();
  const newTheme = currentTheme === THEMES.LIGHT ? THEMES.DARK : THEMES.LIGHT;
  
  setTheme(newTheme);
  return newTheme;
}

// Function to update theme-related UI elements
function updateThemeUI(theme) {
  // Theme switch state could be updated here if it's a checkbox
  
  // Additional theme-specific UI adjustments can be done here
}

// Initialize theme on page load
function initTheme() {
  const currentTheme = getCurrentTheme();
  setTheme(currentTheme);
  
  // Set up event listeners for theme toggle buttons
  const themeToggleButton = document.getElementById('themeToggle');
  if (themeToggleButton) {
    themeToggleButton.addEventListener('click', () => {
      toggleTheme();
    });
  }
  
  // Listen for system theme changes
  if (window.matchMedia) {
    window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
      if (!localStorage.getItem(THEME_KEY)) {
        // Only auto-switch if user hasn't manually selected a theme
        setTheme(e.matches ? THEMES.DARK : THEMES.LIGHT);
      }
    });
  }
}

// Initialize theme on DOMContentLoaded
document.addEventListener('DOMContentLoaded', initTheme);

// Export theme functions
window.themeManager = {
  getCurrentTheme,
  setTheme,
  toggleTheme
};