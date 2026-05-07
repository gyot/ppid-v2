import aspectRatio from '@tailwindcss/aspect-ratio';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
    './resources/**/*.vue',
  ],
  theme: {
    extend: {
      colors: {
        brand: {
          blue: '#067ac1',
          yellow: '#f9a703',
          ink: '#0d1b2a',
          slate: '#52637a',
          mist: '#f4f8fc',
          deep: '#072f52',
        },
      },
      fontFamily: {
        sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
        heading: ['Montserrat', 'ui-sans-serif', 'system-ui', 'sans-serif'],
      },
      boxShadow: {
        soft: '0 18px 45px -26px rgba(6, 122, 193, 0.35)',
        panel: '0 14px 38px -24px rgba(15, 23, 42, 0.26)',
      },
      backgroundImage: {
        'hero-glow': 'radial-gradient(circle at top left, rgba(6,122,193,.24), transparent 45%), radial-gradient(circle at bottom right, rgba(249,167,3,.18), transparent 35%)',
      },
    },
  },
  plugins: [
    forms,
    typography,
    aspectRatio,
  ],
};
