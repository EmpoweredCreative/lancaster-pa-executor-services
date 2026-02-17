<?php
/**
 * Template Part: Referral Partners Intro – heading + paragraph
 *
 * @package LancasterPAExecutorServices
 */

$heading = get_field('intro_heading');
$text = get_field('intro_text');
?>

<?php if ($heading || $text) : ?>
<section class="section section--referral-intro reveal-divider-on-hover">
    <div class="container">
        <div class="referral-intro__content">
            <?php if ($heading) : ?>
                <h2 class="referral-intro__title heading-divider"><?php echo esc_html($heading); ?></h2>
            <?php endif; ?>
            <?php if ($text) : ?>
                <div class="referral-intro__text wysiwyg-content"><?php echo wp_kses_post($text); ?></div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>
