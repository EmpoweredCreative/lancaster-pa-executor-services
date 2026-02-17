<?php
/**
 * Template Part: Our Story – main story section (heading, content, optional image)
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('story_title') ?: 'Our Story';
$content = get_field('story_content');
$image = get_field('story_image');
?>

<section class="section section--our-story reveal-divider-on-hover">
    <div class="container">
        <div class="our-story__grid">
            <div class="our-story__content">
                <h2 class="our-story__title heading-divider"><?php echo esc_html($title); ?></h2>
                <?php if ($content) : ?>
                    <div class="our-story__text wysiwyg-content">
                        <?php echo wp_kses_post($content); ?>
                    </div>
                <?php else : ?>
                    <div class="our-story__text wysiwyg-content">
                        <p>Content coming soon. Edit this page to add your story.</p>
                    </div>
                <?php endif; ?>
            </div>
            <?php if (!empty($image['url'])) : ?>
                <div class="our-story__image">
                    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt'] ?? ''); ?>">
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
