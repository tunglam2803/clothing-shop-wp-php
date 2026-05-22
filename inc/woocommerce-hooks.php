<?php
/**
 * WooCommerce Customization Hooks
 */

defined('ABSPATH') || exit;

// ===== 1. HIỂN THỊ BADGE TRÊN SẢN PHẨM =====
function clothing_product_badges() {
    global $product;

    // Badge SALE
    if ($product->is_on_sale()) {
        $regular = (float) $product->get_regular_price();
        $sale    = (float) $product->get_sale_price();
        if ($regular > 0) {
            $percent = round(($regular - $sale) / $regular * 100);
            echo '<span class="badge badge-sale">-' . $percent . '%</span>';
        }
    }

    // Badge MỚI (sản phẩm trong 30 ngày)
    $created = strtotime($product->get_date_created());
    if ((time() - $created) < 30 * DAY_IN_SECONDS) {
        echo '<span class="badge badge-new" style="top:40px;">MỚI</span>';
    }

    // Badge HẾT HÀNG
    if (!$product->is_in_stock()) {
        echo '<span class="badge badge-out">Hết hàng</span>';
    }
}
add_action('woocommerce_before_shop_loop_item_title', 'clothing_product_badges', 5);

// ===== 2. THÊM NÚT WISHLIST VÀO PRODUCT CARD =====
function clothing_add_wishlist_button() {
    global $product;
    $product_id  = $product->get_id();
    $wishlist_ids = (array) get_user_meta(get_current_user_id(), 'clothing_wishlist', true);
    $is_active   = in_array($product_id, $wishlist_ids) ? 'active' : '';
    ?>
    <button class="btn-wishlist <?php echo $is_active; ?>"
            data-product-id="<?php echo $product_id; ?>"
            title="Yêu thích">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor">
            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
        </svg>
    </button>
    <?php
}
add_action('woocommerce_before_shop_loop_item', 'clothing_add_wishlist_button', 5);

// ===== 3. THÊM NÚT QUICK VIEW =====
function clothing_quick_view_button() {
    global $product;
    echo '<button class="btn-quick-view" data-product-id="' . $product->get_id() . '">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor">
              <path d="M12 4.5C7 4.5 2.73 7.61 1 12c1.73 4.39 6 7.5 11 7.5s9.27-3.11 11-7.5c-1.73-4.39-6-7.5-11-7.5zM12 17c-2.76 0-5-2.24-5-5s2.24-5 5-5 5 2.24 5 5-2.24 5-5 5zm0-8c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3z"/>
            </svg>
            Xem nhanh
          </button>';
}
add_action('woocommerce_after_shop_loop_item', 'clothing_quick_view_button');

// ===== 4. HIỂN THỊ SIZE SWATCHES TRÊN CARD =====
function clothing_size_swatches_on_card() {
    global $product;
    if (!$product->is_type('variable')) return;

    $sizes = $product->get_available_variations();
    $shown = [];

    echo '<div class="card-sizes">';
    foreach ($sizes as $variation) {
        $size = $variation['attributes']['attribute_pa_size'] ?? '';
        if ($size && !in_array($size, $shown)) {
            $shown[] = $size;
            $in_stock = $variation['is_in_stock'];
            echo '<span class="size-tag' . (!$in_stock ? ' out-of-stock' : '') . '">'
                 . esc_html(strtoupper($size))
                 . '</span>';
        }
    }
    echo '</div>';
}
add_action('woocommerce_after_shop_loop_item_title', 'clothing_size_swatches_on_card', 5);

// ===== 5. CUSTOM TRẠNG THÁI ĐƠN HÀNG =====
function clothing_register_order_statuses() {
    register_post_status('wc-dong-goi', [
        'label'                     => 'Đang đóng gói',
        'public'                    => true,
        'show_in_admin_status_list' => true,
        'show_in_admin_all_list'    => true,
        'exclude_from_search'       => false,
        'label_count'               => _n_noop('Đang đóng gói (%s)', 'Đang đóng gói (%s)'),
    ]);

    register_post_status('wc-dang-ship', [
        'label'                     => 'Đang vận chuyển',
        'public'                    => true,
        'show_in_admin_status_list' => true,
        'show_in_admin_all_list'    => true,
        'label_count'               => _n_noop('Đang vận chuyển (%s)', 'Đang vận chuyển (%s)'),
    ]);
}
add_action('init', 'clothing_register_order_statuses');

function clothing_add_order_statuses($order_statuses) {
    $new_statuses = [
        'wc-dong-goi'  => 'Đang đóng gói',
        'wc-dang-ship' => 'Đang vận chuyển',
    ];
    return array_merge($order_statuses, $new_statuses);
}
add_filter('wc_order_statuses', 'clothing_add_order_statuses');

// ===== 6. PHẦN TRĂM GIẢM GIÁ HIỂN THỊ TRONG TRANG ĐƠN =====
function clothing_show_discount_percent() {
    global $product;
    if ($product->is_on_sale() && !$product->is_type('variable')) {
        $regular = (float) $product->get_regular_price();
        $sale    = (float) $product->get_sale_price();
        $percent = round(($regular - $sale) / $regular * 100);
        echo '<span class="discount-badge">Tiết kiệm ' . $percent . '% (' . number_format($regular - $sale, 0, ',', '.') . '₫)</span>';
    }
}
add_action('woocommerce_single_product_summary', 'clothing_show_discount_percent', 11);

// ===== 7. BREADCRUMB TÙY BIẾN =====
add_filter('woocommerce_breadcrumb_defaults', function($defaults) {
    $defaults['wrap_before'] = '<nav class="breadcrumb-nav"><ol class="breadcrumb">';
    $defaults['wrap_after']  = '</ol></nav>';
    $defaults['before']      = '<li class="breadcrumb-item">';
    $defaults['after']       = '</li>';
    $defaults['home']        = 'Trang chủ';
    return $defaults;
});

// ===== 8. THÊM CỘT "SIZE CHART" VÀO TRANG SẢN PHẨM =====
function clothing_size_chart_tab($tabs) {
    $tabs['size_chart'] = [
        'title'    => 'Bảng size',
        'priority' => 25,
        'callback' => 'clothing_render_size_chart',
    ];
    return $tabs;
}
add_filter('woocommerce_product_tabs', 'clothing_size_chart_tab');

function clothing_render_size_chart() {
    global $product;
    $chart = get_post_meta($product->get_id(), '_size_chart', true);
    if (!$chart) {
        $chart = '<table class="size-chart-table">
            <thead><tr><th>Size</th><th>Ngực (cm)</th><th>Eo (cm)</th><th>Hông (cm)</th><th>Chiều cao (cm)</th></tr></thead>
            <tbody>
                <tr><td>XS</td><td>80-84</td><td>62-66</td><td>88-92</td><td>150-155</td></tr>
                <tr><td>S</td><td>84-88</td><td>66-70</td><td>92-96</td><td>155-160</td></tr>
                <tr><td>M</td><td>88-92</td><td>70-74</td><td>96-100</td><td>160-165</td></tr>
                <tr><td>L</td><td>92-96</td><td>74-78</td><td>100-104</td><td>165-170</td></tr>
                <tr><td>XL</td><td>96-100</td><td>78-82</td><td>104-108</td><td>170-175</td></tr>
            </tbody>
        </table>';
    }
    echo '<h3>Bảng hướng dẫn chọn size</h3>' . wp_kses_post($chart);
}

// ===== 9. TỰ ĐỘNG HỦY ĐƠN HÀNG PENDING SAU 24H =====
function clothing_cancel_pending_orders() {
    $orders = wc_get_orders([
        'status'     => 'pending',
        'date_before' => date('Y-m-d H:i:s', strtotime('-24 hours')),
        'limit'      => -1,
        'return'     => 'ids',
    ]);

    foreach ($orders as $order_id) {
        $order = wc_get_order($order_id);
        $order->update_status('cancelled', 'Tự động hủy do không thanh toán trong 24h.');
    }
}
// Đăng ký cron
if (!wp_next_scheduled('clothing_cancel_pending_cron')) {
    wp_schedule_event(time(), 'hourly', 'clothing_cancel_pending_cron');
}
add_action('clothing_cancel_pending_cron', 'clothing_cancel_pending_orders');