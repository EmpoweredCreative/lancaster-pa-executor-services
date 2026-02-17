<?php
/**
 * Template Name: Service Page
 * Template: Page - Service (single service detail)
 *
 * @package LancasterPAExecutorServices
 */

get_header();
?>

<main id="main-content" class="site-main page-service">

    <?php get_template_part('template-parts/service/hero'); ?>

    <?php get_template_part('template-parts/service/intro'); ?>

    <?php get_template_part('template-parts/service/content'); ?>

    <?php get_template_part('template-parts/service/experience'); ?>

</main>

<?php
get_footer();
