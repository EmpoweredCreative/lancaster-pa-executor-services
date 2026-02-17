<?php
/**
 * Template Part: Our Story Hero – full-width image (same as Home, Services, Meet the Team)
 *
 * @package LancasterPAExecutorServices
 */

$placeholder = get_template_directory_uri() . '/assets/images/ourstory/ourstory.png';
$image = get_field('hero_image');
?>

<section class="home-hero">
    <div class="home-hero__image">
        <img src="<?php echo esc_url($image['url'] ?? $placeholder); ?>" alt="<?php echo esc_attr($image['alt'] ?? ''); ?>">
    </div>
</section>
