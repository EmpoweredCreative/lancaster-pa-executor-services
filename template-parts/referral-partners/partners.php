<?php
/**
 * Template Part: Referral Partners – other partners (logo top, heading, URL below; 3 across)
 *
 * @package LancasterPAExecutorServices
 */

$partners = get_field('referral_partners');
?>

<?php if ($partners && is_array($partners) && count($partners) > 0) : ?>
<section class="section section--referral-partners reveal-divider-on-hover">
    <div class="container">
        <div class="referral-partners-grid">
            <?php foreach ($partners as $partner) : ?>
                <?php if (!empty($partner['logo']['url']) || !empty($partner['heading']) || !empty($partner['url'])) : ?>
                    <div class="referral-partner-card">
                        <?php if (!empty($partner['logo']['url'])) : ?>
                            <div class="referral-partner-card__logo">
                                <?php if (!empty($partner['url'])) : ?>
                                    <a href="<?php echo esc_url($partner['url']); ?>" target="_blank" rel="noopener noreferrer">
                                        <img src="<?php echo esc_url($partner['logo']['url']); ?>" alt="<?php echo esc_attr($partner['logo']['alt'] ?? ''); ?>">
                                    </a>
                                <?php else : ?>
                                    <img src="<?php echo esc_url($partner['logo']['url']); ?>" alt="<?php echo esc_attr($partner['logo']['alt'] ?? ''); ?>">
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($partner['heading'])) : ?>
                            <h3 class="referral-partner-card__heading heading-divider"><?php echo esc_html($partner['heading']); ?></h3>
                        <?php endif; ?>
                        <?php if (!empty($partner['url'])) : ?>
                            <a href="<?php echo esc_url($partner['url']); ?>" class="referral-partner-card__url" target="_blank" rel="noopener noreferrer"><?php echo esc_html($partner['url']); ?></a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
