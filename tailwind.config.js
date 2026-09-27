/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './app/Livewire/**/*.php',
        './vendor/filament/**/*.blade.php',
    ],
    theme: {
        extend: {
            colors: {
                sand: {
                    DEFAULT: '#FAF8F5',
                    50: '#FCFBF9',
                    100: '#FAF8F5',
                    200: '#F3ECE2',
                    300: '#EADBCE',
                    400: '#DFC7B4',
                },
                teal: {
                    primary: '#3B7A75',
                    dark: '#2B5A56',
                    light: '#529690',
                    soft: '#E6F0EF',
                },
                coral: {
                    primary: '#E07A5F',
                    dark: '#C9654B',
                    light: '#FDF0EC',
                    soft: '#FDE8E1',
                },
                slate: {
                    deep: '#243238',
                    muted: '#5C6F77',
                    soft: '#8B9FA8',
                },
            },
            fontFamily: {
                sans: ['Tajawal', 'Alexandria', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
            boxShadow: {
                'soft': '0 4px 25px -4px rgba(59, 122, 117, 0.08), 0 2px 10px -2px rgba(0, 0, 0, 0.04)',
                'hover': '0 10px 35px -5px rgba(59, 122, 117, 0.15), 0 5px 15px -3px rgba(224, 122, 95, 0.1)',
            },
        },
    },
    plugins: [],
};
