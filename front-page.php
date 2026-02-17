<?php
/**
 * Template: Front Page (Home)
 *
 * The template for displaying the home page.
 *
 * @package LancasterPAExecutorServices
 */

get_header();
?>

<main id="main-content" class="site-main page-home">

    <?php
    // Hero + Compassionate Support
    get_template_part('template-parts/home/hero');

    // When Things Feel Heavy
    get_template_part('template-parts/home/when-things-feel-heavy');

    // A Trusted Guide
    get_template_part('template-parts/home/trusted-guide');

    // A Clear Path Forward
    get_template_part('template-parts/home/clear-path');

    // What We Do
    get_template_part('template-parts/home/what-we-do');

    // Trusted by Families
    get_template_part('template-parts/home/trusted-by-families');

    // Why Seniors Choose Us
    get_template_part('template-parts/home/why-seniors-choose-us');

    // Peace of Mind CTA
    get_template_part('template-parts/home/peace-of-mind');
    ?>

</main>

<?php
get_footer();
