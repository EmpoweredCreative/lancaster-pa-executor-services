<?php
/**
 * Template Part: Why Seniors Choose Us
 *
 * @package LancasterPAExecutorServices
 */

$default_image = get_template_directory_uri() . '/assets/images/homepage/whyseniorschoosefin.jpg';
$title = get_field('why_choose_title') ?: 'Why Seniors Choose Us';
$text = get_field('why_choose_text') ?: 'A steady, respectful partner who keeps the process organized and your family informed.';
$items = get_field('why_choose_list');
$image = get_field('why_choose_image');

$fallback_items = array(
    array(
        'title' => 'Trustworthiness',
        'text' => 'Clients rely on us to act with honesty and integrity while honoring their wishes and best interests.',
    ),
    array(
        'title' => 'Client-First Commitment',
        'text' => 'Every decision is guided by what is right for the client and their family.',
    ),
    array(
        'title' => 'Professionalism and Expertise',
        'text' => 'We provide organized, proactive support with consistent follow-through and attention to detail.',
    ),
);
?>

<section class="section home-why-choose reveal-divider-on-hover">
    <div class="container">
        <div class="home-why-choose__grid">
            <div class="home-why-choose__image">
                <img src="<?php echo esc_url($image['url'] ?? $default_image); ?>" alt="<?php echo esc_attr($image['alt'] ?? ''); ?>">
            </div>
            <div class="home-why-choose__content">
                <h2 class="home-why-choose__title heading-divider"><?php echo esc_html($title); ?></h2>
                <div class="home-why-choose__text wysiwyg-content"><?php echo wp_kses_post( wpautop( $text ) ); ?></div>
                <div class="home-why-choose__value-props">
                    <?php
                    $list = $items && is_array($items) ? $items : $fallback_items;
                    foreach ($list as $item) :
                        ?>
                        <div class="home-why-choose__value-prop">
                            <h3 class="home-why-choose__value-prop-title"><?php echo esc_html($item['title'] ?? ''); ?></h3>
                            <div class="home-why-choose__value-prop-text wysiwyg-content"><?php echo wp_kses_post( wpautop( $item['text'] ?? '' ) ); ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>
