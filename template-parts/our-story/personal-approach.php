<?php
/**
 * Template Part: A Personal Approach – two columns (image left, content right), heading, divider, subheading, text, button
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('personal_title') ?: 'A Personal Approach';
$subheading = get_field('personal_subheading') ?: 'Care, clarity, and respect guide every step.';
$content = get_field('personal_content');
$image = get_field('personal_image');
$button_text = get_field('personal_button_text') ?: "Let's Talk";
$button_link = get_field('personal_button_link') ?: get_permalink(get_page_by_path('contact'));
?>

<section class="section section--personal-approach reveal-divider-on-hover">
    <div class="container">
        <div class="personal-approach__grid">
            <?php if (!empty($image['url'])) : ?>
                <div class="personal-approach__image">
                    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt'] ?? ''); ?>">
                </div>
            <?php endif; ?>
            <div class="personal-approach__content">
                <h2 class="personal-approach__title heading-divider"><?php echo esc_html($title); ?></h2>
                <?php if ($subheading) : ?>
                    <p class="personal-approach__subheading"><?php echo esc_html($subheading); ?></p>
                <?php endif; ?>
                <?php if ($content) : ?>
                    <div class="personal-approach__text wysiwyg-content"><?php echo wp_kses_post($content); ?></div>
                <?php endif; ?>
                <a href="<?php echo esc_url($button_link ?: '#'); ?>" class="btn btn--primary personal-approach__button"><?php echo esc_html($button_text); ?></a>
            </div>
        </div>
    </div>
</section>
