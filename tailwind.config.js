import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['DM Sans', ...defaultTheme.fontFamily.sans],
                serif: ['Fraunces', ...defaultTheme.fontFamily.serif],
                mono: ['DM Mono', ...defaultTheme.fontFamily.mono],
            },

            colors: {
                // Warna tema sebelumnya (tetap dipertahankan)
                paper: '#F4EBDD',
                ink: '#172A3D',
                midnight: '#14283F',
                forest: '#416761',
                clay: '#BD5B3D',
                gold: '#D5A85F',
                rule: '#D7CBB7',
                muted: '#666B69',

                // Warna tema Arsip Akreditasi SI
                archive: {
                    DEFAULT: '#070E3B',
                    dark: '#050A2D',
                    navy: '#060D3D',
                    blue: '#102C70',
                    cyan: '#36E1FF',
                    pink: '#ED70C2',
                    white: '#F4F3FF',
                    muted: '#C4D3FF',
                },
            },
        },
    },

    plugins: [forms],
};
