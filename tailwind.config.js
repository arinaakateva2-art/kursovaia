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
                serif: ['"Playfair Display"', 'serif'], 
            },
            colors: {
                cream: '#F9F3E5',
                'dusty-pink': '#B08A7F',
                peach: '#FFE8D6',
                chocolate: '#654D43',
                'olive-beige': '#C7C2AF',
            }
        },
    },

    plugins: [forms],
};