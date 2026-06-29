<?php get_header(); ?>

<main id="books-page">
    <div class="books-wrapper">

        <h1 class="books-title">Books</h1>

        <?php
        $books = get_posts(array(
            'post_type'      => 'books',
            'posts_per_page' => -1,
            'order'          => 'ASC',
        ));
        ?>

        <div class="books-grid">
            <?php foreach ($books as $book): ?>
                <?php
                $thumb_id  = get_post_thumbnail_id($book->ID);
                $thumb_url = $thumb_id ? wp_get_attachment_image_url($thumb_id, 'full') : '';
                $title     = $book->post_title;
                ?>
                <a href="<?php echo get_permalink($book->ID); ?>" class="book-item">
                    <div class="book-cover">
                        <?php if ($thumb_url): ?>
                            <img src="<?php echo esc_url($thumb_url); ?>" alt="<?php echo esc_attr($title); ?>">
                        <?php endif; ?>
                        <div class="book-overlay">
                            <span>View</span>
                        </div>
                    </div>
                    <h3 class="book-title"><?php echo esc_html($title); ?></h3>
                </a>
            <?php endforeach; ?>
        </div>

    </div>
</main>

<?php get_footer(); ?>