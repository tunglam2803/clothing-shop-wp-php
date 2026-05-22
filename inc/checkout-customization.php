<?php
// inc/checkout-customization.php

// Thêm trường "Ghi chú size" vào checkout
add_action('woocommerce_before_order_notes', 'clothing_add_checkout_fields');

function clothing_add_checkout_fields($checkout) {
    echo '<div class="clothing-checkout-fields">';
    echo '<h3>Thông tin thêm</h3>';

    woocommerce_form_field('shipping_note', [
        'type'        => 'textarea',
        'class'       => ['form-row-wide'],
        'label'       => 'Ghi chú giao hàng',
        'placeholder' => 'VD: Gọi trước 30 phút, giao buổi sáng...',
        'required'    => false,
    ], $checkout->get_value('shipping_note'));

    echo '</div>';
}

// Lưu trường tùy biến
add_action('woocommerce_checkout_update_order_meta', 'clothing_save_checkout_fields');

function clothing_save_checkout_fields($order_id) {
    if (!empty($_POST['shipping_note'])) {
        update_post_meta($order_id, '_shipping_note', sanitize_textarea_field($_POST['shipping_note']));
    }
}

// Hiển thị trong trang admin order
add_action('woocommerce_admin_order_data_after_billing_address', 'clothing_show_shipping_note_admin');

function clothing_show_shipping_note_admin($order) {
    $note = get_post_meta($order->get_id(), '_shipping_note', true);
    if ($note) {
        echo '<p><strong>Ghi chú giao hàng:</strong> ' . esc_html($note) . '</p>';
    }
}

// ===== TÙY BIẾN EMAIL ĐƠN HÀNG =====
add_filter('woocommerce_email_subject_new_order', function($subject, $order) {
    return '[Shop Thời Trang] Đơn hàng mới #' . $order->get_id();
}, 10, 2);

add_action('woocommerce_email_after_order_table', function($order, $sent_to_admin) {
    if (!$sent_to_admin) return;
    echo '<p style="color:#e94560;font-weight:bold;">
            Cảm ơn bạn đã mua sắm tại Shop Thời Trang!
            Liên hệ CSKH: 1800-xxxx | support@clothing.vn
          </p>';
}, 10, 2);