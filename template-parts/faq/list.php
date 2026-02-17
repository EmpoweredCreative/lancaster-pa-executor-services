<?php
/**
 * Template Part: FAQ List Section – question/answer cards
 *
 * @package LancasterPAExecutorServices
 */

$heading = get_field('faq_list_heading');
$intro = get_field('faq_intro');
$faqs = get_field('faq_items');
?>

<section class="section section--faq reveal-divider-on-hover">
    <div class="container">
        <?php if ($heading) : ?>
            <h2 class="section--faq__heading heading-divider"><?php echo esc_html($heading); ?></h2>
        <?php endif; ?>
        <?php if ($intro) : ?>
            <p class="section--faq__intro"><?php echo esc_html($intro); ?></p>
        <?php endif; ?>

        <?php if ($faqs && is_array($faqs) && count($faqs) > 0) : ?>
            <div class="faq-cards">
                <?php foreach ($faqs as $faq) : ?>
                    <?php if (!empty($faq['question'])) : ?>
                        <div class="faq-card">
                            <h3 class="faq-card__question"><?php echo esc_html($faq['question']); ?></h3>
                            <?php if (!empty($faq['answer'])) : ?>
                                <div class="faq-card__answer wysiwyg-content">
                                    <?php echo wp_kses_post($faq['answer']); ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            </div>
        <?php else : ?>
            <p class="section--faq__empty">FAQs coming soon. Edit this page to add your frequently asked questions.</p>
        <?php endif; ?>
    </div>
</section>
