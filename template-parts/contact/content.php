<?php
/**
 * Template Part: Contact Content – 50% form left, 50% Contact Us + email/phone right
 *
 * @package LancasterPAExecutorServices
 */

$form_title = get_field('form_title') ?: 'Send Us a Message';
$form_shortcode = get_field('form_shortcode');
$use_global = get_field('use_global_contact');
$contact_heading = 'Contact Us';

if ($use_global) {
    $phone = get_field('phone_number', 'option');
    $email = get_field('email_address', 'option');
} else {
    $phone = get_field('contact_phone');
    $email = get_field('contact_email');
}
?>

<section class="section section--contact">
    <div class="container">
        <div class="contact-two-col">
            <!-- Left: Contact Form -->
            <div class="contact-two-col__form">
                <?php if ($form_shortcode) : ?>
                    <?php echo do_shortcode($form_shortcode); ?>
                <?php else : ?>
                    <div class="contact-form-placeholder">
                        <p>Add a contact form shortcode in the page editor (Contact Form 7, Gravity Forms, WPForms, etc.).</p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Right: Contact Us + email & phone -->
            <div class="contact-two-col__info">
                <h2 class="contact-two-col__heading"><?php echo esc_html($contact_heading); ?></h2>
                <div class="contact-two-col__details">
                    <?php if ($email) : ?>
                        <div class="contact-detail">
                            <span class="contact-detail__icon contact-detail__icon--email" aria-hidden="true">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                                    <polyline points="22,6 12,13 2,6"/>
                                </svg>
                            </span>
                            <div class="contact-detail__text">
                                <span class="contact-detail__label">Email</span>
                                <a href="mailto:<?php echo esc_attr($email); ?>" class="contact-detail__value"><?php echo esc_html($email); ?></a>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if ($phone) : ?>
                        <div class="contact-detail">
                            <span class="contact-detail__icon contact-detail__icon--phone" aria-hidden="true">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>
                                </svg>
                            </span>
                            <div class="contact-detail__text">
                                <span class="contact-detail__label">Phone</span>
                                <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>" class="contact-detail__value"><?php echo esc_html($phone); ?></a>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
