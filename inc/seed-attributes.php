<?php
// inc/seed-attributes.php

function clothing_seed_attributes() {
    if (!isset($_GET['seed_attr']) || !current_user_can('manage_options')) return;

    // Tạo attribute Size
    $size_attr = wc_create_attribute([
        'name'         => 'Size',
        'slug'         => 'size',
        'type'         => 'select',
        'order_by'     => 'menu_order',
        'has_archives' => false,
    ]);

    if (!is_wp_error($size_attr)) {
        $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL'];
        foreach ($sizes as $size) {
            wp_insert_term($size, 'pa_size');
        }
    }

    // Tạo attribute Màu sắc
    $color_attr = wc_create_attribute([
        'name'     => 'Màu sắc',
        'slug'     => 'mau-sac',
        'type'     => 'select',
        'order_by' => 'name',
    ]);

    if (!is_wp_error($color_attr)) {
        $colors = ['Đen', 'Trắng', 'Xanh navy', 'Xám', 'Đỏ', 'Xanh rêu', 'Be', 'Nâu'];
        foreach ($colors as $color) {
            wp_insert_term($color, 'pa_mau-sac');
        }
    }

    wp_die('Tạo attributes xong!');
}
add_action('init', 'clothing_seed_attributes');