<?php
/**
 * ACF Fields - Meet the Team Page
 *
 * @package LancasterPAExecutorServices
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Meet the Team Page Field Group
 */
function lpes_register_meet_the_team_page_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_meet_the_team_page',
        'title' => 'Meet the Team Page Content',
        'fields' => array(
            array(
                'key' => 'field_mtt_hero_tab',
                'label' => 'Hero',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_mtt_hero_image',
                'label' => 'Hero Image',
                'name' => 'hero_image',
                'type' => 'image',
                'instructions' => 'Full-width image at the top. Same style as Home and Our Services.',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),

            array(
                'key' => 'field_mtt_people_tab',
                'label' => 'People You Can Trust',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_mtt_people_title',
                'label' => 'Section Heading',
                'name' => 'people_trust_title',
                'type' => 'text',
                'default_value' => 'People You Can Trust',
            ),
            array(
                'key' => 'field_mtt_people_text',
                'label' => 'Paragraph Text',
                'name' => 'people_trust_text',
                'type' => 'wysiwyg',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),

            array(
                'key' => 'field_mtt_profiles_tab',
                'label' => 'Team Profiles',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_mtt_profiles',
                'label' => 'Team Members',
                'name' => 'team_profiles',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Team Member',
                'sub_fields' => array(
                    array(
                        'key' => 'field_mtt_profile_photo',
                        'label' => 'Photo',
                        'name' => 'photo',
                        'type' => 'image',
                        'return_format' => 'array',
                        'preview_size' => 'medium',
                    ),
                    array(
                        'key' => 'field_mtt_profile_name',
                        'label' => 'Name',
                        'name' => 'name',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_mtt_profile_title',
                        'label' => 'Title / Role',
                        'name' => 'title',
                        'type' => 'text',
                    ),
                    array(
                        'key' => 'field_mtt_profile_bio',
                        'label' => 'Biography',
                        'name' => 'biography',
                        'type' => 'wysiwyg',
                        'tabs' => 'all',
                        'toolbar' => 'full',
                        'media_upload' => 0,
                        'delay' => 0,
                    ),
                ),
            ),

            array(
                'key' => 'field_mtt_commitment_tab',
                'label' => 'Our Shared Commitment',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_mtt_commitment_title',
                'label' => 'Section Heading',
                'name' => 'commitment_title',
                'type' => 'text',
                'default_value' => 'Our Shared Commitment',
            ),
            array(
                'key' => 'field_mtt_commitment_text',
                'label' => 'Paragraph Text',
                'name' => 'commitment_text',
                'type' => 'wysiwyg',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),
            array(
                'key' => 'field_mtt_commitment_button_text',
                'label' => 'Button Text',
                'name' => 'commitment_button_text',
                'type' => 'text',
                'default_value' => 'Schedule a Consultation',
                'wrapper' => array('width' => '50'),
            ),
            array(
                'key' => 'field_mtt_commitment_button_link',
                'label' => 'Button Link',
                'name' => 'commitment_button_link',
                'type' => 'page_link',
                'post_type' => array('page'),
                'wrapper' => array('width' => '50'),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page_template',
                    'operator' => '==',
                    'value' => 'page-meet-the-team.php',
                ),
            ),
        ),
        'menu_order' => 0,
    ));
}
add_action('acf/init', 'lpes_register_meet_the_team_page_fields');
