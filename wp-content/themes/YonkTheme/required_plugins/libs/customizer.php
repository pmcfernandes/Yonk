<?php

    if (!defined('ABSPATH')) {
        exit;
    }

    /**
     * Whitelist the container value stored in the options table.
     *
     * @param string $value Raw value.
     * @return string
     */
    function Yonk_sanitize_container_option($value) {
        return in_array($value, array('container', 'container-fluid'), true) ? $value : 'container';
    }

    /**
     * Register custom customizer properties
     * 
     * @param object $wp_customizer
     * @return void
     */
    function theme_customize_register($wp_customize) {

        $wp_customize->add_section('Yonk_theme_options', array(
            'title'    => __( 'Theme Layout Settings', 'yonktheme' ),
            'description' => __( 'Container width and sidebar defaults', 'yonktheme' ),
            'priority' => 160,
        )); 
    
        $wp_customize->add_setting('Yonk_theme_options[container]', array(
            'default'           => 'container',
            'capability'        => 'edit_theme_options',
            'type'              => 'option',
            'sanitize_callback' => 'Yonk_sanitize_container_option',
        ));

        $wp_customize->add_control('Yonk_theme_options_container', array(
            'settings'      => 'Yonk_theme_options[container]',
            'label'         => __( 'Container Width', 'yonktheme' ),
            'description'   => __( 'Choose between Bootstrap\'s container and container-fluid', 'yonktheme' ),
            'section'       => 'Yonk_theme_options',
            'type'          => 'select',
            'choices'       => array(
                'container'       => __( 'Fixed width container', 'yonktheme' ),
				'container-fluid' => __( 'Full width container', 'yonktheme' ),
            ),
        ));

        /*
         * General settings (formerly OptionTree theme options).
         */
        $wp_customize->add_section('Yonk_general_options', array(
            'title'       => __( 'General Settings', 'yonktheme' ),
            'description' => __( 'General theme behaviour (migrated from OptionTree)', 'yonktheme' ),
            'priority'    => 165,
        ));

        $yes_no = array(
            '1' => __( 'Yes', 'yonktheme' ),
            '0' => __( 'No', 'yonktheme' ),
        );

        $wp_customize->add_setting('Yonk_theme_options[google_api_key]', array(
            'default'           => '',
            'capability'        => 'edit_theme_options',
            'type'              => 'option',
            'sanitize_callback' => 'Yonk_sanitize_text_option',
        ));

        $wp_customize->add_control('Yonk_theme_options_google_api_key', array(
            'settings'      => 'Yonk_theme_options[google_api_key]',
            'label'         => __( 'Google API Key', 'yonktheme' ),
            'description'   => __( 'Used by ACF and Elementor Google Maps widgets.', 'yonktheme' ),
            'section'       => 'Yonk_general_options',
            'type'          => 'text',
        ));

        $wp_customize->add_setting('Yonk_theme_options[disable_author]', array(
            'default'           => '1',
            'capability'        => 'edit_theme_options',
            'type'              => 'option',
            'sanitize_callback' => 'Yonk_sanitize_yes_no',
        ));

        $wp_customize->add_control('Yonk_theme_options_disable_author', array(
            'settings'      => 'Yonk_theme_options[disable_author]',
            'label'         => __( 'Disable Author', 'yonktheme' ),
            'section'       => 'Yonk_general_options',
            'type'          => 'radio',
            'choices'       => $yes_no,
        ));

        $wp_customize->add_setting('Yonk_theme_options[disable_comments]', array(
            'default'           => '1',
            'capability'        => 'edit_theme_options',
            'type'              => 'option',
            'sanitize_callback' => 'Yonk_sanitize_yes_no',
        ));

        $wp_customize->add_control('Yonk_theme_options_disable_comments', array(
            'settings'      => 'Yonk_theme_options[disable_comments]',
            'label'         => __( 'Disable Comments', 'yonktheme' ),
            'section'       => 'Yonk_general_options',
            'type'          => 'radio',
            'choices'       => $yes_no,
        ));

        $wp_customize->add_setting('Yonk_theme_options[enable_lazy_load_images]', array(
            'default'           => '0',
            'capability'        => 'edit_theme_options',
            'type'              => 'option',
            'sanitize_callback' => 'Yonk_sanitize_yes_no',
        ));

        $wp_customize->add_control('Yonk_theme_options_enable_lazy_load_images', array(
            'settings'      => 'Yonk_theme_options[enable_lazy_load_images]',
            'label'         => __( 'Enable Lazy Load Images', 'yonktheme' ),
            'section'       => 'Yonk_general_options',
            'type'          => 'radio',
            'choices'       => $yes_no,
        ));
      
    }

    add_action('customize_register', 'theme_customize_register');
