<?php
require 'wp-load.php';

echo "Resetting and configuring WooCommerce properly...\n\n";

// First, let's check if page 6 exists and what's in it
$shop_page = get_post( 6 );
if ( $shop_page ) {
    echo "Page 6 details:\n";
    echo "- Title: " . $shop_page->post_title . "\n";
    echo "- Content length: " . strlen( $shop_page->post_content ) . " chars\n";
    echo "- Content: " . substr( $shop_page->post_content, 0, 100 ) . "...\n\n";
}

// Set shop page back to page 6
update_option( 'woocommerce_shop_page_id', 6 );
echo "Set woocommerce_shop_page_id to 6\n";

// Update page 6 to have WooCommerce shortcode or minimal content
$shop_page_update = [
    'ID'           => 6,
    'post_content' => '[products limit="999" columns="4" orderby="date" order="DESC"]',
];

wp_update_post( $shop_page_update );
echo "Updated page 6 content with WooCommerce product shortcode\n\n";

// Flush rewrite rules
global $wp_rewrite;
$wp_rewrite->flush_rules();
echo "Flushed rewrite rules\n";

echo "✓ Shop page configured!\n";
?>
