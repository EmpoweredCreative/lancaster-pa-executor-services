<?php
/**
 * Template Part: Our Shared Commitment (same styling as Peace of Mind)
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('commitment_title') ?: 'Our Shared Commitment';
$text = get_field('commitment_text') ?: 'Let’s take the next step together.';
$button_text = get_field('commitment_button_text');
$button_link = get_field('commitment_button_link');
$show_button = ! empty($button_text) || ! empty($button_link);
if ($show_button) {
    $button_text = $button_text ?: 'Schedule a Consultation';
    $button_link = $button_link ?: get_permalink(get_page_by_path('contact'));
}
?>

<section class="section home-peace reveal-divider-on-hover">
    <div class="container">
        <div class="home-peace__content">
            <h2 class="home-peace__title heading-divider"><?php echo esc_html($title); ?></h2>
            <div class="home-peace__text wysiwyg-content"><?php echo wp_kses_post(wpautop($text)); ?></div>
            <?php if ($show_button) : ?>
            <a href="<?php echo esc_url($button_link); ?>" class="btn btn--secondary btn--large">
                <?php echo esc_html($button_text); ?>
            </a>
            <?php endif; ?>
        </div>
    </div>
</section>
