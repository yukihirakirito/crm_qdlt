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

mix.js('resources/js/app.js', 'public/js')
    .sass('resources/sass/app.scss', 'public/css');
if (!mix.inProduction()) {
    mix.sourceMaps();
} else {
    mix.version(); // for cache busting in production
}

mix.copy('resources/js/plugins/multi.min.js', 'public/js/multi.min.js');
mix.copy('resources/sass/multi.min.css', 'public/css/multi.min.css');
