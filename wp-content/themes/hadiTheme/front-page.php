<?php get_header(); ?>

<main id="home-page">

    <!-- Full Screen Hero Image -->
    <section class="hero">
        <?php
        $hero_desktop = get_option('hadi_hero_desktop');
        $hero_mobile  = get_option('hadi_hero_mobile');
        $desktop_url  = $hero_desktop ? wp_get_attachment_url($hero_desktop) : '';
        $mobile_url   = $hero_mobile  ? wp_get_attachment_url($hero_mobile)  : '';
        ?>
        <?php if ($desktop_url): ?>
            <img
                class="hero-img hero-desktop"
                src="<?php echo esc_url($desktop_url); ?>"
                alt="Hero"
            >
        <?php endif; ?>
        <?php if ($mobile_url): ?>
            <img
                class="hero-img hero-mobile"
                src="<?php echo esc_url($mobile_url); ?>"
                alt="Hero Mobile"
            >
        <?php endif; ?>
    </section>

</main>

<?php get_footer(); ?>