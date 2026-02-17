<?php
/**
 * Template Part: A Clear Path Forward
 * Used on homepage and Services page. Pulls from front page when not on front page.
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
$title = get_field( 'clear_path_title', $acf_id ) ?: 'A Clear Path Forward';
$text = get_field( 'clear_path_text', $acf_id ) ?: 'We walk you through each step so you always know what happens next.';
$steps = get_field( 'clear_path_steps', $acf_id );
$fallback_steps = array(
    array('title' => 'Start with a conversation', 'text' => 'We learn your situation and outline next steps.'),
    array('title' => 'Organize and document', 'text' => 'We gather records, file paperwork, and manage deadlines.'),
    array('title' => 'Settle and distribute', 'text' => 'We help close accounts, resolve debts, and transfer assets.'),
);
?>

<section class="section home-clear-path reveal-divider-on-hover">
    <div class="container">
        <div class="home-clear-path__content">
            <h2 class="home-clear-path__title heading-divider"><?php echo esc_html($title); ?></h2>
            <div class="home-clear-path__text wysiwyg-content"><?php echo wp_kses_post( wpautop( $text ) ); ?></div>
        </div>

        <div class="home-clear-path__steps">
            <?php
            $items = $steps && is_array($steps) ? $steps : $fallback_steps;
            foreach ($items as $index => $step) :
                $number = $index + 1;
                ?>
                <div class="clear-path-step">
                    <div class="clear-path-step__number"><?php echo esc_html($number); ?></div>
                    <div class="clear-path-step__body">
                        <h3 class="clear-path-step__title"><?php echo esc_html($step['title']); ?></h3>
                        <div class="clear-path-step__text wysiwyg-content"><?php echo wp_kses_post( wpautop( $step['text'] ) ); ?></div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
