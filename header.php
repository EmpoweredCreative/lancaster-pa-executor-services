<?php
/**
 * Site Header Template
 *
 * @package LancasterPAExecutorServices
 */

// Logo: ACF option or theme asset
$logo = function_exists('get_field') ? get_field('site_logo', 'option') : null;
$logo_url = $logo ? $logo['url'] : get_template_directory_uri() . '/assets/images/lancasterpalogo.png';
$contact_url = get_permalink(get_page_by_path('contact'));
if (!$contact_url) {
    $contact_url = home_url('/contact');
}

function lpes_fallback_menu() {
    global $post;
    $services_page = get_page_by_path('services') ?: get_page_by_path('our-services');
    $services = $services_page ? get_permalink($services_page) : null;
    $about = get_permalink(get_page_by_path('about'));
    $team = get_permalink(get_page_by_path('meet-the-team'));
    $story = get_permalink(get_page_by_path('our-story'));
    $trust_page = get_page_by_path('trust-community') ?: get_page_by_path('trust-and-community');
    if (!$trust_page) {
        $trust_pages = get_pages(array('meta_key' => '_wp_page_template', 'meta_value' => 'page-trust-community.php', 'number' => 1));
        if (!empty($trust_pages)) {
            $trust_page = $trust_pages[0];
        }
    }
    $trust = $trust_page ? get_permalink($trust_page) : null;
    $referral_page = get_page_by_path('referral-partners');
    if (!$referral_page) {
        $referral_pages = get_pages(array('meta_key' => '_wp_page_template', 'meta_value' => 'page-referral-partners.php', 'number' => 1));
        if (!empty($referral_pages)) {
            $referral_page = $referral_pages[0];
        }
    }
    $trust_children = array();
    if ($trust_page) {
        $trust_children[] = array('page' => $trust_page, 'label' => 'In the Community');
    }
    if ($referral_page) {
        $trust_children[] = array('page' => $referral_page, 'label' => 'Referral Partners');
    }
    $faq_page = get_page_by_path('common-questions') ?: get_page_by_path('faq');
    if (!$faq_page) {
        $faq_pages = get_pages(array('meta_key' => '_wp_page_template', 'meta_value' => 'page-faq.php', 'number' => 1));
        if (!empty($faq_pages)) {
            $faq_page = $faq_pages[0];
        }
    }
    $faq = $faq_page ? get_permalink($faq_page) : null;
    $contact = get_permalink(get_page_by_path('contact'));
    if (!$services) $services = '#';
    if (!$about) $about = $services;
    if (!$team) $team = $about;
    if (!$story) $story = $about;
    if (!$trust) $trust = '#';
    if (!$faq) $faq = '#';
    if (!$contact) $contact = '#';

    $current = 'current-menu-item';
    $is_services = $services_page && ( is_page($services_page->ID) || is_page_template('page-services.php') );
    $is_services_ancestor = $services_page && $post && is_page() && (int) wp_get_post_parent_id($post->ID) === (int) $services_page->ID;
    $services_children = $services_page ? get_pages(array( 'parent' => $services_page->ID, 'sort_column' => 'menu_order,post_title' )) : array();
    $is_team = is_page('meet-the-team') || is_page_template('page-meet-the-team.php');
    $is_story = is_page('our-story') || is_page_template('page-our-story.php');
    $is_trust = ($trust_page && is_page($trust_page->ID)) || is_page_template('page-trust-community.php');
    $is_referral = $referral_page && ( is_page($referral_page->ID) || is_page_template('page-referral-partners.php') );
    $is_trust_ancestor = $is_trust || $is_referral;
    $is_faq = ($faq_page && is_page($faq_page->ID)) || is_page_template('page-faq.php');
    $is_contact = is_page('contact');

    $services_li_class = $is_services ? $current : '';
    if ($is_services_ancestor) {
        $services_li_class = trim($services_li_class . ' current-menu-ancestor');
    }
    if (!empty($services_children)) {
        $services_li_class = trim($services_li_class . ' menu-item-has-children');
    }

    $trust_li_class = $is_trust ? trim($current . ' current-menu-ancestor') : ($is_trust_ancestor ? ' current-menu-ancestor' : '');
    if (!empty($trust_children)) {
        $trust_li_class = trim($trust_li_class . ' menu-item-has-children');
    }

    echo '<ul class="nav-menu">';
    echo '<li class="' . (is_front_page() ? $current : '') . '"><a href="' . esc_url(home_url('/')) . '">HOME</a></li>';
    echo '<li class="' . esc_attr($services_li_class) . '"><a href="' . esc_url($services) . '">OUR SERVICES</a>';
    if (!empty($services_children)) {
        echo '<ul class="sub-menu">';
        foreach ($services_children as $child) {
            $child_current = ( is_page($child->ID) ) ? ' current-menu-item' : '';
            echo '<li class="' . esc_attr($child_current) . '"><a href="' . esc_url(get_permalink($child)) . '">' . esc_html($child->post_title) . '</a></li>';
        }
        echo '</ul>';
    }
    echo '</li>';
    echo '<li class="' . ($is_team ? $current : '') . '"><a href="' . esc_url($team) . '">MEET THE TEAM</a></li>';
    echo '<li class="' . ($is_story ? $current : '') . '"><a href="' . esc_url($story) . '">OUR STORY</a></li>';
    echo '<li class="' . esc_attr($trust_li_class) . '"><a href="' . esc_url($trust) . '">TRUST &amp; COMMUNITY</a>';
    if (!empty($trust_children)) {
        echo '<ul class="sub-menu">';
        foreach ($trust_children as $child) {
            $child_current = ( is_page($child['page']->ID) ) ? ' current-menu-item' : '';
            echo '<li class="' . esc_attr($child_current) . '"><a href="' . esc_url(get_permalink($child['page'])) . '">' . esc_html($child['label']) . '</a></li>';
        }
        echo '</ul>';
    }
    echo '</li>';
    echo '<li class="' . ($is_faq ? $current : '') . '"><a href="' . esc_url($faq) . '">COMMON QUESTIONS</a></li>';
    echo '<li class="' . ($is_contact ? $current : '') . '"><a href="' . esc_url($contact) . '">GET IN TOUCH</a></li>';
    echo '</ul>';
}
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main-content">
    <?php esc_html_e('Skip to content', 'lancasterpaexecutorservices'); ?>
</a>

<header class="site-header" role="banner">
    <!-- Top: Logo + CTA (white) -->
    <div class="header-primary">
        <div class="container">
            <div class="header-primary__inner">
                <div class="header-primary__logo">
                    <a href="<?php echo esc_url(home_url('/')); ?>" rel="home">
                        <img src="<?php echo esc_url($logo_url); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>" class="header-logo">
                    </a>
                </div>
                <div class="header-primary__cta">
                    <a href="<?php echo esc_url($contact_url); ?>" class="btn btn--primary header-cta-btn">
                        LET'S TALK
                    </a>
                </div>
                <button class="mobile-menu-toggle" aria-expanded="false" aria-controls="mobile-menu" aria-label="<?php esc_attr_e('Toggle Menu', 'lancasterpaexecutorservices'); ?>">
                    <span class="hamburger">
                        <span></span>
                        <span></span>
                        <span></span>
                    </span>
                </button>
            </div>
        </div>
    </div>

    <!-- Bottom: Navigation (primary blue) -->
    <div class="header-nav">
        <div class="container">
            <nav class="header-nav__inner" role="navigation" aria-label="<?php esc_attr_e('Primary Navigation', 'lancasterpaexecutorservices'); ?>">
                <?php
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'menu_class'     => 'nav-menu',
                    'container'      => false,
                    'fallback_cb'    => 'lpes_fallback_menu',
                    'depth'          => 2,
                ));
                ?>
            </nav>
        </div>
    </div>

    <!-- Mobile menu panel -->
    <div id="mobile-menu" class="mobile-menu" aria-hidden="true">
        <button type="button" class="mobile-menu-close" aria-label="<?php esc_attr_e('Close menu', 'lancasterpaexecutorservices'); ?>">
            <span aria-hidden="true">&times;</span>
        </button>
        <div class="container">
            <?php
            wp_nav_menu(array(
                'theme_location' => 'primary',
                'menu_class'     => 'mobile-nav-menu',
                'container'      => false,
                'fallback_cb'    => 'lpes_fallback_menu',
                'depth'          => 2,
            ));
            ?>
            <div class="mobile-menu__cta">
                <a href="<?php echo esc_url($contact_url); ?>" class="btn btn--primary btn--block">
                    LET'S TALK
                </a>
            </div>
        </div>
    </div>
</header>
