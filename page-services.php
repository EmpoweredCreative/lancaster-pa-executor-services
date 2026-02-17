<?php
/**
 * Template Name: Services Page
 * Template: Page - Services
 *
 * @package LancasterPAExecutorServices
 */

get_header();
?>

<main id="main-content" class="site-main page-services">

    <?php get_template_part('template-parts/services/hero'); ?>

    <?php get_template_part('template-parts/home/when-things-feel-heavy'); ?>

    <?php get_template_part('template-parts/services/list'); ?>

    <?php get_template_part('template-parts/home/testimonials'); ?>

    <?php get_template_part('template-parts/home/clear-path'); ?>

</main>

<?php
get_footer();
