<?php
/**
 * Template Part: Rooting In Trust (same styling as People You Can Trust)
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('rooting_title') ?: 'Rooting In Trust, Today and Always';
$text = get_field('rooting_text');
?>

<section class="section home-heavy reveal-divider-on-hover">
    <div class="container">
        <div class="home-heavy__content">
            <h2 class="home-heavy__title heading-divider"><?php echo esc_html($title); ?></h2>
            <?php if ($text) : ?>
                <div class="home-heavy__text wysiwyg-content"><?php echo wp_kses_post($text); ?></div>
            <?php endif; ?>
        </div>
    </div>
</section>
