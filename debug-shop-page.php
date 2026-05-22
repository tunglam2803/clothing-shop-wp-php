<?php
require 'wp-load.php';

$page = get_post(6);
echo "=== PAGE 6 ANALYSIS ===\n";
echo "Title: " . $page->post_title . "\n";
echo "Status: " . $page->post_status . "\n";
echo "Type: " . $page->post_type . "\n";
echo "Content Length: " . strlen($page->post_content) . " chars\n";
echo "\nContent:\n";
echo $page->post_content . "\n";
echo "\n=== SHOP SETTINGS ===\n";
echo "Shop page ID: " . get_option('woocommerce_shop_page_id') . "\n";
echo "Products per page: " . get_option('posts_per_page') . "\n";

// Check if shortcode is registered
echo "\n=== SHORTCODES ===\n";
global $shortcode_tags;
echo "Products shortcode registered: " . (isset($shortcode_tags['products']) ? 'YES' : 'NO') . "\n";

// Count products
$products = get_posts(['post_type' => 'product', 'posts_per_page' => -1]);
echo "Total products: " . count($products) . "\n";
