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

mix.sass('resources/assets/sass/app.scss', 'public/css');
mix.sass('resources/assets/sass/admin.scss', 'public/css');
mix.sass('resources/assets/sass/frontend.scss', 'public/css');
mix.sass('resources/assets/sass/checkout.scss', 'public/css');
mix.sass('resources/assets/sass/calendar.scss', 'public/css');

mix.styles([
    'node_modules/startbootstrap-sb-admin-2/css/sb-admin-2.min.css',
    "node_modules/@fortawesome/fontawesome-free/css/all.min.css",
    "node_modules/select2/dist/css/select2.min.css",
    'node_modules/pnotify/dist/PNotifyBrightTheme.css',
    'node_modules/dropzone/dist/min/dropzone.min.css',
], 'public/css/vendor.css');

mix.js([
    'resources/assets/js/app.js',
    'resources/assets/js/frontend.js',
    'resources/assets/js/router.js',
    'resources/assets/js/checkout.js',
    'resources/assets/js/control.js'
], 'public/js/app.js');

mix.js([
    'resources/assets/js/admin.js'
], 'public/js/admin.js');

mix.js([
    'resources/assets/js/calendar.js'
], 'public/js/calendar.js');

mix.copy('node_modules/@fortawesome/fontawesome-free/webfonts', 'public/webfonts');
mix.copy('node_modules/@fortawesome/fontawesome-free/webfonts', 'public/build/webfonts');
mix.copy('node_modules/chosen-js/chosen-sprite.png', 'public/images/vendor/chosen-js');
mix.copy('node_modules/chosen-js/chosen-sprite@2x.png', 'public/images/vendor/chosen-js');
mix.copy('node_modules/tinymce/skins', 'public/tinymce/skins');
mix.copy('node_modules/tinymce/plugins', 'public/tinymce/plugins');