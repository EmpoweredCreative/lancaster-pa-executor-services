<?php
/**
 * Theme Customizer
 *
 * @package LancasterPAExecutorServices
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add customizer settings and controls
 */
function lpes_customize_register($wp_customize) {
    
    /*
     * Colors Section
     */
    $wp_customize->add_section('lpes_colors', array(
        'title'    => esc_html__('Brand Colors', 'lancasterpaexecutorservices'),
        'priority' => 30,
    ));

    // Primary Color
    $wp_customize->add_setting('lpes_primary_color', array(
        'default'           => '#003E6B',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'lpes_primary_color', array(
        'label'   => esc_html__('Primary Color', 'lancasterpaexecutorservices'),
        'section' => 'lpes_colors',
    )));

    // Secondary Color
    $wp_customize->add_setting('lpes_secondary_color', array(
        'default'           => '#FBF8F5',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'lpes_secondary_color', array(
        'label'   => esc_html__('Secondary Color', 'lancasterpaexecutorservices'),
        'section' => 'lpes_colors',
    )));

    // Tertiary Color
    $wp_customize->add_setting('lpes_tertiary_color', array(
        'default'           => '#255D90',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'lpes_tertiary_color', array(
        'label'   => esc_html__('Tertiary Color', 'lancasterpaexecutorservices'),
        'section' => 'lpes_colors',
    )));

    // Accent Color
    $wp_customize->add_setting('lpes_accent_color', array(
        'default'           => '#C09767',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'lpes_accent_color', array(
        'label'   => esc_html__('Accent Color', 'lancasterpaexecutorservices'),
        'section' => 'lpes_colors',
    )));

    // Button Background Color
    $wp_customize->add_setting('lpes_button_bg_color', array(
        'default'           => '#C09767',
        'sanitize_callback' => 'sanitize_hex_color',
        'transport'         => 'postMessage',
    ));

    $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'lpes_button_bg_color', array(
        'label'   => esc_html__('Button Background Color', 'lancasterpaexecutorservices'),
        'section' => 'lpes_colors',
    )));
}
add_action('customize_register', 'lpes_customize_register');

/**
 * Output customizer CSS variables
 */
function lpes_customizer_css() {
    $primary   = get_theme_mod('lpes_primary_color', '#003E6B');
    $secondary = get_theme_mod('lpes_secondary_color', '#FBF8F5');
    $tertiary  = get_theme_mod('lpes_tertiary_color', '#255D90');
    $accent    = get_theme_mod('lpes_accent_color', '#C09767');
    $button_bg = get_theme_mod('lpes_button_bg_color', '#C09767');
    
    $css = "
        :root {
            --color-primary: {$primary};
            --color-secondary: {$secondary};
            --color-tertiary: {$tertiary};
            --color-accent: {$accent};
            --color-button-bg: {$button_bg};
        }
    ";
    
    wp_add_inline_style('lpes-main-style', $css);
}
add_action('wp_enqueue_scripts', 'lpes_customizer_css', 20);

/**
 * Enqueue customizer preview script
 */
function lpes_customizer_preview_js() {
    wp_enqueue_script(
        'lpes-customizer-preview',
        LPES_THEME_URI . '/assets/js/customizer-preview.js',
        array('customize-preview'),
        LPES_THEME_VERSION,
        true
    );
}
add_action('customize_preview_init', 'lpes_customizer_preview_js');
