<?php
require 'wp-load.php';

echo "=== WooCommerce Products ===\n";
$args = [
    'post_type'      => 'product',
    'posts_per_page' => 20,
];

$query = new WP_Query( $args );

echo "Total products: " . $query->found_posts . "\n";
echo "Post count: " . count( $query->posts ) . "\n";

if ( $query->have_posts() ) {
    echo "\nProducts:\n";
    while ( $query->have_posts() ) {
        $query->the_post();
        $product = wc_get_product( get_the_ID() );
        echo "- " . get_the_title() . " (ID: " . get_the_ID() . ") [Status: " . get_post_status() . "]\n";
    }
    wp_reset_postdata();
} else {
    echo "No products found!\n";
}

echo "\n=== Theme Info ===\n";
echo "Current theme: " . get_option('template') . "\n";
echo "Child theme: " . get_option('stylesheet') . "\n";
echo "Shop page: " . get_option('woocommerce_shop_page_id') . "\n";
?>
