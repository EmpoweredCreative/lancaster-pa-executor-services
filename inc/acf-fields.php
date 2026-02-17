<?php
/**
 * ACF Field Definitions
 *
 * Main file that includes all ACF field group definitions.
 * Fields are defined programmatically for version control.
 *
 * @package LancasterPAExecutorServices
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Set ACF JSON save point
 * This allows ACF field groups to be version controlled
 */
function lpes_acf_json_save_point($path) {
    return LPES_THEME_DIR . '/acf-json';
}
add_filter('acf/settings/save_json', 'lpes_acf_json_save_point');

/**
 * Set ACF JSON load point
 */
function lpes_acf_json_load_point($paths) {
    unset($paths[0]);
    $paths[] = LPES_THEME_DIR . '/acf-json';
    return $paths;
}
add_filter('acf/settings/load_json', 'lpes_acf_json_load_point');

/**
 * Include page-specific field definitions
 */
require_once LPES_THEME_DIR . '/inc/acf-fields-home.php';
require_once LPES_THEME_DIR . '/inc/acf-fields-about.php';
require_once LPES_THEME_DIR . '/inc/acf-fields-services.php';
require_once LPES_THEME_DIR . '/inc/acf-fields-contact.php';
require_once LPES_THEME_DIR . '/inc/acf-fields-faq.php';
require_once LPES_THEME_DIR . '/inc/acf-fields-meet-the-team.php';
require_once LPES_THEME_DIR . '/inc/acf-fields-our-story.php';
require_once LPES_THEME_DIR . '/inc/acf-fields-trust-community.php';
require_once LPES_THEME_DIR . '/inc/acf-fields-referral-partners.php';
require_once LPES_THEME_DIR . '/inc/acf-fields-service.php';

/**
 * Helper function to get page ID by slug
 */
function lpes_get_page_id_by_slug($slug) {
    $page = get_page_by_path($slug);
    return $page ? $page->ID : 0;
}
