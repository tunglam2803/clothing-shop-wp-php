<?php
// inc/seo.php

// Schema.org Markup cho sản phẩm
add_action('woocommerce_single_product_summary', 'clothing_product_schema', 1);

function clothing_product_schema() {
    global $product;
    $schema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'Product',
        'name'        => $product->get_name(),
        'description' => wp_strip_all_tags($product->get_short_description()),
        'sku'         => $product->get_sku(),
        'image'       => wp_get_attachment_url($product->get_image_id()),
        'brand'       => ['@type' => 'Brand', 'name' => get_bloginfo('name')],
        'offers'      => [
            '@type'         => 'Offer',
            'price'         => $product->get_price(),
            'priceCurrency' => 'VND',
            'availability'  => $product->is_in_stock()
                                 ? 'https://schema.org/InStock'
                                 : 'https://schema.org/OutOfStock',
            'url'           => get_permalink(),
        ],
    ];

    $avg   = $product->get_average_rating();
    $count = $product->get_review_count();
    if ($avg && $count) {
        $schema['aggregateRating'] = [
            '@type'       => 'AggregateRating',
            'ratingValue' => $avg,
            'reviewCount' => $count,
        ];
    }

    echo '<script type="application/ld+json">'
         . wp_json_encode($schema, JSON_UNESCAPED_UNICODE)
         . '</script>';
}

// Preconnect DNS cho Google Fonts
add_action('wp_head', function() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
}, 1);

// Remove query strings từ static files
add_filter('script_loader_src', 'clothing_remove_query_strings');
add_filter('style_loader_src',  'clothing_remove_query_strings');

function clothing_remove_query_strings($src) {
    if (strpos($src, '?ver=')) {
        $src = substr($src, 0, strpos($src, '?ver='));
    }
    return $src;
}

// Defer non-critical JS
add_filter('script_loader_tag', function($tag, $handle) {
    $defer_scripts = ['slick-slider', 'swiper'];
    if (in_array($handle, $defer_scripts)) {
        return str_replace(' src', ' defer src', $tag);
    }
    return $tag;
}, 10, 2);