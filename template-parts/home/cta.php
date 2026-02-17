<?php
/**
 * Template Part: Home CTA Section
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('cta_title') ?: 'Ready to Get Started?';
$text = get_field('cta_text') ?: 'Contact us today for a free consultation. We\'re here to help you through every step.';
$button_text = get_field('cta_button_text') ?: 'Contact Us Today';
$button_link = get_field('cta_button_link') ?: get_permalink(get_page_by_path('contact'));
?>

<section class="section section--cta">
    <div class="container">
        <div class="cta-content">
            <h2 class="cta-content__title"><?php echo esc_html($title); ?></h2>
            <p class="cta-content__text"><?php echo esc_html($text); ?></p>
            <a href="<?php echo esc_url($button_link); ?>" class="btn btn--secondary btn--large">
                <?php echo esc_html($button_text); ?>
            </a>
        </div>
    </div>
</section>
