<?php
/**
 * Template Part: People You Can Trust (same styling as When Things Feel Heavy)
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('people_trust_title') ?: 'People You Can Trust';
$text = get_field('people_trust_text') ?: 'Our team brings experience, compassion, and clarity to every client relationship.';
?>

<section class="section home-heavy reveal-divider-on-hover">
    <div class="container">
        <div class="home-heavy__content">
            <h2 class="home-heavy__title heading-divider"><?php echo esc_html($title); ?></h2>
            <div class="home-heavy__text wysiwyg-content"><?php echo wp_kses_post(wpautop($text)); ?></div>
        </div>
    </div>
</section>
