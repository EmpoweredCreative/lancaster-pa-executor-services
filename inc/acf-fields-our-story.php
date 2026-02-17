<?php
/**
 * ACF Fields - Our Story Page
 *
 * @package LancasterPAExecutorServices
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Our Story Page Field Group
 */
function lpes_register_our_story_page_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_our_story_page',
        'title' => 'Our Story Page Content',
        'fields' => array(
            array(
                'key' => 'field_os_hero_tab',
                'label' => 'Hero',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_os_hero_image',
                'label' => 'Hero Image',
                'name' => 'hero_image',
                'type' => 'image',
                'instructions' => 'Full-width image at the top. Same style as homepage.',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),

            array(
                'key' => 'field_os_where_tab',
                'label' => 'Where it Began',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_os_where_title',
                'label' => 'Section Heading',
                'name' => 'where_began_title',
                'type' => 'text',
                'default_value' => 'Where it Began',
            ),
            array(
                'key' => 'field_os_where_text',
                'label' => 'Paragraph Text',
                'name' => 'where_began_text',
                'type' => 'wysiwyg',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),

            array(
                'key' => 'field_os_foundation_tab',
                'label' => 'A Foundation of Experience and Professional Standards',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_os_foundation_title',
                'label' => 'Section Heading',
                'name' => 'foundation_title',
                'type' => 'text',
                'default_value' => 'A Foundation of Experience and Professional Standards',
            ),
            array(
                'key' => 'field_os_foundation_text',
                'label' => 'Paragraph Text',
                'name' => 'foundation_text',
                'type' => 'wysiwyg',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),
            array(
                'key' => 'field_os_foundation_subheading',
                'label' => 'Subheading (below paragraph)',
                'name' => 'foundation_subheading',
                'type' => 'text',
            ),
            array(
                'key' => 'field_os_foundation_logos',
                'label' => 'Logos (add up to 3: logo image + brief text underneath)',
                'name' => 'foundation_logos',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Logo',
                'min' => 0,
                'max' => 3,
                'sub_fields' => array(
                    array(
                        'key' => 'field_os_foundation_logo_image',
                        'label' => 'Logo',
                        'name' => 'logo',
                        'type' => 'image',
                        'return_format' => 'array',
                        'preview_size' => 'thumbnail',
                    ),
                    array(
                        'key' => 'field_os_foundation_logo_text',
                        'label' => 'Text (under logo)',
                        'name' => 'text',
                        'type' => 'text',
                    ),
                ),
            ),

            array(
                'key' => 'field_os_personal_tab',
                'label' => 'A Personal Approach',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_os_personal_title',
                'label' => 'Section Heading',
                'name' => 'personal_title',
                'type' => 'text',
                'default_value' => 'A Personal Approach',
            ),
            array(
                'key' => 'field_os_personal_subheading',
                'label' => 'Subheading',
                'name' => 'personal_subheading',
                'type' => 'text',
                'default_value' => 'Care, clarity, and respect guide every step.',
            ),
            array(
                'key' => 'field_os_personal_content',
                'label' => 'Content',
                'name' => 'personal_content',
                'type' => 'wysiwyg',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),
            array(
                'key' => 'field_os_personal_image',
                'label' => 'Image',
                'name' => 'personal_image',
                'type' => 'image',
                'instructions' => 'Image on the left side of the section.',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),
            array(
                'key' => 'field_os_personal_button_text',
                'label' => 'Button Text',
                'name' => 'personal_button_text',
                'type' => 'text',
                'default_value' => "Let's Talk",
                'wrapper' => array('width' => '50'),
            ),
            array(
                'key' => 'field_os_personal_button_link',
                'label' => 'Button Link',
                'name' => 'personal_button_link',
                'type' => 'page_link',
                'post_type' => array('page'),
                'wrapper' => array('width' => '50'),
            ),

            array(
                'key' => 'field_os_guides_tab',
                'label' => 'What Guides Our Work',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_os_guides_heading',
                'label' => 'Section Heading',
                'name' => 'guides_heading',
                'type' => 'text',
                'default_value' => 'What Guides Our Work',
            ),
            array(
                'key' => 'field_os_guides_intro',
                'label' => 'Intro (e.g. "We believe:")',
                'name' => 'guides_intro',
                'type' => 'text',
                'default_value' => 'We believe:',
            ),
            array(
                'key' => 'field_os_guides_items',
                'label' => 'Bullet Points',
                'name' => 'guides_items',
                'type' => 'repeater',
                'layout' => 'table',
                'button_label' => 'Add Point',
                'sub_fields' => array(
                    array(
                        'key' => 'field_os_guides_item_text',
                        'label' => 'Text',
                        'name' => 'text',
                        'type' => 'text',
                    ),
                ),
            ),

            array(
                'key' => 'field_os_rooting_tab',
                'label' => 'Rooting In Trust, Today and Always',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_os_rooting_title',
                'label' => 'Section Heading',
                'name' => 'rooting_title',
                'type' => 'text',
                'default_value' => 'Rooting In Trust, Today and Always',
            ),
            array(
                'key' => 'field_os_rooting_text',
                'label' => 'Paragraph Text',
                'name' => 'rooting_text',
                'type' => 'wysiwyg',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-our-story.php',
                ),
            ),
        ),
        'menu_order' => 0,
    ));
}
add_action('acf/init', 'lpes_register_our_story_page_fields');
