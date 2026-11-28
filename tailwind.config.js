import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                brand: {
                    50: '#E3F8FA',
                    100: '#DBFDFD',
                    200: '#B1E2FA',
                    300: '#75D4E9',
                    400: '#14BAD1',
                    500: '#049CB0',
                    600: '#087C8F',
                    700: '#075F6D',
                    800: '#04424C',
                    900: '#032F35',
                },
                azure: '#00d2ff',
                royal: '#3a7bd5',
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            backgroundImage: {
                'brand-gradient': 'linear-gradient(120deg, #00d2ff 0%, #14BAD1 45%, #3a7bd5 100%)',
                'deep-gradient': 'linear-gradient(135deg, #032F35 0%, #049CB0 100%)',
            },
            boxShadow: {
                glow: '0 20px 60px -20px rgba(4, 156, 176, 0.55)',
            },
        },
    },

    plugins: [forms],
};
