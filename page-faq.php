<?php
/**
 * Template Name: FAQ Page
 * Template: Page - FAQ
 *
 * @package LancasterPAExecutorServices
 */

get_header();
?>

<main id="main-content" class="site-main page-faq">

    <?php get_template_part('template-parts/faq/hero'); ?>
    
    <?php get_template_part('template-parts/faq/list'); ?>
    
    <?php get_template_part('template-parts/faq/cta'); ?>

</main>

<?php
get_footer();
