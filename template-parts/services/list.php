<?php
/**
 * Template Part: Services List Section
 *
 * @package LancasterPAExecutorServices
 */

$heading = get_field('services_list_heading');
$intro = get_field('services_intro');
$services = get_field('services_list');
$below_heading = get_field('services_list_below_heading');
$below_text = get_field('services_list_below_text');
$below_btn_text = get_field('services_list_below_button_text') ?: 'Learn More';
$below_btn_link = get_field('services_list_below_button_link') ?: '#';

// Child pages of Services page (for linking cards when button_link not set)
$services_page = get_page_by_path('services') ?: get_page_by_path('our-services');
if (!$services_page) {
    $services_pages = get_pages(array('meta_key' => '_wp_page_template', 'meta_value' => 'page-services.php', 'number' => 1));
    $services_page = !empty($services_pages) ? $services_pages[0] : null;
}
$services_children = $services_page ? get_pages(array('parent' => $services_page->ID, 'sort_column' => 'menu_order,post_title')) : array();
?>

<section class="section section--services-list">
    <div class="container">
        <div class="services-list__inner reveal-divider-on-hover">
            <?php if ($heading) : ?>
                <div class="section__title-wrap">
                    <h2 class="section__title heading-divider"><?php echo esc_html($heading); ?></h2>
                </div>
            <?php endif; ?>
            <?php if ($intro) : ?>
                <div class="section__intro wysiwyg-content">
                    <?php echo wp_kses_post( wpautop( $intro ) ); ?>
                </div>
            <?php endif; ?>

            <div class="services-cards">
            <?php if ($services) : ?>
                <?php foreach ($services as $service) : ?>
                    <div class="service-card">
                        <div class="service-card__inner">
                            <div class="service-card__icon">
                                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/file-and-folder.svg'); ?>" alt="" width="64" height="64">
                            </div>
                            <h3 class="service-card__title">
                                <span class="service-card__title-line"><?php echo esc_html($service['name']); ?></span>
                                <?php if (!empty($service['name_line_2'])) : ?>
                                    <span class="service-card__title-line"><?php echo esc_html($service['name_line_2']); ?></span>
                                <?php endif; ?>
                            </h3>
                            <?php if (!empty($service['description'])) : ?>
                                <div class="service-card__description wysiwyg-content">
                                    <?php echo wp_kses_post($service['description']); ?>
                                </div>
                            <?php endif; ?>
                            <?php if (!empty($service['features'])) : ?>
                                <ul class="service-card__features">
                                    <?php foreach ($service['features'] as $feature) : ?>
                                        <li>
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                            <?php echo esc_html($feature['text']); ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            <?php endif; ?>
                            <?php
                            $card_btn_text = !empty($service['button_text']) ? $service['button_text'] : 'Learn More';
                            $card_btn_link = !empty($service['button_link']) ? $service['button_link'] : '';
                            if ($card_btn_link === '' && !empty($services_children) && !empty($service['name'])) {
                                $card_name = trim($service['name']);
                                foreach ($services_children as $child) {
                                    if (strtolower(trim($child->post_title)) === strtolower($card_name)) {
                                        $card_btn_link = get_permalink($child);
                                        break;
                                    }
                                }
                            }
                            if ($card_btn_link === '') {
                                $card_btn_link = '#';
                            }
                            ?>
                            <a href="<?php echo esc_url($card_btn_link); ?>" class="service-card__button">
                                <svg class="service-card__button-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                    <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                                </svg>
                                <?php echo esc_html($card_btn_text); ?>
                            </a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <p class="text-center">Services coming soon. Edit this page to add your services.</p>
            <?php endif; ?>
            </div>

            <?php if ($below_heading || $below_text || $below_btn_link) : ?>
                <div class="services-list__below">
                    <?php if ($below_heading) : ?>
                        <h3 class="services-list__below-heading"><?php echo esc_html($below_heading); ?></h3>
                    <?php endif; ?>
                    <?php if ($below_text) : ?>
                        <div class="services-list__below-text wysiwyg-content"><?php echo wp_kses_post(wpautop($below_text)); ?></div>
                    <?php endif; ?>
                    <?php if ($below_btn_text || $below_btn_link) : ?>
                        <a href="<?php echo esc_url($below_btn_link); ?>" class="services-list__below-button">
                            <svg class="services-list__below-button-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>
                            </svg>
                            <?php echo esc_html($below_btn_text); ?>
                        </a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
