# 🎨 Clothing Store - Paper Design System

**A minimal, clean, print-inspired design system for fashion ecommerce**

---

## ✨ About Paper Design System

Paper Design System là một hệ thống thiết kế tối thiểu được xây dựng cho website bán quần áo. Nó kết hợp:

- **Minimal aesthetic** - Clean lines, plenty of whitespace
- **Print-inspired** - Typography-first, tactile surfaces
- **Accessibility-first** - WCAG 2.2 AA compliant
- **Performance-optimized** - Lightning-fast load times
- **Mobile-first** - Responsive across all devices

---

## 📁 Project Structure

```
wp-content/themes/astra-child/
├── style.css                           # Main stylesheet (Paper Design System)
├── functions.php                       # Theme functions & hooks
├── PAPER-DESIGN-SYSTEM.md             # Design guidelines (this doc!)
├── inc/
│   ├── components.php                 # Reusable component functions
│   ├── custom-post-types.php
│   ├── woocommerce-hooks.php
│   ├── ajax-handlers.php
│   └── helper-functions.php
├── assets/
│   ├── css/
│   │   └── woocommerce.css            # WooCommerce specific styles
│   └── js/
│       ├── main.js                    # Main JavaScript
│       └── ajax-filter.js             # AJAX product filters
├── template-parts/
│   ├── header.php
│   ├── footer.php
│   ├── product-card.php
│   └── filter-sidebar.php
└── woocommerce/
    ├── archive-product.php            # Shop page template
    ├── single-product.php             # Product detail page
    ├── cart.php
    ├── checkout/
    └── loop/
        └── add-to-cart.php
```

---

## 🎯 Quick Start

### 1. Understanding the Design Tokens

All design decisions are based on semantic tokens defined in `style.css`:

```css
:root {
  /* Colors */
  --color-primary: #111111; /* Main text, buttons */
  --color-secondary: #8b5cf6; /* Accents, hover states */
  --color-success: #16a34a; /* Confirmations */
  --color-danger: #dc2626; /* Errors, destructive */

  /* Typography Scale */
  --font-size-xs: 12px;
  --font-size-sm: 14px;
  --font-size-base: 16px;
  --font-size-md: 18px;
  --font-size-lg: 24px;
  --font-size-xl: 32px;
  --font-size-2xl: 40px;

  /* Spacing Scale */
  --space-xs: 4px;
  --space-sm: 8px;
  --space-md: 12px;
  --space-lg: 16px;
  --space-xl: 24px;
  --space-2xl: 32px;
}
```

### 2. Using Components

All components are defined in `inc/components.php`:

```php
<?php
// In your template file
require_once get_stylesheet_directory() . '/inc/components.php';

// Render a product card
$product = wc_get_product( 123 );
render_product_card( $product );

// Render a button
echo render_button(
    text: 'Add to Cart',
    url: get_permalink(),
    type: 'primary',
    size: 'lg'
);

// Render an alert
echo render_alert(
    message: 'Product added to cart!',
    type: 'success'
);
?>
```

### 3. Styling with CSS Classes

Apply Paper Design System classes directly in HTML:

```html
<!-- Buttons -->
<button class="btn btn-primary">Primary</button>
<button class="btn btn-secondary">Secondary</button>
<button class="btn btn-ghost">Ghost</button>

<!-- Product Cards -->
<div class="product-card">
  <div class="product-image">
    <img src="product.jpg" alt="Product" />
  </div>
  <div class="product-info">
    <h3 class="product-title">Product Name</h3>
    <div class="product-price">$99.99</div>
    <button class="btn btn-primary">Add to Cart</button>
  </div>
</div>

<!-- Forms -->
<input type="email" placeholder="Enter email" class="form-input" />
<textarea placeholder="Your message" class="form-textarea"></textarea>

<!-- Alerts -->
<div class="alert alert-success">Success message</div>
<div class="alert alert-danger">Error message</div>
```

---

## 🔧 Development Workflow

### Adding a New Component

1. **Define in `inc/components.php`**:

```php
function render_my_component( $data = [] ) {
    ob_start();
    ?>
    <div class="my-component">
        <!-- HTML here -->
    </div>
    <?php
    return ob_get_clean();
}
```

2. **Add CSS in `style.css`**:

```css
.my-component {
  padding: var(--space-lg);
  border-radius: var(--radius-md);
  background-color: var(--color-surface);
}

.my-component:hover {
  box-shadow: var(--shadow-md);
}
```

3. **Use in templates**:

```php
<?php echo render_my_component( [ 'title' => 'Hello' ] ); ?>
```

### Creating a New Template

1. Create file in `template-parts/`:

```php
// template-parts/my-section.php
<?php
if ( ! isset( $args ) ) {
    $args = [];
}
extract( wp_parse_args( $args, [
    'title' => '',
    'items' => [],
] ) );
?>
<section class="my-section">
    <?php if ( $title ) : ?>
        <h2><?php echo esc_html( $title ); ?></h2>
    <?php endif; ?>
    <!-- Content here -->
</section>
```

2. Include in page/template:

```php
<?php get_template_part( 'template-parts/my-section', null, [
    'title' => 'Section Title',
    'items' => $items,
] ); ?>
```

---

## ♿ Accessibility Standards

All components follow **WCAG 2.2 Level AA** requirements:

### Color Contrast

- Text to background: ≥ 4.5:1 contrast ratio
- Large text (18pt+): ≥ 3:1 contrast ratio
- All colors verified with [WebAIM Contrast Checker](https://webaim.org/resources/contrastchecker/)

### Keyboard Navigation

- All interactive elements accessible via Tab key
- Focus state clearly visible (2px #8B5CF6 outline)
- No keyboard traps

### Screen Readers

- Semantic HTML: `<button>`, `<nav>`, `<article>`, etc.
- Alt text for images (descriptive, not "image")
- Form labels associated with inputs
- ARIA labels for icon buttons

### Touch Targets

- Minimum 44px × 44px size
- Adequate spacing between targets (8px minimum)

---

## 📱 Responsive Breakpoints

```css
/* Mobile First */
@media (min-width: 480px) {
} /* Small phones */
@media (min-width: 768px) {
} /* Tablets */
@media (min-width: 1024px) {
} /* Desktop */
@media (min-width: 1280px) {
} /* Large desktop */
@media (min-width: 1536px) {
} /* Extra large */
```

---

## 🚀 Performance Tips

1. **Use semantic HTML** - Reduce CSS complexity
2. **Leverage CSS variables** - Easy theme switching
3. **Lazy load images** - Add `loading="lazy"` attribute
4. **Minify CSS/JS** - Use WordPress minification plugins
5. **Optimize fonts** - Google Fonts with `display=swap`
6. **Reduce motion** - Respect `prefers-reduced-motion`

---

## 🧪 Testing Checklist

Before deploying changes:

- [ ] Visual regression testing on Chrome, Firefox, Safari, Edge
- [ ] Mobile testing on iOS Safari and Chrome Mobile
- [ ] Keyboard navigation (Tab/Shift+Tab through all elements)
- [ ] Screen reader testing (NVDA, JAWS, VoiceOver)
- [ ] Lighthouse audit (target 90+)
- [ ] Color contrast verification (≥4.5:1)
- [ ] Form validation and error messaging
- [ ] Empty states and loading states

---

## 📚 Resources

- **Design Guidelines**: `PAPER-DESIGN-SYSTEM.md`
- **Component Reference**: See `inc/components.php`
- **Fonts**: Google Fonts (Roboto, Montserrat, PT Mono)
- **WCAG Guidelines**: https://www.w3.org/WAI/WCAG22/quickref/
- **Contrast Checker**: https://webaim.org/resources/contrastchecker/
- **MDN Web Docs**: https://developer.mozilla.org/

---

## 🎓 Learning Resources

### Typography

- [Roboto Font Family](https://fonts.google.com/specimen/Roboto)
- [Montserrat Font Family](https://fonts.google.com/specimen/Montserrat)
- [Typography in Web Design](https://www.smashingmagazine.com/category/typography/)

### Accessibility

- [WebAIM: Web Accessibility](https://webaim.org/)
- [WCAG 2.2 Guidelines](https://www.w3.org/WAI/WCAG22/quickref/)
- [A11y Project](https://www.a11yproject.com/)

### CSS & Design

- [CSS Variables Guide](https://developer.mozilla.org/en-US/docs/Web/CSS/--*)
- [Flexbox & Grid](https://css-tricks.com/)
- [Design Tokens](https://www.nngroup.com/articles/design-tokens/)

---

## 🤝 Contributing

When adding new features or components:

1. Follow the Paper Design System guidelines
2. Use semantic tokens (CSS variables)
3. Ensure WCAG 2.2 AA compliance
4. Test across browsers and devices
5. Update documentation as needed
6. Submit for peer review

---

## 📞 Support

For questions or issues:

1. Check `PAPER-DESIGN-SYSTEM.md` documentation
2. Review component examples in `inc/components.php`
3. Test with browser DevTools
4. Use [WebAIM Contrast Checker](https://webaim.org/resources/contrastchecker/)

---

## 📝 Version History

| Version | Date         | Changes                                                                            |
| ------- | ------------ | ---------------------------------------------------------------------------------- |
| 2.0     | May 21, 2026 | Paper Design System v1.0 - Complete rewrite with tokens, components, accessibility |
| 1.0     | Earlier      | Initial theme setup                                                                |

---

**Last Updated**: May 21, 2026  
**Maintained By**: Development Team  
**License**: MIT

---

## Quick Links

- [Design Tokens Reference](PAPER-DESIGN-SYSTEM.md#design-tokens)
- [Component Library](inc/components.php)
- [Accessibility Checklist](PAPER-DESIGN-SYSTEM.md#qa-checklist)
- [Responsive Breakpoints](#responsive-breakpoints)
- [Performance Tips](#performance-tips)
