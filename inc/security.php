<?php
// inc/security.php

// ===== TẮT CÁC TÍNH NĂNG KHÔNG CẦN =====
remove_action('wp_head', 'wp_generator');              // Ẩn phiên bản WP
remove_action('wp_head', 'wlwmanifest_link');
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wp_shortlink_wp_head');

// Tắt XML-RPC (nguy cơ brute force)
add_filter('xmlrpc_enabled', '__return_false');

// Ẩn login errors (không tiết lộ user/pass sai)
add_filter('login_errors', function() {
    return 'Thông tin đăng nhập không chính xác.';
});

// Giới hạn login attempts
function clothing_limit_login_attempts() {
    $ip      = $_SERVER['REMOTE_ADDR'] ?? '';
    $key     = 'login_attempts_' . md5($ip);
    $attempts = (int) get_transient($key);

    if ($attempts >= 5) {
        wp_die('Quá nhiều lần đăng nhập thất bại. Vui lòng thử lại sau 30 phút.',
               'Bị chặn', ['response' => 429]);
    }
}
add_action('wp_login_failed', function() {
    $ip  = $_SERVER['REMOTE_ADDR'] ?? '';
    $key = 'login_attempts_' . md5($ip);
    $cur = (int) get_transient($key);
    set_transient($key, $cur + 1, 30 * MINUTE_IN_SECONDS);
});
add_action('login_init', 'clothing_limit_login_attempts');

// Reset attempts khi login thành công
add_action('wp_login', function() {
    $ip  = $_SERVER['REMOTE_ADDR'] ?? '';
    delete_transient('login_attempts_' . md5($ip));
});

// Thêm Security Headers
add_action('send_headers', function() {
    header('X-Frame-Options: SAMEORIGIN');
    header('X-XSS-Protection: 1; mode=block');
    header('X-Content-Type-Options: nosniff');
    header('Referrer-Policy: no-referrer-when-downgrade');
    header('Permissions-Policy: geolocation=(), microphone=()');
});

// Sanitize tất cả upload files
add_filter('wp_handle_upload_prefilter', function($file) {
    $allowed_types = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];
    if (!in_array($file['type'], $allowed_types)) {
        $file['error'] = 'Chỉ chấp nhận file ảnh (JPG, PNG, WebP, GIF).';
    }
    return $file;
});