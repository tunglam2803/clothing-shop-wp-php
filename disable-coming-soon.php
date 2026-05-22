<?php
require 'wp-load.php';

// Disable WooCommerce coming soon mode
update_option('woocommerce_coming_soon', 'no');

echo "✓ WooCommerce coming soon disabled\n";
echo "Current value: " . get_option('woocommerce_coming_soon') . "\n";

// Also check and disable any other coming soon settings
$coming_soon_settings = [
    'woocommerce_store_notice',
    'woocommerce_coming_soon_image',
    'woocommerce_coming_soon_heading',
    'woocommerce_coming_soon_description',
];

foreach ($coming_soon_settings as $setting) {
    $val = get_option($setting);
    if ($val) {
        echo "Setting $setting: $val\n";
    }
}

// Flush permalinks to ensure everything is refreshed
flush_rewrite_rules(false);
echo "✓ Rewrite rules flushed\n";
