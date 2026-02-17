<?php
/**
 * Theme Setup
 *
 * Register theme supports, menus, image sizes, and other core functionality.
 *
 * @package LancasterPAExecutorServices
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 */
function lpes_theme_setup() {
    /*
     * Make theme available for translation.
     */
    load_theme_textdomain('lancasterpaexecutorservices', LPES_THEME_DIR . '/languages');

    /*
     * Let WordPress manage the document title.
     */
    add_theme_support('title-tag');

    /*
     * Enable support for Post Thumbnails on posts and pages.
     */
    add_theme_support('post-thumbnails');

    /*
     * Add custom image sizes
     */
    add_image_size('hero', 1920, 1080, true);      // Hero images
    add_image_size('card', 600, 400, true);        // Service cards
    add_image_size('team', 400, 400, true);        // Team member photos
    add_image_size('gallery', 800, 600, true);     // Gallery images
    add_image_size('thumbnail-square', 300, 300, true);

    /*
     * Register Navigation Menus
     */
    register_nav_menus(array(
        'primary'          => esc_html__('Primary Menu', 'lancasterpaexecutorservices'),
        'footer'           => esc_html__('Footer Menu', 'lancasterpaexecutorservices'),
        'footer-services'  => esc_html__('Footer Services Menu', 'lancasterpaexecutorservices'),
    ));

    /*
     * Switch default core markup for search form, comment form, and comments
     * to output valid HTML5.
     */
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    /*
     * Add support for core custom logo.
     */
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    /*
     * Add support for responsive embeds.
     */
    add_theme_support('responsive-embeds');

    /*
     * Add support for editor styles.
     */
    add_theme_support('editor-styles');

    /*
     * Add support for wide and full alignment in Gutenberg.
     */
    add_theme_support('align-wide');

    /*
     * Disable custom colors in the block editor (enforce brand colors)
     */
    add_theme_support('disable-custom-colors');

    /*
     * Add custom editor color palette (Brand Colors)
     */
    add_theme_support('editor-color-palette', array(
        array(
            'name'  => esc_html__('Primary', 'lancasterpaexecutorservices'),
            'slug'  => 'primary',
            'color' => '#003E6B',
        ),
        array(
            'name'  => esc_html__('Secondary', 'lancasterpaexecutorservices'),
            'slug'  => 'secondary',
            'color' => '#FBF8F5',
        ),
        array(
            'name'  => esc_html__('Tertiary', 'lancasterpaexecutorservices'),
            'slug'  => 'tertiary',
            'color' => '#255D90',
        ),
        array(
            'name'  => esc_html__('Accent', 'lancasterpaexecutorservices'),
            'slug'  => 'accent',
            'color' => '#C09767',
        ),
        array(
            'name'  => esc_html__('White', 'lancasterpaexecutorservices'),
            'slug'  => 'white',
            'color' => '#ffffff',
        ),
    ));
}
add_action('after_setup_theme', 'lpes_theme_setup');

/**
 * Register widget areas.
 */
function lpes_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Sidebar', 'lancasterpaexecutorservices'),
        'id'            => 'sidebar-1',
        'description'   => esc_html__('Add widgets here for the sidebar.', 'lancasterpaexecutorservices'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'lpes_widgets_init');

/**
 * Add custom body classes
 */
function lpes_body_classes($classes) {
    // Add page slug as body class
    if (is_page()) {
        global $post;
        $classes[] = 'page-' . $post->post_name;
    }

    // Add class if no sidebar
    if (!is_active_sidebar('sidebar-1')) {
        $classes[] = 'no-sidebar';
    }

    return $classes;
}
add_filter('body_class', 'lpes_body_classes');

/**
 * Modify excerpt length
 */
function lpes_excerpt_length($length) {
    return 25;
}
add_filter('excerpt_length', 'lpes_excerpt_length');

/**
 * Modify excerpt more string
 */
function lpes_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'lpes_excerpt_more');

/**
 * Allow SVG uploads
 */
function lpes_mime_types($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'lpes_mime_types');

/**
 * Disable Gutenberg for pages (ACF handles page content)
 */
function lpes_disable_gutenberg_for_pages($use_block_editor, $post_type) {
    if ($post_type === 'page') {
        return false;
    }
    return $use_block_editor;
}
add_filter('use_block_editor_for_post_type', 'lpes_disable_gutenberg_for_pages', 10, 2);

/**
 * Remove WordPress emoji scripts
 */
function lpes_disable_emojis() {
    remove_action('wp_head', 'print_emoji_detection_script', 7);
    remove_action('admin_print_scripts', 'print_emoji_detection_script');
    remove_action('wp_print_styles', 'print_emoji_styles');
    remove_action('admin_print_styles', 'print_emoji_styles');
    remove_filter('the_content_feed', 'wp_staticize_emoji');
    remove_filter('comment_text_rss', 'wp_staticize_emoji');
    remove_filter('wp_mail', 'wp_staticize_emoji_for_email');
}
add_action('init', 'lpes_disable_emojis');
