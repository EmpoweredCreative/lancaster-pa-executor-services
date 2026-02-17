<?php
/**
 * Template Part: Referral Partners – #1 featured partner highlight
 *
 * @package LancasterPAExecutorServices
 */

$heading = get_field('featured_heading');
$logo = get_field('featured_logo');
$url = get_field('featured_url');
$text = get_field('featured_text');
?>

<?php if ($heading || $logo || $url || $text) : ?>
<section class="section section--referral-featured">
    <div class="container">
        <div class="referral-featured">
            <?php if ($heading) : ?>
                <h2 class="referral-featured__heading heading-divider"><?php echo esc_html($heading); ?></h2>
            <?php endif; ?>
            <?php if ($logo && !empty($logo['url'])) : ?>
                <div class="referral-featured__logo">
                    <?php if ($url) : ?>
                        <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer">
                            <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt'] ?? ''); ?>">
                        </a>
                    <?php else : ?>
                        <img src="<?php echo esc_url($logo['url']); ?>" alt="<?php echo esc_attr($logo['alt'] ?? ''); ?>">
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            <?php if ($url) : ?>
                <p class="referral-featured__url">
                    <a href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html($url); ?></a>
                </p>
            <?php endif; ?>
            <?php if ($text) : ?>
                <div class="referral-featured__text wysiwyg-content"><?php echo wp_kses_post($text); ?></div>
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>
