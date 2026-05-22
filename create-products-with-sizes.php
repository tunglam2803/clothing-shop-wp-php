<?php
require 'wp-load.php';

// Create product categories
$categories = [
    'áo' => 'Áo',
    'quan' => 'Quần',
    'váy' => 'Váy',
    'giay' => 'Giày'
];

foreach ($categories as $slug => $name) {
    if (!term_exists($name, 'product_cat')) {
        wp_insert_term($name, 'product_cat', ['slug' => $slug]);
    }
}

echo "✓ Categories created\n\n";

// Create size attribute
if (!get_terms(['taxonomy' => 'pa_size', 'hide_empty' => false])) {
    $attribute = wc_create_attribute([
        'name' => 'Size',
        'slug' => 'size',
        'type' => 'select',
        'orderby' => 'menu_order',
        'has_archives' => false,
    ]);
    
    // Add size values
    $sizes = ['XS', 'S', 'M', 'L', 'XL', 'XXL'];
    foreach ($sizes as $size) {
        wp_insert_term($size, 'pa_size', ['slug' => strtolower($size)]);
    }
    echo "✓ Size attribute created\n\n";
} else {
    echo "✓ Size attribute exists\n\n";
}

// Product data
$products_data = [
    ['name' => 'Áo Thun Basic Trắng', 'price' => 99000, 'cat' => 'áo', 'desc' => 'Áo thun cotton 100% thoáng mát'],
    ['name' => 'Áo Thun Basic Đen', 'price' => 99000, 'cat' => 'áo', 'desc' => 'Áo thun cotton 100% sang trọng'],
    ['name' => 'Áo Sơ Mi Trắng', 'price' => 299000, 'cat' => 'áo', 'desc' => 'Áo sơ mi linen cao cấp'],
    ['name' => 'Áo Sơ Mi Xanh', 'price' => 299000, 'cat' => 'áo', 'desc' => 'Áo sơ mi xanh navy sang trọng'],
    ['name' => 'Áo Khoác Denim', 'price' => 499000, 'cat' => 'áo', 'desc' => 'Áo khoác denim vintage'],
    ['name' => 'Quần Jeans Đen', 'price' => 399000, 'cat' => 'quan', 'desc' => 'Quần jeans đen slim fit'],
    ['name' => 'Quần Jeans Xanh', 'price' => 399000, 'cat' => 'quan', 'desc' => 'Quần jeans xanh đậm'],
    ['name' => 'Quần Kaki Beige', 'price' => 349000, 'cat' => 'quan', 'desc' => 'Quần kaki chino thoải mái'],
    ['name' => 'Quần Legging Đen', 'price' => 199000, 'cat' => 'quan', 'desc' => 'Quần legging co giãn'],
    ['name' => 'Váy Đen Dáng Xôi', 'price' => 299000, 'cat' => 'váy', 'desc' => 'Váy đen tôn dáng'],
    ['name' => 'Váy Midi Hoa', 'price' => 379000, 'cat' => 'váy', 'desc' => 'Váy midi in hoa nhẹ nhàng'],
    ['name' => 'Váy Dạo Phố Xanh', 'price' => 249000, 'cat' => 'váy', 'desc' => 'Váy xanh tươi sáng'],
    ['name' => 'Giày Sneaker Trắng', 'price' => 699000, 'cat' => 'giay', 'desc' => 'Giày sneaker classic trắng'],
    ['name' => 'Giày Boots Đen', 'price' => 899000, 'cat' => 'giay', 'desc' => 'Giày boots cao cổ sang trọng'],
    ['name' => 'Giày Slip-on Xanh', 'price' => 599000, 'cat' => 'giay', 'desc' => 'Giày slip-on thoải mái'],
];

foreach ($products_data as $product_info) {
    // Check if product exists
    $existing = get_posts([
        'post_type' => 'product',
        'title' => $product_info['name'],
        'posts_per_page' => 1
    ]);
    
    if (!empty($existing)) {
        continue; // Skip if exists
    }
    
    // Create product
    $product = new WC_Product_Variable();
    $product->set_name($product_info['name']);
    $product->set_description($product_info['desc']);
    $product->set_short_description($product_info['desc']);
    $product->set_sku(sanitize_title($product_info['name']));
    $product->set_status('publish');
    $product->set_featured(false);
    $product->set_manage_stock(true);
    $product->set_stock_status('instock');
    
    // Add category
    $cat_term = get_term_by('slug', $product_info['cat'], 'product_cat');
    if ($cat_term) {
        $product->set_category_ids([$cat_term->term_id]);
    }
    
    // Set dimensions
    $product->set_width('10');
    $product->set_height('15');
    $product->set_length('20');
    $product->set_weight('0.5');
    
    $product_id = $product->save();
    
    // Add attribute
    $attr = new WC_Product_Attribute();
    $attr->set_id(wc_attribute_taxonomy_id_by_name('size'));
    $attr->set_name('pa_size');
    $attr->set_options(['xs', 's', 'm', 'l', 'xl', 'xxl']);
    $attr->set_visible(true);
    $attr->set_variation(true);
    
    $product->set_attributes([$attr]);
    $product->save();
    
    // Create variations
    $sizes = ['xs', 's', 'm', 'l', 'xl', 'xxl'];
    $base_price = $product_info['price'];
    
    foreach ($sizes as $size) {
        $variation = new WC_Product_Variation();
        $variation->set_parent_id($product_id);
        $variation->set_name($product_info['name'] . ' - ' . strtoupper($size));
        $variation->set_status('publish');
        
        // Set price (slightly higher for larger sizes)
        $price_multiplier = match($size) {
            'xs', 's' => 0.95,
            'm' => 1.0,
            'l' => 1.05,
            'xl', 'xxl' => 1.1,
            default => 1.0
        };
        
        $variation->set_price(round($base_price * $price_multiplier));
        $variation->set_manage_stock(true);
        $variation->set_stock_quantity(50);
        $variation->set_stock_status('instock');
        
        // Set attribute using correct method
        $variation_data = ['attribute_pa_size' => $size];
        foreach ($variation_data as $key => $value) {
            update_post_meta($variation->get_id(), $key, $value);
        }
        
        $variation->save();
    }
    
    echo "✓ Created: {$product_info['name']} (ID: $product_id)\n";
}

echo "\n✓ All products created successfully!\n";
echo "Total products: " . count(get_posts(['post_type' => 'product', 'posts_per_page' => -1])) . "\n";
