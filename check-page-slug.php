<?php
require 'wp-load.php';

$page = get_post(6);
echo "Page slug: " . $page->post_name . "\n";
echo "Page ID: " . $page->ID . "\n";
