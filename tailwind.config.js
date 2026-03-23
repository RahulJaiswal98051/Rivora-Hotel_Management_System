/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
    "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
  ],
  theme: {
    extend: {},
  },
  safelist: [
    {
      pattern: /fa-(solid|brands|regular|light|thin|duotone|sharp)-(.*)/,
    },
    {
      pattern: /(fas|far|fab|fal|fat|fad|fad?)-/,
    },
    'fas',
    'fa-solid',
  ],
  plugins: [],
}

