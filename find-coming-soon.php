<?php
require 'wp-load.php';

// Search for the "coming soon" message in the database
$results = $wpdb->get_results("
    SELECT ID, post_title, post_content, post_type
    FROM {$wpdb->posts}
    WHERE post_content LIKE '%Những điều tuyệt vời%'
    OR post_content LIKE '%coming%soon%'
    LIMIT 20
");

echo "Database search results:\n";
echo "Found " . count($results) . " posts\n\n";

foreach ($results as $post) {
    echo "ID: " . $post->ID . "\n";
    echo "Type: " . $post->post_type . "\n";
    echo "Title: " . $post->post_title . "\n";
    echo "Content: " . substr($post->post_content, 0, 200) . "\n";
    echo "---\n";
}

// Check the theme options
echo "\n=== THEME OPTIONS ===\n";
$coming_soon = get_option('astra_coming_soon_enabled');
echo "Astra coming soon enabled: " . ($coming_soon ? 'YES' : 'NO') . "\n";
echo "Value: " . $coming_soon . "\n";

// Check all theme options that contain "coming"
$all_options = wp_load_alloptions();
foreach ($all_options as $key => $value) {
    if (strpos(strtolower($key), 'coming') !== false || strpos(strtolower($value), 'coming') !== false) {
        echo $key . ": " . substr($value, 0, 100) . "\n";
    }
}
