<?php
/**
 * Template Part: Referral Partners CTA – same style as Common Questions (Peace of Mind)
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('cta_title') ?: 'Ready to Partner?';
$text = get_field('cta_text') ?: 'We\'d love to connect. Get in touch to learn more.';
?>

<section class="section home-peace reveal-divider-on-hover">
    <div class="container">
        <div class="home-peace__content">
            <h2 class="home-peace__title heading-divider"><?php echo esc_html($title); ?></h2>
            <div class="home-peace__text wysiwyg-content"><?php echo wp_kses_post(wpautop($text)); ?></div>
        </div>
    </div>
</section>
