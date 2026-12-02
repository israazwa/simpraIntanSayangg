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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'simpra-bg': '#F8F5FF',
                'simpra-card': '#FFFFFF',
                'simpra-navy': '#1E1B4B',
                'simpra-purple': '#8B5CF6',
                'simpra-purple-dark': '#7C3AED',
                'simpra-badge': '#F1EAFF',
                'simpra-muted': '#6B6680',
                'simpra-line': '#E8E2F0',
                'simpra-border': '#D9E2F2',
                'simpra-success': '#10B981',
                'simpra-danger': '#EF4444',
                'simpra-warning': '#F59E0B',
            },
        },
    },

    plugins: [forms],
};