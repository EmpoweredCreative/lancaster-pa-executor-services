<?php
/**
 * ACF Fields - Trust & Community Page
 *
 * @package LancasterPAExecutorServices
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Trust & Community Page Field Group
 */
function lpes_register_trust_community_page_fields() {
    if (!function_exists('acf_add_local_field_group')) {
        return;
    }

    acf_add_local_field_group(array(
        'key' => 'group_trust_community_page',
        'title' => 'Trust & Community Page Content',
        'fields' => array(
            array(
                'key' => 'field_tc_hero_tab',
                'label' => 'Hero',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_tc_hero_image',
                'label' => 'Hero Image',
                'name' => 'hero_image',
                'type' => 'image',
                'instructions' => 'Full-width image at the top. Same style as other pages.',
                'return_format' => 'array',
                'preview_size' => 'medium',
            ),

            array(
                'key' => 'field_tc_intro_tab',
                'label' => 'Intro Section',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_tc_intro_heading',
                'label' => 'Heading',
                'name' => 'intro_heading',
                'type' => 'text',
            ),
            array(
                'key' => 'field_tc_intro_text',
                'label' => 'Paragraph Text',
                'name' => 'intro_text',
                'type' => 'wysiwyg',
                'tabs' => 'all',
                'toolbar' => 'full',
                'media_upload' => 0,
                'delay' => 0,
            ),

            array(
                'key' => 'field_tc_community_tab',
                'label' => 'In the Community',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_tc_community_heading',
                'label' => 'Section Heading',
                'name' => 'community_heading',
                'type' => 'text',
                'default_value' => 'In the Community',
            ),
            array(
                'key' => 'field_tc_community_pictures',
                'label' => 'Pictures',
                'name' => 'community_pictures',
                'type' => 'repeater',
                'instructions' => 'Add up to five pictures with descriptions. Each picture shows with a caption describing what it shows.',
                'layout' => 'block',
                'min' => 0,
                'max' => 5,
                'button_label' => 'Add Picture',
                'sub_fields' => array(
                    array(
                        'key' => 'field_tc_community_image',
                        'label' => 'Image',
                        'name' => 'image',
                        'type' => 'image',
                        'return_format' => 'array',
                        'preview_size' => 'medium',
                    ),
                    array(
                        'key' => 'field_tc_community_description',
                        'label' => 'Description',
                        'name' => 'description',
                        'type' => 'textarea',
                        'instructions' => 'Describe what the picture shows.',
                        'rows' => 3,
                    ),
                ),
            ),

            array(
                'key' => 'field_tc_videos_tab',
                'label' => 'Video Section',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_tc_videos_heading',
                'label' => 'Section Heading',
                'name' => 'videos_heading',
                'type' => 'text',
            ),
            array(
                'key' => 'field_tc_videos',
                'label' => 'YouTube Videos',
                'name' => 'videos',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Video',
                'sub_fields' => array(
                    array(
                        'key' => 'field_tc_video_url',
                        'label' => 'YouTube URL',
                        'name' => 'video_url',
                        'type' => 'url',
                        'instructions' => 'Paste the full YouTube video URL (e.g. https://www.youtube.com/watch?v=...).',
                    ),
                ),
            ),

            array(
                'key' => 'field_tc_podcasts_tab',
                'label' => 'Podcasts',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_tc_podcasts_heading',
                'label' => 'Section Heading',
                'name' => 'podcasts_heading',
                'type' => 'text',
            ),
            array(
                'key' => 'field_tc_podcasts',
                'label' => 'Podcast Links',
                'name' => 'podcasts',
                'type' => 'repeater',
                'layout' => 'block',
                'button_label' => 'Add Podcast Link',
                'sub_fields' => array(
                    array(
                        'key' => 'field_tc_podcast_title',
                        'label' => 'Title',
                        'name' => 'title',
                        'type' => 'text',
                        'instructions' => 'Optional label (e.g. episode name or "Listen on Apple Podcasts").',
                    ),
                    array(
                        'key' => 'field_tc_podcast_url',
                        'label' => 'Podcast URL',
                        'name' => 'url',
                        'type' => 'url',
                        'instructions' => 'Link to the podcast episode or show.',
                    ),
                    array(
                        'key' => 'field_tc_podcast_embed',
                        'label' => 'Embed Code',
                        'name' => 'embed_code',
                        'type' => 'textarea',
                        'instructions' => 'Optional. Paste the embed code provided by your podcast host (e.g. Spotify, Apple Podcasts). If set, this will be shown on the page; the URL above can still be used as the fallback link.',
                        'rows' => 4,
                        'new_lines' => '',
                    ),
                ),
            ),

            array(
                'key' => 'field_tc_gallery_tab',
                'label' => 'Photo Gallery',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_tc_gallery_heading',
                'label' => 'Section Heading',
                'name' => 'gallery_heading',
                'type' => 'text',
            ),
            array(
                'key' => 'field_tc_gallery_images',
                'label' => 'Photos',
                'name' => 'gallery_images',
                'type' => 'gallery',
                'instructions' => 'Add or select multiple images at once. You can drag to reorder.',
                'return_format' => 'array',
                'preview_size' => 'medium',
                'library' => 'all',
                'min' => 0,
                'max' => 0,
                'min_width' => 0,
                'min_height' => 0,
                'min_size' => 0,
                'max_width' => 0,
                'max_height' => 0,
                'max_size' => 0,
                'mime_types' => 'jpg, jpeg, png, gif, webp',
            ),
            array(
                'key' => 'field_tc_gallery_tile_size',
                'label' => 'Tile Size',
                'name' => 'gallery_tile_size',
                'type' => 'select',
                'instructions' => 'Applies to all photos in the gallery.',
                'choices' => array(
                    'default' => 'Default (1×1)',
                    'wide' => 'Wide (2×1)',
                    'tall' => 'Tall (1×2)',
                    'large' => 'Large (2×2)',
                ),
                'default_value' => 'default',
            ),

            array(
                'key' => 'field_tc_service_tab',
                'label' => 'Service With Purpose',
                'name' => '',
                'type' => 'tab',
            ),
            array(
                'key' => 'field_tc_service_heading',
                'label' => 'Section Heading',
                'name' => 'service_heading',
                'type' => 'text',
                'default_value' => 'Service With Purpose',
            ),
            array(
                'key' => 'field_tc_service_text',
                'label' => 'Paragraph Text',
                'name' => 'service_text',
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
                    'value' => 'page-trust-community.php',
                ),
            ),
        ),
        'menu_order' => 0,
    ));
}
add_action('acf/init', 'lpes_register_trust_community_page_fields');
