<?php get_header(); ?>

<main id="about-page">

    <?php
    $bg_id  = get_option('hadi_about_bg');
    $bg_url = $bg_id ? wp_get_attachment_url($bg_id) : '';
    ?>

    <div class="about-wrapper" <?php if ($bg_url): ?> style="background-image: url('<?php echo esc_url($bg_url); ?>');" <?php endif; ?>>

        <div class="about-inner">
            <?php
            $about_content = get_option('hadi_about_content', '');
            echo wp_kses_post($about_content);
            ?>
        </div>

    </div>

</main>

<?php get_footer(); ?>