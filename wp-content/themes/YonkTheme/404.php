<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * The template for displaying 404 pages (not found).
 *
 * @package WordPress
 * @subpackage YonkTheme
 * @since 1.0
 */

get_header();
?>
<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12 content">
        <article id="page_not_found" role="article">
            <header class="page-header">
                <h1><?php esc_html_e('Nothing Found', 'yonktheme'); ?></h1>
            </header>
            <p><?php esc_html_e('It seems we can&rsquo;t find what you&rsquo;re looking for. Perhaps searching can help.', 'yonktheme'); ?></p>
            <?php get_search_form(); ?>
        </article>
    </div>
</div>
<?php
get_footer();
