<?php
/**
 * Template Part: A Foundation of Experience (same styling as People You Can Trust)
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('foundation_title') ?: 'A Foundation of Experience and Professional Standards';
$text = get_field('foundation_text');
$subheading = get_field('foundation_subheading');
$logos = get_field('foundation_logos');
?>

<section class="section section--foundation home-heavy reveal-divider-on-hover">
    <div class="container">
        <div class="home-heavy__content">
            <h2 class="home-heavy__title heading-divider"><?php echo esc_html($title); ?></h2>
            <?php if ($text) : ?>
                <div class="home-heavy__text wysiwyg-content"><?php echo wp_kses_post($text); ?></div>
            <?php endif; ?>
            <?php if ($subheading) : ?>
                <h3 class="foundation__subheading"><?php echo esc_html($subheading); ?></h3>
            <?php endif; ?>
            <?php if ($logos && is_array($logos) && count($logos) > 0) : ?>
                <div class="foundation__logos">
                    <?php foreach ($logos as $item) : ?>
                        <div class="foundation__logo-item">
                            <?php if (!empty($item['logo']['url'])) : ?>
                                <div class="foundation__logo-image">
                                    <img src="<?php echo esc_url($item['logo']['url']); ?>" alt="<?php echo esc_attr($item['logo']['alt'] ?? ''); ?>">
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($item['text'])) : ?>
                                <p class="foundation__logo-text"><?php echo esc_html($item['text']); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
