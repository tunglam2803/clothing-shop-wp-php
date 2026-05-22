<?php
require 'wp-load.php';

echo "Creating sample products...\n";

$sample_products = [
    [
        'name'        => 'Classic White T-Shirt',
        'description' => 'Premium quality white t-shirt perfect for everyday wear',
        'price'       => '29.99',
        'image_url'   => 'https://via.placeholder.com/300x400?text=White+Tshirt',
    ],
    [
        'name'        => 'Black Denim Jeans',
        'description' => 'Slim fit black jeans with premium comfort',
        'price'       => '79.99',
        'sale_price'  => '59.99',
        'image_url'   => 'https://via.placeholder.com/300x400?text=Black+Jeans',
    ],
    [
        'name'        => 'Summer Dress',
        'description' => 'Floral summer dress perfect for beach days',
        'price'       => '49.99',
        'image_url'   => 'https://via.placeholder.com/300x400?text=Summer+Dress',
    ],
    [
        'name'        => 'Casual Hoodie',
        'description' => 'Comfortable gray hoodie for chilly days',
        'price'       => '59.99',
        'image_url'   => 'https://via.placeholder.com/300x400?text=Hoodie',
    ],
    [
        'name'        => 'Sports Leggings',
        'description' => 'High-waisted yoga leggings with pocket design',
        'price'       => '44.99',
        'sale_price'  => '34.99',
        'image_url'   => 'https://via.placeholder.com/300x400?text=Leggings',
    ],
    [
        'name'        => 'Formal Blazer',
        'description' => 'Navy blue formal blazer for business meetings',
        'price'       => '119.99',
        'image_url'   => 'https://via.placeholder.com/300x400?text=Blazer',
    ],
    [
        'name'        => 'Casual Shorts',
        'description' => 'Comfortable khaki shorts perfect for summer',
        'price'       => '39.99',
        'image_url'   => 'https://via.placeholder.com/300x400?text=Shorts',
    ],
    [
        'name'        => 'Cotton Sweater',
        'description' => 'Warm and cozy beige cotton sweater',
        'price'       => '54.99',
        'image_url'   => 'https://via.placeholder.com/300x400?text=Sweater',
    ],
];

$created_count = 0;

foreach ( $sample_products as $product_data ) {
    $product = new WC_Product_Simple();
    
    $product->set_name( $product_data['name'] );
    $product->set_description( $product_data['description'] );
    $product->set_regular_price( $product_data['price'] );
    
    if ( isset( $product_data['sale_price'] ) ) {
        $product->set_sale_price( $product_data['sale_price'] );
    }
    
    $product->set_status( 'publish' );
    $product->set_catalog_visibility( 'visible' );
    $product->set_stock_status( 'instock' );
    $product->set_manage_stock( false );
    $product->set_reviews_allowed( true );
    
    $product_id = $product->save();
    
    if ( $product_id ) {
        echo "✓ Created: " . $product_data['name'] . " (ID: $product_id)\n";
        $created_count++;
    }
}

echo "\n=== Result ===\n";
echo "Total created: $created_count\n";
echo "\nShop URL: http://localhost/clothing-store/shop/\n";
?>
