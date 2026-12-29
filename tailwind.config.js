/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                pub: {
                    navy: '#1B2A4A',
                    'navy-dark': '#121C32',
                    'navy-surface': '#24365D',
                    burgundy: '#6B1D2F',
                    'burgundy-dark': '#4A0E17',
                    'burgundy-light': '#8B263E',
                    'burgundy-tint': '#FDF2F4',
                    slate: '#1B2A4A',
                    'dark-slate': '#24365D',
                    coral: '#FF6B4A',
                    'coral-dark': '#FF5733',
                    'coral-light': '#FFF0EB',
                    bg: '#F8FAFC',
                    card: '#FFFFFF',
                },
                navy: {
                    950: '#0E1626',
                    900: '#121C32',
                    800: '#1B2A4A',
                    700: '#24365D',
                    600: '#2E426F',
                    500: '#3A5285',
                },
                burgundy: {
                    900: '#380B12',
                    800: '#4A0E17',
                    700: '#6B1D2F',
                    600: '#8B263E',
                    500: '#AC324E',
                    100: '#FCE7EA',
                    50: '#FDF2F4',
                },
            },
            fontFamily: {
                sans: ['Georgia', 'serif'],
                serif: ['Georgia', 'serif'],
            },
        },
    },
    plugins: [],
};
