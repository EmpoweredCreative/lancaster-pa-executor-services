/**
 * Customizer Preview Script
 *
 * Live-updates the theme customizer preview when settings change.
 *
 * @package LancasterPAExecutorServices
 */

(function($) {
    'use strict';

    // Primary Color
    wp.customize('lpes_primary_color', function(value) {
        value.bind(function(newval) {
            document.documentElement.style.setProperty('--color-primary', newval);
        });
    });

    // Secondary Color
    wp.customize('lpes_secondary_color', function(value) {
        value.bind(function(newval) {
            document.documentElement.style.setProperty('--color-secondary', newval);
        });
    });

    // Tertiary Color
    wp.customize('lpes_tertiary_color', function(value) {
        value.bind(function(newval) {
            document.documentElement.style.setProperty('--color-tertiary', newval);
        });
    });

    // Accent Color
    wp.customize('lpes_accent_color', function(value) {
        value.bind(function(newval) {
            document.documentElement.style.setProperty('--color-accent', newval);
        });
    });

    // Button Background Color
    wp.customize('lpes_button_bg_color', function(value) {
        value.bind(function(newval) {
            document.documentElement.style.setProperty('--color-button-bg', newval);
        });
    });

})(jQuery);
