<?php
// inc/seed-categories.php
// Chạy 1 lần: truy cập /wp-admin/?run_seed=1

function clothing_seed_categories() {
    if (!isset($_GET['run_seed']) || !current_user_can('manage_options')) return;

    $categories = [
        'Áo' => [
            'slug'     => 'ao',
            'children' => ['Áo thun', 'Áo sơ mi', 'Áo khoác', 'Áo len', 'Áo polo'],
        ],
        'Quần' => [
            'slug'     => 'quan',
            'children' => ['Quần jeans', 'Quần tây', 'Quần shorts', 'Quần kaki'],
        ],
        'Váy & Đầm' => [
            'slug'     => 'vay-dam',
            'children' => ['Váy ngắn', 'Đầm dài', 'Váy liền'],
        ],
        'Phụ kiện' => [
            'slug'     => 'phu-kien',
            'children' => ['Mũ', 'Thắt lưng', 'Túi xách', 'Vớ'],
        ],
    ];

    foreach ($categories as $name => $data) {
        $parent = wp_insert_term($name, 'product_cat', [
            'slug' => $data['slug'],
        ]);

        if (!is_wp_error($parent)) {
            foreach ($data['children'] as $child) {
                wp_insert_term($child, 'product_cat', [
                    'slug'   => sanitize_title($child),
                    'parent' => $parent['term_id'],
                ]);
            }
        }
    }

    wp_die('Đã tạo danh mục thành công!');
}
add_action('init', 'clothing_seed_categories');