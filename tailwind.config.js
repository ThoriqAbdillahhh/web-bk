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
            sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
        },
            colors: {
                brand: {
                    50:  '#f2fbf9',
                    100: '#e0f5f0',
                    200: '#c2eae2',
                    300: '#93d7ca',
                    400: '#5fbdae',
                    500: '#168b82',
                    600: '#0f9187',
                    700: '#087b74',
                    800: '#075e59',
                    900: '#174846',
            },
        },
    },
},

    plugins: [forms],
};
