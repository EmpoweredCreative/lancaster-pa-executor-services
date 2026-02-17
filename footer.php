<?php
/**
 * Site Footer Template
 *
 * @package LancasterPAExecutorServices
 */

// Logo: same as header (ACF option or theme asset)
$logo = function_exists('get_field') ? get_field('site_logo', 'option') : null;
$logo_url = $logo ? $logo['url'] : get_template_directory_uri() . '/assets/images/lancasterpalogo.png';
$contact_url = get_permalink(get_page_by_path('contact'));
if (!$contact_url) {
    $contact_url = home_url('/contact');
}

// Contact from ACF
$phone = function_exists('get_field') ? get_field('phone_number', 'option') : '';
$phone = !empty($phone) ? $phone : '(717) 459-3003';
$email = function_exists('get_field') ? get_field('email_address', 'option') : '';
$email = !empty($email) ? $email : 'info@lancasterpaexecutorservices.com';
$company_name = function_exists('get_field') ? get_field('company_name', 'option') : '';
$company_name = !empty($company_name) ? $company_name : 'Lancaster PA Executor Services, LLC';
$location = function_exists('get_field') ? get_field('footer_location', 'option') : '';
$location = !empty($location) ? $location : 'Central Pennsylvania';

$facebook = function_exists('get_field') ? get_field('facebook_url', 'option') : '';

// Page URLs for footer nav and policies
$nav_home = home_url('/');
$nav_services = get_permalink(get_page_by_path('services')) ?: $nav_home;
$nav_team = get_permalink(get_page_by_path('meet-the-team')) ?: $nav_home;
$nav_story = get_permalink(get_page_by_path('our-story')) ?: $nav_home;
$referral_page_for_nav = get_page_by_path('referral-partners');
if (!$referral_page_for_nav) {
    $referral_pages = get_pages(array('meta_key' => '_wp_page_template', 'meta_value' => 'page-referral-partners.php', 'number' => 1));
    if (!empty($referral_pages)) {
        $referral_page_for_nav = $referral_pages[0];
    }
}
$nav_referral = $referral_page_for_nav ? get_permalink($referral_page_for_nav) : (get_permalink(get_page_by_path('trust-community')) ?: '#');
$nav_community = get_permalink(get_page_by_path('in-the-community')) ?: get_permalink(get_page_by_path('trust-community')) ?: '#';
$faq_page_for_nav = get_page_by_path('common-questions') ?: get_page_by_path('faq');
if (!$faq_page_for_nav) {
    $faq_pages = get_pages(array('meta_key' => '_wp_page_template', 'meta_value' => 'page-faq.php', 'number' => 1));
    if (!empty($faq_pages)) {
        $faq_page_for_nav = $faq_pages[0];
    }
}
$nav_faq = $faq_page_for_nav ? get_permalink($faq_page_for_nav) : '#';
$policy_privacy = get_permalink(get_page_by_path('privacy-policy')) ?: '#';
$policy_terms = get_permalink(get_page_by_path('terms-of-use')) ?: '#';
$policy_accessibility = get_permalink(get_page_by_path('accessibility-statement')) ?: '#';
?>

<footer class="site-footer" role="contentinfo">
    <div class="footer-main">
        <div class="container">
            <div class="footer-grid">
                <!-- Column 1: Logo + CTA -->
                <div class="footer-col footer-col--brand">
                    <a href="<?php echo esc_url(home_url('/')); ?>" class="footer-logo" rel="home">
                        <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" class="footer-logo__img">
                    </a>
                    <a href="<?php echo esc_url($contact_url); ?>" class="btn btn--primary footer-cta">
                        LET'S TALK
                    </a>
                </div>

                <!-- Column 2: Contact -->
                <div class="footer-col footer-col--contact">
                    <h4 class="footer-col__title">CONTACT</h4>
                    <p class="footer-company-name"><?php echo esc_html($company_name); ?></p>
                    <p class="footer-location"><?php echo esc_html($location); ?></p>
                    <p class="footer-phone-line">
                        Phone: <a href="tel:<?php echo esc_attr(preg_replace('/[^0-9+]/', '', $phone)); ?>"><?php echo esc_html($phone); ?></a>
                    </p>
                    <p class="footer-email-line">
                        Email: <a href="mailto:<?php echo esc_attr($email); ?>"><?php echo esc_html($email); ?></a>
                    </p>
                    <?php if ($facebook) : ?>
                        <a href="<?php echo esc_url($facebook); ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook" class="footer-social-icon">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/>
                            </svg>
                        </a>
                    <?php endif; ?>
                </div>

                <!-- Column 3: Navigation -->
                <div class="footer-col footer-col--nav">
                    <h4 class="footer-col__title">NAVIGATION</h4>
                    <ul class="footer-menu">
                        <li><a href="<?php echo esc_url($nav_home); ?>">Home</a></li>
                        <li><a href="<?php echo esc_url($nav_services); ?>">Our Services</a></li>
                        <li><a href="<?php echo esc_url($nav_team); ?>">Meet the Team</a></li>
                        <li><a href="<?php echo esc_url($nav_story); ?>">Our Story</a></li>
                        <li><a href="<?php echo esc_url($nav_referral); ?>">Referral Partners</a></li>
                        <li><a href="<?php echo esc_url($nav_community); ?>">In the Community</a></li>
                        <li><a href="<?php echo esc_url($nav_faq); ?>">Common Questions</a></li>
                    </ul>
                </div>

                <!-- Column 4: Policies -->
                <div class="footer-col footer-col--policies">
                    <h4 class="footer-col__title">POLICIES</h4>
                    <ul class="footer-menu">
                        <li><a href="<?php echo esc_url($policy_privacy); ?>">Privacy Policy</a></li>
                        <li><a href="<?php echo esc_url($policy_terms); ?>">Terms of Use</a></li>
                        <li><a href="<?php echo esc_url($policy_accessibility); ?>">Accessibility Statement</a></li>
                    </ul>
                </div>
            </div>

            <!-- Disclaimer + Tagline (full width below columns) -->
            <div class="footer-disclaimer">
                <p class="footer-disclaimer__text">
                    Lancaster PA Executor Services provides professional executor, trustee, and power of attorney support services. We are not a law firm and do not provide legal advice. Clients are encouraged to consult with an attorney for legal matters.
                </p>
                <p class="footer-tagline">Clear. Honest. Calm.</p>
            </div>
        </div>
    </div>

    <!-- Bottom bar: dark blue -->
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-bottom__inner">
                <p class="footer-copyright">
                    &copy; <?php echo date('Y'); ?> LANCASTER PA EXECUTOR SERVICES, LLC. ALL RIGHTS RESERVED.
                </p>
                <p class="footer-credit">
                    POWERED BY <a href="https://www.empoweredcreative.co" target="_blank" rel="noopener noreferrer">EMPOWERED CREATIVE</a>
                </p>
            </div>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
