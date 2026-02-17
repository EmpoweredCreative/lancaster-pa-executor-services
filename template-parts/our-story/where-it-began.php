<?php
/**
 * Template Part: Where it Began – white background, heading, animated divider, paragraph
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('where_began_title') ?: 'Where it Began';
$text = get_field('where_began_text');
?>

<section class="section section--where-began reveal-divider-on-hover">
    <div class="container">
        <div class="where-began__content">
            <h2 class="where-began__title heading-divider"><?php echo esc_html($title); ?></h2>
            <?php if ($text) : ?>
                <div class="where-began__text wysiwyg-content"><?php echo wp_kses_post($text); ?></div>
            <?php endif; ?>
        </div>
    </div>
</section>
