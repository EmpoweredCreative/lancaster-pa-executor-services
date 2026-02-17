<?php
/**
 * Template Name: Trust & Community
 * Template: Page - Trust & Community
 *
 * @package LancasterPAExecutorServices
 */

get_header();
?>

<main id="main-content" class="site-main page-trust-community">

    <?php get_template_part('template-parts/trust-community/hero'); ?>

    <?php get_template_part('template-parts/trust-community/intro'); ?>

    <?php get_template_part('template-parts/trust-community/in-the-community'); ?>

    <?php get_template_part('template-parts/trust-community/videos'); ?>

    <?php get_template_part('template-parts/trust-community/podcasts'); ?>

    <?php get_template_part('template-parts/trust-community/gallery'); ?>

    <?php get_template_part('template-parts/trust-community/service-purpose'); ?>

</main>

<?php
get_footer();
