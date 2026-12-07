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
                sans: ['"Plus Jakarta Sans"', 'Figtree', ...defaultTheme.fontFamily.sans],
                display: ['Fraunces', 'Georgia', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                'primary': '#0f5238',
                'primary-container': '#2d6a4f',
                'on-primary': '#ffffff',
                'on-primary-container': '#a8e7c5',
                'primary-fixed': '#b1f0ce',
                'primary-fixed-dim': '#95d4b3',
                'on-primary-fixed': '#002114',
                'on-primary-fixed-variant': '#0e5138',

                'secondary': '#116c4a',
                'secondary-container': '#a1f4c8',
                'secondary-fixed': '#a1f4c8',
                'secondary-fixed-dim': '#86d7ad',
                'on-secondary': '#ffffff',
                'on-secondary-container': '#794828',
                'on-secondary-fixed': '#002113',
                'on-secondary-fixed-variant': '#005236',

                'tertiary': '#663e16',
                'tertiary-container': '#006d48',
                'tertiary-fixed': '#92f7c3',
                'tertiary-fixed-dim': '#75daa8',
                'on-tertiary': '#ffffff',
                'on-tertiary-container': '#89edba',
                'on-tertiary-fixed': '#002113',
                'on-tertiary-fixed-variant': '#005235',

                'background': '#f8f9ff',
                'on-background': '#121c2a',
                'sand': '#eae2d2',
                'surface': '#f8faf4',
                'surface-bright': '#f8faf4',
                'surface-dim': '#d8dbd5',
                'surface-variant': '#d9e3f6',
                'surface-container-lowest': '#ffffff',
                'surface-container-low': '#f2f4ee',
                'surface-container': '#edefe9',
                'surface-container-high': '#e7e9e3',
                'surface-container-highest': '#e1e3dd',
                'on-surface': '#191c19',
                'on-surface-variant': '#404943',
                'inverse-surface': '#2e312d',
                'inverse-on-surface': '#eff1eb',
                'inverse-primary': '#95d4b3',

                'outline': '#707973',
                'outline-variant': '#bfc9c1',
                'surface-tint': '#2c694e',

                'error': '#ba1a1a',
                'error-container': '#ffdad6',
                'on-error': '#ffffff',
                'on-error-container': '#93000a',
            },
            borderRadius: {
                'xl': '0.75rem',
                '2xl': '1rem',
                '3xl': '1.5rem',
            },
            spacing: {
                'gutter': '1.5rem',
                'gutter-mobile': '1rem',
            },
        },
    },

    plugins: [forms],
};
