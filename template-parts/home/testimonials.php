<?php
/**
 * Template Part: Testimonials Section
 * Exact same markup as "Trusted by Families": same section class, content wrapper, title, blockquote, author (no rating).
 * Multiple testimonials are shown in a slider; single testimonial is identical DOM to Trusted by Families.
 *
 * @package LancasterPAExecutorServices
 */

// On Services page use its ACF; otherwise use front page when not on front page.
$acf_id = null;
if ( is_page_template( 'page-services.php' ) ) {
    $acf_id = get_the_ID();
} elseif ( get_the_ID() !== (int) get_option( 'page_on_front' ) ) {
    $acf_id = get_option( 'page_on_front' );
}
$title = get_field( 'testimonials_title', $acf_id ) ?: 'What Our Clients Say';
$testimonials = get_field( 'testimonials_items', $acf_id );

$has_multiple = $testimonials && count( $testimonials ) > 1;
$first = $testimonials && ! empty( $testimonials[0] ) ? $testimonials[0] : null;
$quote = $first ? $first['quote'] : 'Professional, compassionate, and thorough. They made a difficult process much easier for our family.';
$author = $first ? $first['author'] : 'Client Testimonial';
?>

<section class="section home-trusted-by reveal-divider-on-hover">
    <div class="container">
        <div class="home-trusted-by__content">
            <h2 class="home-trusted-by__title heading-divider"><?php echo esc_html( $title ); ?></h2>

            <?php if ( $has_multiple ) : ?>
                <div class="testimonials-slider">
                    <div class="testimonials-slider__track">
                        <?php foreach ( $testimonials as $index => $testimonial ) : ?>
                            <div class="testimonial-slide <?php echo $index === 0 ? 'is-active' : ''; ?>">
                                <blockquote class="home-trusted-by__quote">"<?php echo esc_html( $testimonial['quote'] ); ?>"</blockquote>
                                <p class="home-trusted-by__author">— <?php echo esc_html( $testimonial['author'] ); ?></p>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div class="testimonials-slider__dots">
                        <?php foreach ( $testimonials as $index => $t ) : ?>
                            <button class="testimonials-slider__dot <?php echo $index === 0 ? 'is-active' : ''; ?>" aria-label="Go to slide <?php echo $index + 1; ?>"></button>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php else : ?>
                <blockquote class="home-trusted-by__quote">"<?php echo esc_html( $quote ); ?>"</blockquote>
                <p class="home-trusted-by__author">— <?php echo esc_html( $author ); ?></p>
            <?php endif; ?>
        </div>
    </div>
</section>
