<?php
/**
 * Template Part: When Things Feel Heavy / Planning for Peace of Mind
 * Same markup and styling. On Services page uses planning_* fields; otherwise heavy_*.
 *
 * @package LancasterPAExecutorServices
 */

$services_page_id = function_exists( 'lpes_get_page_id_by_slug' ) ? ( lpes_get_page_id_by_slug( 'services' ) ?: lpes_get_page_id_by_slug( 'our-services' ) ) : null;
$is_services = is_page_template( 'page-services.php' ) || ( $services_page_id && get_the_ID() === (int) $services_page_id );

if ( $is_services ) {
    $title = get_field( 'planning_title' ) ?: 'Planning for Peace of Mind';
    $text  = get_field( 'planning_text' ) ?: 'We help you put the right plans in place so you and your family can face the future with confidence.';
} else {
    $title = get_field( 'heavy_title' ) ?: 'When Things Feel Heavy';
    $text  = get_field( 'heavy_text' ) ?: 'We know this season can feel overwhelming. Our role is to simplify the process, answer questions, and move forward together with confidence.';
}
?>

<section class="section home-heavy reveal-divider-on-hover">
    <div class="container">
        <div class="home-heavy__content">
            <h2 class="home-heavy__title heading-divider"><?php echo esc_html($title); ?></h2>
            <div class="home-heavy__text wysiwyg-content"><?php echo wp_kses_post( wpautop( $text ) ); ?></div>
        </div>
    </div>
</section>
