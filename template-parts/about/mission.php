<?php
/**
 * Template Part: About Mission Section
 *
 * @package LancasterPAExecutorServices
 */

$mission_title = get_field('mission_title') ?: 'Our Mission';
$mission_text = get_field('mission_text');
$values = get_field('values');
?>

<section class="section section--mission">
    <div class="container">
        <?php if ($mission_text) : ?>
            <div class="mission-statement">
                <h2 class="mission-statement__title"><?php echo esc_html($mission_title); ?></h2>
                <p class="mission-statement__text"><?php echo esc_html($mission_text); ?></p>
            </div>
        <?php endif; ?>

        <?php if ($values) : ?>
            <div class="values-section">
                <h3 class="values-section__title">Our Core Values</h3>
                <div class="values-grid">
                    <?php foreach ($values as $value) : ?>
                        <div class="value-card">
                            <h4 class="value-card__title"><?php echo esc_html($value['title']); ?></h4>
                            <?php if (!empty($value['description'])) : ?>
                                <p class="value-card__description"><?php echo esc_html($value['description']); ?></p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>
