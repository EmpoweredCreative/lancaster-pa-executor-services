<?php
/**
 * ACF Fields - Referral Partners Page
 *
 * @package LancasterPAExecutorServices
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Referral Partners Page Field Group
 */
function lpes_register_referral_partners_page_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_referral_partners_page',
        'title' => 'Referral Partners Page Content',
        'fields' => array(
            array(
                'key' => 'field_rp_hero_tab',
                'label' => 'Hero',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_rp_hero_image',
                'label' => 'Hero Image',
                'name' => 'hero_image',
                'type' => 'image',
                'instructions' => 'Full-width image at the top. Same style as other pages.',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),

            array(
                'key' => 'field_rp_intro_tab',
                'label' => 'Intro',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_rp_intro_heading',
                'label' => 'Heading',
                'name' => 'intro_heading',
                'type' => 'text',
            ),
            array(
                'key' => 'field_rp_intro_text',
                'label' => 'Paragraph Text',
                'name' => 'intro_text',
                'type' => 'wysiwyg',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),

            array(
                'key' => 'field_rp_featured_tab',
                'label' => '#1 Referral Partner',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_rp_featured_heading',
                'label' => 'Heading',
                'name' => 'featured_heading',
                'type' => 'text',
            ),
            array(
                'key' => 'field_rp_featured_logo',
                'label' => 'Logo',
                'name' => 'featured_logo',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),
            array(
                'key' => 'field_rp_featured_url',
                'label' => 'URL',
                'name' => 'featured_url',
                'type' => 'url',
            ),
            array(
                'key' => 'field_rp_featured_text',
                'label' => 'Paragraph Text',
                'name' => 'featured_text',
                'type' => 'wysiwyg',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),

            array(
                'key' => 'field_rp_partners_tab',
                'label' => 'Other Referral Partners',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_rp_partners',
                'label' => 'Partners',
                'name' => 'referral_partners',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Partner',
                'sub_fields' => array(
                    array(
                        'key' => 'field_rp_partner_logo',
                        'label' => 'Logo',
                        'name' => 'logo',
                        'type' => 'image',
                        'return_format' => 'array',
                        'preview_size' => 'medium',
                    ),
                    array(
                        'key' => 'field_rp_partner_heading',
                        'label' => 'Heading',
                        'name' => 'heading',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_rp_partner_url',
                        'label' => 'URL',
                        'name' => 'url',
                        'type' => 'url',
                    ),
                ),
            ),

            array(
                'key' => 'field_rp_provider_network_tab',
                'label' => 'Senior Services Provider Network',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_rp_provider_network',
                'label' => 'Provider Logos',
                'name' => 'provider_network',
                'type' => 'repeater',
                'instructions' => 'Logos with hyperlinks. Shown in a carousel.',
                'layout' => 'block',
                'button_label' => 'Add Provider',
                'sub_fields' => array(
                    array(
                        'key' => 'field_rp_provider_logo',
                        'label' => 'Logo',
                        'name' => 'logo',
                        'type' => 'image',
                        'return_format' => 'array',
                        'preview_size' => 'medium',
                    ),
                    array(
                        'key' => 'field_rp_provider_url',
                        'label' => 'Link URL',
                        'name' => 'url',
                        'type' => 'url',
                    ),
                ),
            ),

            array(
                'key' => 'field_rp_cta_tab',
                'label' => 'CTA Section',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_rp_cta_title',
                'label' => 'CTA Title',
                'name' => 'cta_title',
                'type' => 'text',
                'default_value' => 'Ready to Partner?',
            ),
            array(
                'key' => 'field_rp_cta_text',
                'label' => 'CTA Text',
                'name' => 'cta_text',
                'type' => 'textarea',
                'rows' => 2,
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-referral-partners.php',
                ),
            ),
        ),
        'menu_order' => 0,
    ));
}
add_action('acf/init', 'lpes_register_referral_partners_page_fields');
