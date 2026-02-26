/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./app/Views/**/*.php",
    "./public/assets/js/**/*.js"
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          DEFAULT: '#800000', // Maroon (Base)
          light: '#A01010',
          dark: '#500000',
        },
        secondary: {
          DEFAULT: '#D4AF37', // Gold (Metallic)
          light: '#F4CF57',
          dark: '#AA8C2C',
        },
        neutral: {
          50: '#F9FAFB', // Off-white clean
          900: '#111827', // Rich Black for text
        }
      },
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'sans-serif'], 
        serif: ['"Playfair Display"', 'serif'], 
      }
    },
  },
  plugins: [],
}