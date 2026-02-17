<?php
/**
 * ACF Fields - About Page
 *
 * @package LancasterPAExecutorServices
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register About Page Field Group
 */
function lpes_register_about_page_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_about_page',
        'title' => 'About Page Content',
        'fields' => array(
            // Hero Tab
            array(
                'key' => 'field_about_hero_tab',
                'label' => 'Hero Section',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_about_hero_title',
                'label' => 'Page Title',
                'name' => 'hero_title',
                'type' => 'text',
                'default_value' => 'About Us',
            ),
            array(
                'key' => 'field_about_hero_subtitle',
                'label' => 'Page Subtitle',
                'name' => 'hero_subtitle',
                'type' => 'text',
            ),
            array(
                'key' => 'field_about_hero_image',
                'label' => 'Hero Background Image',
                'name' => 'hero_image',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),

            // Story Tab
            array(
                'key' => 'field_about_story_tab',
                'label' => 'Our Story',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_about_story_title',
                'label' => 'Section Title',
                'name' => 'story_title',
                'type' => 'text',
                'default_value' => 'Our Story',
            ),
            array(
                'key' => 'field_about_story_content',
                'label' => 'Story Content',
                'name' => 'story_content',
                'type' => 'wysiwyg',
                'media_upload' => 0,
            ),
            array(
                'key' => 'field_about_story_image',
                'label' => 'Story Image',
                'name' => 'story_image',
                'type' => 'image',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),

            // Team Tab
            array(
                'key' => 'field_about_team_tab',
                'label' => 'Team',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_about_team_title',
                'label' => 'Section Title',
                'name' => 'team_title',
                'type' => 'text',
                'default_value' => 'Our Team',
            ),
            array(
                'key' => 'field_about_team_members',
                'label' => 'Team Members',
                'name' => 'team_members',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Team Member',
                'sub_fields' => array(
                    array(
                        'key' => 'field_team_member_photo',
                        'label' => 'Photo',
                        'name' => 'photo',
                        'type' => 'image',
                        'return_format' => 'array',
                        'preview_size' => 'thumbnail',
                        'wrapper' => array('width' => '20'),
                    ),
                    array(
                        'key' => 'field_team_member_name',
                        'label' => 'Name',
                        'name' => 'name',
                        'type' => 'text',
                        'wrapper' => array('width' => '40'),
                    ),
                    array(
                        'key' => 'field_team_member_role',
                        'label' => 'Role',
                        'name' => 'role',
                        'type' => 'text',
                        'wrapper' => array('width' => '40'),
                    ),
                    array(
                        'key' => 'field_team_member_bio',
                        'label' => 'Bio',
                        'name' => 'bio',
                        'type' => 'textarea',
                        'rows' => 3,
                    ),
                ),
            ),

            // Mission Tab
            array(
                'key' => 'field_about_mission_tab',
                'label' => 'Mission & Values',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_about_mission_title',
                'label' => 'Mission Title',
                'name' => 'mission_title',
                'type' => 'text',
                'default_value' => 'Our Mission',
            ),
            array(
                'key' => 'field_about_mission_text',
                'label' => 'Mission Statement',
                'name' => 'mission_text',
                'type' => 'textarea',
                'rows' => 3,
            ),
            array(
                'key' => 'field_about_values',
                'label' => 'Core Values',
                'name' => 'values',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Value',
                'sub_fields' => array(
                    array(
                        'key' => 'field_value_title',
                        'label' => 'Value Title',
                        'name' => 'title',
                        'type' => 'text',
                        'wrapper' => array('width' => '30'),
                    ),
                    array(
                        'key' => 'field_value_description',
                        'label' => 'Description',
                        'name' => 'description',
                        'type' => 'textarea',
                        'rows' => 2,
                        'wrapper' => array('width' => '70'),
                    ),
                ),
            ),
        ),
        'location' => array(
            array(
                array(
                    'param' => 'page',
                    'operator' => '==',
                    'value' => lpes_get_page_id_by_slug('about'),
                ),
            ),
        ),
        'menu_order' => 0,
    ));
}
add_action('acf/init', 'lpes_register_about_page_fields');
