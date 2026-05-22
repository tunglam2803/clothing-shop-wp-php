<?php
require 'wp-load.php';

// Test if products are rendering
echo "=== SHOP PAGE TEST ===\n";

// Get products
$args = [
    'post_type' => 'product',
    'posts_per_page' => 999,
    'orderby' => 'date',
    'order' => 'DESC'
];

$products = get_posts($args);
echo "Products found: " . count($products) . "\n\n";

foreach ($products as $prod) {
    $p = wc_get_product($prod->ID);
    echo $p->get_name() . " - " . $p->get_price() . "₫\n";
}

// Check template
echo "\n=== TEMPLATE PATH ===\n";
echo "page.php: " . (file_exists(get_stylesheet_directory() . '/page.php') ? 'EXISTS' : 'MISSING') . "\n";
echo "Child theme: " . get_stylesheet_directory() . "\n";
