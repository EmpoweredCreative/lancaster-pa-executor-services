<?php
/**
 * ACF Fields - Service Page (single service detail)
 *
 * @package LancasterPAExecutorServices
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Service Page Field Group
 */
function lpes_register_service_page_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_service_page',
        'title' => 'Service Page Content',
        'fields' => array(
            array(
                'key' => 'field_svc_hero_tab',
                'label' => 'Hero',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_svc_hero_image',
                'label' => 'Hero Image',
                'name' => 'hero_image',
                'type' => 'image',
                'instructions' => 'Full-width image at the top. Same style as other pages.',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),

            array(
                'key' => 'field_svc_intro_tab',
                'label' => 'Intro',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_svc_intro_heading',
                'label' => 'Heading',
                'name' => 'intro_heading',
                'type' => 'text',
            ),
            array(
                'key' => 'field_svc_intro_text',
                'label' => 'Paragraph Text',
                'name' => 'intro_text',
                'type' => 'wysiwyg',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),

            array(
                'key' => 'field_svc_content_tab',
                'label' => 'Content (Image + Two Sections)',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_svc_content_image',
                'label' => 'Left Column Image',
                'name' => 'content_image',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),
            array(
                'key' => 'field_svc_block1_heading',
                'label' => 'Right Column – Section 1 Heading',
                'name' => 'content_heading_1',
                'type' => 'text',
            ),
            array(
                'key' => 'field_svc_block1_text',
                'label' => 'Right Column – Section 1 Paragraph',
                'name' => 'content_text_1',
                'type' => 'wysiwyg',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),
            array(
                'key' => 'field_svc_block2_heading',
                'label' => 'Right Column – Section 2 Heading',
                'name' => 'content_heading_2',
                'type' => 'text',
            ),
            array(
                'key' => 'field_svc_block2_text',
                'label' => 'Right Column – Section 2 Paragraph',
                'name' => 'content_text_2',
                'type' => 'wysiwyg',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),

            array(
                'key' => 'field_svc_experience_tab',
                'label' => 'What This Experience Feels Like',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_svc_experience_heading',
                'label' => 'Heading',
                'name' => 'experience_heading',
                'type' => 'text',
                'default_value' => 'What This Experience Feels Like',
            ),
            array(
                'key' => 'field_svc_experience_text',
                'label' => 'Paragraph Text',
                'name' => 'experience_text',
                'type' => 'wysiwyg',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),
            array(
                'key' => 'field_svc_experience_button_text',
                'label' => 'Button Text',
                'name' => 'experience_button_text',
                'type' => 'text',
                'wrapper' => array('width' => '50'),
            ),
            array(
                'key' => 'field_svc_experience_button_link',
                'label' => 'Button Link',
                'name' => 'experience_button_link',
                'type' => 'page_link',
                'wrapper' => array('width' => '50'),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-service.php',
                ),
            ),
        ),
        'menu_order' => 0,
    ));
}
add_action('acf/init', 'lpes_register_service_page_fields');
