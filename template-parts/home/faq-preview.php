<?php
/**
 * Template Part: Home FAQ Preview Section
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('faq_preview_title') ?: 'Common Questions';
$subtitle = get_field('faq_preview_subtitle');
$questions = get_field('faq_preview_items');
$faq_page_obj = get_page_by_path('common-questions') ?: get_page_by_path('faq');
if (!$faq_page_obj) {
    $faq_pages = get_pages(array('meta_key' => '_wp_page_template', 'meta_value' => 'page-faq.php', 'number' => 1));
    if (!empty($faq_pages)) {
        $faq_page_obj = $faq_pages[0];
    }
}
$faq_page = $faq_page_obj ? get_permalink($faq_page_obj) : '#';
?>

<section class="section section--faq-preview reveal-divider-on-hover">
    <div class="container">
        <div class="section__header">
            <h2 class="section__title heading-divider"><?php echo esc_html($title); ?></h2>
        </div>

        <div class="faq-preview-list">
            <?php if ($questions && is_array($questions)) : ?>
                <?php foreach (array_slice($questions, 0, 3) as $item) : ?>
                    <div class="faq-preview-item">
                        <h3 class="faq-preview-item__question"><?php echo esc_html($item['question'] ?? ''); ?></h3>
                        <?php if (!empty($item['answer'])) : ?>
                            <p class="faq-preview-item__answer"><?php echo esc_html($item['answer']); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="faq-preview-item">
                    <h3 class="faq-preview-item__question">What does an executor do?</h3>
                    <p class="faq-preview-item__answer">The executor manages the estate after someone passes away: gathering assets, paying debts, and distributing property according to the will or state law.</p>
                </div>
                <div class="faq-preview-item">
                    <h3 class="faq-preview-item__question">How long does probate take?</h3>
                    <p class="faq-preview-item__answer">Timelines vary by estate complexity and jurisdiction. Simple estates may resolve in several months; more complex cases can take a year or longer.</p>
                </div>
                <div class="faq-preview-item">
                    <h3 class="faq-preview-item__question">Do I need an attorney?</h3>
                    <p class="faq-preview-item__answer">Many families benefit from working with an experienced executor service to handle paperwork, deadlines, and communication with beneficiaries and courts.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="section__footer">
            <a href="<?php echo esc_url($faq_page); ?>" class="btn btn--outline">
                View All Common Questions
            </a>
        </div>
    </div>
</section>
