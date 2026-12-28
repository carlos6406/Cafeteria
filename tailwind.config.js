/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    './public/**/*.php',
    './views/**/*.php',
    './src/**/*.php',
  ],
  theme: {
    extend: {
      colors: {
        espresso: {
          50: '#faf6f1',
          100: '#f3ebe0',
          200: '#e6d6c3',
          300: '#d4ba9d',
          400: '#bd9672',
          500: '#a3754e',
          600: '#8a5d3b',
          700: '#6e472d',
          800: '#4a2c20',
          900: '#2d1c15',
          950: '#1c120d',
        },
        caramel: {
          50: '#fdf7f2',
          100: '#f9ebdf',
          200: '#f1d3ba',
          300: '#e5b48c',
          400: '#d4905d',
          500: '#b07142',
          600: '#935a31',
          700: '#764526',
          800: '#5e3721',
          900: '#4d2d1c',
        },
        cream: '#faf6f1',
        latte: '#f3ebe0',
        sand: '#e5d9cb',
        ink: '#241812',
        sage: '#3f624d',
        primary: 'var(--color-primary, #4a2c20)',
        accent: 'var(--color-accent, #b07142)',
      },
      fontFamily: {
        display: ['"Playfair Display"', 'Georgia', 'ui-serif', 'serif'],
        serif: ['"Playfair Display"', 'Georgia', 'ui-serif', 'serif'],
        sans: ['"DM Sans"', 'ui-sans-serif', 'system-ui', 'Segoe UI', 'sans-serif'],
      },
      boxShadow: {
        soft: '0 12px 32px -12px rgba(74, 44, 32, 0.28)',
        card: '0 16px 40px -24px rgba(45, 28, 21, 0.22)',
        warm: '0 22px 55px -20px rgba(74, 44, 32, 0.25)',
      },
      borderRadius: {
        '4xl': '2rem',
      },
    },
  },
  plugins: [],
};
