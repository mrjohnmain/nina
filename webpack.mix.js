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
    'resources/js/admin.js'
], 'public/js/admin.js');

mix.js([
    'resources/js/app.js',
    'resources/js/frontend.js',
    'resources/js/bootstrap.js',
    'resources/js/router.js',
    'resources/js/checkout.js'
], 'public/js/app.js');

mix.styles([
    'resources/css/app.css'
], 'public/css/main.css');

mix.styles([
    'resources/css/admin.css'
], 'public/css/admin.css');

mix.styles([
    'resources/css/checkout.css',
], 'public/css/checkout.css');

mix.styles([
    "node_modules/@fortawesome/fontawesome-free/css/all.min.css",
    "node_modules/select2/dist/css/select2.min.css",
    'node_modules/pnotify/dist/PNotifyBrightTheme.css',
    'resources/assets/css/vendor/vtip.css',
], 'public/css/vendor.css');

mix.scripts([
    'node_modules/jquery-ui-sortable-npm/jquery-ui-sortable.min.js',
], 'public/js/vendor.js');

mix.copy('node_modules/@fortawesome/fontawesome-free/webfonts', 'public/webfonts');
mix.copy('node_modules/@fortawesome/fontawesome-free/webfonts', 'public/build/webfonts');
mix.copy('node_modules/datatables/media/images', 'public/build/images');

mix.version();
