<?php
/**
 * Template Part: What We Do
 *
 * @package LancasterPAExecutorServices
 */

$default_image = get_template_directory_uri() . '/assets/images/homepage/whatwedo.jpg';
$title = get_field('what_we_do_title') ?: 'What We Do';
$text = get_field('what_we_do_text') ?: 'Practical support that keeps the process moving forward:';
$list = get_field('what_we_do_list');
$image = get_field('what_we_do_image');
$button_text = get_field('what_we_do_button_text') ?: 'View Services';
$button_link = get_field('what_we_do_button_link') ?: get_permalink(get_page_by_path('services'));
?>

<section class="section home-what-we-do reveal-divider-on-hover">
    <div class="container">
        <div class="home-what-we-do__grid">
            <div class="home-what-we-do__content">
                <h2 class="home-what-we-do__title heading-divider"><?php echo esc_html($title); ?></h2>
                <div class="home-what-we-do__text wysiwyg-content"><?php echo wp_kses_post( wpautop( $text ) ); ?></div>
                <ul class="home-what-we-do__list">
                    <?php if ($list && is_array($list)) : ?>
                        <?php foreach ($list as $item) : ?>
                            <li><?php echo esc_html($item['text'] ?? ''); ?></li>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <li>Inventorying assets and liabilities</li>
                        <li>Preparing and filing probate documents</li>
                        <li>Coordinating with beneficiaries</li>
                        <li>Paying debts and closing accounts</li>
                        <li>Distributing assets with care</li>
                    <?php endif; ?>
                </ul>
                <a href="<?php echo esc_url($button_link ?: '#'); ?>" class="btn btn--primary">
                    <?php echo esc_html($button_text); ?>
                </a>
            </div>
            <div class="home-what-we-do__image">
                <img src="<?php echo esc_url($image['url'] ?? $default_image); ?>" alt="<?php echo esc_attr($image['alt'] ?? ''); ?>">
            </div>
        </div>
    </div>
</section>
