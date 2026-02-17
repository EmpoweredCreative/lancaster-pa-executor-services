<?php
/**
 * Template Part: Service With Purpose – same styling as What Guides Our Work (blue inner), heading + paragraph only
 *
 * @package LancasterPAExecutorServices
 */

$heading = get_field('service_heading') ?: 'Service With Purpose';
$text = get_field('service_text');
?>

<section class="section section--service-purpose">
    <div class="container">
        <div class="service-purpose__inner reveal-divider-on-hover">
            <div class="service-purpose__content">
                <h2 class="service-purpose__title heading-divider"><?php echo esc_html($heading); ?></h2>
                <?php if ($text) : ?>
                    <div class="service-purpose__text wysiwyg-content"><?php echo wp_kses_post($text); ?></div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
