<?php
/**
 * Template Part: Senior Services Provider Network – carousel of logos with hyperlinks
 *
 * @package LancasterPAExecutorServices
 */

$providers = get_field('provider_network');
?>

<?php if ($providers && is_array($providers) && count($providers) > 0) : ?>
<?php
$filtered = array_filter($providers, function ($p) {
    return ! empty($p['logo']['url']) && ! empty($p['url']);
});
?>
<?php if (count($filtered) > 0) : ?>
<section class="section section--provider-network reveal-divider-on-hover">
    <div class="container">
        <h2 class="provider-network__heading heading-divider">Senior Services Provider Network</h2>
        <div class="provider-network-carousel">
            <button type="button" class="provider-network-carousel__prev" aria-label="Previous logos">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="15 18 9 12 15 6"/>
                </svg>
            </button>
            <div class="provider-network-carousel__viewport">
                <div class="provider-network-carousel__track">
                    <?php foreach ($filtered as $provider) : ?>
                        <div class="provider-network-carousel__item">
                            <a href="<?php echo esc_url($provider['url']); ?>" target="_blank" rel="noopener noreferrer" class="provider-network-carousel__link">
                                <img src="<?php echo esc_url($provider['logo']['url']); ?>" alt="<?php echo esc_attr($provider['logo']['alt'] ?? ''); ?>">
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <button type="button" class="provider-network-carousel__next" aria-label="Next logos">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <polyline points="9 18 15 12 9 6"/>
                </svg>
            </button>
        </div>
        <div class="provider-network-carousel__dots" role="tablist"></div>
    </div>
</section>
<?php endif; ?>
<?php endif; ?>
