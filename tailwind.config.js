/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        'office-blue': '#2563eb',
        'office-dark': '#1e293b',
        'office-gray': '#64748b',
        'office-light': '#f8fafc',
        'accent-orange': '#f59e0b',
      },
      fontFamily: {
        'inter': ['Inter', 'sans-serif'],
      }
    },
  },
  plugins: [],
}
