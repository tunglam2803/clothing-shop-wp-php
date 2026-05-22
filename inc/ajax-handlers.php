<?php
/**
 * AJAX Handlers
 */
defined('ABSPATH') || exit;

// ===== AJAX FILTER SẢN PHẨM =====
add_action('wp_ajax_clothing_filter_products',        'clothing_ajax_filter');
add_action('wp_ajax_nopriv_clothing_filter_products', 'clothing_ajax_filter');

function clothing_ajax_filter() {
    check_ajax_referer('clothing_filter_nonce', 'nonce');

    $sizes      = array_map('sanitize_text_field', (array)($_POST['sizes']      ?? []));
    $colors     = array_map('sanitize_text_field', (array)($_POST['colors']     ?? []));
    $categories = array_map('absint',              (array)($_POST['categories'] ?? []));
    $min_price  = floatval($_POST['min_price']  ?? 0);
    $max_price  = floatval($_POST['max_price']  ?? 99999999);
    $orderby    = sanitize_text_field($_POST['orderby'] ?? 'date');
    $page       = absint($_POST['page'] ?? 1);
    $per_page   = 12;

    // Build tax query
    $tax_query = ['relation' => 'AND'];

    if (!empty($categories)) {
        $tax_query[] = [
            'taxonomy' => 'product_cat',
            'field'    => 'term_id',
            'terms'    => $categories,
        ];
    }

    if (!empty($sizes)) {
        $tax_query[] = [
            'taxonomy' => 'pa_size',
            'field'    => 'slug',
            'terms'    => $sizes,
        ];
    }

    if (!empty($colors)) {
        $tax_query[] = [
            'taxonomy' => 'pa_mau-sac',
            'field'    => 'slug',
            'terms'    => $colors,
        ];
    }

    // Build orderby
    $order_map = [
        'date'       => ['orderby' => 'date',       'order' => 'DESC'],
        'price'      => ['orderby' => 'meta_value_num', 'meta_key' => '_price', 'order' => 'ASC'],
        'price-desc' => ['orderby' => 'meta_value_num', 'meta_key' => '_price', 'order' => 'DESC'],
        'popularity' => ['orderby' => 'meta_value_num', 'meta_key' => 'total_sales', 'order' => 'DESC'],
        'rating'     => ['orderby' => 'meta_value_num', 'meta_key' => '_wc_average_rating', 'order' => 'DESC'],
    ];
    $order_args = $order_map[$orderby] ?? $order_map['date'];

    $args = array_merge([
        'post_type'      => 'product',
        'post_status'    => 'publish',
        'posts_per_page' => $per_page,
        'paged'          => $page,
        'tax_query'      => $tax_query,
        'meta_query'     => [
            'relation' => 'AND',
            [
                'key'     => '_price',
                'value'   => [$min_price, $max_price],
                'compare' => 'BETWEEN',
                'type'    => 'NUMERIC',
            ],
            [
                'key'   => '_stock_status',
                'value' => 'instock',
            ],
        ],
    ], $order_args);

    $query = new WP_Query($args);

    ob_start();

    if ($query->have_posts()) {
        while ($query->have_posts()) {
            $query->the_post();
            wc_get_template_part('content', 'product');
        }
        wp_reset_postdata();
    } else {
        echo '<div class="no-products"><p>Không tìm thấy sản phẩm nào.</p></div>';
    }

    $html = ob_get_clean();

    wp_send_json_success([
        'html'       => $html,
        'count'      => $query->found_posts,
        'max_pages'  => $query->max_num_pages,
        'current'    => $page,
    ]);
}

// ===== AJAX WISHLIST =====
add_action('wp_ajax_clothing_toggle_wishlist', 'clothing_ajax_wishlist');

function clothing_ajax_wishlist() {
    check_ajax_referer('clothing_filter_nonce', 'nonce');

    if (!is_user_logged_in()) {
        wp_send_json_error(['message' => 'Vui lòng đăng nhập để lưu yêu thích.']);
    }

    $user_id    = get_current_user_id();
    $product_id = absint($_POST['product_id'] ?? 0);

    if (!$product_id) wp_send_json_error(['message' => 'Sản phẩm không hợp lệ.']);

    $wishlist = (array) get_user_meta($user_id, 'clothing_wishlist', true);

    if (in_array($product_id, $wishlist)) {
        $wishlist = array_filter($wishlist, fn($id) => $id !== $product_id);
        $action   = 'removed';
    } else {
        $wishlist[] = $product_id;
        $action     = 'added';
    }

    update_user_meta($user_id, 'clothing_wishlist', array_values($wishlist));
    wp_send_json_success(['action' => $action, 'count' => count($wishlist)]);
}

// ===== AJAX QUICK VIEW =====
add_action('wp_ajax_clothing_quick_view',        'clothing_ajax_quick_view');
add_action('wp_ajax_nopriv_clothing_quick_view', 'clothing_ajax_quick_view');

function clothing_ajax_quick_view() {
    $product_id = absint($_POST['product_id'] ?? 0);
    $product    = wc_get_product($product_id);

    if (!$product) wp_send_json_error();

    $img_id = $product->get_image_id();

    ob_start(); ?>
    <div class="quick-view-inner">
      <div class="qv-image">
        <?php echo wp_get_attachment_image($img_id, 'product-zoom'); ?>
      </div>
      <div class="qv-info">
        <h2><?php echo esc_html($product->get_name()); ?></h2>
        <div class="qv-price">
          <?php echo $product->get_price_html(); ?>
        </div>
        <div class="qv-desc">
          <?php echo wp_kses_post($product->get_short_description()); ?>
        </div>
        <?php if ($product->is_type('variable')) : ?>
          <?php woocommerce_variable_add_to_cart(); ?>
        <?php else : ?>
          <?php woocommerce_simple_add_to_cart(); ?>
        <?php endif; ?>
        <a href="<?php echo esc_url($product->get_permalink()); ?>" class="qv-detail-link">
          Xem chi tiết sản phẩm →
        </a>
      </div>
    </div>
    <?php
    $html = ob_get_clean();
    wp_send_json_success(['html' => $html]);
}