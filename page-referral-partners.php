<?php
/**
 * Template Name: Referral Partners
 * Template: Page - Referral Partners
 *
 * @package LancasterPAExecutorServices
 */

get_header();
?>

<main id="main-content" class="site-main page-referral-partners">

    <?php get_template_part('template-parts/referral-partners/hero'); ?>

    <?php get_template_part('template-parts/referral-partners/intro'); ?>

    <?php get_template_part('template-parts/referral-partners/featured-partner'); ?>

    <?php get_template_part('template-parts/referral-partners/partners'); ?>

    <?php get_template_part('template-parts/referral-partners/senior-provider-network'); ?>

    <?php get_template_part('template-parts/referral-partners/cta'); ?>

</main>

<?php
get_footer();
