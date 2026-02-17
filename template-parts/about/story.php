<?php
/**
 * Template Part: About Story Section
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('story_title') ?: 'Our Story';
$content = get_field('story_content');
$image = get_field('story_image');
?>

<section class="section section--story">
    <div class="container">
        <div class="story-section">
            <div class="story-section__content">
                <h2 class="story-section__title"><?php echo esc_html($title); ?></h2>
                <?php if ($content) : ?>
                    <div class="story-section__text">
                        <?php echo wp_kses_post($content); ?>
                    </div>
                <?php else : ?>
                    <div class="story-section__text">
                        <p>Content coming soon. Edit this page to add your company story.</p>
                    </div>
                <?php endif; ?>
            </div>
            <div class="story-section__image">
                <?php if ($image) : ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
