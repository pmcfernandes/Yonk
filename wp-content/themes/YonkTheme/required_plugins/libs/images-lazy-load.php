<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Native lazy loading for images.
 *
 * WordPress already defers offscreen images via loading="lazy"; this class
 * only guarantees the attribute is present on rendered image markup, so
 * images work without JavaScript (unlike the previous data-src approach).
 */
class Simple_Lazy_Load_Images {

    public function __construct() {
        add_filter('the_content', array($this, 'modify_image_markup'));
        add_filter('post_thumbnail_html', array($this, 'modify_image_markup'));
    }

    public function modify_image_markup($content) {
        // Don't touch admin screens or feeds
        if (is_admin() || is_feed()) {
            return $content;
        }

        // Add native loading="lazy" to images that don't have it yet.
        $content = preg_replace_callback('/<img([^>]+)>/i', function ($matches) {
            $attributes = $matches[1];

            if (stripos($attributes, 'loading=') !== false) {
                return $matches[0];
            }

            return '<img' . $attributes . ' loading="lazy">';
        }, $content);

        return $content;
    }
}

add_action('init', function () {

    if (Yonk_get_theme_option_bool('enable_lazy_load_images', false)) {
        new Simple_Lazy_Load_Images();
    }

});
