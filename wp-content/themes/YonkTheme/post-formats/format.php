<?php 

    if (!defined('ABSPATH')) {
        exit;
    }

?>
<?php if (has_post_thumbnail()) :
    $thumb = wp_get_attachment_image_src(get_post_thumbnail_id(get_the_ID()), 'full');
    if ($thumb) : ?>
        <div class="row">
            <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" style="margin-bottom:15px;">
                <img src="<?php echo esc_url($thumb[0]); ?>" alt="<?php echo esc_attr(get_the_title()); ?>" width="<?php echo absint($thumb[1]); ?>" height="<?php echo absint($thumb[2]); ?>" style="width:100%" itemprop="image" />
            </div>
        </div>
    <?php endif;
endif; ?>
<div class="row">
    <div class="col-xs-12 col-sm-12 col-md-12 col-lg-12" itemprop="articleBody">
        <div class="content-format-standard">
            <div class="post-format-icon"></div>
            <?php the_content(); ?>
        </div>
    </div>
</div>
