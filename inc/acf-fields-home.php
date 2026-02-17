<?php
/**
 * ACF Fields - Home Page
 *
 * Fields appear when editing the page set as the front page (Settings → Reading).
 *
 * @package LancasterPAExecutorServices
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Home Page Field Group
 */
function lpes_register_home_page_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_home_page',
        'title' => 'Home Page Content',
        'fields' => array(
            // ========================================
            // Hero & Compassionate Support
            // ========================================
            array(
                'key' => 'field_home_hero_tab',
                'label' => 'Hero & Compassionate Support',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_hero_image',
                'label' => 'Hero Image',
                'name' => 'hero_image',
                'type' => 'image',
                'instructions' => 'Large image at the top of the homepage. Recommended: 1920×800px.',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),
            array(
                'key' => 'field_support_title',
                'label' => 'Heading (e.g. Compassionate Support)',
                'name' => 'support_title',
                'type' => 'text',
                'default_value' => 'Compassionate Support',
            ),
            array(
                'key' => 'field_support_text',
                'label' => 'Paragraph text under the heading',
                'name' => 'support_text',
                'type' => 'wysiwyg',
                'instructions' => 'The paragraph that appears under the "Compassionate Support" heading. You can use bold, spacing, etc.',
                'default_value' => 'We are here to guide you through every step of the estate process with clarity, kindness, and steady support.',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),
            array(
                'key' => 'field_support_button_text',
                'label' => 'Button text',
                'name' => 'support_button_text',
                'type' => 'text',
                'default_value' => 'Learn More',
                'wrapper' => array('width' => '50'),
            ),
            array(
                'key' => 'field_support_button_link',
                'label' => 'Button link',
                'name' => 'support_button_link',
                'type' => 'page_link',
                'wrapper' => array('width' => '50'),
            ),
            array(
                'key' => 'field_support_image',
                'label' => 'Support section image',
                'name' => 'support_image',
                'type' => 'image',
                'instructions' => 'Image shown next to the Compassionate Support text.',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),

            // ========================================
            // When Things Feel Heavy
            // ========================================
            array(
                'key' => 'field_heavy_tab',
                'label' => 'When Things Feel Heavy',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_heavy_title',
                'label' => 'Section heading',
                'name' => 'heavy_title',
                'type' => 'text',
                'default_value' => 'When Things Feel Heavy',
            ),
            array(
                'key' => 'field_heavy_text',
                'label' => 'Paragraph text',
                'name' => 'heavy_text',
                'type' => 'wysiwyg',
                'instructions' => 'Rich text: bold, spacing, lists, etc.',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),

            // ========================================
            // A Trusted Guide
            // ========================================
            array(
                'key' => 'field_trusted_guide_tab',
                'label' => 'A Trusted Guide',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_trusted_guide_image',
                'label' => 'Section image',
                'name' => 'trusted_guide_image',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),
            array(
                'key' => 'field_trusted_guide_title',
                'label' => 'Section heading',
                'name' => 'trusted_guide_title',
                'type' => 'text',
                'default_value' => 'A Trusted Guide',
            ),
            array(
                'key' => 'field_trusted_guide_text',
                'label' => 'Paragraph text',
                'name' => 'trusted_guide_text',
                'type' => 'wysiwyg',
                'instructions' => 'Rich text: bold, spacing, lists, etc.',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),

            // ========================================
            // A Clear Path Forward
            // ========================================
            array(
                'key' => 'field_clear_path_tab',
                'label' => 'A Clear Path Forward',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_clear_path_title',
                'label' => 'Section heading',
                'name' => 'clear_path_title',
                'type' => 'text',
                'default_value' => 'A Clear Path Forward',
            ),
            array(
                'key' => 'field_clear_path_text',
                'label' => 'Subheading / intro text',
                'name' => 'clear_path_text',
                'type' => 'wysiwyg',
                'instructions' => 'Rich text for intro. Bold, spacing, etc.',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),
            array(
                'key' => 'field_clear_path_steps',
                'label' => 'Steps (numbered items)',
                'name' => 'clear_path_steps',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add step',
                'sub_fields' => array(
                    array(
                        'key' => 'field_step_title',
                        'label' => 'Step title',
                        'name' => 'title',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_step_text',
                        'label' => 'Step description',
                        'name' => 'text',
                        'type' => 'wysiwyg',
                        'instructions' => 'Rich text: bold, spacing, etc.',
                        'tabs' => 'all',
                        'toolbar' => 'full',
                        'media_upload' => 0,
                        'delay' => 0,
                    ),
                ),
            ),

            // ========================================
            // What We Do
            // ========================================
            array(
                'key' => 'field_what_we_do_tab',
                'label' => 'What We Do',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_what_we_do_title',
                'label' => 'Section heading',
                'name' => 'what_we_do_title',
                'type' => 'text',
                'default_value' => 'What We Do',
            ),
            array(
                'key' => 'field_what_we_do_text',
                'label' => 'Intro paragraph',
                'name' => 'what_we_do_text',
                'type' => 'wysiwyg',
                'instructions' => 'Rich text: bold, spacing, lists, etc.',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),
            array(
                'key' => 'field_what_we_do_list',
                'label' => 'Bullet list items',
                'name' => 'what_we_do_list',
                'type' => 'repeater',
                'layout' => 'table',
                'button_label' => 'Add item',
                'sub_fields' => array(
                    array(
                        'key' => 'field_what_item_text',
                        'label' => 'Item text',
                        'name' => 'text',
                        'type' => 'text',
                    ),
                ),
            ),
            array(
                'key' => 'field_what_we_do_image',
                'label' => 'Section image',
                'name' => 'what_we_do_image',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),
            array(
                'key' => 'field_what_we_do_button_text',
                'label' => 'Button text',
                'name' => 'what_we_do_button_text',
                'type' => 'text',
                'default_value' => 'View Services',
                'wrapper' => array('width' => '50'),
            ),
            array(
                'key' => 'field_what_we_do_button_link',
                'label' => 'Button link',
                'name' => 'what_we_do_button_link',
                'type' => 'page_link',
                'wrapper' => array('width' => '50'),
            ),

            // ========================================
            // Trusted by Families
            // ========================================
            array(
                'key' => 'field_trusted_by_tab',
                'label' => 'Trusted by Families',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_trusted_by_title',
                'label' => 'Section heading',
                'name' => 'trusted_by_title',
                'type' => 'text',
                'default_value' => 'Trusted by Families',
            ),
            array(
                'key' => 'field_trusted_by_tagline',
                'label' => 'Tagline under heading',
                'name' => 'trusted_by_tagline',
                'type' => 'text',
            ),
            array(
                'key' => 'field_trusted_by_quote',
                'label' => 'Testimonial quote',
                'name' => 'trusted_by_quote',
                'type' => 'wysiwyg',
                'instructions' => 'Rich text: italics, bold, paragraph spacing, etc.',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),
            array(
                'key' => 'field_trusted_by_author',
                'label' => 'Author name',
                'name' => 'trusted_by_author',
                'type' => 'text',
            ),

            // ========================================
            // Why Seniors Choose Us
            // ========================================
            array(
                'key' => 'field_why_choose_tab',
                'label' => 'Why Seniors Choose Us',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_why_choose_image',
                'label' => 'Section image',
                'name' => 'why_choose_image',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),
            array(
                'key' => 'field_why_choose_title',
                'label' => 'Section heading',
                'name' => 'why_choose_title',
                'type' => 'text',
                'default_value' => 'Why Seniors Choose Us',
            ),
            array(
                'key' => 'field_why_choose_text',
                'label' => 'Intro paragraph',
                'name' => 'why_choose_text',
                'type' => 'wysiwyg',
                'instructions' => 'Rich text: bold, spacing, lists, etc.',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),
            array(
                'key' => 'field_why_choose_list',
                'label' => 'Value propositions',
                'name' => 'why_choose_list',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add value proposition',
                'sub_fields' => array(
                    array(
                        'key' => 'field_why_item_title',
                        'label' => 'Heading',
                        'name' => 'title',
                        'type' => 'text',
                        'instructions' => 'e.g. Trustworthiness, Client-First Commitment',
                    ),
                    array(
                        'key' => 'field_why_item_text',
                        'label' => 'Paragraph',
                        'name' => 'text',
                        'type' => 'wysiwyg',
                        'instructions' => 'Short description for this value proposition.',
                        'tabs' => 'all',
                        'toolbar' => 'full',
                        'media_upload' => 0,
                        'delay' => 0,
                    ),
                ),
            ),

            // ========================================
            // Peace of Mind
            // ========================================
            array(
                'key' => 'field_peace_tab',
                'label' => 'Peace of Mind',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_peace_title',
                'label' => 'Section heading',
                'name' => 'peace_title',
                'type' => 'text',
                'default_value' => 'Peace of Mind',
            ),
            array(
                'key' => 'field_peace_text',
                'label' => 'Paragraph text',
                'name' => 'peace_text',
                'type' => 'wysiwyg',
                'instructions' => 'Rich text: bold, spacing, etc.',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),
            array(
                'key' => 'field_peace_button_text',
                'label' => 'Button text',
                'name' => 'peace_button_text',
                'type' => 'text',
                'default_value' => 'Schedule a Consultation',
                'wrapper' => array('width' => '50'),
            ),
            array(
                'key' => 'field_peace_button_link',
                'label' => 'Button link',
                'name' => 'peace_button_link',
                'type' => 'page_link',
                'wrapper' => array('width' => '50'),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_type',
                    'operator' => '==',
                    'value' => 'front_page',
                ),
            ),
        ),
        'menu_order' => 0,
        'position' => 'normal',
        'style' => 'default',
        'label_placement' => 'top',
        'instruction_placement' => 'label',
    ));
}
add_action('acf/init', 'lpes_register_home_page_fields');

// Bump this when you change the field group (e.g. field types) so JSON is re-exported for Sync.
define('LPES_HOME_PAGE_FIELD_GROUP_VERSION', '2');

/**
 * Write Home Page field group to acf-json once per version so it can replace the old group on sync.
 * After theme update, go to ACF → Field Groups and click "Sync" on Home Page Content.
 */
function lpes_maybe_export_home_page_field_group_to_json() {
    if (!function_exists('acf_write_json_field_group') || !function_exists('acf_get_local_field_group')) {
        return;
    }
    if (get_option('lpes_home_page_json_exported') === LPES_HOME_PAGE_FIELD_GROUP_VERSION) {
        return;
    }
    $group = acf_get_local_field_group('group_home_page');
    if (!$group || empty($group['key'])) {
        return;
    }
    $group['fields'] = function_exists('acf_get_local_fields') ? acf_get_local_fields($group['key']) : array();
    acf_write_json_field_group($group);
    update_option('lpes_home_page_json_exported', LPES_HOME_PAGE_FIELD_GROUP_VERSION);
}
add_action('acf/init', 'lpes_maybe_export_home_page_field_group_to_json', 20);
