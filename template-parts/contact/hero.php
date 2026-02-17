<?php
/**
 * Template Part: Contact Hero – compact, "Get In Touch" only
 *
 * @package LancasterPAExecutorServices
 */

$title = get_field('hero_title') ?: 'Get in Touch';
?>

<section class="page-hero page-hero--contact">
    <div class="page-hero__overlay"></div>
    <div class="container">
        <div class="page-hero__content">
            <h1 class="page-hero__title"><?php echo esc_html($title); ?></h1>
        </div>
    </div>
</section>
