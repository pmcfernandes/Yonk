var gulp = require('gulp'),
    concat = require('gulp-concat'),
    terser = require('gulp-terser'),
    cleanCSS = require('gulp-clean-css'),
    del = require('del');

var config = {
    js: [
        'node_modules/bootstrap/dist/js/bootstrap.bundle.min.js',
    ],
    css: [        
        'node_modules/bootstrap/dist/css/bootstrap.min.css',
        'node_modules/@fortawesome/fontawesome-free/css/all.min.css',
        // Keeps legacy "fa fa-*" (Font Awesome 4) class names working.
        'node_modules/@fortawesome/fontawesome-free/css/v4-font-face.css',
        'node_modules/@fortawesome/fontawesome-free/css/v4-shims.css',
    ],
    fonts: [
        'node_modules/@fortawesome/fontawesome-free/webfonts/*',
    ],
}

gulp.task('clean', function () {
    return del(['assets/js/all.min.js', 'assets/css/all.min.css', 'assets/fonts/*', 'assets/webfonts/*']);
});

gulp.task('fonts', function () {
    return gulp.src(config.fonts)
        .pipe(gulp.dest('assets/webfonts/'));
});

gulp.task('styles', function () {
    return gulp.src(config.css)
        .pipe(concat('all.min.css'))
        .pipe(cleanCSS())
        .pipe(gulp.dest('assets/css/'));
});

gulp.task('scripts', function () {
    return gulp.src(config.js)
        .pipe(concat('all.min.js'))
        .pipe(terser())
        .pipe(gulp.dest('assets/js/'));
});

gulp.task('watch', function () {
    gulp.watch(config.css, gulp.series('styles'));
    gulp.watch(config.js, gulp.series('scripts'));
});

gulp.task('default', gulp.series('clean', 'fonts', 'styles', 'scripts'));
