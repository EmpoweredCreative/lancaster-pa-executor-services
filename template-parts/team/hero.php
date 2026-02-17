<?php
/**
 * Template Part: Meet the Team Hero – full-width image (same as Home and Services)
 *
 * @package LancasterPAExecutorServices
 */

$placeholder = get_template_directory_uri() . '/assets/images/meettheteam/meettheteamhero.jpg';
$image = get_field('hero_image');
?>

<section class="home-hero">
    <div class="home-hero__image">
        <img src="<?php echo esc_url($image['url'] ?? $placeholder); ?>" alt="<?php echo esc_attr($image['alt'] ?? ''); ?>">
    </div>
</section>
