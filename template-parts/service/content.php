<?php
/**
 * Template Part: Service Content – left image, right two sections (heading + paragraph each)
 *
 * @package LancasterPAExecutorServices
 */

$image = get_field('content_image');
$heading1 = get_field('content_heading_1');
$text1 = get_field('content_text_1');
$heading2 = get_field('content_heading_2');
$text2 = get_field('content_text_2');

$has_left = $image && !empty($image['url']);
$has_right = $heading1 || $text1 || $heading2 || $text2;
?>

<?php if ($has_left || $has_right) : ?>
<section class="section section--service-content">
    <div class="container">
        <div class="service-content__grid">
            <?php if ($has_left) : ?>
                <div class="service-content__image">
                    <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt'] ?? ''); ?>">
                </div>
            <?php endif; ?>
            <div class="service-content__right">
                <?php if ($heading1 || $text1) : ?>
                    <div class="service-content__block reveal-divider-on-hover">
                        <?php if ($heading1) : ?>
                            <h3 class="service-content__block-title heading-divider"><?php echo esc_html($heading1); ?></h3>
                        <?php endif; ?>
                        <?php if ($text1) : ?>
                            <div class="service-content__block-text wysiwyg-content"><?php echo wp_kses_post($text1); ?></div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if ($heading2 || $text2) : ?>
                    <div class="service-content__block reveal-divider-on-hover">
                        <?php if ($heading2) : ?>
                            <h3 class="service-content__block-title heading-divider"><?php echo esc_html($heading2); ?></h3>
                        <?php endif; ?>
                        <?php if ($text2) : ?>
                            <div class="service-content__block-text wysiwyg-content"><?php echo wp_kses_post($text2); ?></div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>
