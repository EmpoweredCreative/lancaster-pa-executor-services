<?php
/**
 * Template Name: Our Story
 * Template: Page - Our Story
 *
 * @package LancasterPAExecutorServices
 */

get_header();
?>

<main id="main-content" class="site-main page-our-story">

    <?php get_template_part('template-parts/our-story/hero'); ?>

    <?php get_template_part('template-parts/our-story/where-it-began'); ?>

    <?php get_template_part('template-parts/our-story/foundation'); ?>

    <?php get_template_part('template-parts/our-story/personal-approach'); ?>

    <?php get_template_part('template-parts/our-story/guides'); ?>

    <?php get_template_part('template-parts/our-story/rooting'); ?>

</main>

<?php
get_footer();
