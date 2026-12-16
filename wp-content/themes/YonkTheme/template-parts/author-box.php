<?php

    if (!defined('ABSPATH')) {
        exit;
    }

/**
 * Author box shown on single posts.
 *
 * @package WordPress
 * @subpackage YonkTheme
 * @since 1.2.1
 */

    if (Yonk_get_theme_option_bool('disable_author', true))
        return;

    do_action('Yonk_author_before');
?>

<section id="authorBox" itemscope itemtype="http://schema.org/Person">
    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12">
            <?php echo get_avatar(get_the_author_meta('email'), 80); ?>
            <div class="meta">
                 <h4 rel="author" itemprop="name"><?php esc_html_e('About', 'yonktheme'); ?> <?php the_author(); ?></h4>
                 <p><?php echo esc_html(get_the_author_meta('description')); ?></p>
            </div>
        </div>
    </div>
</section>
<?php
    do_action('Yonk_author_after');
?>
