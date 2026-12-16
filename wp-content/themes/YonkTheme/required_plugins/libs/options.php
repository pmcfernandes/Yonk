<?php

    if (!defined('ABSPATH')) {
        exit;
    }

    /**
     * Theme options helpers.
     *
     * Options live in the 'Yonk_theme_options' option array and are edited
     * via the Customizer. This replaces the old (abandoned) OptionTree setup.
     */

    /**
     * Get a theme option value.
     *
     * @param string $key Option key.
     * @param mixed $default Default when the option is not set.
     * @return mixed
     */
    function Yonk_get_theme_option($key, $default = null) {
        $options = get_option('Yonk_theme_options', array());

        if (!is_array($options) || !array_key_exists($key, $options)) {
            return $default;
        }

        return $options[$key];
    }

    /**
     * Get a boolean theme option value.
     *
     * @param string $key Option key.
     * @param bool $default Default when the option is not set.
     * @return bool
     */
    function Yonk_get_theme_option_bool($key, $default = false) {
        return filter_var(Yonk_get_theme_option($key, $default), FILTER_VALIDATE_BOOLEAN);
    }

    /**
     * Sanitize a Yes/No option, stored as '1'/'0'.
     *
     * @param mixed $value Raw value.
     * @return string
     */
    function Yonk_sanitize_yes_no($value) {
        return filter_var($value, FILTER_VALIDATE_BOOLEAN) ? '1' : '0';
    }

    /**
     * Sanitize a free text option.
     *
     * @param mixed $value Raw value.
     * @return string
     */
    function Yonk_sanitize_text_option($value) {
        return trim(sanitize_text_field($value));
    }

    /**
     * One-time migration of legacy OptionTree values into 'Yonk_theme_options'.
     *
     * Runs on admin only and only once; reads the OptionTree data straight
     * from the database so it works even after OptionTree is removed.
     *
     * @return void
     */
    function Yonk_migrate_legacy_theme_options() {
        if (get_option('Yonk_theme_options_migrated')) {
            return;
        }

        $ot_options = get_option('option_tree', array());
        $options    = get_option('Yonk_theme_options', array());

        if (!is_array($options)) {
            $options = array();
        }

        $bool_keys = array('disable_author', 'disable_comments', 'enable_lazy_load_images');
        $map       = array('google_api_key', 'disable_author', 'disable_comments', 'enable_lazy_load_images');

        foreach ($map as $key) {
            if (is_array($ot_options) && isset($ot_options[$key]) && !isset($options[$key])) {
                $options[$key] = in_array($key, $bool_keys, true)
                    ? (filter_var($ot_options[$key], FILTER_VALIDATE_BOOLEAN) ? '1' : '0')
                    : $ot_options[$key];
            }
        }

        update_option('Yonk_theme_options', $options);
        update_option('Yonk_theme_options_migrated', 1);
    }

    add_action('admin_init', 'Yonk_migrate_legacy_theme_options');

    /**
     * Push the Google Maps API key to Elementor.
     *
     * @return void
     */
    function Yonk_elementor_google_maps_api_key() {
        $key = Yonk_get_theme_option('google_api_key', '');

        if (!empty($key)) {
            update_option('elementor_google_maps_api_key', $key);
        }
    }

    // Runs on admin only: no need to query/write options on every frontend request.
    add_action('admin_init', 'Yonk_elementor_google_maps_api_key');
