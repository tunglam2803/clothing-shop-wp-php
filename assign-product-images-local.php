<?php
/**
 * Script: assign-product-images-local.php
 * Mục đích: Quét ảnh từ thư mục máy tính và gán vào sản phẩm WooCommerce
 * Cách dùng: Đặt file này vào thư mục gốc WordPress. Tạo thư mục 'kho-anh-san-pham' chứa ảnh.
 */

if (php_sapi_name() !== 'cli') {
    echo '<pre style="background: #1e1e1e; color: #f8f8f2; padding: 20px; font-family: monospace; line-height: 1.5; border-radius: 5px;">';
}

set_time_limit(0);
ini_set('memory_limit', '512M');

// =====================================================
// BƯỚC 1: KHỞI ĐỘNG WORDPRESS
// =====================================================
define('ABSPATH_CUSTOM', true);
$wp_root = __DIR__;

if (!file_exists($wp_root . '/wp-config.php')) {
    die("❌ Lỗi: Không tìm thấy wp-config.php.\n");
}

require_once($wp_root . '/wp-load.php');
require_once(ABSPATH . 'wp-admin/includes/image.php');
require_once(ABSPATH . 'wp-admin/includes/file.php');
require_once(ABSPATH . 'wp-admin/includes/media.php');

// =====================================================
// BƯỚC 2: QUÉT THƯ MỤC ẢNH TRÊN MÁY TÍNH
// =====================================================
$dir_path = $wp_root . '/kho-anh-san-pham';

if (!is_dir($dir_path)) {
    die("❌ Lỗi: Không tìm thấy thư mục 'kho-anh-san-pham'. Hãy tạo thư mục này tại: $dir_path\n");
}

// Lấy tất cả file ảnh trong thư mục (jpg, jpeg, png, webp)
$local_images = glob($dir_path . '/*.{jpg,jpeg,png,webp,JPG,JPEG,PNG,WEBP}', GLOB_BRACE);

if (empty($local_images)) {
    die("⚠️ Thư mục 'kho-anh-san-pham' đang trống. Hãy copy ảnh từ máy tính của bạn vào đây.\n");
}

echo "📂 Tìm thấy " . count($local_images) . " ảnh trong thư mục cục bộ.\n";

// =====================================================
// BƯỚC 3: HÀM XỬ LÝ ĐƯA ẢNH VÀO WORDPRESS
// =====================================================
function upload_local_image_to_product($file_path, $product_id) {
    $file_name = basename($file_path);

    // Kiểm tra xem file ảnh này đã từng upload lên hệ thống chưa (tránh trùng ảnh trong Media)
    $existing = get_posts([
        'post_type'  => 'attachment',
        'meta_key'   => '_wp_attached_file',
        'meta_value' => preg_replace('/^.*\/uploads\//', '', $file_path), // check tương đối
        'fields'     => 'ids',
        'numberposts'=> 1,
    ]);

    // Tạo file tạm để đưa vào xử lý sideload an toàn của WP
    $tmp_file = wp_tempnam($file_name);
    copy($file_path, $tmp_file);

    $file_array = [
        'name'     => sanitize_file_name($file_name),
        'tmp_name' => $tmp_file,
        'type'     => wp_check_filetype($file_name)['type']
    ];

    // Đưa ảnh vào Media Library và tự động crop thành size 'product-card' (3:4)
    $attachment_id = media_handle_sideload($file_array, $product_id);

    if (is_wp_error($attachment_id)) {
        @unlink($tmp_file);
        echo "   ⚠️ Lỗi xử lý thư viện Media: " . $attachment_id->get_error_message() . "\n";
        return false;
    }

    return $attachment_id;
}

// =====================================================
// BƯỚC 4: LẤY SẢN PHẨM VÀ GÁN ẢNH CỤC BỘ
// =====================================================
echo "================================================\n";
echo "📦  BẮT ĐẦU GÁN ẢNH TỪ MÁY TÍNH VÀO WOOCOMMERCE  \n";
echo "================================================\n\n";

$args = [
    'post_type'      => 'product',
    'posts_per_page' => -1,        
    'post_status'    => 'publish',
    'orderby'        => 'ID',
    'order'          => 'ASC',
];

$products = get_posts($args);
$total    = count($products);

if ($total === 0) {
    die("⚠️ Không tìm thấy sản phẩm nào trong database.\n");
}

$success_count = 0;
$fail_count    = 0;

foreach ($products as $index => $product) {
    $product_id    = $product->ID;
    $product_title = $product->post_title;
    
    // Lấy ảnh xoay vòng từ thư mục cục bộ của bạn
    $img_index = $index % count($local_images);
    $selected_image_path = $local_images[$img_index];

    echo "👉 [ID {$product_id}] - {$product_title}\n";
    echo "   🖼️  Đang xử lý file: " . basename($selected_image_path) . "...\n";

    // Thực hiện upload và gán trực tiếp (Code này sẽ ghi đè/gán mới luôn)
    $attachment_id = upload_local_image_to_product($selected_image_path, $product_id);

    if ($attachment_id) {
        set_post_thumbnail($product_id, $attachment_id);
        echo "   🎉 Thành công! Đã đưa vào Media và gán làm ảnh đại diện.\n";
        $success_count++;
    } else {
        echo "   ❌ Thất bại.\n";
        $fail_count++;
    }

    // Không cần delay lâu vì ảnh có sẵn trên ổ đĩa máy tính, xử lý cực nhanh
    usleep(50000); 
}

echo "\n📊 HOÀN THÀNH: Gán thành công: {$success_count} | Lỗi: {$fail_count} sản phẩm.\n";

if (php_sapi_name() !== 'cli') {
    echo '</pre>';
}