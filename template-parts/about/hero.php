<?php
/**
 * Template Part: About Hero Section
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('hero_title') ?: 'About Us';
$subtitle = get_field('hero_subtitle');
$image = get_field('hero_image');

$bg_style = $image ? 'background-image: url(' . esc_url($image['url']) . ');' : '';
?>

<section class="page-hero" style="<?php echo esc_attr($bg_style); ?>">
    <div class="page-hero__overlay"></div>
    <div class="container">
        <div class="page-hero__content">
            <h1 class="page-hero__title"><?php echo esc_html($title); ?></h1>
            <?php if ($subtitle) : ?>
                <p class="page-hero__subtitle"><?php echo esc_html($subtitle); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>
