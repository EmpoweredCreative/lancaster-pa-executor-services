<?php
/**
 * Template Part: Trust & Community Photo Gallery – mosaic tiled layout
 *
 * @package LancasterPAExecutorServices
 */

$heading = get_field('gallery_heading');
$images = get_field('gallery_images');
$tile_size = get_field('gallery_tile_size');
if (empty($tile_size)) {
    $tile_size = 'default';
}
?>

<?php if ($heading || ($images && is_array($images) && count($images) > 0)) : ?>
<section class="section section--trust-gallery reveal-divider-on-hover">
    <div class="container">
        <?php if ($heading) : ?>
            <h2 class="trust-gallery__title heading-divider"><?php echo esc_html($heading); ?></h2>
        <?php endif; ?>
        <?php if ($images && is_array($images)) : ?>
            <div class="trust-gallery__grid">
                <?php foreach ($images as $image) : ?>
                    <?php if (!empty($image['url'])) : ?>
                        <div class="trust-gallery__item trust-gallery__item--<?php echo esc_attr($tile_size); ?>">
                            <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt'] ?? ''); ?>">
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>
