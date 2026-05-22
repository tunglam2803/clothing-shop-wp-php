<?php
require 'wp-load.php';

// Refresh permalinks
global $wp_rewrite;
$wp_rewrite->flush_rules();

echo "Permalinks flushed!\n";
echo "\n=== Checking products ===\n";

$args = [
    'post_type'      => 'product',
    'posts_per_page' => -1,
    'post_status'    => 'publish',
];

$query = new WP_Query( $args );
echo "Products found: " . $query->found_posts . "\n\n";

if ( $query->have_posts() ) {
    while ( $query->have_posts() ) {
        $query->the_post();
        echo "- " . get_the_title() . " (ID: " . get_the_ID() . ")\n";
    }
    wp_reset_postdata();
}

// Test WooCommerce loop
echo "\n=== WooCommerce Loop Test ===\n";
if ( function_exists( 'wc_get_products' ) ) {
    $products = wc_get_products( [ 'limit' => -1, 'status' => 'publish' ] );
    echo "WC Products: " . count( $products ) . "\n";
    foreach ( $products as $product ) {
        echo "- " . $product->get_name() . "\n";
    }
}
?>
