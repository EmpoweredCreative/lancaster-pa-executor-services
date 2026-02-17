<?php
/**
 * Template Part: Home Services Preview Section
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('services_title') ?: 'Our Services';
$subtitle = get_field('services_subtitle');
$services = get_field('services_items');
?>

<section class="section section--services reveal-divider-on-hover">
    <div class="container">
        <div class="section__header">
            <h2 class="section__title heading-divider"><?php echo esc_html($title); ?></h2>
        </div>

        <div class="services-grid">
            <?php if ($services) : ?>
                <?php foreach ($services as $service) : ?>
                    <div class="service-card">
                        <?php if (!empty($service['icon'])) : ?>
                            <div class="service-card__icon">
                                <img src="<?php echo esc_url($service['icon']['url']); ?>" alt="">
                            </div>
                        <?php endif; ?>
                        <h3 class="service-card__title"><?php echo esc_html($service['title']); ?></h3>
                        <?php if (!empty($service['description'])) : ?>
                            <p class="service-card__description"><?php echo esc_html($service['description']); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <!-- Placeholder services -->
                <div class="service-card">
                    <h3 class="service-card__title">Estate Administration</h3>
                    <p class="service-card__description">Complete management of estate affairs including asset inventory, debt settlement, and distribution.</p>
                </div>
                <div class="service-card">
                    <h3 class="service-card__title">Probate Guidance</h3>
                    <p class="service-card__description">Expert assistance navigating the probate process with compassion and efficiency.</p>
                </div>
                <div class="service-card">
                    <h3 class="service-card__title">Document Preparation</h3>
                    <p class="service-card__description">Preparation and filing of all required court documents and legal paperwork.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="section__footer">
            <a href="<?php echo esc_url(get_permalink(get_page_by_path('services'))); ?>" class="btn btn--primary">
                View All Services
            </a>
        </div>
    </div>
</section>
