# Paper Design System - Clothing Store

Một hệ thống thiết kế tối thiểu, sạch sẽ và print-inspired dành cho website bán quần áo.

## 📋 Nội dung

- [Design Tokens](#design-tokens)
- [Typography](#typography)
- [Colors](#colors)
- [Spacing](#spacing)
- [Components](#components)
- [Accessibility](#accessibility)
- [Best Practices](#best-practices)
- [QA Checklist](#qa-checklist)

---

## Design Tokens

### Core Foundations

```css
/* Typography Scale: 14/16/18/24/32/40 */
--font-size-xs: 12px; /* Labels, helpers */
--font-size-sm: 14px; /* UI text, secondary */
--font-size-base: 16px; /* Body text (default) */
--font-size-md: 18px; /* Subheadings */
--font-size-lg: 24px; /* Section titles */
--font-size-xl: 32px; /* Page titles */
--font-size-2xl: 40px; /* Hero titles */

/* Spacing Scale: 4/8/12/16/24/32 */
--space-xs: 4px; /* Tight spacing */
--space-sm: 8px; /* Compact spacing */
--space-md: 12px; /* Default spacing */
--space-lg: 16px; /* Section spacing */
--space-xl: 24px; /* Component spacing */
--space-2xl: 32px; /* Large sections */
--space-3xl: 48px; /* Major sections */
--space-4xl: 64px; /* Full-width spacing */

/* Border Radius */
--radius-none: 0;
--radius-sm: 2px; /* Minimal curve */
--radius-md: 4px; /* Subtle curve */
--radius-lg: 8px; /* Card curve */
--radius-xl: 12px; /* Smooth curve */
--radius-full: 9999px; /* Pill buttons */
```

---

## Typography

### Font Stack

- **Primary (Body)**: Roboto 100-900
- **Display (Headings)**: Montserrat 100-900
- **Monospace (Code)**: PT Mono 400-700

### Usage Rules

#### Headings

```
H1: 40px / Montserrat 700 / Tight line-height
H2: 32px / Montserrat 700 / Letter-spacing: -0.5px
H3: 24px / Montserrat 600
H4: 18px / Montserrat 600
H5: 16px / Montserrat 600
H6: 14px / Montserrat 600
```

#### Body Text

```
Large: 16px / Roboto 400 / Line-height: 1.75
Regular: 14px / Roboto 400 / Line-height: 1.5
Small: 12px / Roboto 400 / Line-height: 1.5
```

### DO's

- ✅ Use Montserrat for all headings
- ✅ Use Roboto for body, UI text
- ✅ Maintain 1.2 line-height for headings
- ✅ Use -0.5px letter-spacing for headings (tighter)

### DON'Ts

- ❌ Mix serif and sans-serif in same component
- ❌ Use line-height > 1.75 for body text
- ❌ Stack headings without breathing room (margin-bottom)
- ❌ Use weights outside 400, 600, 700

---

## Colors

### Semantic Palette

| Token                | Value   | Usage                           |
| -------------------- | ------- | ------------------------------- |
| `--color-primary`    | #111111 | Main UI, text, buttons          |
| `--color-secondary`  | #8B5CF6 | Accents, hover states, active   |
| `--color-success`    | #16A34A | Positive actions, confirmations |
| `--color-warning`    | #D97706 | Caution, alerts                 |
| `--color-danger`     | #DC2626 | Errors, destructive actions     |
| `--color-surface`    | #FFFFFF | Backgrounds, cards              |
| `--color-text`       | #111827 | Primary text                    |
| `--color-text-muted` | #6B7280 | Secondary text, helpers         |
| `--color-border`     | #E5E7EB | Dividers, subtle borders        |
| `--color-bg-light`   | #F9FAFB | Light backgrounds               |
| `--color-bg-lighter` | #F3F4F6 | Lighter backgrounds             |

### Contrast Ratios (WCAG AA)

- Primary text on white: 11.5:1 ✅ (AA and AAA)
- Secondary on white: 4.8:1 ✅ (AA)
- Muted text on white: 5.8:1 ✅ (AA)

### Usage Rules

#### DO's

- ✅ Use primary (#111111) for main text and primary buttons
- ✅ Use secondary (#8B5CF6) for hover states and accents
- ✅ Use success (#16A34A) for confirmations, "Add to Cart"
- ✅ Use danger (#DC2626) for delete/remove actions
- ✅ Use muted text for labels and helper text

#### DON'Ts

- ❌ Place light colors on light backgrounds
- ❌ Use more than 3 accent colors per page
- ❌ Use color alone to convey meaning
- ❌ Apply color to text smaller than 12px without sufficient contrast

---

## Spacing

### Component Spacing

```css
/* Padding inside components */
.card {
  padding: 16px;
} /* Default padding */
.card-lg {
  padding: 24px;
} /* Large cards */
.section {
  padding: 32px 16px;
} /* Full sections */

/* Gaps between components */
.component-gap {
  gap: 16px;
} /* Default gap */
.component-gap-lg {
  gap: 24px;
} /* Large gap */
```

### Margin Scale

- **Between elements**: Use `margin-bottom: var(--space-lg)` consistently
- **Between sections**: Use `margin: var(--space-2xl) 0`
- **Between major sections**: Use `margin: var(--space-4xl) 0`

### Rules

- DO preserve consistent vertical rhythm
- DON'T use margins > 64px between elements
- DO use gaps in flex/grid over margins
- DON'T use negative margins

---

## Components

### Buttons

#### States & Variants

```html
<!-- Primary Button -->
<button class="btn btn-primary">Add to Cart</button>

<!-- Secondary Button -->
<button class="btn btn-secondary">Browse</button>

<!-- Ghost Button -->
<button class="btn btn-ghost">Learn More</button>

<!-- Success Button -->
<button class="btn btn-success">Confirm</button>

<!-- Danger Button -->
<button class="btn btn-danger">Delete</button>

<!-- Sizes -->
<button class="btn btn-sm">Small</button>
<button class="btn">Default</button>
<button class="btn btn-lg">Large</button>
```

#### Specifications

- **Padding**: 12px 16px (default) | 8px 12px (sm) | 16px 24px (lg)
- **Border Radius**: 4px
- **Font**: Roboto 600, 14px (default)
- **Min Touch Target**: 44px × 44px
- **States**: default, hover, focus, active, disabled, loading

#### Accessibility

- Must have visible focus state (2px solid #8B5CF6)
- Focus outline offset: 2px
- Disabled state: opacity 60%, cursor: not-allowed
- Keyboard: Tab/Shift+Tab navigation, Enter to activate

### Product Card

```html
<div class="product-card">
  <!-- Image Container -->
  <div class="product-image">
    <img src="product.jpg" alt="Product name" />

    <!-- Badge (optional) -->
    <div class="badge badge-sale">-20%</div>

    <!-- Wishlist Button -->
    <button class="btn-wishlist" aria-label="Add to wishlist">
      <svg><!-- heart icon --></svg>
    </button>
  </div>

  <!-- Product Info -->
  <div class="product-info">
    <h3 class="product-title">Product Name</h3>
    <p class="product-description">Brief description</p>

    <!-- Rating -->
    <div class="product-rating">
      <span class="star-rating" aria-label="4 out of 5 stars">★★★★☆</span>
      <span>(48 reviews)</span>
    </div>

    <!-- Price -->
    <div class="product-price">
      <span class="price">$99.99</span>
      <span class="price-original">$149.99</span>
    </div>

    <!-- Add to Cart -->
    <button class="btn btn-primary btn-add-to-cart">Add to Cart</button>
  </div>
</div>
```

#### Responsive Grid

- **Desktop**: 4 columns (280px each)
- **Tablet**: 3 columns
- **Mobile**: 2 columns | 1 column on small phones
- **Gap**: 24px

### Forms

#### Input States

```html
<!-- Default -->
<input type="text" placeholder="Enter text" />

<!-- Focused -->
<input type="text" placeholder="Enter text" autofocus />

<!-- Disabled -->
<input type="text" placeholder="Enter text" disabled />

<!-- Error -->
<input type="text" placeholder="Enter text" aria-invalid="true" />
```

#### Specifications

- **Padding**: 12px (vertical) × 16px (horizontal)
- **Border**: 1px solid #E5E7EB
- **Border Radius**: 4px
- **Focus**: Border: #8B5CF6, Box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1)
- **Font**: Roboto 16px (prevents zoom on iOS)

### Filter Sidebar

```html
<aside class="filter-sidebar">
  <!-- Price Filter -->
  <div class="filter-group">
    <h4>Price</h4>
    <input type="range" min="0" max="500" />
  </div>

  <!-- Color Filter -->
  <div class="filter-group">
    <h4>Color</h4>
    <div class="color-swatches">
      <button
        class="color-swatch"
        style="background: #111111;"
        aria-label="Black"
      ></button>
      <button
        class="color-swatch"
        style="background: #FFFFFF;"
        aria-label="White"
      ></button>
    </div>
  </div>

  <!-- Size Filter -->
  <div class="filter-group">
    <h4>Size</h4>
    <div class="size-buttons">
      <button class="size-button">XS</button>
      <button class="size-button active">M</button>
      <button class="size-button">L</button>
    </div>
  </div>
</aside>
```

#### Rules

- Sticky positioning on desktop
- Mobile: collapse or drawer
- Max-width: 280px (desktop)
- Update results on filter change
- Provide clear "Clear all" option

---

## Accessibility

### WCAG 2.2 Level AA Compliance

#### Color & Contrast

- ✅ Text to background contrast ratio ≥ 4.5:1
- ✅ Large text (18pt+) contrast ratio ≥ 3:1
- ✅ Non-text elements contrast ratio ≥ 3:1
- ✅ Don't rely on color alone to convey information

#### Keyboard Navigation

- ✅ All interactive elements are keyboard accessible
- ✅ Focus order follows visual flow (left to right, top to bottom)
- ✅ Focus visible indicator (2px outline, 2px offset)
- ✅ Escape key closes modals/dropdowns

#### Screen Readers

- ✅ Semantic HTML: `<button>`, `<nav>`, `<main>`, `<article>`
- ✅ `alt` text for all images (descriptive, not "image")
- ✅ Form labels associated with inputs (`<label for="id">`)
- ✅ ARIA labels for icon buttons: `aria-label="Add to cart"`

#### Touch & Interaction

- ✅ Minimum touch target: 44px × 44px
- ✅ Adequate spacing between targets (≥8px gap)
- ✅ No time limits on interactions
- ✅ Clear loading/error states

### Checklist

```html
<!-- ✅ Semantic HTML -->
<nav><!-- navigation --></nav>
<main><!-- main content --></main>
<article><!-- blog post --></article>
<aside><!-- sidebar --></aside>
<footer><!-- footer --></footer>

<!-- ✅ Accessible Images -->
<img src="shoes.jpg" alt="Blue running shoes with white laces" />

<!-- ✅ Form Labels -->
<label for="email">Email Address</label>
<input type="email" id="email" />

<!-- ✅ Icon Buttons -->
<button aria-label="Close menu">
  <svg><!-- menu icon --></svg>
</button>

<!-- ✅ Focus Visible -->
<a href="#" style="outline: 2px solid #8B5CF6; outline-offset: 2px;">Link</a>

<!-- ✅ Error Messages -->
<input type="email" aria-invalid="true" />
<span role="alert" class="error-message">Please enter a valid email</span>
```

---

## Best Practices

### When Building New Features

1. **Start with semantic HTML** - Avoid divitis
2. **Apply tokens consistently** - Use CSS variables, not hardcoded values
3. **Test keyboard navigation** - Tab through all interactive elements
4. **Check color contrast** - Use WebAIM Contrast Checker
5. **Provide feedback** - Show loading, success, error states
6. **Responsive first** - Mobile design, then enhance for desktop
7. **Use descriptive text** - Avoid "click here", "button"

### Code Example

```html
<!-- ❌ Bad: Not semantic, poor accessibility -->
<div onclick="addToCart()">
  <img src="icon.png" />
  Click Here
</div>

<!-- ✅ Good: Semantic, accessible, reusable -->
<button class="btn btn-primary" aria-label="Add Blue Shoes to cart">
  <svg aria-hidden="true"><!-- shopping bag icon --></svg>
  Add to Cart
</button>
```

### CSS Best Practices

```css
/* ✅ DO: Use design tokens */
.card {
  padding: var(--space-lg);
  border-radius: var(--radius-lg);
  background-color: var(--color-surface);
  border: 1px solid var(--color-border);
}

/* ❌ DON'T: Hardcode values */
.card {
  padding: 16px;
  border-radius: 8px;
  background-color: #ffffff;
  border: 1px solid #e5e7eb;
}
```

---

## QA Checklist

Before pushing to production, verify:

### Design & Visual

- [ ] All headings use Montserrat font family
- [ ] All body text uses Roboto font family
- [ ] Button hover states are visible and smooth
- [ ] Cards have proper shadows and borders
- [ ] Spacing follows 4px/8px/12px/16px scale
- [ ] Color palette matches design tokens
- [ ] No hardcoded colors (use CSS variables)

### Responsive

- [ ] Layouts reflow properly on 480px, 768px, 1024px
- [ ] Touch targets are ≥44px × 44px
- [ ] Images scale without distortion
- [ ] Text is readable on all screen sizes
- [ ] Sidebar becomes drawer on mobile

### Accessibility

- [ ] All buttons have visible focus state
- [ ] Form labels are associated with inputs
- [ ] Images have descriptive alt text
- [ ] Color contrast ratio ≥4.5:1 for body text
- [ ] Icon buttons have aria-label
- [ ] Keyboard navigation works (Tab/Shift+Tab)
- [ ] No content hidden from keyboard users
- [ ] Error messages are associated with fields

### Performance

- [ ] Fonts loaded via @import (Google Fonts)
- [ ] CSS is minified for production
- [ ] No unused CSS selectors
- [ ] Transitions use appropriate timing (150-350ms)
- [ ] Images are optimized (WebP format)

### Browser Testing

- [ ] Chrome/Edge (latest)
- [ ] Firefox (latest)
- [ ] Safari (latest)
- [ ] Mobile browsers (iOS Safari, Chrome Mobile)

---

## Resources

- [WCAG 2.2 Guidelines](https://www.w3.org/WAI/WCAG22/quickref/)
- [WebAIM Contrast Checker](https://webaim.org/resources/contrastchecker/)
- [Google Fonts](https://fonts.google.com/)
- [MDN: Semantic HTML](https://developer.mozilla.org/en-US/docs/Glossary/Semantics)

---

**Last Updated**: May 21, 2026
**Version**: 2.0 - Paper Design System
**Maintained By**: Development Team
