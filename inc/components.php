<?php
/**
 * Paper Design System - Component Templates
 * 
 * This file contains reusable component templates following
 * the Paper Design System guidelines.
 * 
 * @package Clothing_Store_Child
 * @version 2.0
 */

// Product Card Component
function render_product_card( $product ) {
    if ( ! $product ) {
        return;
    }
    
    $image_url = get_the_post_thumbnail_url( $product->get_id(), 'woocommerce_thumbnail' );
    $sale_price = $product->get_sale_price();
    $regular_price = $product->get_regular_price();
    $is_on_sale = $product->is_on_sale();
    $rating = $product->get_average_rating();
    $review_count = $product->get_review_count();
    
    ?>
    <div class="product-card">
        <!-- Product Image -->
        <div class="product-image">
            <img src="<?php echo esc_url( $image_url ); ?>" 
                 alt="<?php echo esc_attr( $product->get_name() ); ?>"
                 loading="lazy">
            
            <!-- Sale Badge -->
            <?php if ( $is_on_sale ) : ?>
                <div class="badge badge-sale" aria-label="On Sale">
                    <?php echo esc_html( -round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 ) . '%' ); ?>
                </div>
            <?php endif; ?>
            
            <!-- Wishlist Button -->
            <button class="btn-wishlist" 
                    aria-label="<?php echo esc_attr( 'Add ' . $product->get_name() . ' to wishlist' ); ?>"
                    data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                </svg>
            </button>
        </div>
        
        <!-- Product Info -->
        <div class="product-info">
            <h3 class="product-title">
                <a href="<?php echo esc_url( $product->get_permalink() ); ?>">
                    <?php echo esc_html( $product->get_name() ); ?>
                </a>
            </h3>
            
            <!-- Rating -->
            <?php if ( $rating > 0 ) : ?>
                <div class="product-rating" aria-label="<?php echo esc_attr( $rating . ' out of 5 stars' ); ?>">
                    <span class="star-rating">
                        <?php echo str_repeat( '★', (int) $rating ) . str_repeat( '☆', 5 - (int) $rating ); ?>
                    </span>
                    <span class="review-count">(<?php echo esc_html( $review_count ); ?>)</span>
                </div>
            <?php endif; ?>
            
            <!-- Price -->
            <div class="product-price">
                <?php if ( $is_on_sale ) : ?>
                    <span class="price-original"><?php echo wp_kses_post( wc_price( $regular_price ) ); ?></span>
                    <span class="price"><?php echo wp_kses_post( wc_price( $sale_price ) ); ?></span>
                <?php else : ?>
                    <span class="price"><?php echo wp_kses_post( wc_price( $regular_price ) ); ?></span>
                <?php endif; ?>
            </div>
            
            <!-- Add to Cart Button -->
            <button class="btn btn-primary btn-add-to-cart" 
                    aria-label="<?php echo esc_attr( 'Add ' . $product->get_name() . ' to cart' ); ?>"
                    data-product-id="<?php echo esc_attr( $product->get_id() ); ?>">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
                Add to Cart
            </button>
        </div>
    </div>
    <?php
}

// Button Component
function render_button( $text, $url = '#', $type = 'primary', $size = 'default', $icon = null ) {
    $classes = 'btn btn-' . esc_attr( $type ) . ' btn-' . esc_attr( $size );
    
    return sprintf(
        '<a href="%s" class="%s">%s%s</a>',
        esc_url( $url ),
        esc_attr( $classes ),
        $icon ? '<svg>' . $icon . '</svg>' : '',
        esc_html( $text )
    );
}

// Alert Component
function render_alert( $message, $type = 'info' ) {
    $icons = [
        'success' => '✓',
        'error'   => '✕',
        'warning' => '⚠',
        'info'    => 'ℹ',
    ];
    
    $icon = isset( $icons[ $type ] ) ? $icons[ $type ] : '•';
    
    return sprintf(
        '<div class="alert alert-%s" role="alert"><span aria-hidden="true">%s</span> %s</div>',
        esc_attr( $type ),
        esc_html( $icon ),
        wp_kses_post( $message )
    );
}

// Form Group Component
function render_form_group( $label, $name, $type = 'text', $value = '', $placeholder = '', $required = false ) {
    $required_attr = $required ? 'required' : '';
    
    return sprintf(
        '<div class="form-group">
            <label for="%s">%s%s</label>
            <input type="%s" id="%s" name="%s" value="%s" placeholder="%s" %s>
        </div>',
        esc_attr( $name ),
        esc_html( $label ),
        $required ? ' <span aria-label="required">*</span>' : '',
        esc_attr( $type ),
        esc_attr( $name ),
        esc_attr( $name ),
        esc_attr( $value ),
        esc_attr( $placeholder ),
        $required_attr
    );
}

// Price Badge Component
function render_price_badge( $regular_price, $sale_price = null ) {
    if ( ! $sale_price ) {
        return sprintf(
            '<span class="product-price">%s</span>',
            wc_price( $regular_price )
        );
    }
    
    $discount = round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 );
    
    return sprintf(
        '<div class="product-price">
            <span class="price-original">%s</span>
            <span class="price">%s</span>
            <span class="discount-badge">-%d%%</span>
        </div>',
        wc_price( $regular_price ),
        wc_price( $sale_price ),
        $discount
    );
}

// Filter Component
function render_filter_group( $title, $options = [], $type = 'checkbox' ) {
    ob_start();
    ?>
    <div class="filter-group">
        <h4><?php echo esc_html( $title ); ?></h4>
        <div class="filter-options">
            <?php foreach ( $options as $value => $label ) : ?>
                <div class="filter-option">
                    <input type="<?php echo esc_attr( $type ); ?>" 
                           id="filter-<?php echo esc_attr( $value ); ?>" 
                           name="filter_<?php echo esc_attr( strtolower( $title ) ); ?>"
                           value="<?php echo esc_attr( $value ); ?>">
                    <label for="filter-<?php echo esc_attr( $value ); ?>">
                        <?php echo esc_html( $label ); ?>
                    </label>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <?php
    return ob_get_clean();
}

// Breadcrumb Component
function render_breadcrumbs( $items = [] ) {
    if ( empty( $items ) ) {
        $items = [
            [ 'url' => home_url(), 'label' => 'Home' ],
            [ 'url' => '#', 'label' => 'Current Page' ],
        ];
    }
    
    ob_start();
    ?>
    <nav aria-label="Breadcrumb" class="breadcrumbs">
        <?php foreach ( $items as $index => $item ) : ?>
            <?php if ( $index > 0 ) : ?>
                <span aria-hidden="true">/</span>
            <?php endif; ?>
            
            <?php if ( isset( $item['url'] ) && $item['url'] && $index < count( $items ) - 1 ) : ?>
                <a href="<?php echo esc_url( $item['url'] ); ?>">
                    <?php echo esc_html( $item['label'] ); ?>
                </a>
            <?php else : ?>
                <span aria-current="page"><?php echo esc_html( $item['label'] ); ?></span>
            <?php endif; ?>
        <?php endforeach; ?>
    </nav>
    <?php
    return ob_get_clean();
}

// Rating Component
function render_rating( $rating, $review_count = 0 ) {
    $rating = (int) $rating;
    
    return sprintf(
        '<div class="product-rating" aria-label="%s">
            <span class="star-rating">%s%s</span>
            %s
        </div>',
        esc_attr( $rating . ' out of 5 stars' ),
        str_repeat( '★', $rating ),
        str_repeat( '☆', 5 - $rating ),
        $review_count ? '<span class="review-count">(' . esc_html( $review_count ) . ')</span>' : ''
    );
}

// Empty State Component
function render_empty_state( $title = '', $message = '', $action = null ) {
    ob_start();
    ?>
    <div class="empty-state">
        <div class="empty-state-icon">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path d="M13 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"></path>
                <polyline points="13 2 13 9 20 9"></polyline>
                <line x1="12" y1="12" x2="12" y2="16"></line>
                <line x1="10" y1="14" x2="14" y2="14"></line>
            </svg>
        </div>
        
        <?php if ( $title ) : ?>
            <h3 class="empty-state-title"><?php echo esc_html( $title ); ?></h3>
        <?php endif; ?>
        
        <?php if ( $message ) : ?>
            <p class="empty-state-message"><?php echo esc_html( $message ); ?></p>
        <?php endif; ?>
        
        <?php if ( $action ) : ?>
            <div class="empty-state-action">
                <?php echo wp_kses_post( $action ); ?>
            </div>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
}
