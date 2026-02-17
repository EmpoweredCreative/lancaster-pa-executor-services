<?php
/**
 * Template Part: Home Hero Section
 *
 * @package LancasterPAExecutorServices
 */

$theme_images = get_template_directory_uri() . '/assets/images/homepage/';
$hero_default = $theme_images . 'homepage.png';
$support_default = $theme_images . 'compassionatesupport.jpg';

$hero_image = get_field('hero_image');
$support_title = get_field('support_title') ?: 'Compassionate Support';
$support_text = get_field('support_text') ?: 'We are here to guide you through every step of the estate process with clarity, kindness, and steady support.';
$support_button_text = get_field('support_button_text') ?: 'Learn More';
$support_button_link = get_field('support_button_link') ?: get_permalink(get_page_by_path('about'));
$support_image = get_field('support_image');
?>

<section class="home-hero reveal-divider-on-hover">
    <div class="home-hero__image">
        <img src="<?php echo esc_url($hero_image['url'] ?? $hero_default); ?>" alt="<?php echo esc_attr($hero_image['alt'] ?? ''); ?>">
    </div>

    <div class="home-hero__support section">
        <div class="container">
            <div class="home-hero__support-grid">
                <div class="home-hero__support-content">
                    <h1 class="home-hero__title heading-divider"><?php echo esc_html($support_title); ?></h1>
                    <div class="home-hero__text wysiwyg-content"><?php echo wp_kses_post( wpautop( $support_text ) ); ?></div>
                    <a href="<?php echo esc_url($support_button_link ?: '#'); ?>" class="btn btn--primary">
                        <?php echo esc_html($support_button_text); ?>
                    </a>
                </div>
                <div class="home-hero__support-image">
                    <img src="<?php echo esc_url($support_image['url'] ?? $support_default); ?>" alt="<?php echo esc_attr($support_image['alt'] ?? ''); ?>">
                </div>
            </div>
        </div>
    </div>
</section>
