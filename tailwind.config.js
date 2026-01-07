/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],
    theme: {
        extend: {
            fontFamily: {
                custom: ['SF-Pro', 'sans-serif'],
            },
            screens: {
                minimini: "200px",
                mini: "450px",
                tab: "840px",
                lil: "1px"
            }
        },
    },
    plugins: [require('tailwind-scrollbar')],
}
