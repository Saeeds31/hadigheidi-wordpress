<?php get_header(); ?>

<main id="book-single-page">

    <?php
    $book_id   = get_the_ID();
    $thumb_id  = get_post_thumbnail_id($book_id);
    $thumb_url = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'full') : '';
    $title     = get_the_title();
    $content   = apply_filters('the_content', get_the_content());
    ?>

    <div class="book-single-wrapper">

        <h1 class="book-single-title"><?php echo esc_html($title); ?></h1>

        <div class="book-single-text">
            <?php echo $content; ?>
        </div>

        <?php if ($thumb_url): ?>
            <div class="book-single-image-wrap">
                <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($title); ?>" class="book-single-image">
            </div>
        <?php endif; ?>

        <a href="<?php echo get_post_type_archive_link('books'); ?>" class="book-back-link">← Back to Books</a>

    </div>

</main>

<?php get_footer(); ?>