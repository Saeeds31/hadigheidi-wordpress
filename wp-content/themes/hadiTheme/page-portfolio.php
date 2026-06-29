<?php get_header(); ?>

<main id="portfolio-page">
    <div class="portfolio-wrapper">

        <h1 class="portfolio-page-title">Projects</h1>

        <?php
        $projects = get_posts(array(
            'post_type'      => 'portfolio',
            'posts_per_page' => -1,
            'order'          => 'ASC',
        ));
        ?>

        <div class="portfolio-grid">
            <?php foreach ($projects as $project): ?>
                <?php
                $thumb_id  = get_post_thumbnail_id($project->ID);
                $thumb_url = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'large') : '';
                $title     = $project->post_title;
                ?>
                <?php if ($thumb_url): ?>
                <a href="<?php echo get_permalink($project->ID); ?>" class="portfolio-item">
                    <div class="portfolio-cover">
                        <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($title); ?>">
                    </div>
                    <h3 class="portfolio-item-title"><?php echo esc_html($title); ?></h3>
                </a>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>

    </div>
</main>

<?php get_footer(); ?>