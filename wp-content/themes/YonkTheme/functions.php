<?php

    if (!defined('ABSPATH')) {
        exit;
    }

    if (!defined('GOOGLE_MAPS_API_KEY')) {
        // Define GOOGLE_MAPS_API_KEY in wp-config.php; never commit real keys to the theme.
        define('GOOGLE_MAPS_API_KEY', '');
    }

    require_once dirname(__FILE__) . '/required_plugins/index.php';
    require_once dirname(__FILE__) . '/shortcodes/qrcode.php';
    require_once dirname(__FILE__) . '/shortcodes/search-overlay.php';
    require_once dirname(__FILE__) . '/inc/custom-fields.php';
    require_once dirname(__FILE__) . '/inc/custom-types.php';

    /**
     * Cache busting version for theme assets (filemtime based).
     *
     * @param string $relative_path Path relative to the theme root.
     * @return string
     */
    function Yonk_asset_version($relative_path) {
        $file = get_template_directory() . '/' . ltrim($relative_path, '/');
        return file_exists($file) ? (string) filemtime($file) : '1.2.0';
    }

    /**
     * Register custom scripts in frontend
     * Hook into the 'wp_enqueue_scripts' action
     *
     * @return void
     */
    function Yonk_register_scripts() {
        wp_register_script('bootstrap', get_template_directory_uri() . '/assets/js/all.min.js', array(), Yonk_asset_version('assets/js/all.min.js'), true);
        wp_enqueue_script('bootstrap');

        if (is_singular()) {
            wp_enqueue_script('comment-reply');
        }
    }

    add_action('wp_enqueue_scripts', 'Yonk_register_scripts', 0);

    /**
     * Register custom styles in frontend
     * Hook into the 'wp_enqueue_scripts' action
     *
     * @return void
     */
    function Yonk_register_styles() {
        wp_register_style('bootstrap', get_template_directory_uri() . '/assets/css/all.min.css', array(), Yonk_asset_version('assets/css/all.min.css'));
        wp_register_style('search_overlay', get_template_directory_uri() . '/assets/css/search-overlay.css', array('bootstrap'), Yonk_asset_version('assets/css/search-overlay.css'));
        wp_register_style('style', get_template_directory_uri() . '/style.css', array(), Yonk_asset_version('style.css'));
        wp_register_style('style_Yonk', get_template_directory_uri() . '/assets/css/site.css', array(), Yonk_asset_version('assets/css/site.css'));


        wp_enqueue_style('bootstrap');
        wp_enqueue_style('search_overlay');
        wp_enqueue_style('style');
        wp_enqueue_style('style_Yonk');
    }

    add_action('wp_enqueue_scripts', 'Yonk_register_styles', 0);

    /**
     * Register two navigation menus, cam register more, just put that on array.
     * Hook into the 'init' action
     *
     * @return void
     */
    function Yonk_nav_menus() {
        register_nav_menus(array(
            'primary' 	=> __('Navigation menu', 'yonktheme'),
            'secondary' => __('Footer menu', 'yonktheme'),
        ));
    }

    add_action('init', 'Yonk_nav_menus');

    /**
     * Register sidebars for home, pages and posts
     * Hook into the 'widgets_init' action
     *
     * @return void
     */
    function Yonk_register_siderbar() {
        register_sidebar(array(
            'name' => __('Home Sidebar', 'yonktheme'),
            'id' => 'home',
            'before_widget' => '<aside id="%1$s" class="panel widget %2$s">',
            'after_widget'  => '</aside>',
            'before_title'  => '<h5>',
            'after_title'   => '</h5>',
        ));

        register_sidebar(array(
            'name' => __('Single Sidebar', 'yonktheme'),
            'id' => 'single',
            'before_widget' => '<aside id="%1$s" class="panel widget %2$s">',
            'after_widget'  => '</aside>',
            'before_title'  => '<h5>',
            'after_title'   => '</h5>',
        ));

        register_sidebar(array(
            'name' => __('Page Sidebar', 'yonktheme'),
            'id' => 'page',
            'before_widget' => '<aside id="%1$s" class="panel widget %2$s">',
            'after_widget'  => '</aside>',
            'before_title'  => '<h5>',
            'after_title'   => '</h5>',
        ));

        register_sidebar(array(
            'name' => __('Search Sidebar', 'yonktheme'),
            'id' => 'search',
            'before_widget' => '<aside id="%1$s" class="panel widget %2$s">',
            'after_widget'  => '</aside>',
            'before_title'  => '<h5>',
            'after_title'   => '</h5>',
        ));

        register_sidebar(array(
            'name' => __('Category Sidebar', 'yonktheme'),
            'id' => 'category',
            'before_widget' => '<aside id="%1$s" class="panel widget %2$s">',
            'after_widget'  => '</aside>',
            'before_title'  => '<h5>',
            'after_title'   => '</h5>',
        ));
    }

    add_action('widgets_init', 'Yonk_register_siderbar');


    /**
     * Call template for category specified single
     * Hook into the 'single_template' action
     *
     * @param [type] $t
     * @return void
     */
    function Yonk_single_category_template($t) {
        foreach ((array) get_the_category() as $cat) {
            if ($cat->category_parent == 0) {
                $cat_id = $cat->cat_ID;
            } else {
                $cat_id = $cat->category_parent;
            }

            if (file_exists(get_template_directory() . "/single-cat-{$cat_id}.php"))  {
                return get_template_directory() . "/single-cat-{$cat_id}.php";
            }
        }

        return $t;
    }

    add_filter('single_template', 'Yonk_single_category_template');

    /**
     * Load languages from child theme instead of the default
     *
     * @return void
     */
    function Yonk_load_theme_textdomain() {

        load_theme_textdomain('yonktheme', get_template_directory() . '/languages');
        load_child_theme_textdomain('yonktheme', get_stylesheet_directory() . '/languages');

    }

    add_action('after_setup_theme', 'Yonk_load_theme_textdomain');


    /**
     * Disable the block editor from managing widgets in the Gutenberg plugin.
     * Disable the block editor from managing widgets.
     *
     * @return void
     */
    add_filter( 'gutenberg_use_widgets_block_editor', '__return_false' );

    /**
     * Disable the block editor from managing widgets.
     */
    add_filter( 'use_widgets_block_editor', '__return_false' );
