<?php
/**
 * Template Part: In the Community – five pictures with descriptions (no heading)
 * Appears below the intro section. Click image to view full-size.
 *
 * @package LancasterPAExecutorServices
 */

$pictures = get_field('community_pictures');
?>

<?php if ($pictures && is_array($pictures) && count($pictures) > 0) : ?>
<section class="section section--trust-community-pictures">
    <div class="container">
        <div class="trust-community-pictures__grid">
            <?php foreach ($pictures as $item) : ?>
                <?php if (!empty($item['image']['url'])) : ?>
                    <?php
                    $full_url = !empty($item['image']['ID']) ? wp_get_attachment_image_url($item['image']['ID'], 'full') : $item['image']['url'];
                    ?>
                    <figure class="trust-community-pictures__item">
                        <button type="button" class="trust-community-pictures__image trust-community-pictures__trigger" data-full="<?php echo esc_url($full_url); ?>" aria-label="View full size image">
                            <img src="<?php echo esc_url($item['image']['url']); ?>" alt="<?php echo esc_attr($item['image']['alt'] ?? $item['description'] ?? ''); ?>">
                        </button>
                        <?php if (!empty($item['description'])) : ?>
                            <figcaption class="trust-community-pictures__description"><?php echo esc_html($item['description']); ?></figcaption>
                        <?php endif; ?>
                    </figure>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<div id="trust-community-lightbox" class="trust-community-lightbox" role="dialog" aria-modal="true" aria-label="Full size image" tabindex="-1" hidden>
    <button type="button" class="trust-community-lightbox__close" aria-label="Close">×</button>
    <div class="trust-community-lightbox__backdrop"></div>
    <div class="trust-community-lightbox__content">
        <img src="" alt="" class="trust-community-lightbox__img">
    </div>
</div>
<?php endif; ?>
