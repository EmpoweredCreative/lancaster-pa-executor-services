<?php
/**
 * Template Part: A Trusted Guide
 *
 * @package LancasterPAExecutorServices
 */

$default_image = get_template_directory_uri() . '/assets/images/homepage/web-lpes-trustedguide.jpg';
$image = get_field('trusted_guide_image');
$title = get_field('trusted_guide_title') ?: 'A Trusted Guide';
$text = get_field('trusted_guide_text') ?: 'With experience and care, we help you manage details, timelines, and family communication while honoring your loved one’s wishes.';
?>

<section class="section home-trusted-guide reveal-divider-on-hover">
    <div class="container">
        <div class="home-trusted-guide__grid">
            <div class="home-trusted-guide__image">
                <img src="<?php echo esc_url($image['url'] ?? $default_image); ?>" alt="<?php echo esc_attr($image['alt'] ?? ''); ?>">
            </div>
            <div class="home-trusted-guide__content">
                <h2 class="home-trusted-guide__title heading-divider"><?php echo esc_html($title); ?></h2>
                <div class="home-trusted-guide__text wysiwyg-content"><?php echo wp_kses_post( wpautop( $text ) ); ?></div>
            </div>
        </div>
    </div>
</section>
