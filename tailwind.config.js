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
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                gold: {
                    400: '#E6C65C',
                    500: '#D4AF37',
                    600: '#B8962E',
                },
                success: {
                    DEFAULT: '#3FA34D',
                    bg: '#E8F5E9',
                    border: '#A5D6A7',
                },
                danger: {
                    DEFAULT: '#C0392B',
                    bg: '#FDECEA',
                    border: '#F5B7B1',
                },
                warning: {
                    DEFAULT: '#D4AF37',
                    bg: '#FFF8E1',
                    border: '#F0D98A',
                },
                gray: {
                    50: '#F9FAFB',
                    100: '#F3F4F6',
                    200: '#E5E7EB',
                    600: '#4B5563',
                    900: '#111827',
                },
            },
        },
    },

    plugins: [forms],
};
