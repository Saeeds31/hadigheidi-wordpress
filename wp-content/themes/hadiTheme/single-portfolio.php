<?php get_header(); ?>

<main id="portfolio-single-page">

    <?php
    $project_id  = get_the_ID();
    $thumb_id    = get_post_thumbnail_id($project_id);
    $thumb_url   = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'full') : '';
    $thumb_caption = $thumb_id ? wp_get_attachment_caption($thumb_id) : '';
    $gallery_ids = get_post_meta($project_id, 'portfolio_gallery_ids', true);
    $gallery     = $gallery_ids ? explode(',', $gallery_ids) : array();
    $title       = get_the_title();
    ?>

    <div class="portfolio-single-wrapper">

        <h1 class="portfolio-single-title"><?php echo esc_html($title); ?></h1>

        <div class="swiper portfolio-single-swiper">
            <div class="swiper-wrapper">
                <?php if ($thumb_url): ?>
                    <div class="swiper-slide">
                        <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($title); ?>">
                        <?php if ($thumb_caption): ?>
                            <p class="portfolio-single-caption"><?php echo esc_html($thumb_caption); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>

                <?php foreach ($gallery as $img_id): ?>
                    <?php
                    $img_id    = trim($img_id);
                    $img_url   = wp_get_attachment_image_url($img_id, 'full');
                    $caption   = wp_get_attachment_caption($img_id);
                    if (!$img_url) continue;
                    ?>
                    <div class="swiper-slide">
                        <img src="<?php echo esc_url($img_url); ?>" alt="">
                        <?php if ($caption): ?>
                            <p class="portfolio-single-caption"><?php echo esc_html($caption); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="swiper-button-prev portfolio-single-prev"></div>
            <div class="swiper-button-next portfolio-single-next"></div>
            <div class="swiper-pagination portfolio-single-pagination"></div>
        </div>

        <a href="/portfolio" class="portfolio-back-link">← Back to Projects</a>

    </div>

</main>

<?php get_footer(); ?>