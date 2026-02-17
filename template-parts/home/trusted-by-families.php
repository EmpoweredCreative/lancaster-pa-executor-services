<?php
/**
 * Template Part: Trusted by Families
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('trusted_by_title') ?: 'Trusted by Families';
$tagline = get_field('trusted_by_tagline') ?: 'Known for professionalism, follow-through, and genuine care.';
$quote = get_field('trusted_by_quote') ?: 'Pam is one of those rare people who truly leads with integrity and compassion. She has a calm, caring way of guiding families through difficult transitions that makes everything feel less overwhelming. I trust her completely.';
$author = get_field('trusted_by_author') ?: 'Hillary Tremblay Hasson';
?>

<section class="section home-trusted-by reveal-divider-on-hover">
    <div class="container">
        <div class="home-trusted-by__content">
            <span class="home-trusted-by__quote-mark home-trusted-by__quote-mark--top" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 220 375" class="quote-mark-svg">
                    <text x="50%" y="58%" text-anchor="middle" dominant-baseline="middle" font-size="280" fill="#CBA983" style="font-family: 'Playfair Display', Georgia, serif;">&#x201C;</text>
                </svg>
            </span>
            <h2 class="home-trusted-by__title heading-divider"><?php echo esc_html($title); ?></h2>
            <?php if ($tagline) : ?>
                <p class="home-trusted-by__tagline"><?php echo esc_html($tagline); ?></p>
            <?php endif; ?>
            <blockquote class="home-trusted-by__quote wysiwyg-content"><?php echo wp_kses_post( wpautop( $quote ) ); ?></blockquote>
            <p class="home-trusted-by__author">— <?php echo esc_html($author); ?></p>
            <span class="home-trusted-by__quote-mark home-trusted-by__quote-mark--bottom" aria-hidden="true">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 220 375" class="quote-mark-svg">
                    <text x="50%" y="58%" text-anchor="middle" dominant-baseline="middle" font-size="280" fill="#CBA983" style="font-family: 'Playfair Display', Georgia, serif;">&#x201D;</text>
                </svg>
            </span>
        </div>
    </div>
</section>
