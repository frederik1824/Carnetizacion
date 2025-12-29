const defaultTheme = require('tailwindcss/defaultTheme');

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', 'sans-serif', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                slate: {
                    50: '#f8fafc',
                    // ... other slate shades are default
                },
                // Extending default pallette confirmation
            },
        },
    },

    plugins: [require('@tailwindcss/forms')],
    darkMode: 'class',
};
