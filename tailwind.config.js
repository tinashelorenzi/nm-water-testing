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
        'royal-blue': '#4A6EBE',
        'charcoal-black': '#2C2C2C',
        'water-blue': '#5BA3D4',
        'light-blue': '#87CEEB',
        'success-green': '#28A745',
      },
      fontFamily: {
        'sans': ['Montserrat', 'Open Sans', 'system-ui', 'sans-serif'],
      },
    },
  },
  plugins: [],
}
