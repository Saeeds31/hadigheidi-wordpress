<?php
// Theme setup
function hadiTheme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('menus');

    register_nav_menus(array(
        'primary' => __('Primary Menu', 'hadiTheme'),
    ));
}
add_action('after_setup_theme', 'hadiTheme_setup');

// Enqueue styles and scripts
function hadiTheme_scripts() {
    wp_enqueue_style('main-style', get_template_directory_uri() . '/assets/css/main.css', array(), '1.0');
    wp_enqueue_script('main-script', get_template_directory_uri() . '/assets/js/main.js', array(), '1.0', true);
    // Swiper
wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11');
wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11', true);

}
add_action('wp_enqueue_scripts', 'hadiTheme_scripts');
// Custom Site Settings Page
function hadiTheme_settings_page() {
    add_menu_page(
        'Site Settings',
        'Site Settings',
        'manage_options',
        'hadi-site-settings',
        'hadiTheme_settings_page_html',
        'dashicons-admin-settings',
        20
    );
}
add_action('admin_menu', 'hadiTheme_settings_page');

function hadiTheme_settings_page_html() {
    if (!current_user_can('manage_options')) return;

    if (isset($_POST['hadi_save_settings'])) {
        check_admin_referer('hadi_settings_nonce');
        update_option('hadi_logo', intval($_POST['hadi_logo_id']));
        update_option('hadi_twitter', sanitize_text_field($_POST['hadi_twitter']));
        update_option('hadi_instagram', sanitize_text_field($_POST['hadi_instagram']));
        update_option('hadi_hero_desktop', intval($_POST['hadi_hero_desktop_id']));
update_option('hadi_hero_mobile',  intval($_POST['hadi_hero_mobile_id']));
update_option('hadi_about_bg', intval($_POST['hadi_about_bg_id']));
update_option('hadi_about_content', wp_kses_post($_POST['hadi_about_content']));
update_option('hadi_cf7_id', sanitize_text_field($_POST['hadi_cf7_id']));
update_option('hadi_contact_bg', intval($_POST['hadi_contact_bg_id']));
        echo '<div class="updated"><p>Settings saved!</p></div>';
    }

    $logo_id  = get_option('hadi_logo');
    $logo_url = $logo_id ? wp_get_attachment_url($logo_id) : '';
    $twitter  = get_option('hadi_twitter', '');
    $instagram = get_option('hadi_instagram', '');
    ?>
    <div class="wrap">
        <h1>Site Settings</h1>
        <form method="post">
            <?php wp_nonce_field('hadi_settings_nonce'); ?>
            <table class="form-table">

                <tr>
                    <th>Logo</th>
                    <td>
                        <div id="logo-preview" style="margin-bottom:10px;">
                            <?php if ($logo_url): ?>
                                <img src="<?php echo esc_url($logo_url); ?>" style="max-height:80px;">
                            <?php endif; ?>
                        </div>
                        <input type="hidden" name="hadi_logo_id" id="hadi_logo_id" value="<?php echo esc_attr($logo_id); ?>">
                        <button type="button" class="button" id="upload-logo-btn">Select Logo</button>
                        <?php if ($logo_id): ?>
                            <button type="button" class="button" id="remove-logo-btn">Remove</button>
                        <?php endif; ?>
                    </td>
                </tr>

                <tr>
                    <th>Twitter URL</th>
                    <td><input type="url" name="hadi_twitter" value="<?php echo esc_attr($twitter); ?>" class="regular-text"></td>
                </tr>

                <tr>
                    <th>Instagram URL</th>
                    <td><input type="url" name="hadi_instagram" value="<?php echo esc_attr($instagram); ?>" class="regular-text"></td>
                </tr>
<tr>
    <th>Hero Image (Desktop)</th>
    <td>
        <div id="hero-desktop-preview" style="margin-bottom:10px;">
            <?php
            $hd_id  = get_option('hadi_hero_desktop');
            $hd_url = $hd_id ? wp_get_attachment_url($hd_id) : '';
            if ($hd_url) echo '<img src="' . esc_url($hd_url) . '" style="max-height:80px;">';
            ?>
        </div>
        <input type="hidden" name="hadi_hero_desktop_id" id="hadi_hero_desktop_id" value="<?php echo esc_attr(get_option('hadi_hero_desktop')); ?>">
        <button type="button" class="button hero-upload-btn" data-target="hadi_hero_desktop_id" data-preview="hero-desktop-preview">Select Image</button>
    </td>
</tr>
<tr>
    <th>Hero Image (Mobile)</th>
    <td>
        <div id="hero-mobile-preview" style="margin-bottom:10px;">
            <?php
            $hm_id  = get_option('hadi_hero_mobile');
            $hm_url = $hm_id ? wp_get_attachment_url($hm_id) : '';
            if ($hm_url) echo '<img src="' . esc_url($hm_url) . '" style="max-height:80px;">';
            ?>
        </div>
        <input type="hidden" name="hadi_hero_mobile_id" id="hadi_hero_mobile_id" value="<?php echo esc_attr(get_option('hadi_hero_mobile')); ?>">
        <button type="button" class="button hero-upload-btn" data-target="hadi_hero_mobile_id" data-preview="hero-mobile-preview">Select Image</button>
    </td>
</tr>
<tr>
    <th><hr></th>
    <td><hr></td>
</tr>
<tr>
    <th><strong>About Page</strong></th>
    <td></td>
</tr>

<tr>
    <th>About Background Image</th>
    <td>
        <div id="about-bg-preview" style="margin-bottom:10px;">
            <?php
            $ab_id  = get_option('hadi_about_bg');
            $ab_url = $ab_id ? wp_get_attachment_url($ab_id) : '';
            if ($ab_url) echo '<img src="' . esc_url($ab_url) . '" style="max-height:80px;">';
            ?>
        </div>
        <input type="hidden" name="hadi_about_bg_id" id="hadi_about_bg_id" value="<?php echo esc_attr(get_option('hadi_about_bg')); ?>">
        <button type="button" class="button hero-upload-btn" data-target="hadi_about_bg_id" data-preview="about-bg-preview">Select Image</button>
    </td>
</tr>

<tr>
    <th>About Page Content</th>
    <td>
        <?php
        $about_content = get_option('hadi_about_content', '');
        wp_editor($about_content, 'hadi_about_content', array(
            'textarea_name' => 'hadi_about_content',
            'media_buttons' => true,
            'teeny'         => false,
            'textarea_rows' => 15,
        ));
        ?>
    </td>
</tr>
<tr>
    <th><hr></th>
    <td><hr></td>
</tr>
<tr>
    <th><strong>Contact Page</strong></th>
    <td></td>
</tr>
<tr>
    <th>Contact Form 7 ID</th>
    <td>
<input type="text" name="hadi_cf7_id" value="<?php echo esc_attr(get_option('hadi_cf7_id', '')); ?>" class="regular-text">

        <p class="description">Go to Contact > your form and copy the ID from the shortcode</p>
    </td>
</tr>
<tr>
    <th>Contact Background Image</th>
    <td>
        <div id="contact-bg-preview" style="margin-bottom:10px;">
            <?php
            $cb_id  = get_option('hadi_contact_bg');
            $cb_url = $cb_id ? wp_get_attachment_url($cb_id) : '';
            if ($cb_url) echo '<img src="' . esc_url($cb_url) . '" style="max-height:80px;">';
            ?>
        </div>
        <input type="hidden" name="hadi_contact_bg_id" id="hadi_contact_bg_id" value="<?php echo esc_attr(get_option('hadi_contact_bg')); ?>">
        <button type="button" class="button hero-upload-btn" data-target="hadi_contact_bg_id" data-preview="contact-bg-preview">Select Image</button>
    </td>
</tr>
            </table>
            <p class="submit">
                <input type="submit" name="hadi_save_settings" class="button-primary" value="Save Settings">
            </p>
        </form>
    </div>

    <script>
jQuery(document).ready(function($) {

    // Generic media uploader for all buttons
    $('.hero-upload-btn, #upload-logo-btn').on('click', function(e) {
        e.preventDefault();
        var targetInput   = $(this).data('target')  || 'hadi_logo_id';
        var targetPreview = $(this).data('preview') || 'logo-preview';

        var mediaUploader = wp.media({
            title: 'Select Image',
            button: { text: 'Use this image' },
            multiple: false
        });

        mediaUploader.on('select', function() {
            var attachment = mediaUploader.state().get('selection').first().toJSON();
            $('#' + targetInput).val(attachment.id);
            $('#' + targetPreview).html('<img src="' + attachment.url + '" style="max-height:80px;">');
        });

        mediaUploader.open();
    });

    // Remove logo
    $('#remove-logo-btn').on('click', function() {
        $('#hadi_logo_id').val('');
        $('#logo-preview').html('');
    });

});
</script>
    <?php
}
function hadiTheme_admin_scripts($hook) {
    if ($hook === 'toplevel_page_hadi-site-settings') {
        wp_enqueue_media();
    }
}
add_action('admin_enqueue_scripts', 'hadiTheme_admin_scripts');
// Load page-specific templates by slug
function hadiTheme_page_template($template) {
    if (is_page('about')) {
        $new = get_template_directory() . '/page-about.php';
        if (file_exists($new)) return $new;
    }
    if (is_page('contact')) {
        $new = get_template_directory() . '/page-contact.php';
        if (file_exists($new)) return $new;
    }
    if (is_page('projects')) {
        $new = get_template_directory() . '/page-portfolio.php';
        if (file_exists($new)) return $new;
    }
    if (is_page('books')) {
        $new = get_template_directory() . '/page-books.php';
        if (file_exists($new)) return $new;
    }
    return $template;
}
add_filter('page_template', 'hadiTheme_page_template');

// Portfolio Gallery Meta Box
function hadiTheme_portfolio_meta_boxes() {
    add_meta_box(
        'portfolio_gallery',
        'Gallery Images',
        'hadiTheme_portfolio_gallery_html',
        'portfolio',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'hadiTheme_portfolio_meta_boxes');

function hadiTheme_portfolio_gallery_html($post) {
    wp_nonce_field('portfolio_gallery_nonce', 'portfolio_gallery_nonce');
    $gallery_ids = get_post_meta($post->ID, 'portfolio_gallery_ids', true);
    $ids_array   = $gallery_ids ? explode(',', $gallery_ids) : array();
    ?>
    <div id="portfolio-gallery-container" style="display:flex;flex-wrap:wrap;gap:10px;margin-bottom:15px;">
        <?php foreach ($ids_array as $img_id): ?>
            <?php
            $img_id  = trim($img_id);
            $img_url = wp_get_attachment_image_url($img_id, 'thumbnail');
            if (!$img_url) continue;
            ?>
            <div class="gallery-img-item" data-id="<?php echo esc_attr($img_id); ?>" style="position:relative;">
                <img src="<?php echo esc_url($img_url); ?>" style="width:80px;height:80px;object-fit:cover;border-radius:4px;">
                <button type="button" class="remove-gallery-img" data-id="<?php echo esc_attr($img_id); ?>" style="position:absolute;top:-6px;right:-6px;background:red;color:#fff;border:none;border-radius:50%;width:20px;height:20px;cursor:pointer;font-size:12px;line-height:1;">×</button>
            </div>
        <?php endforeach; ?>
    </div>

    <input type="hidden" name="portfolio_gallery_ids" id="portfolio_gallery_ids" value="<?php echo esc_attr($gallery_ids); ?>">
    <button type="button" class="button" id="add-gallery-images">Add Images</button>

    <script>
    jQuery(document).ready(function($) {
        var mediaUploader;

        $('#add-gallery-images').on('click', function(e) {
            e.preventDefault();
            if (mediaUploader) {
                mediaUploader.open();
                return;
            }
            mediaUploader = wp.media({
                title: 'Select Gallery Images',
                button: { text: 'Add to Gallery' },
                multiple: true
            });
            mediaUploader.on('select', function() {
                var attachments = mediaUploader.state().get('selection').toJSON();
                var currentIds  = $('#portfolio_gallery_ids').val();
                var idsArray    = currentIds ? currentIds.split(',') : [];

                attachments.forEach(function(attachment) {
                    if (idsArray.indexOf(String(attachment.id)) === -1) {
                        idsArray.push(attachment.id);
                        $('#portfolio-gallery-container').append(
                            '<div class="gallery-img-item" data-id="' + attachment.id + '" style="position:relative;">' +
                            '<img src="' + attachment.sizes.thumbnail.url + '" style="width:80px;height:80px;object-fit:cover;border-radius:4px;">' +
                            '<button type="button" class="remove-gallery-img" data-id="' + attachment.id + '" style="position:absolute;top:-6px;right:-6px;background:red;color:#fff;border:none;border-radius:50%;width:20px;height:20px;cursor:pointer;font-size:12px;line-height:1;">×</button>' +
                            '</div>'
                        );
                    }
                });

                $('#portfolio_gallery_ids').val(idsArray.join(','));
            });
            mediaUploader.open();
        });

        $(document).on('click', '.remove-gallery-img', function() {
            var id       = $(this).data('id');
            var currentIds = $('#portfolio_gallery_ids').val();
            var idsArray   = currentIds.split(',').filter(function(i) { return i != id; });
            $('#portfolio_gallery_ids').val(idsArray.join(','));
            $(this).closest('.gallery-img-item').remove();
        });
    });
    </script>
    <?php
}

// Save Portfolio Gallery
function hadiTheme_save_portfolio_gallery($post_id) {
    if (!isset($_POST['portfolio_gallery_nonce'])) return;
    if (!wp_verify_nonce($_POST['portfolio_gallery_nonce'], 'portfolio_gallery_nonce')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    if (isset($_POST['portfolio_gallery_ids'])) {
        update_post_meta($post_id, 'portfolio_gallery_ids', sanitize_text_field($_POST['portfolio_gallery_ids']));
    }
}
add_action('save_post_portfolio', 'hadiTheme_save_portfolio_gallery');

// Enqueue media for portfolio
function hadiTheme_portfolio_admin_scripts($hook) {
    global $post;
    if (($hook === 'post-new.php' || $hook === 'post.php') && isset($post) && $post->post_type === 'portfolio') {
        wp_enqueue_media();
    }
}
add_action('admin_enqueue_scripts', 'hadiTheme_portfolio_admin_scripts');
// Portfolio Custom Post Type
function hadiTheme_register_portfolio() {
    register_post_type('portfolio', array(
        'labels' => array(
            'name'          => 'Portfolio',
            'singular_name' => 'Portfolio Item',
            'add_new'       => 'Add New',
            'add_new_item'  => 'Add New Portfolio Item',
            'edit_item'     => 'Edit Portfolio Item',
            'view_item'     => 'View Portfolio Item',
            'all_items'     => 'All Portfolio Items',
        ),
        'public'        => true,
        'has_archive'   => false,
        'supports'      => array('title', 'thumbnail'),
        'menu_icon'     => 'dashicons-camera',
        'rewrite'       => array('slug' => 'projects'),
        'show_in_rest'  => true,
    ));
}
add_action('init', 'hadiTheme_register_portfolio');
// Books Custom Post Type
function hadiTheme_register_books() {
    register_post_type('books', array(
        'labels' => array(
            'name'          => 'Books',
            'singular_name' => 'Book',
            'add_new'       => 'Add New',
            'add_new_item'  => 'Add New Book',
            'edit_item'     => 'Edit Book',
            'all_items'     => 'All Books',
        ),
        'public'       => true,
        'has_archive'  => true,
        'supports'     => array('title', 'editor', 'thumbnail'),
        'menu_icon'    => 'dashicons-book',
        'rewrite'      => array('slug' => 'books'),
        'show_in_rest' => true,
    ));
}
add_action('init', 'hadiTheme_register_books');



// Books archive template
function hadiTheme_books_template($template) {
    if (is_post_type_archive('books')) {
        $new = get_template_directory() . '/page-books.php';
        if (file_exists($new)) return $new;
    }
    return $template;
}
add_filter('archive_template', 'hadiTheme_books_template');
// Skip mail sending failure message for Contact Form 7
add_filter('wpcf7_skip_mail', '__return_true');
