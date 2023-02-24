const mix = require('laravel-mix');
require('laravel-mix-polyfill');
const BundleAnalyzerPlugin = require('webpack-bundle-analyzer').BundleAnalyzerPlugin;

const MomentLocalesPlugin = require('moment-locales-webpack-plugin');
const LodashModuleReplacementPlugin = require('lodash-webpack-plugin');

mix.webpackConfig(webpack => {
    return {
        module: {
            rules: [
                {
                    test: require.resolve('jquery'),
                    loader: 'expose-loader',
                    options: {
                        exposes: ['$', 'jQuery'],
                    },
                },
            ]
        },
        plugins: [
            // new BundleAnalyzerPlugin(),

            new LodashModuleReplacementPlugin(),
            new MomentLocalesPlugin(),
        ]
    };
});

// Configuration
mix.options({
    cssNano: {
        discardComments: {removeAll: mix.inProduction()},
    }
});

mix.setPublicPath('./');

// Other assets
mix.copy('node_modules/@fortawesome/fontawesome-free/webfonts', 'public/webfonts');
mix.copy('node_modules/@fortawesome/fontawesome-free/webfonts', 'public/build/webfonts');
mix.copy('node_modules/chosen-js/chosen-sprite.png', 'public/images/vendor/chosen-js');
mix.copy('node_modules/chosen-js/chosen-sprite@2x.png', 'public/images/vendor/chosen-js');
mix.copy('node_modules/tinymce/skins', 'public/tinymce/skins');
mix.copy('node_modules/tinymce/plugins', 'public/tinymce/plugins');
mix.copy('node_modules/tinymce/icons', 'public/tinymce/icons');


mix.sass('resources/assets/sass/admin.scss', 'public/css');
mix.sass('resources/assets/sass/frontend.scss', 'public/css');
mix.sass('resources/assets/sass/checkout.scss', 'public/css');
mix.sass('resources/assets/sass/calendar.scss', 'public/css');

mix.styles([
    "node_modules/@fortawesome/fontawesome-free/css/all.min.css",
    "node_modules/select2/dist/css/select2.min.css",
    'node_modules/pnotify/dist/PNotifyBrightTheme.css',
    'node_modules/dropzone/dist/min/dropzone.min.css',
], 'public/css/vendor.css');

// JS Build
mix.js('resources/assets/js/frontend.js', 'public/js/frontend.js')
    .polyfill({
        enabled: true,
        useBuiltIns: "entry",
        targets: "defaults"
    });

mix.js('resources/assets/js/admin.js', 'public/js/admin.js')
    .polyfill({
        enabled: true,
        useBuiltIns: "entry",
        targets: "defaults"
    });

mix.js('resources/assets/js/checkout.js', 'public/js/checkout.js')
    .polyfill({
        enabled: true,
        useBuiltIns: "entry",
        targets: "defaults"
    });

mix.js('resources/assets/js/calendar.js', 'public/js/calendar.js')
    .polyfill({
        enabled: true,
        useBuiltIns: "entry",
        targets: "defaults"
    });

mix.js('resources/assets/js/tinymce.js', 'public/js/tinymce.js')
    .polyfill({
        enabled: true,
        useBuiltIns: "entry",
        targets: "defaults"
    });

// Build
if (mix.inProduction()) {
    mix.disableNotifications()
        .version();
} else {
    mix.sourceMaps(false, 'inline-source-map')
        .browserSync({
            proxy: process.env.MIX_APP_URL,
            files: [
                'public/css/**/*.css',
                'public/js/**/*.js',
                'public/images/**/**.*',
                'public/fonts/**/**.*',
            ]
        });
}
