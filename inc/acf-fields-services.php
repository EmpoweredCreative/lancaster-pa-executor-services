<?php
/**
 * ACF Fields - Services Page
 *
 * @package LancasterPAExecutorServices
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Services Page Field Group
 */
function lpes_register_services_page_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_services_page',
        'title' => 'Services Page Content',
        'fields' => array(
            // Hero (image only – same as homepage hero image)
            array(
                'key' => 'field_services_hero_tab',
                'label' => 'Hero Image',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_services_hero_image',
                'label' => 'Hero Image',
                'name' => 'hero_image',
                'type' => 'image',
                'instructions' => 'Full-width image at the top. Uses placeholder if empty. Same style as homepage hero image.',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),

            // Planning for Peace of Mind (appears first after hero; same style as “When Things Feel Heavy”)
            array(
                'key' => 'field_services_planning_tab',
                'label' => 'Planning for Peace of Mind',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_services_planning_title',
                'label' => 'Section Heading',
                'name' => 'planning_title',
                'type' => 'text',
                'default_value' => 'Planning for Peace of Mind',
            ),
            array(
                'key' => 'field_services_planning_text',
                'label' => 'Paragraph Text',
                'name' => 'planning_text',
                'type' => 'wysiwyg',
                'instructions' => 'Rich text: bold, spacing, etc.',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),

            // Services List (white background section)
            array(
                'key' => 'field_services_list_tab',
                'label' => 'Services List',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_services_list_heading',
                'label' => 'Section Heading',
                'name' => 'services_list_heading',
                'type' => 'text',
                'instructions' => 'Optional. Uses divider underline like other sections.',
            ),
            array(
                'key' => 'field_services_intro',
                'label' => 'Introduction Text',
                'name' => 'services_intro',
                'type' => 'wysiwyg',
                'media_upload' => 0,
                'tabs' => 'all',
                'toolbar' => 'basic',
            ),
            array(
                'key' => 'field_services_list',
                'label' => 'Services',
                'name' => 'services_list',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Service',
                'sub_fields' => array(
                    array(
                        'key' => 'field_service_icon',
                        'label' => 'Icon',
                        'name' => 'icon',
                        'type' => 'image',
                        'return_format' => 'array',
                        'preview_size' => 'thumbnail',
                        'wrapper' => array('width' => '15'),
                    ),
                    array(
                        'key' => 'field_service_name',
                        'label' => 'Service Name (Line 1)',
                        'name' => 'name',
                        'type' => 'text',
                        'instructions' => 'First line of the card heading.',
                        'wrapper' => array('width' => '50'),
                    ),
                    array(
                        'key' => 'field_service_name_line_2',
                        'label' => 'Service Name (Line 2)',
                        'name' => 'name_line_2',
                        'type' => 'text',
                        'instructions' => 'Optional second line so the heading breaks into two lines.',
                        'wrapper' => array('width' => '50'),
                    ),
                    array(
                        'key' => 'field_service_description',
                        'label' => 'Description',
                        'name' => 'description',
                        'type' => 'wysiwyg',
                        'media_upload' => 0,
                        'tabs' => 'all',
                        'toolbar' => 'basic',
                    ),
                    array(
                        'key' => 'field_service_features',
                        'label' => 'Key Features',
                        'name' => 'features',
                        'type' => 'repeater',
                        'layout' => 'table',
                        'button_label' => 'Add Feature',
                        'sub_fields' => array(
                            array(
                                'key' => 'field_service_feature_text',
                                'label' => 'Feature',
                                'name' => 'text',
                                'type' => 'text',
                            ),
                        ),
                    ),
                    array(
                        'key' => 'field_service_button_text',
                        'label' => 'Button Text',
                        'name' => 'button_text',
                        'type' => 'text',
                        'default_value' => 'Learn More',
                        'placeholder' => 'Learn More',
                        'instructions' => 'Button on this card (e.g. Learn More).',
                        'wrapper' => array('width' => '50'),
                    ),
                    array(
                        'key' => 'field_service_button_link',
                        'label' => 'Button Link',
                        'name' => 'button_link',
                        'type' => 'page_link',
                        'post_type' => array('page'),
                        'instructions' => 'Where this card\'s button goes.',
                        'wrapper' => array('width' => '50'),
                    ),
                ),
            ),
            array(
                'key' => 'field_services_list_below_heading',
                'label' => 'Below Cards: Subheading',
                'name' => 'services_list_below_heading',
                'type' => 'text',
                'instructions' => 'Subheading and block shown below the service cards (same blue area).',
            ),
            array(
                'key' => 'field_services_list_below_text',
                'label' => 'Below Cards: Text',
                'name' => 'services_list_below_text',
                'type' => 'textarea',
                'rows' => 3,
            ),
            array(
                'key' => 'field_services_list_below_button_text',
                'label' => 'Below Cards: Button Text',
                'name' => 'services_list_below_button_text',
                'type' => 'text',
                'default_value' => 'Learn More',
                'wrapper' => array('width' => '50'),
            ),
            array(
                'key' => 'field_services_list_below_button_link',
                'label' => 'Below Cards: Button Link',
                'name' => 'services_list_below_button_link',
                'type' => 'page_link',
                'post_type' => array('page'),
                'wrapper' => array('width' => '50'),
            ),

            // Testimonials (shown below Ways We Help on Services page)
            array(
                'key' => 'field_services_testimonials_tab',
                'label' => 'Testimonials',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_services_testimonials_title',
                'label' => 'Section Heading',
                'name' => 'testimonials_title',
                'type' => 'text',
                'default_value' => 'What Our Clients Say',
            ),
            array(
                'key' => 'field_services_testimonials_items',
                'label' => 'Testimonials',
                'name' => 'testimonials_items',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Testimonial',
                'sub_fields' => array(
                    array(
                        'key' => 'field_services_testimonial_quote',
                        'label' => 'Quote',
                        'name' => 'quote',
                        'type' => 'textarea',
                        'rows' => 3,
                    ),
                    array(
                        'key' => 'field_services_testimonial_author',
                        'label' => 'Author',
                        'name' => 'author',
                        'type' => 'text',
                    ),
                ),
            ),

            // A Clear Path Forward (shown below Testimonials on Services page)
            array(
                'key' => 'field_services_clear_path_tab',
                'label' => 'A Clear Path Forward',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_services_clear_path_title',
                'label' => 'Section Heading',
                'name' => 'clear_path_title',
                'type' => 'text',
                'default_value' => 'A Clear Path Forward',
            ),
            array(
                'key' => 'field_services_clear_path_text',
                'label' => 'Subheading / Intro Text',
                'name' => 'clear_path_text',
                'type' => 'wysiwyg',
                'instructions' => 'Rich text for intro. Bold, spacing, etc.',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),
            array(
                'key' => 'field_services_clear_path_steps',
                'label' => 'Steps (numbered items)',
                'name' => 'clear_path_steps',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Step',
                'sub_fields' => array(
                    array(
                        'key' => 'field_services_step_title',
                        'label' => 'Step Title',
                        'name' => 'title',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_services_step_text',
                        'label' => 'Step Description',
                        'name' => 'text',
                        'type' => 'wysiwyg',
                        'tabs' => 'all',
                        'toolbar' => 'full',
                        'media_upload' => 0,
                        'delay' => 0,
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-services.php',
                ),
            ),
        ),
        'menu_order' => 0,
    ));
}
add_action('acf/init', 'lpes_register_services_page_fields');
