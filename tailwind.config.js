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
            backgroundImage: {
                // วาง URL ที่ถูกต้องตรงนี้
                'carbon-pattern': "url('https://img.freepik.com/free-vector/abstract-dark-grey-carbon-fiber-background_1159-22588.jpg')",
            }
        },
    },


    plugins: [forms],
};
