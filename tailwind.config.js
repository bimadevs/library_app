import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

const pine = {
    50: '#eef6f0',
    100: '#dcece1',
    200: '#bad9c6',
    300: '#94c1a7',
    400: '#66a886',
    500: '#3b8263',
    600: '#297558',
    700: '#245e49',
    800: '#1a4737',
    900: '#14382b',
    950: '#102a21',
};

const neutral = {
    50: '#f4f6f2',
    100: '#edf0eb',
    200: '#dde5dd',
    300: '#c7d2c9',
    400: '#738379',
    500: '#5c7064',
    600: '#52665b',
    700: '#3a5045',
    800: '#263e32',
    900: '#172a22',
    950: '#102018',
};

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
                sans: ['Onest', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: pine,
                indigo: pine,
                slate: neutral,
                gray: neutral,
                secondary: defaultTheme.colors.teal,
                danger: defaultTheme.colors.rose,
                success: defaultTheme.colors.emerald,
                warning: defaultTheme.colors.amber,
            },
            boxShadow: {
                'soft': '0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -1px rgba(0, 0, 0, 0.02)',
            }
        },
    },

    plugins: [forms],
};
