<?php
/**
 * Template Name: Paper Design - Shop Archive
 * Description: Shop page template with Paper Design System
 * 
 * @package Clothing_Store_Child
 * @version 2.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

do_action( 'woocommerce_before_main_content' );
do_action( 'woocommerce_shop_loop_header' );
?>

<div class="container">
    <div class="shop-layout">
        
        <!-- ===== FILTER SIDEBAR ===== -->
        <aside class="filter-sidebar" role="complementary" aria-label="Shop filters">
            
            <!-- Price Filter -->
            <div class="filter-group">
                <h4><?php esc_html_e( 'Price', 'woocommerce' ); ?></h4>
                <div class="filter-options" style="padding: var(--space-md) 0;">
                    <input type="range" name="min_price" class="price-range-slider" min="0" max="10000" step="100" value="0" aria-label="<?php esc_attr_e( 'Minimum price', 'woocommerce' ); ?>">
                    <input type="range" name="max_price" class="price-range-slider" min="0" max="10000" step="100" value="10000" aria-label="<?php esc_attr_e( 'Maximum price', 'woocommerce' ); ?>">
                </div>
            </div>

            <!-- Categories Filter -->
            <?php
            $product_categories = get_terms( [
                'taxonomy'   => 'product_cat',
                'hide_empty' => true,
                'number'     => 10,
            ] );

            if ( ! empty( $product_categories ) && ! is_wp_error( $product_categories ) ) :
            ?>
            <div class="filter-group">
                <h4><?php esc_html_e( 'Categories', 'woocommerce' ); ?></h4>
                <div class="filter-options">
                    <?php foreach ( $product_categories as $category ) : ?>
                    <div class="filter-option">
                        <input type="checkbox" id="cat-<?php echo esc_attr( $category->term_id ); ?>" name="product_cat" value="<?php echo esc_attr( $category->term_id ); ?>" class="category-filter">
                        <label for="cat-<?php echo esc_attr( $category->term_id ); ?>">
                            <?php echo esc_html( $category->name ); ?>
                            <span class="count">(<?php echo absint( $category->count ); ?>)</span>
                        </label>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <?php endif; ?>

            <!-- Clear Filters -->
            <div class="filter-group" style="border: none; margin-top: var(--space-2xl);">
                <button class="btn btn-secondary" id="clear-filters" style="width: 100%;">
                    <?php esc_html_e( 'Clear All', 'woocommerce' ); ?>
                </button>
            </div>

        </aside>

        <!-- ===== MAIN CONTENT ===== -->
        <main class="shop-main" role="main">
            
            <!-- Shop Toolbar -->
            <div class="shop-toolbar">
                <div class="shop-toolbar-left">
                    <span class="product-count" aria-live="polite" aria-atomic="true">
                        <?php woocommerce_result_count(); ?>
                    </span>
                </div>
                <div class="shop-toolbar-right">
                    <?php woocommerce_catalog_ordering(); ?>
                </div>
            </div>

            <!-- Products Grid -->
            <?php
            if ( woocommerce_product_loop() ) {
                woocommerce_product_loop_start();

                while ( have_posts() ) {
                    the_post();
                    wc_get_template_part( 'content', 'product' );
                }

                woocommerce_product_loop_end();
                woocommerce_pagination();
            } else {
                do_action( 'woocommerce_no_products_found' );
            }
            ?>

        </main>

    </div>
</div>

<?php
do_action( 'woocommerce_after_main_content' );
do_action( 'woocommerce_sidebar' );
get_footer( 'shop' );
?>