<?php
/**
 * Template Part: FAQ CTA Section – styled like home Peace of Mind
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('cta_title') ?: 'Still Have Questions?';
$text = get_field('cta_text') ?: 'We\'re here to help. Contact us for personalized assistance.';
$button_text = get_field('cta_button_text') ?: 'Contact Us';
$button_link = get_field('cta_button_link') ?: get_permalink(get_page_by_path('contact'));
?>

<section class="section home-peace reveal-divider-on-hover">
    <div class="container">
        <div class="home-peace__content">
            <h2 class="home-peace__title heading-divider"><?php echo esc_html($title); ?></h2>
            <div class="home-peace__text wysiwyg-content"><?php echo wp_kses_post(wpautop($text)); ?></div>
            <a href="<?php echo esc_url($button_link ?: '#'); ?>" class="btn btn--secondary btn--large">
                <?php echo esc_html($button_text); ?>
            </a>
        </div>
    </div>
</section>
