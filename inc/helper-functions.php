<?php
// inc/helper-functions.php

/**
 * Tạo sản phẩm variable product với đầy đủ variations
 */
function clothing_create_variable_product($data) {
    // Tạo product chính
    $product = new WC_Product_Variable();
    $product->set_name($data['name']);
    $product->set_description($data['description']);
    $product->set_short_description($data['short_desc']);
    $product->set_sku($data['sku']);
    $product->set_status('publish');
    $product->set_catalog_visibility('visible');

    // Gán danh mục
    $product->set_category_ids($data['categories']);

    // Gán attributes
    $attributes = [];

    // Attribute Size
    $size_attr = new WC_Product_Attribute();
    $size_attr->set_id(wc_attribute_taxonomy_id_by_name('size'));
    $size_attr->set_name('pa_size');
    $size_attr->set_options($data['sizes']); // array term IDs
    $size_attr->set_variation(true);
    $size_attr->set_visible(true);
    $attributes[] = $size_attr;

    // Attribute Màu sắc
    $color_attr = new WC_Product_Attribute();
    $color_attr->set_id(wc_attribute_taxonomy_id_by_name('mau-sac'));
    $color_attr->set_name('pa_mau-sac');
    $color_attr->set_options($data['colors']); // array term IDs
    $color_attr->set_variation(true);
    $color_attr->set_visible(true);
    $attributes[] = $color_attr;

    $product->set_attributes($attributes);
    $product_id = $product->save();

    // Tạo variations (mỗi tổ hợp size × màu)
    foreach ($data['sizes'] as $size_id) {
        foreach ($data['colors'] as $color_id) {
            $size_slug  = get_term($size_id, 'pa_size')->slug;
            $color_slug = get_term($color_id, 'pa_mau-sac')->slug;

            $variation = new WC_Product_Variation();
            $variation->set_parent_id($product_id);
            $variation->set_attributes([
                'pa_size'     => $size_slug,
                'pa_mau-sac'  => $color_slug,
            ]);
            $variation->set_regular_price($data['price']);
            $variation->set_sale_price($data['sale_price'] ?? '');
            $variation->set_sku($data['sku'] . '-' . strtoupper($size_slug) . '-' . strtoupper($color_slug));
            $variation->set_manage_stock(true);
            $variation->set_stock_quantity($data['stock'] ?? 50);
            $variation->set_status('publish');
            $variation->save();
        }
    }

    return $product_id;
}

// CÁCH DÙNG:
// clothing_create_variable_product([
//     'name'        => 'Áo thun basic unisex',
//     'sku'         => 'AT-BASIC-001',
//     'description' => 'Áo thun cotton 100%...',
//     'short_desc'  => 'Chất liệu mềm mại, thoáng mát',
//     'price'       => 250000,
//     'sale_price'  => 199000,
//     'categories'  => [12], // ID danh mục "Áo thun"
//     'sizes'       => [23, 24, 25, 26], // Term IDs của S, M, L, XL
//     'colors'      => [30, 31, 32],     // Term IDs của Đen, Trắng, Xám
//     'stock'       => 100,
// ]);