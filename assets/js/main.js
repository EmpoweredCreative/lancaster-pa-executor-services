/**
 * Lancaster PA Executor Services - Main JavaScript
 *
 * @package LancasterPAExecutorServices
 */

(function() {
    'use strict';

    /**
     * Mobile Menu Toggle
     */
    function initMobileMenu() {
        const toggle = document.querySelector('.mobile-menu-toggle');
        const mobileMenu = document.getElementById('mobile-menu');
        const body = document.body;

        if (!toggle || !mobileMenu) return;

        function closeMenu() {
            toggle.setAttribute('aria-expanded', 'false');
            mobileMenu.setAttribute('aria-hidden', 'true');
            body.classList.remove('mobile-menu-open');
            toggle.classList.remove('is-active');
        }

        function openMenu() {
            toggle.setAttribute('aria-expanded', 'true');
            mobileMenu.setAttribute('aria-hidden', 'false');
            body.classList.add('mobile-menu-open');
            toggle.classList.add('is-active');
        }

        toggle.addEventListener('click', function() {
            const isExpanded = toggle.getAttribute('aria-expanded') === 'true';
            if (isExpanded) {
                closeMenu();
            } else {
                openMenu();
            }
        });

        var closeBtn = mobileMenu.querySelector('.mobile-menu-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', closeMenu);
        }

        // Close menu on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && body.classList.contains('mobile-menu-open')) {
                closeMenu();
            }
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (body.classList.contains('mobile-menu-open') && 
                !mobileMenu.contains(e.target) && 
                !toggle.contains(e.target)) {
                closeMenu();
            }
        });
    }

    /**
     * Smooth Scroll for Anchor Links
     */
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                const href = this.getAttribute('href');
                
                if (href === '#' || href === '') return;

                const target = document.querySelector(href);
                
                if (target) {
                    e.preventDefault();
                    
                    const headerHeight = document.querySelector('.site-header')?.offsetHeight || 0;
                    const targetPosition = target.getBoundingClientRect().top + window.pageYOffset - headerHeight - 20;

                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });

                    history.pushState(null, null, href);
                }
            });
        });
    }

    /**
     * Header Scroll Effect
     */
    function initHeaderScroll() {
        const header = document.querySelector('.site-header');
        if (!header) return;

        const scrollThreshold = 50;

        window.addEventListener('scroll', function() {
            if (window.pageYOffset > scrollThreshold) {
                header.classList.add('is-scrolled');
            } else {
                header.classList.remove('is-scrolled');
            }
        }, { passive: true });
    }

    /**
     * Intersection Observer for Animations
     */
    function initScrollAnimations() {
        const animatedElements = document.querySelectorAll('.animate-on-scroll');
        
        if (!animatedElements.length) return;

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        });

        animatedElements.forEach(el => observer.observe(el));
    }

    /**
     * FAQ Accordion
     */
    function initFaqAccordion() {
        const faqItems = document.querySelectorAll('.faq-item');

        faqItems.forEach(item => {
            const question = item.querySelector('.faq-question');
            const answer = item.querySelector('.faq-answer');

            if (!question || !answer) return;

            question.addEventListener('click', function() {
                const isOpen = item.classList.contains('is-open');

                // Close all other items
                faqItems.forEach(otherItem => {
                    if (otherItem !== item) {
                        otherItem.classList.remove('is-open');
                        otherItem.querySelector('.faq-answer').style.maxHeight = null;
                    }
                });

                // Toggle current item
                item.classList.toggle('is-open', !isOpen);
                
                if (!isOpen) {
                    answer.style.maxHeight = answer.scrollHeight + 'px';
                } else {
                    answer.style.maxHeight = null;
                }
            });
        });
    }

    /**
     * Testimonials Slider
     */
    function initTestimonialsSlider() {
        const slider = document.querySelector('.testimonials-slider');
        if (!slider) return;

        const slides = slider.querySelectorAll('.testimonial-slide');
        const dots = slider.querySelectorAll('.testimonials-slider__dot');
        
        let currentIndex = 0;
        const totalSlides = slides.length;

        if (totalSlides <= 1) return;

        function goToSlide(index) {
            slides[currentIndex].classList.remove('is-active');
            if (dots[currentIndex]) dots[currentIndex].classList.remove('is-active');
            
            currentIndex = index;
            
            if (currentIndex >= totalSlides) currentIndex = 0;
            if (currentIndex < 0) currentIndex = totalSlides - 1;
            
            slides[currentIndex].classList.add('is-active');
            if (dots[currentIndex]) dots[currentIndex].classList.add('is-active');
        }

        // Dot click handlers
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => goToSlide(index));
        });

        // Auto-advance every 6 seconds
        setInterval(() => goToSlide(currentIndex + 1), 6000);
    }

    /**
     * Senior Services Provider Network – logo carousel
     */
    function initProviderNetworkCarousel() {
        const carousel = document.querySelector('.provider-network-carousel');
        if (!carousel) return;

        const track = carousel.querySelector('.provider-network-carousel__track');
        const viewport = carousel.querySelector('.provider-network-carousel__viewport');
        const prevBtn = carousel.querySelector('.provider-network-carousel__prev');
        const nextBtn = carousel.querySelector('.provider-network-carousel__next');
        const dotsContainer = document.querySelector('.provider-network-carousel__dots');

        if (!track || !viewport || !prevBtn || !nextBtn || !dotsContainer) return;

        const items = track.querySelectorAll('.provider-network-carousel__item');
        const totalItems = items.length;
        if (totalItems === 0) return;

        function getItemTotal() {
            const itemWidth = items[0].offsetWidth;
            const g = parseFloat(window.getComputedStyle(track).gap) || 40;
            return itemWidth + g;
        }

        function getItemsPerView() {
            const viewWidth = viewport.offsetWidth;
            const itemTotal = getItemTotal();
            return Math.max(1, Math.floor((viewWidth + 40) / itemTotal));
        }

        let itemsPerView = getItemsPerView();
        let totalPages = Math.ceil(totalItems / itemsPerView);
        let currentPage = 0;
        let autoInterval;

        function updatePages() {
            itemsPerView = getItemsPerView();
            totalPages = Math.max(1, Math.ceil(totalItems / itemsPerView));
            if (currentPage >= totalPages) currentPage = totalPages - 1;
            renderDots();
            goToPage(currentPage);
        }

        function renderDots() {
            dotsContainer.innerHTML = '';
            if (totalPages <= 1) return;
            for (let i = 0; i < totalPages; i++) {
                const dot = document.createElement('button');
                dot.type = 'button';
                dot.className = 'provider-network-carousel__dot' + (i === currentPage ? ' is-active' : '');
                dot.setAttribute('aria-label', 'Go to slide ' + (i + 1));
                dot.addEventListener('click', () => goToPage(i));
                dotsContainer.appendChild(dot);
            }
        }

        function goToPage(page) {
            currentPage = Math.max(0, Math.min(page, totalPages - 1));
            const itemTotal = getItemTotal();
            const offset = -currentPage * itemsPerView * itemTotal;
            track.style.transform = 'translateX(' + offset + 'px)';

            const dots = dotsContainer.querySelectorAll('.provider-network-carousel__dot');
            dots.forEach((d, i) => d.classList.toggle('is-active', i === currentPage));
        }

        prevBtn.addEventListener('click', () => goToPage(currentPage - 1));
        nextBtn.addEventListener('click', () => goToPage(currentPage + 1));

        function startAutoAdvance() {
            if (autoInterval) clearInterval(autoInterval);
            if (totalPages <= 1) return;
            autoInterval = setInterval(() => goToPage(currentPage + 1), 5000);
        }

        updatePages();
        startAutoAdvance();
        window.addEventListener('resize', function () {
            updatePages();
            startAutoAdvance();
        });
    }

    /**
     * Trust & Community: In the Community pictures – click to view full-size
     */
    function initTrustCommunityLightbox() {
        const lightbox = document.getElementById('trust-community-lightbox');
        const triggers = document.querySelectorAll('.trust-community-pictures__trigger');
        if (!lightbox || !triggers.length) return;

        const img = lightbox.querySelector('.trust-community-lightbox__img');
        const closeBtn = lightbox.querySelector('.trust-community-lightbox__close');
        const backdrop = lightbox.querySelector('.trust-community-lightbox__backdrop');

        function open(fullUrl, alt) {
            img.src = fullUrl;
            img.alt = alt || '';
            lightbox.removeAttribute('hidden');
            document.body.style.overflow = 'hidden';
            lightbox.focus();
        }

        function close() {
            lightbox.setAttribute('hidden', '');
            document.body.style.overflow = '';
        }

        triggers.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var url = btn.getAttribute('data-full');
                var alt = btn.querySelector('img') ? btn.querySelector('img').alt : '';
                if (url) open(url, alt);
            });
        });

        if (closeBtn) closeBtn.addEventListener('click', close);
        if (backdrop) backdrop.addEventListener('click', close);

        lightbox.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') close();
        });
    }

    /**
     * Team profile bios: collapsed height = image height; Read more only when bio extends below image
     */
    function initTeamBioReadMore() {
        const wraps = document.querySelectorAll('.team-profile__bio-wrap');
        wraps.forEach(function(wrap) {
            const bio = wrap.querySelector('.team-profile__bio');
            const btn = wrap.querySelector('.team-profile__read-more');
            const profile = wrap.closest('.team-profile');
            const imageCol = profile ? profile.querySelector('.team-profile__image') : null;
            if (!bio || !btn || !profile || !imageCol) return;

            function setCollapsedState() {
                var isExpanded = profile.classList.contains('team-profile--bio-expanded');
                if (isExpanded) return;
                var imageRect = imageCol.getBoundingClientRect();
                var wrapRect = wrap.getBoundingClientRect();
                var lineHeightPx = parseFloat(window.getComputedStyle(bio).lineHeight) || 26;
                var spaceForBio = imageRect.bottom - wrapRect.top;
                var reserveForButton = lineHeightPx;
                var lineCount = Math.max(1, Math.floor((spaceForBio - reserveForButton) / lineHeightPx));
                bio.style.maxHeight = '';
                bio.style.webkitLineClamp = lineCount;
            }

            function clearCollapsedState() {
                bio.style.webkitLineClamp = '';
            }

            function updateButtonVisibility() {
                var isExpanded = profile.classList.contains('team-profile--bio-expanded');
                if (isExpanded) {
                    clearCollapsedState();
                    btn.classList.remove('is-hidden');
                    return;
                }
                setCollapsedState();
                var isOverflowing = bio.scrollHeight > bio.offsetHeight + 2;
                if (isOverflowing) {
                    btn.classList.remove('is-hidden');
                } else {
                    btn.classList.add('is-hidden');
                }
            }

            btn.addEventListener('click', function() {
                var expanded = profile.classList.toggle('team-profile--bio-expanded');
                btn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
                btn.textContent = expanded ? 'Read less' : 'Read more';
                if (expanded) {
                    clearCollapsedState();
                } else {
                    setCollapsedState();
                }
            });

            updateButtonVisibility();
            window.addEventListener('resize', updateButtonVisibility);
            window.addEventListener('load', updateButtonVisibility);
        });
    }

    /**
     * Initialize all functions on DOM ready
     */
    function init() {
        initMobileMenu();
        initSmoothScroll();
        initHeaderScroll();
        initScrollAnimations();
        initFaqAccordion();
        initTestimonialsSlider();
        initProviderNetworkCarousel();
        initTrustCommunityLightbox();
        initTeamBioReadMore();
    }

    // Run on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

})();
