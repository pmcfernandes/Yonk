<?php 

    if (!defined('ABSPATH')) {
        exit;
    }

?>
<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" itemprop="articleBody">
        <div class="content-format-image">
            <div class="post-format-icon"></div>
            <?php if (has_post_thumbnail()) :
                $thumb = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), 'full');
                if ($thumb) : ?>
                    <img src="<?php echo esc_url($thumb[0]); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" width="<?php echo absint($thumb[1]); ?>" height="<?php echo absint($thumb[2]); ?>" style="width:100%" itemprop="image" />
                <?php endif;
            endif; ?>
            <?php the_content(); ?>
        </div>
    </div>
</div>
