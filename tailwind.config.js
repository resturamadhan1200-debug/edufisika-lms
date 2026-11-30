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
                sans: ['Plus Jakarta Sans', 'Figtree', ...defaultTheme.fontFamily.sans],
                display: ['Outfit', 'Plus Jakarta Sans', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    navy: '#173F70',      // Navy Blue (Primary Brand & Headers)
                    sky: '#78A9DF',       // Sky Blue (Action & Highlight)
                    cream: '#F5EFE4',     // Warm Cream (Canvas & Backgrounds)
                    gold: '#E9B65F',      // Soft Gold (High-Conversion CTA & Accent)
                    sage: '#789B91',      // Sage Green (Success, Nature & Tags)

                    // Semantic mappings
                    darkest: '#0D2545',
                    primary: '#173F70',
                    accent: '#78A9DF',
                    secondary: '#789B91',
                    light: '#F5EFE4',
                },
            },
        },
    },

    plugins: [forms],
};
