<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * The template for displaying author archive pages.
 *
 * @package WordPress
 * @subpackage YonkTheme
 * @since 1.0
 */

get_header();
?>
<div class="row">
    <div class="col-xs-12 col-sm-8 col-md-8 col-lg-9 content">
        <article id="page-author" class="archive" role="article">
            <header class="page-header">
                <h1><?php the_archive_title(); ?><small><?php the_archive_description(); ?></small></h1>
            </header>
            <div id="category-results">
            <?php
                if (have_posts()):
                    while (have_posts()): the_post();
                        get_template_part('template-parts/content', 'category');
                    endwhile;

                    get_template_part('template-parts/pagination');
                else:
                    get_template_part('template-parts/content', 'none');
                endif;
            ?>
            </div>
        </article>
    </div>
    <div class="col-xs-12 col-sm-4 col-md-4 col-lg-3 sidebar">
        <section id="sidebar">
            <?php get_sidebar(); ?>
        </section>
    </div>
</div>
<?php
get_footer();
