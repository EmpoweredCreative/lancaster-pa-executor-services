<?php
/**
 * Template Part: Service – What This Experience Feels Like (guides-style, no bullets, with button)
 *
 * @package LancasterPAExecutorServices
 */

$heading = get_field('experience_heading') ?: 'What This Experience Feels Like';
$text = get_field('experience_text');
$button_text = get_field('experience_button_text');
$button_link = get_field('experience_button_link');
?>

<?php if ($heading || $text || ($button_text && $button_link)) : ?>
<section class="section section--guides">
    <div class="container">
        <div class="guides__inner reveal-divider-on-hover">
            <div class="guides__content">
                <h2 class="guides__title heading-divider"><?php echo esc_html($heading); ?></h2>
                <?php if ($text) : ?>
                    <div class="guides__text wysiwyg-content"><?php echo wp_kses_post($text); ?></div>
                <?php endif; ?>
                <?php if ($button_text && $button_link) : ?>
                    <div class="guides__button-wrap">
                        <a href="<?php echo esc_url($button_link); ?>" class="btn btn--primary btn--large"><?php echo esc_html($button_text); ?></a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
