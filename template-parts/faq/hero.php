<?php
/**
 * Template Part: FAQ / Common Questions Hero – full-width image (same as other pages)
 *
 * @package LancasterPAExecutorServices
 */

$placeholder = get_template_directory_uri() . '/assets/images/commonquestions/commonquestionshero.jpg';
$image = get_field('hero_image');
?>

<section class="home-hero">
    <div class="home-hero__image">
        <img src="<?php echo esc_url($image['url'] ?? $placeholder); ?>" alt="<?php echo esc_attr($image['alt'] ?? ''); ?>">
    </div>
</section>
