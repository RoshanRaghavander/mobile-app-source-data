/**
 * Navigation functionality for the RideShare application
 */

// Function to handle mobile navigation toggle
function initMobileNav() {
  const navbarToggle = document.getElementById('navbarToggle');
  const navbarMenu = document.querySelector('.navbar-menu');
  
  if (navbarToggle && navbarMenu) {
    navbarToggle.addEventListener('click', () => {
      navbarMenu.classList.toggle('active');
      navbarToggle.setAttribute('aria-expanded', 
        navbarMenu.classList.contains('active') ? 'true' : 'false'
      );
    });
    
    // Close menu when clicking outside
    document.addEventListener('click', (event) => {
      if (!navbarMenu.contains(event.target) && !navbarToggle.contains(event.target)) {
        navbarMenu.classList.remove('active');
        navbarToggle.setAttribute('aria-expanded', 'false');
      }
    });
  }
}

// Function to handle language selection
function initLanguageSelector() {
  const LANG_KEY = 'rideshare_language';
  const languageItems = document.querySelectorAll('.dropdown-item[data-lang]');
  
  // Load saved language
  const savedLang = localStorage.getItem(LANG_KEY) || 'en';
  
  // Set active language
  languageItems.forEach(item => {
    item.addEventListener('click', (e) => {
      e.preventDefault();
      const lang = item.getAttribute('data-lang');
      
      // Save selected language
      localStorage.setItem(LANG_KEY, lang);
      
      // In a real app, we would change the UI language here
      console.log(`Language changed to: ${lang}`);
      
      // Reload page to apply language change
      // Commenting out to avoid page reloads in the demo
      // window.location.reload();
    });
    
    // Highlight current language
    if (item.getAttribute('data-lang') === savedLang) {
      item.classList.add('active');
    }
  });
}

// Function to handle scroll behavior
function initScrollBehavior() {
  let lastScrollTop = 0;
  const navbar = document.querySelector('.navbar');
  
  if (!navbar) return;
  
  window.addEventListener('scroll', () => {
    const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
    
    // Add shadow when scrolled
    if (scrollTop > 10) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
    
    // Hide navbar when scrolling down, show when scrolling up
    if (scrollTop > lastScrollTop && scrollTop > 100) {
      // Scrolling down & past header
      navbar.style.transform = 'translateY(-100%)';
    } else {
      // Scrolling up or at top
      navbar.style.transform = 'translateY(0)';
    }
    
    lastScrollTop = scrollTop;
  });
}

// Initialize all navbar functionality
function initNavbar() {
  initMobileNav();
  initLanguageSelector();
  initScrollBehavior();
}

// Initialize on DOMContentLoaded
document.addEventListener('DOMContentLoaded', initNavbar);