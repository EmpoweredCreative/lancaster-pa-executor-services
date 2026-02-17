<?php
/**
 * Template Name: About Page
 * Template: Page - About
 *
 * @package LancasterPAExecutorServices
 */

get_header();
?>

<main id="main-content" class="site-main page-about">

    <?php get_template_part('template-parts/about/hero'); ?>
    
    <?php get_template_part('template-parts/about/story'); ?>
    
    <?php get_template_part('template-parts/about/team'); ?>
    
    <?php get_template_part('template-parts/about/mission'); ?>

</main>

<?php
get_footer();
