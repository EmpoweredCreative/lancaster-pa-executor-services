<?php
/**
 * Template Part: What Guides Our Work – dark blue, white text, heading, intro, diamond bullet list
 *
 * @package LancasterPAExecutorServices
 */

$heading = get_field('guides_heading') ?: 'What Guides Our Work';
$intro = get_field('guides_intro') ?: 'We believe:';
$items = get_field('guides_items');
?>

<section class="section section--guides">
    <div class="container">
        <div class="guides__inner reveal-divider-on-hover">
            <div class="guides__content">
            <h2 class="guides__title heading-divider"><?php echo esc_html($heading); ?></h2>
            <?php if ($intro) : ?>
                <p class="guides__intro"><?php echo esc_html($intro); ?></p>
            <?php endif; ?>
            <?php if ($items && is_array($items)) : ?>
                <ul class="guides__list">
                    <?php foreach ($items as $item) : ?>
                        <?php if (!empty($item['text'])) : ?>
                            <li><?php echo esc_html($item['text']); ?></li>
                        <?php endif; ?>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
            </div>
        </div>
    </div>
</section>
