<?php
require 'wp-load.php';

echo "=== TEMPLATE ANALYSIS ===\n";

// Check which template is being used for page 6
add_action('template_redirect', function() {
    echo "Current template: " . basename(get_page_template()) . "\n";
    echo "Page template (direct): " . get_page_template() . "\n";
    exit;
});

// Simulate going to page 6
query_posts(['page_id' => 6]);

// Check what's in the template hierarchy
echo "\n=== TEMPLATE HIERARCHY ===\n";
$templates = get_page_template_slug(6);
echo "Page template slug: " . $templates . "\n";

// Check if there's a page.php
echo "\nChecking template files:\n";
$theme_dir = get_stylesheet_directory();
$templates_to_check = [
    'page-6.php',
    'page-shop.php',
    'page.php',
    'singular.php',
    'index.php'
];

foreach ($templates_to_check as $template) {
    $path = $theme_dir . '/' . $template;
    echo $template . ": " . (file_exists($path) ? "EXISTS" : "missing") . "\n";
}

// Try to get the raw rendered content with shortcodes
echo "\n=== SHORTCODE RENDER TEST ===\n";
$page = get_post(6);
$content = $page->post_content;
$rendered = do_shortcode($content);
echo "Raw content: " . $content . "\n";
echo "Rendered length: " . strlen($rendered) . " chars\n";
echo "First 300 chars of rendered: " . substr($rendered, 0, 300) . "\n";
