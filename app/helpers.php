<?php

/**
 * Theme helper functions
 */

namespace App;

/**
 * Get the theme logo
 *
 * @return string
 */
function get_logo() {
    $custom_logo_id = get_theme_mod('custom_logo');
    
    if ($custom_logo_id) {
        return wp_get_attachment_image($custom_logo_id, 'full', false, [
            'class' => 'site-logo-img',
            'alt' => get_bloginfo('name'),
        ]);
    }
    
    // Fallback to SVG logo
    $logo_path = get_theme_file_uri('public/build/assets/logo.svg');
    return '<img src="' . esc_url($logo_path) . '" alt="' . esc_attr(get_bloginfo('name')) . '" class="site-logo-img" width="150" height="40">';
}

/**
 * Get WooCommerce cart count
 *
 * @return int
 */
function get_cart_count() {
    if (function_exists('WC')) {
        return WC()->cart->get_cart_contents_count();
    }
    return 0;
}
