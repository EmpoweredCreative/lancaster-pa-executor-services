<?php
/**
 * Lancaster PA Executor Services Theme Functions
 *
 * @package LancasterPAExecutorServices
 * @version 1.0.0
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define theme constants
define('LPES_THEME_VERSION', '1.0.1');
define('LPES_THEME_DIR', get_template_directory());
define('LPES_THEME_URI', get_template_directory_uri());

/**
 * Include theme setup files
 */
require_once LPES_THEME_DIR . '/inc/theme-setup.php';
require_once LPES_THEME_DIR . '/inc/customizer.php';

/**
 * Include ACF field definitions (only if ACF is active)
 */
if (class_exists('ACF')) {
    require_once LPES_THEME_DIR . '/inc/acf-fields.php';
    require_once LPES_THEME_DIR . '/inc/acf-options.php';
}

/**
 * Enqueue styles and scripts
 */
function lpes_enqueue_assets() {
    // Main stylesheet
    wp_enqueue_style(
        'lpes-main-style',
        LPES_THEME_URI . '/assets/css/main.css',
        array(),
        LPES_THEME_VERSION
    );

    // Brand fonts: Lora (headings, buttons) from Google Fonts. Gesta (paragraphs) is not on Google Fonts;
    // add Gesta via Adobe Fonts/Typekit or self-host and enqueue here if you have a license.
    wp_enqueue_style(
        'lpes-google-fonts',
        'https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,500;0,600;0,700;1,400;1,500&family=Playfair+Display:wght@400;600&display=swap',
        array(),
        null
    );

    // Main JavaScript
    wp_enqueue_script(
        'lpes-main-script',
        LPES_THEME_URI . '/assets/js/main.js',
        array(),
        LPES_THEME_VERSION,
        true
    );

    // Pass data to JavaScript
    wp_localize_script('lpes-main-script', 'lpesData', array(
        'ajaxUrl' => admin_url('admin-ajax.php'),
        'siteUrl' => home_url(),
    ));
}
add_action('wp_enqueue_scripts', 'lpes_enqueue_assets');

/**
 * Admin notice if ACF Pro is not installed
 */
function lpes_acf_admin_notice() {
    if (!class_exists('ACF')) {
        echo '<div class="notice notice-error"><p>';
        echo '<strong>Lancaster PA Executor Services Theme:</strong> This theme requires Advanced Custom Fields Pro to function properly. ';
        echo 'Please install and activate ACF Pro.';
        echo '</p></div>';
    }
}
add_action('admin_notices', 'lpes_acf_admin_notice');
