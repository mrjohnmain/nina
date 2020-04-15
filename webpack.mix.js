const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.sass('resources/sass/app.scss', 'public/css');

mix.js([
    'resources/js/vendor/sb-admin-2.min.js',
    'resources/js/vendor/jquery.dataTables.min.js',
    'resources/js/vendor/dataTables.bootstrap4.min.js'
], 'public/js/vendor.js');

mix.styles([
    'resources/css/vendor/sb-admin-2.min.css',
    'resources/css/vendor/dataTables.bootstrap4.min.css',
    "node_modules/@fortawesome/fontawesome-free/css/all.min.css",
    "node_modules/select2/dist/css/select2.min.css",
    'node_modules/pnotify/dist/PNotifyBrightTheme.css',
    'node_modules/dropzone/dist/min/dropzone.min.css',
    'resources/assets/css/vendor/vtip.css'
], 'public/css/vendor.css');

mix.js([
    'resources/js/app.js',
    'resources/js/frontend.js',
    'resources/js/router.js',
    'resources/js/checkout.js',
    'resources/js/control.js'
], 'public/js/app.js');

mix.styles([
    'resources/css/app.css'
], 'public/css/main.css');

mix.js([
    'resources/js/admin.js'
], 'public/js/admin.js');

mix.styles([
    'resources/css/admin.css'
], 'public/css/admin.css');

mix.styles([
    'resources/css/checkout.css',
], 'public/css/checkout.css');

mix.copy('node_modules/@fortawesome/fontawesome-free/webfonts', 'public/webfonts');
mix.copy('node_modules/@fortawesome/fontawesome-free/webfonts', 'public/build/webfonts');
mix.copy('node_modules/datatables/media/images', 'public/build/images');

mix.version();
