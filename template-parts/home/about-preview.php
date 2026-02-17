<?php
/**
 * Template Part: Home About Preview Section
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('about_title') ?: 'About Us';
$content = get_field('about_content');
$image = get_field('about_image');
$features = get_field('about_features');
?>

<section class="section section--about reveal-divider-on-hover">
    <div class="container">
        <div class="about-preview">
            <div class="about-preview__image">
                <?php if ($image) : ?>
                    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>">
                <?php else : ?>
                    <div class="about-preview__placeholder">
                        <span>Image Coming Soon</span>
                    </div>
                <?php endif; ?>
            </div>
            <div class="about-preview__content">
                <h2 class="about-preview__title heading-divider"><?php echo esc_html($title); ?></h2>
                <?php if ($content) : ?>
                    <div class="about-preview__text">
                        <?php echo wp_kses_post($content); ?>
                    </div>
                <?php else : ?>
                    <p class="about-preview__text">
                        We provide compassionate and professional executor services to families throughout Lancaster County. Our experienced team guides you through every step of the estate administration process.
                    </p>
                <?php endif; ?>
                
                <?php if ($features) : ?>
                    <ul class="about-preview__features">
                        <?php foreach ($features as $feature) : ?>
                            <li class="about-preview__feature">
                                <svg class="feature-check" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <polyline points="20 6 9 17 4 12"/>
                                </svg>
                                <?php echo esc_html($feature['text']); ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                
                <a href="<?php echo esc_url(get_permalink(get_page_by_path('about'))); ?>" class="btn btn--primary">
                    Learn More About Us
                </a>
            </div>
        </div>
    </div>
</section>
