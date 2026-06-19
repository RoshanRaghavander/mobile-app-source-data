import defaultTheme from 'tailwindcss/defaultTheme';

/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
    './storage/framework/views/*.php',
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
  ],
  theme: {
    extend: {
      screens: {
        'xs': '450px',
        'xst': { 'min': '0px', 'max': '640px' },
        'xh': { 'min': '0px', 'max': '767px' },
        'xsd': { 'min': '0px', 'max': '450px' },
      },
      zIndex: {
        "60": "60",
        "70": "70",
        "80": "80",
      },
      fontFamily: {
        "client": ["var(--client-font)"],
        "fira": ["'Fira Sans', sans-serif"],
        "public": ["'Public Sans', sans-serif"],
        "awesome": ["'Font Awesome 6 Free'"],
        "lab": ["'Lab'"]
      },
      colors: {
        "heading": "#1F1F39",
        "paragraph": "#6E7191",
        "placeholder": "#A0A3BD",
        "primary": "rgb(var(--primary) / <alpha-value>)",
        "primary-light": "rgb(var(--primary-light) / <alpha-value>)",
        "black": "rgb(var(--black) / <alpha-value>)",
        "negative": "rgb(var(--negative) / <alpha-value>)"
      },
      backgroundImage: {
        "herobg": "linear-gradient(180deg, #FFF0F0 0%, #FFF 100%);"
      },
      boxShadow: {
        "sidebar": "15px 0px 25px 0px rgba(0, 0, 0, 0.08)",
        "sidebar-right": "15px 0px 25px 0px rgb(0 0 0 / 12%)",
        "db-sidebar-left": "0 0.125rem -0.375rem 0 rgb(161 172 184 / 12%)",
        "db-sidebar-right": "0 0.125rem 0.375rem 0 rgb(161 172 184 / 12%)",
        "sidebar-left": "-15px 0px 25px 0px rgb(0 0 0 / 12%)",
        "db-card": "0 2px 6px 0 rgb(67 89 113 / 12%)",
        "mobile-cartBtn": "0px 6px 6px 4px rgb(190 139 139 / 38%), 0 8px 10px -6px rgb(167 27 27)",
        "btn": "0px 8px 16px 0px rgba(23, 31, 70, 0.08)",
        "card": "0px 6px 32px 0px rgba(0, 0, 0, 0.04)",
        "paper": "0px 8px 40px 0px rgba(23, 31, 70, 0.08)",
        "avatar": "0px 6px 10px rgba(207, 0, 6, 0.15))",
        "filter": "0px 8px 16px rgba(23, 31, 70, 0.08)",
        "cookieShadow": '0px 4px 40px 0px rgba(23, 31, 70, 0.16)',
        "drawer-right": "0px -15px 25px 0px rgb(0 0 0 / 15%)",
        "drawer-left": "0px 15px 25px 0px rgb(0 0 0 / 15%)",
      },
      dropShadow: {
        "category": "2px 4px 8px rgba(0, 0, 0, 0.25)",
        "mobile-nav": "0px 4px 32px rgba(0, 0, 0, 0.06)",
      }
    },
  },
  plugins: [],
};
