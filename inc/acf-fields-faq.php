<?php
/**
 * ACF Fields - FAQ Page
 *
 * @package LancasterPAExecutorServices
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register FAQ Page Field Group
 */
function lpes_register_faq_page_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_faq_page',
        'title' => 'FAQ Page Content',
        'fields' => array(
            // Hero Tab
            array(
                'key' => 'field_faq_hero_tab',
                'label' => 'Hero Section',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_faq_hero_image',
                'label' => 'Hero Image',
                'name' => 'hero_image',
                'type' => 'image',
                'instructions' => 'Full-width image at the top. Same style as other pages.',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),

            // FAQ List Tab
            array(
                'key' => 'field_faq_list_tab',
                'label' => 'FAQ List',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_faq_list_heading',
                'label' => 'Section Heading',
                'name' => 'faq_list_heading',
                'type' => 'text',
            ),
            array(
                'key' => 'field_faq_intro',
                'label' => 'Introduction Text',
                'name' => 'faq_intro',
                'type' => 'textarea',
                'rows' => 3,
            ),
            array(
                'key' => 'field_faq_items',
                'label' => 'FAQ Items',
                'name' => 'faq_items',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add FAQ',
                'sub_fields' => array(
                    array(
                        'key' => 'field_faq_question',
                        'label' => 'Question',
                        'name' => 'question',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_faq_answer',
                        'label' => 'Answer',
                        'name' => 'answer',
                        'type' => 'wysiwyg',
                        'media_upload' => 0,
                        'tabs' => 'all',
                        'toolbar' => 'basic',
                    ),
                ),
            ),

            // CTA Tab
            array(
                'key' => 'field_faq_cta_tab',
                'label' => 'CTA Section',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_faq_cta_title',
                'label' => 'CTA Title',
                'name' => 'cta_title',
                'type' => 'text',
                'default_value' => 'Still Have Questions?',
            ),
            array(
                'key' => 'field_faq_cta_text',
                'label' => 'CTA Text',
                'name' => 'cta_text',
                'type' => 'textarea',
                'rows' => 2,
            ),
            array(
                'key' => 'field_faq_cta_button_text',
                'label' => 'Button Text',
                'name' => 'cta_button_text',
                'type' => 'text',
                'default_value' => 'Contact Us',
                'wrapper' => array('width' => '50'),
            ),
            array(
                'key' => 'field_faq_cta_button_link',
                'label' => 'Button Link',
                'name' => 'cta_button_link',
                'type' => 'page_link',
                'wrapper' => array('width' => '50'),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-faq.php',
                ),
            ),
        ),
        'menu_order' => 0,
    ));
}
add_action('acf/init', 'lpes_register_faq_page_fields');
