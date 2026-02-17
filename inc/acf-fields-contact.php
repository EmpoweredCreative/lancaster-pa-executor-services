<?php
/**
 * ACF Fields - Contact Page
 *
 * @package LancasterPAExecutorServices
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Contact Page Field Group
 */
function lpes_register_contact_page_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_contact_page',
        'title' => 'Contact Page Content',
        'fields' => array(
            // Hero Tab
            array(
                'key' => 'field_contact_hero_tab',
                'label' => 'Hero Section',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_contact_hero_title',
                'label' => 'Hero Title',
                'name' => 'hero_title',
                'type' => 'text',
                'instructions' => 'Shown in the compact hero (e.g. "Get In Touch").',
                'default_value' => 'Get in Touch',
            ),

            // Content Tab
            array(
                'key' => 'field_contact_content_tab',
                'label' => 'Contact Content',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_contact_intro_title',
                'label' => 'Intro Title',
                'name' => 'contact_intro_title',
                'type' => 'text',
                'default_value' => 'Get in Touch',
            ),
            array(
                'key' => 'field_contact_intro_text',
                'label' => 'Intro Text',
                'name' => 'contact_intro_text',
                'type' => 'textarea',
                'rows' => 3,
            ),
            array(
                'key' => 'field_contact_use_global',
                'label' => 'Use Global Contact Info?',
                'name' => 'use_global_contact',
                'type' => 'true_false',
                'instructions' => 'Enable to use contact info from Theme Options instead of page-specific',
                'default_value' => 1,
                'ui' => 1,
            ),
            array(
                'key' => 'field_contact_phone',
                'label' => 'Phone Number',
                'name' => 'contact_phone',
                'type' => 'text',
                'conditional_logic' => array(
                    array(
                        array(
                            'field' => 'field_contact_use_global',
                            'operator' => '!=',
                            'value' => '1',
                        ),
                    ),
                ),
            ),
            array(
                'key' => 'field_contact_email',
                'label' => 'Email Address',
                'name' => 'contact_email',
                'type' => 'email',
                'conditional_logic' => array(
                    array(
                        array(
                            'field' => 'field_contact_use_global',
                            'operator' => '!=',
                            'value' => '1',
                        ),
                    ),
                ),
            ),
            array(
                'key' => 'field_contact_address',
                'label' => 'Address',
                'name' => 'contact_address',
                'type' => 'textarea',
                'rows' => 3,
                'conditional_logic' => array(
                    array(
                        array(
                            'field' => 'field_contact_use_global',
                            'operator' => '!=',
                            'value' => '1',
                        ),
                    ),
                ),
            ),

            // Form Tab
            array(
                'key' => 'field_contact_form_tab',
                'label' => 'Contact Form',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_contact_form_title',
                'label' => 'Form Title',
                'name' => 'form_title',
                'type' => 'text',
                'default_value' => 'Send Us a Message',
            ),
            array(
                'key' => 'field_contact_form_shortcode',
                'label' => 'Contact Form Shortcode',
                'name' => 'form_shortcode',
                'type' => 'text',
                'instructions' => 'Enter the shortcode for your contact form (e.g., Gravity Forms, Contact Form 7, WPForms)',
                'placeholder' => '[gravityform id="1" title="false"]',
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-contact.php',
                ),
            ),
        ),
        'menu_order' => 0,
    ));
}
add_action('acf/init', 'lpes_register_contact_page_fields');
