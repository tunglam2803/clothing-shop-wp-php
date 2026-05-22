/**
 * Ajax Filter — Clothing Store
 */
jQuery(function ($) {
  const $grid     = $('#products-grid');
  const $loadBtn  = $('#btnLoadMore');
  const $spinner  = $('#loadingSpinner');
  const $count    = $('.woocommerce-result-count');
  const $active   = $('#active-filters');

  let currentPage = 1;
  let totalPages  = parseInt($loadBtn.data('max')) || 1;
  let isLoading   = false;
  let filterState = { sizes: [], colors: [], categories: [], min_price: 0, max_price: 5000000, orderby: 'date' };

  // ===== COLLECT FILTER STATE =====
  function getFilters() {
    filterState.sizes      = [];
    filterState.colors     = [];
    filterState.categories = [];

    $('.size-btn.active').each(function () { filterState.sizes.push($(this).data('size')); });
    $('.color-swatch.active').each(function () { filterState.colors.push($(this).data('color')); });
    $('input[name="cat_filter"]:checked').each(function () { filterState.categories.push($(this).val()); });
    filterState.min_price = parseInt($('#price-min').val()) || 0;
    filterState.max_price = parseInt($('#price-max').val()) || 5000000;
    filterState.orderby   = $('#product-ordering').val() || 'date';
    return filterState;
  }

  // ===== GỌI AJAX =====
  function fetchProducts(page, append) {
    if (isLoading) return;
    isLoading = true;
    $spinner.show();
    if (!append) $loadBtn.hide();

    const filters = getFilters();

    $.ajax({
      url:    clothingAjax.ajaxurl,
      method: 'POST',
      data: {
        action:     'clothing_filter_products',
        nonce:      clothingAjax.nonce,
        page:       page,
        sizes:      filters.sizes,
        colors:     filters.colors,
        categories: filters.categories,
        min_price:  filters.min_price,
        max_price:  filters.max_price,
        orderby:    filters.orderby,
      },
      success(res) {
        if (res.success) {
          if (append) {
            $grid.append(res.data.html);
          } else {
            $grid.html(res.data.html);
            $grid[0].scrollIntoView({ behavior: 'smooth', block: 'start' });
          }

          totalPages  = res.data.max_pages;
          currentPage = page;
          $count.text(res.data.count + ' sản phẩm');

          // Update URL
          const params = new URLSearchParams(window.location.search);
          if (filters.sizes.length)      params.set('size',  filters.sizes.join(','));
          else                            params.delete('size');
          if (filters.colors.length)     params.set('color', filters.colors.join(','));
          else                            params.delete('color');
          if (page > 1)                  params.set('paged', page);
          else                            params.delete('paged');
          history.pushState(null, '', '?' + params.toString());

          updateActiveTags();

          if (currentPage < totalPages) $loadBtn.show();
          else                          $loadBtn.hide();
        }
      },
      complete() {
        isLoading = false;
        $spinner.hide();
      },
    });
  }

  // ===== HIỂN THỊ TAG FILTER ĐANG ACTIVE =====
  function updateActiveTags() {
    let html = '';
    filterState.sizes.forEach(s => {
      html += `<span class="filter-tag" data-type="size" data-val="${s}">Size: ${s.toUpperCase()} ✕</span>`;
    });
    filterState.colors.forEach(c => {
      html += `<span class="filter-tag" data-type="color" data-val="${c}">Màu: ${c} ✕</span>`;
    });
    if (filterState.min_price > 0 || filterState.max_price < 5000000) {
      html += `<span class="filter-tag" data-type="price">Giá: ${numberFormat(filterState.min_price)}₫ — ${numberFormat(filterState.max_price)}₫ ✕</span>`;
    }
    if (html) html += '<button class="clear-filters" id="clearAllFilters">Xóa tất cả</button>';
    $active.html(html);
  }

  function numberFormat(n) {
    return new Intl.NumberFormat('vi-VN').format(n);
  }

  // ===== SỰ KIỆN =====
  // Filter Size
  $(document).on('click', '.size-btn', function () {
    $(this).toggleClass('active');
    currentPage = 1;
    fetchProducts(1, false);
  });

  // Filter Màu sắc
  $(document).on('click', '.color-swatch', function () {
    $(this).toggleClass('active');
    currentPage = 1;
    fetchProducts(1, false);
  });

  // Filter Danh mục
  $(document).on('change', 'input[name="cat_filter"]', function () {
    currentPage = 1;
    fetchProducts(1, false);
  });

  // Sắp xếp
  $(document).on('change', '#product-ordering', function () {
    currentPage = 1;
    fetchProducts(1, false);
  });

  // Load more
  $loadBtn.on('click', function () {
    fetchProducts(currentPage + 1, true);
  });

  // Xóa filter tag
  $(document).on('click', '.filter-tag', function () {
    const type = $(this).data('type');
    const val  = $(this).data('val');
    if (type === 'size')  $(`.size-btn[data-size="${val}"]`).removeClass('active');
    if (type === 'color') $(`.color-swatch[data-color="${val}"]`).removeClass('active');
    if (type === 'price') { $('#price-min').val(0); $('#price-max').val(5000000); }
    fetchProducts(1, false);
  });

  // Xóa tất cả
  $(document).on('click', '#clearAllFilters', function () {
    $('.size-btn, .color-swatch').removeClass('active');
    $('input[name="cat_filter"]').prop('checked', false);
    $('#price-min').val(0);
    $('#price-max').val(5000000);
    fetchProducts(1, false);
  });

  // Wishlist
  $(document).on('click', '.btn-wishlist', function (e) {
    e.preventDefault();
    const $btn = $(this);
    const pid  = $btn.data('product-id');

    $.post(clothingAjax.ajaxurl, {
      action:     'clothing_toggle_wishlist',
      nonce:      clothingAjax.nonce,
      product_id: pid,
    }, function (res) {
      if (res.success) {
        $btn.toggleClass('active', res.data.action === 'added');
      } else {
        alert(res.data.message);
      }
    });
  });

  // Quick View
  $(document).on('click', '.btn-quick-view', function () {
    const pid = $(this).data('product-id');
    $('#quickViewModal').show();
    $('#quickViewContent').html('<div class="qv-loading">Đang tải...</div>');

    $.post(clothingAjax.ajaxurl, {
      action:     'clothing_quick_view',
      product_id: pid,
    }, function (res) {
      if (res.success) $('#quickViewContent').html(res.data.html);
    });
  });

  $('#closeQuickView, .modal-overlay').on('click', function (e) {
    if (e.target === this) $('#quickViewModal').hide();
  });
});