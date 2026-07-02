const mix = require("laravel-mix");

mix.webpackConfig({
    resolve: {
        alias: {
            "@": __dirname + "/resources/js",
        },
    },
    watchOptions: {
        poll: 1000, // Check for changes every second
        ignored: /node_modules/,
    },
});

// fix error npm run prod error on new vuetify postCss
mix.override((webpackConfig) => {
    webpackConfig.module.rules.forEach(rule => {
        if (!rule.oneOf) return;

        rule.oneOf.forEach(one => {
            if (!one.use) return;

            one.use.forEach(loader => {
                if (
                    loader.loader &&
                    loader.loader.includes('postcss-loader')
                ) {
                    loader.options = {
                        postcssOptions: {
                            plugins: [
                                require('autoprefixer'),
                            ],
                        },
                    };
                }
            });
        });
    });
});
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

mix.js("resources/js/app.js", "public/js")
    .vue()
    .postCss("resources/css/app.css", "public/css", [
        //
    ]);

mix.sourceMaps(false);