<?php 

if (!defined('ABSPATH')) {
    exit;
}

/**
 * The Header for our theme.
 * Displays all of the head section and everything up till.
 *
 * @package WordPress
 * @subpackage YonkTheme
 * @since 1.0
 */

    $options   = get_option('Yonk_theme_options', array());
    $container = (isset($options['container']) && in_array($options['container'], array('container', 'container-fluid'), true))
        ? $options['container']
        : 'container';
?>
<!doctype html>
<html class="no-js" <?php language_attributes(); ?>>
	<head>
		<meta charset="<?php bloginfo('charset'); ?>" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <meta name="description" content="<?php echo esc_attr(get_bloginfo('description')); ?>" />

        <!-- Favorites and mobile bookmark icons -->
        <link rel="shortcut icon" href="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/favicon.ico">
    	<link rel="apple-touch-icon-precomposed" href="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/apple-touch-icon.png">

        <!-- WP headers --> 
        <?php wp_head(); ?>
	</head>
<body <?php body_class(); ?>>
    <?php
    wp_body_open();
    do_action('Yonk_body_start');
    ?>
    <div id="wrapper" class="container-fluid">
        <div class="<?php echo esc_attr($container); ?>">
            <?php do_action('Yonk_header_before'); ?>
            <header id="header" role="banner">
                <div class="row">
                    <div class="col-xs-12 col-sm-5 col-md-3 col-lg-3">
                        <a href="<?php echo esc_url(site_url()); ?>">
                            <img src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/assets/img/logo.png" class="logo" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" />
                        </a>
                    </div>
                    <div class="col-xs-12 col-sm-7 col-md-9 col-lg-9 text-right">
                        <?php get_template_part('template-parts/menu'); ?>
                    </div>
                </div>
            </header>
            <?php do_action('Yonk_header_after'); ?>

            <!-- Main content area -->
            <?php do_action('Yonk_content_before'); ?>
            <div id="content" class="row">
                <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">