const Encore = require('@symfony/webpack-encore');

if (!Encore.isRuntimeEnvironmentConfigured()) {
    Encore.configureRuntimeEnvironment(process.env.NODE_ENV || 'dev');
}

Encore
    // Output
    .setOutputPath('public/build/')
    .setPublicPath('/build')
    // Entries
    .addEntry('app', './assets/app.js')
    .addEntry('manual-booking-form', './assets/manual-booking-form.js')
    .addEntry('planning-job-assign', './assets/planning-job-assign.js')
    .addEntry('agreement-signature', './assets/agreement-signature.js')
    .addEntry('incident-signature', './assets/incident-signature.js')
    .addEntry('car-verification', './assets/car-verification.js')

    // When enabled, Webpack "splits" your files into smaller pieces for greater optimization.
    .splitEntryChunks()

    // will require an extra script tag for runtime.js
    // but, you probably want this, unless you're building a single-page app
    .enableSingleRuntimeChunk()
    .cleanupOutputBeforeBuild()
    .enableBuildNotifications()
    .enableSourceMaps(!Encore.isProduction())
    .enableVersioning(Encore.isProduction())
    .configureBabel((config) => {
        config.plugins.push('@babel/plugin-proposal-class-properties');
    })
    .configureBabelPresetEnv((config) => {
        config.useBuiltIns = 'usage';
        config.corejs = 3;
    })
    .enableSassLoader()
    .enableVueLoader()
    .enableStimulusBridge('./assets/controllers.json')
;

module.exports = Encore.getWebpackConfig();
