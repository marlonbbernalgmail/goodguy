const defaultTheme = require('tailwindcss/defaultTheme');

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        "./node_modules/flowbite/**/*.js"
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
        fontSize: {
            sm: ['20px', '26px'],
            base: ['26px', '30px'],
            lg: ['30px', '36px'],
            xl: ['24px', '32px'],
        }
    },

    plugins: [require('@tailwindcss/forms'),require('daisyui'),require('flowbite/plugin')],
};
