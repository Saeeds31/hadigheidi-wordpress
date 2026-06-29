<?php get_header(); ?>

<main id="contact-page">
    <?php
    $bg_id  = get_option('hadi_contact_bg');
    $bg_url = $bg_id ? wp_get_attachment_url($bg_id) : '';
    ?>
    <div class="contact-wrapper" <?php if ($bg_url): ?>style="background-image: url('<?php echo esc_url($bg_url); ?>');"<?php endif; ?>>
        <div class="contact-inner">
            <h1 class="contact-title">Contact</h1>
            <?php
            $cf7_id = get_option('hadi_cf7_id', '');
            if ($cf7_id) {
                echo do_shortcode('[contact-form-7 id="' . esc_attr($cf7_id) . '"]');
            }
            ?>
        </div>
    </div>
</main>

<?php get_footer(); ?>