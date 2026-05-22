<?php
require 'wp-load.php';

echo "=== WooCommerce Settings ===\n";
echo "Shop page ID: " . get_option( 'woocommerce_shop_page_id' ) . "\n";
echo "Cart page ID: " . get_option( 'woocommerce_cart_page_id' ) . "\n";
echo "Checkout page ID: " . get_option( 'woocommerce_checkout_page_id' ) . "\n";

$shop_page_id = get_option( 'woocommerce_shop_page_id' );
if ( $shop_page_id ) {
    $page = get_post( $shop_page_id );
    echo "\nShop Page:\n";
    echo "- Title: " . $page->post_title . "\n";
    echo "- Slug: " . $page->post_name . "\n";
    echo "- Type: " . $page->post_type . "\n";
    echo "- Status: " . $page->post_status . "\n";
    echo "- Template: " . get_post_meta( $page->ID, '_wp_page_template', true ) . "\n";
}

echo "\n=== Setting Shop page to use archive template ===\n";

// Disable static shop page template
update_option( 'woocommerce_shop_page_id', '' );

echo "Cleared shop page ID\n";
echo "This will use WooCommerce archive-product.php template\n";

// Force flush
global $wp_rewrite;
$wp_rewrite->flush_rules();
echo "Permalinks flushed!\n";
?>
