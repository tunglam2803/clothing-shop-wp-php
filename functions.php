<?php
/**
 * Clothing Store Child Theme - functions.php
 */

defined('ABSPATH') || exit;

// ===== ENQUEUE STYLES & SCRIPTS =====
function clothing_enqueue_assets() {
    // Parent theme style
    wp_enqueue_style('parent-style', get_template_directory_uri() . '/style.css');

    // Paper Design System - Google Fonts (Optimized with font-display=swap)
    wp_enqueue_style(
        'paper-fonts',
        'https://fonts.googleapis.com/css2?family=Roboto:wght@100;200;300;400;500;600;700;800;900&family=Montserrat:wght@100;200;300;400;500;600;700;800;900&family=PT+Mono:wght@400;700&display=swap',
        [], null
    );

    // Child theme CSS (Paper Design System)
    wp_enqueue_style('clothing-style', get_stylesheet_directory_uri() . '/style.css', ['parent-style'], '2.0.0');

    // Conditional styles for WooCommerce
    if ( class_exists( 'WooCommerce' ) ) {
        wp_enqueue_style('clothing-woo', get_stylesheet_directory_uri() . '/assets/css/woocommerce.css', ['clothing-style'], '2.0.0');
    }

    // Main JavaScript
    wp_enqueue_script('clothing-main', get_stylesheet_directory_uri() . '/assets/js/main.js', ['jquery'], '2.0.0', true);

    // AJAX filter (only on shop/category pages)
    if ( is_shop() || is_product_category() ) {
        wp_enqueue_script('clothing-filter', get_stylesheet_directory_uri() . '/assets/js/ajax-filter.js', ['jquery'], '2.0.0', true);
        wp_localize_script('clothing-filter', 'clothingAjax', [
            'ajaxurl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('clothing_filter_nonce'),
        ]);
    }
}
add_action('wp_enqueue_scripts', 'clothing_enqueue_assets');

// ===== INCLUDE CÁ FILE PHỤ =====
require get_stylesheet_directory() . '/inc/components.php';
require get_stylesheet_directory() . '/inc/custom-post-types.php';
require get_stylesheet_directory() . '/inc/woocommerce-hooks.php';
require get_stylesheet_directory() . '/inc/ajax-handlers.php';
require get_stylesheet_directory() . '/inc/helper-functions.php';

// ===== THEME SUPPORT =====
function clothing_theme_setup() {
    add_theme_support('post-thumbnails');
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
    add_image_size('product-card', 480, 640, true);  // Ảnh card sản phẩm 3:4
    add_image_size('product-zoom', 900, 1200, true); // Ảnh zoom chi tiết
}
add_action('after_setup_theme', 'clothing_theme_setup');

// ===== ĐĂNG KÝ MENU =====
function clothing_register_menus() {
    register_nav_menus([
        'primary'   => 'Menu chính',
        'footer-1'  => 'Footer - Danh mục',
        'footer-2'  => 'Footer - Chính sách',
    ]);
}
add_action('init', 'clothing_register_menus');

// ===== WIDGET AREAS =====
function clothing_widgets_init() {
    register_sidebar([
        'name'          => 'Sidebar Shop',
        'id'            => 'shop-sidebar',
        'before_widget' => '<div class="filter-group">',
        'after_widget'  => '</div>',
        'before_title'  => '<h4>',
        'after_title'   => '</h4>',
    ]);
}
add_action('widgets_init', 'clothing_widgets_init');

require_once get_stylesheet_directory() . '/inc/seed-categories.php';
require_once get_stylesheet_directory() . '/inc/seed-attributes.php';