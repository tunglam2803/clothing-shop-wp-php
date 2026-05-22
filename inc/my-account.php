<?php
// inc/my-account.php

// Thêm tab Wishlist vào My Account
add_filter('woocommerce_account_menu_items', function($items) {
    $new = [];
    foreach ($items as $key => $label) {
        $new[$key] = $label;
        if ($key === 'orders') {
            $new['wishlist'] = 'Sản phẩm yêu thích';
            $new['loyalty']  = 'Điểm thưởng';
        }
    }
    return $new;
});

// Endpoint
add_action('init', function() {
    add_rewrite_endpoint('wishlist', EP_ROOT | EP_PAGES);
    add_rewrite_endpoint('loyalty',  EP_ROOT | EP_PAGES);
});

// Nội dung tab Wishlist
add_action('woocommerce_account_wishlist_endpoint', 'clothing_wishlist_page');

function clothing_wishlist_page() {
    $user_id  = get_current_user_id();
    $ids      = (array) get_user_meta($user_id, 'clothing_wishlist', true);
    $products = array_filter(array_map('wc_get_product', $ids));

    if (empty($products)) {
        echo '<p>Bạn chưa có sản phẩm yêu thích nào. <a href="' . get_permalink(wc_get_page_id('shop')) . '">Khám phá ngay</a></p>';
        return;
    }

    echo '<div class="products-grid wishlist-grid">';
    foreach ($products as $product) {
        setup_postdata($product->get_id());
        wc_get_template_part('content', 'product');
    }
    echo '</div>';
    wp_reset_postdata();
}

// Nội dung tab Điểm thưởng
add_action('woocommerce_account_loyalty_endpoint', 'clothing_loyalty_page');

function clothing_loyalty_page() {
    $user_id = get_current_user_id();
    $points  = (int) get_user_meta($user_id, 'loyalty_points', true);
    $history = (array) get_user_meta($user_id, 'loyalty_history', true);
    ?>
    <div class="loyalty-page">
      <div class="loyalty-balance">
        <div class="points-circle">
          <span class="points-number"><?php echo number_format($points); ?></span>
          <span class="points-label">điểm</span>
        </div>
        <p>Tương đương <strong><?php echo number_format($points * 1000, 0, ',', '.'); ?>₫</strong> giảm giá</p>
      </div>

      <h3>Lịch sử điểm thưởng</h3>
      <?php if ($history) : ?>
        <table class="loyalty-table">
          <thead><tr><th>Ngày</th><th>Mô tả</th><th>Điểm</th></tr></thead>
          <tbody>
            <?php foreach (array_reverse($history) as $h) : ?>
              <tr>
                <td><?php echo esc_html($h['date']); ?></td>
                <td><?php echo esc_html($h['desc']); ?></td>
                <td style="color:<?php echo $h['points'] > 0 ? 'green' : 'red'; ?>">
                  <?php echo ($h['points'] > 0 ? '+' : '') . $h['points']; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php else : ?>
        <p>Chưa có lịch sử điểm.</p>
      <?php endif; ?>
    </div>
    <?php
}

// Cộng điểm khi hoàn thành đơn hàng
add_action('woocommerce_order_status_completed', 'clothing_add_loyalty_points');

function clothing_add_loyalty_points($order_id) {
    $order   = wc_get_order($order_id);
    $user_id = $order->get_user_id();
    if (!$user_id) return;

    // 10.000₫ = 1 điểm
    $points_earned = (int) floor($order->get_total() / 10000);
    if ($points_earned <= 0) return;

    $current = (int) get_user_meta($user_id, 'loyalty_points', true);
    update_user_meta($user_id, 'loyalty_points', $current + $points_earned);

    $history   = (array) get_user_meta($user_id, 'loyalty_history', true);
    $history[] = [
        'date'   => date('d/m/Y H:i'),
        'desc'   => 'Mua hàng đơn #' . $order_id,
        'points' => $points_earned,
    ];
    update_user_meta($user_id, 'loyalty_history', $history);

    $order->add_order_note("Đã cộng {$points_earned} điểm thưởng cho khách hàng.");
}