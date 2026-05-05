import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/views/partials/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                // Legacy Noir/Gold (Keeping for safety but will transition)
                noir: '#050505',
                'noir-soft': '#0A0A0A',
                gold: '#D4AF37',
                'gold-light': '#F9E29C',
                
                // New Emerald Luxury Palette
                emerald: {
                    50: '#f1f8f6',
                    100: '#dcece7',
                    200: '#bbd9d0',
                    300: '#8fbcaf',
                    400: '#5e9988',
                    500: '#278469', // Primary Brand Color
                    600: '#326c5a',
                    700: '#2a574a',
                    800: '#25473d',
                    900: '#213c34',
                },
                ivory: {
                    50: '#ffffff',
                    100: '#fdfcf8', // Main Background
                    200: '#f7f4ea',
                    300: '#ede8d5',
                    400: '#dbd1b4',
                },
                charcoal: '#1A1A1A',
            },
            fontFamily: {
                'serif': ['"Cormorant Garamond"', '"Playfair Display"', 'serif'],
                'sans': ['"Inter"', 'sans-serif'],
                'display': ['"Montserrat"', 'sans-serif'],
            },
            borderRadius: {
                'premium': '40px',
                'soft': '16px',
            },
            boxShadow: {
                'luxury': '0 20px 40px -15px rgba(39, 132, 105, 0.1)',
                'glass': '0 8px 32px 0 rgba(31, 38, 135, 0.07)',
            },
            animation: {
                'float': 'float 6s ease-in-out infinite',
                'reveal': 'reveal 1.2s cubic-bezier(0.77, 0, 0.175, 1) forwards',
                'fade-in-up': 'fadeInUp 0.8s ease-out forwards',
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-15px)' },
                },
                reveal: {
                    '0%': { transform: 'translateY(100%)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                },
                fadeInUp: {
                    '0%': { transform: 'translateY(20px)', opacity: '0' },
                    '100%': { transform: 'translateY(0)', opacity: '1' },
                }
            }
        },
    },

    plugins: [forms],
};
