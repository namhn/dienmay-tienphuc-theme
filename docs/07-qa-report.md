> **Lỗi thời (2026-12-03):** báo cáo này viết cho redesign cũ trong `flatsome-child`. Theme đang dùng là `tienphuc-storefront`; xem `docs/progress.md`.

# 07 — QA Report: Redesign Điện Máy Tiến Phúc

| Mục | Giá trị |
|---|---|
| Ngày | 2026-03-02 |
| Phạm vi | Child theme Flatsome (`flatsome-child`) — header, foundation, homepage |
| Môi trường | Archive Duplicator (2023-03-13); WordPress **không boot** được (thiếu `wp-config` ở web root) |
| Deploy | Không deploy production (theo yêu cầu) |
| Git | **Không có repository `.git`** — không lấy được `git diff`; rà soát theo inventory file redesign |

## 1. Tóm tắt kết luận

| Mức | Số lượng | Ý nghĩa |
|---|---|---|
| Critical | 0 | Không phát hiện lỗi cú pháp PHP chặn load theme |
| High | 1 | `front-page.php` ghi đè toàn bộ nội dung UX Builder trang chủ |
| Medium | 5 | Loop WC thiếu thiết lập tường minh; SEO H1; máy sấy filter; i18n/escape href; chưa test runtime WC |
| Low | 6 | CSS coupling, duplicate menu links, performance query, a11y focus, v.v. |

**Verdict:** An toàn để đưa lên staging. Chưa đủ bằng chứng để sign-off production vì không chạy được WooCommerce runtime (add to cart / mini cart / checkout / variations) trên archive này.

---

## 2. Phạm vi file đã review

### File redesign (mới / sửa trong giai đoạn redesign)

| File | Vai trò |
|---|---|
| `wp-content/themes/flatsome-child/front-page.php` | Template trang chủ mới |
| `wp-content/themes/flatsome-child/inc/tp-home.php` | Query + render homepage |
| `wp-content/themes/flatsome-child/inc/tp-header.php` | Helpers + enqueue header |
| `wp-content/themes/flatsome-child/inc/class-tp-header-nav-walker.php` | Walker menu |
| `wp-content/themes/flatsome-child/template-parts/header/header-wrapper.php` | Markup header |
| `wp-content/themes/flatsome-child/assets/css/tp-foundation.css` | Design tokens |
| `wp-content/themes/flatsome-child/assets/css/tp-header.css` | Style header |
| `wp-content/themes/flatsome-child/assets/css/tp-home.css` | Style homepage |
| `wp-content/themes/flatsome-child/assets/js/tp-header.js` | Đóng mega menu |
| `wp-content/themes/flatsome-child/functions.php` | `require_once` 3 file TP + enqueue foundation (giữ shortcode cũ) |
| `wp-content/themes/flatsome-child/header.php` | Class `tp-header` |
| `wp-content/themes/flatsome-child/footer.php` | Class `tp-footer` |

### Không chỉnh trong redesign (vẫn giữ hành vi cũ)

- Parent Flatsome, plugins, SQL, dữ liệu sản phẩm WooCommerce
- Shortcode: `echo_home_slider`, `recently_viewed_products`, `ewoo_bestseller`, `e_pr_info`, `e_baohanh`, …
- Buy now / variation price filters trong `functions.php` (code cũ)
- Template checkout / cart / single product

---

## 3. Kết quả kiểm tra theo checklist

### 3.1 PHP syntax

**Lệnh:** `php -l` trên toàn bộ file PHP redesign.

| File | Kết quả |
|---|---|
| `front-page.php` | OK |
| `inc/tp-home.php` | OK |
| `inc/tp-header.php` | OK |
| `inc/class-tp-header-nav-walker.php` | OK |
| `template-parts/header/header-wrapper.php` | OK |
| `functions.php` | OK |
| `header.php` / `footer.php` | OK |

`phpcs` không có trên máy — không chạy được WPCS.

### 3.2 JavaScript

**File:** `assets/js/tp-header.js` (IIFE, Escape + click-outside đóng `details.tp-header__mega`).

| Kiểm tra | Kết quả |
|---|---|
| Cân bằng `{}` | 8/8 |
| `node --check` | **FAIL môi trường** — Node 22 thiếu `libsimdjson.33.dylib` (không phải lỗi source) |
| Runtime lỗi logic | Không thấy null-deref; `NodeList.forEach` an toàn khi rỗng |
| Phụ thuộc jQuery | Không — độc lập Flatsome/jQuery |

### 3.3 CSS conflicts

| Kiểm tra | Kết quả |
|---|---|
| Cân bằng `{}` foundation / header / home | 42/42, 64/64, 37/37 |
| `!important` trong `tp-*.css` | 0 |
| Trùng class với `style.css` (child cũ) | Foundation/Header: **0**. Home chỉ chạm selector Flatsome có chủ đích: `.price`, `.amount`, `.product-small`, `.box`, `.col-inner` (scoped `.tp-home`) |
| Trùng với plugin `tp-vertical-menu` | Chỉ `header-wrapper` (selector scoped `.tp-header .header-wrapper`) — chấp nhận được |
| `#logo` mobile 65px (`style.css`) vs `#logo.tp-header__logo` | Specificity header thắng — đã kiểm ở giai đoạn header |

**Cảnh báo Low:** `.tp-home .price, .tp-home .price .amount { color: var(--tp-color-sale) }` tô đỏ cả giá thường, không chỉ giá sale. Có thể làm mờ phân biệt `del`/`ins`.

**Cảnh báo Low:** `tp-home` enqueue phụ thuộc handle `tp-header`. Nếu header enqueue bị gỡ, CSS home không load.

### 3.4 WordPress hooks

| Hook / API | Trạng thái |
|---|---|
| `wp_enqueue_scripts` (foundation 20, header 21, home 22) | OK, có dependency |
| `body_class` → `tp-home-page` | OK |
| `theme_mod_search_placeholder` | OK, chỉ fill khi rỗng |
| `tp_header_hotline`, `tp_home_sections` | Filter extension points OK |
| `flatsome_before_header` / `flatsome_after_header` / `flatsome_footer` | Vẫn chạy qua `header.php` / `footer.php` |
| `wp_head` / `wp_footer` / `wp_body_open` | Không bị cắt |
| Menu filters (`nav_menu_css_class`, `nav_menu_link_attributes`, `walker_nav_menu_start_el`) | Walker vẫn gọi — tương thích Shortcode in Menus |
| `the_content` trên trang chủ | **Bị bỏ qua** vì `front-page.php` không gọi `the_content()` — xem Finding H-01 |

### 3.5 WooCommerce compatibility

| Hạng mục | Đánh giá |
|---|---|
| Query | `wc_get_products`, `wc_get_product_ids_on_sale` — API chuẩn WC 7.x |
| Card | `wc_get_template_part( 'content', 'product' )` — giữ hooks Flatsome/WC trên card |
| Ẩn section rỗng | OK |
| Category / brand | `product_cat`, taxonomy `brand` (CPT UI) |
| Shortcode giữ | `[echo_home_slider]`, `[recently_viewed_products]` vẫn `do_shortcode` |
| `wc_setup_loop` / đếm loop | Không gọi — badge/position phụ thuộc loop index có thể lệch (thường Low) |
| Global `$product` trong custom loop | Phụ thuộc `setup_postdata` → `the_post` → `wc_setup_product_data` — **thiếu gán tường minh** (M-01) |

### 3.6 Product variations

| Kiểm tra | Kết quả |
|---|---|
| Template single / variation JS trong `functions.php` | Không đụng bởi redesign |
| Giá variable trên loop | Vẫn đi qua filter cũ `shop_variable_product_price` khi `$product` đúng |
| Add to cart variable từ homepage | Card Flatsome thường link về single (hành vi theme) — không regression template |

**Runtime:** chưa xác minh trên site chạy thật.

### 3.7 Add to cart

| Kiểm tra | Kết quả |
|---|---|
| Loop hooks `woocommerce_after_shop_loop_item` | Vẫn fire trong `content-product.php` |
| AJAX add to cart (option site) | Không bị theme redesign tắt |
| Buy now (`is_buy_now`) | Code cũ trên single — không đổi |

**Blocked:** không boot WP → không test click thêm giỏ.

### 3.8 Mini cart

| Kiểm tra | Kết quả |
|---|---|
| Header gọi `element-cart` Flatsome | Có |
| Off-canvas `#cart-popup`, `.header-cart-link.off-canvas-toggle` | Giữ class Flatsome cần cho fragment/AJAX |
| CSS tools `min-width/min-height: 44px` | Không ẩn `#cart-popup` |

**Blocked:** chưa test fragment refresh sau add-to-cart.

### 3.9 Checkout

| Kiểm tra | Kết quả |
|---|---|
| Template checkout child | Không có override mới |
| Redirect buy-now | Không đổi |
| Header/footer trên checkout | Vẫn load; mini cart Flatsome tự chuyển `link` trên cart/checkout |

**Blocked:** chưa E2E checkout.

### 3.10 Responsive layout

Đã đo layout CSS (preview tĩnh + DevTools) ở giai đoạn implement:

| Viewport | overflow | Ghi chú |
|---|---|---|
| 390 | `scrollWidth === clientWidth` | Cats 2 cột; products 2 cột; hero cats ẩn |
| 768 | OK | Cats 3; products 3; news 2 |
| 1280 | OK | Hero `240px + fluid`; cats 5; products 5; brands 6 |

Header responsive đã verify trước đó (search/button cùng hàng, mega/drawer).

**Hạn chế:** chưa verify trên WP + Flatsome sticky + live slider ACF.

### 3.11 SEO markup

| Hạng mục | Đánh giá |
|---|---|
| `language_attributes`, `wp_head`, Rank Math | Vẫn chạy |
| Breadcrumb Rank Math trên `is_page()` | Front page tĩnh vẫn là page → breadcrumb có thể hiện trên home (hành vi cũ `header.php`) |
| Heading | Homepage chỉ có **H2** section, **không có H1** (M-02) |
| Nội dung trang 23 (UX Builder) | Không render → mất text/shortcode SEO đã soạn trong editor (H-01) |
| Product schema ItemList | Không thêm (enhancement) |
| Ảnh tin | `the_post_thumbnail` — alt từ media library |

### 3.12 Accessibility

| Hạng mục | Đánh giá |
|---|---|
| Skip link `#main` | Có trong `header.php` |
| `nav` + `aria-label` catalog / primary / drawer | Có |
| Mega: native `<details>`/`<summary>` | Keyboard + Escape JS OK |
| Icon hamburger `aria-hidden="true"` | OK |
| Focus visible search submit / menu button | Yếu / thiếu ring rõ (L-04) |
| Contrast chip xám `#eeeeee` / text | Tạm ổn; brand/cat blue on `#f6f6f6` cần kiểm contrast AA trên staging |
| Trùng link primary (desktop + drawer) | Drawer ẩn CSS ≥850 — OK cho AT |

### 3.13 Security & escaping

| Hạng mục | Đánh giá |
|---|---|
| ABSPATH guard | Có trên file mới |
| `esc_url` / `esc_html` term, title, hotline | Đúng hướng |
| Walker `href` | Dùng `esc_attr` cho mọi attribute kể cả `href` — nên `esc_url` cho URL (M-04) |
| Walker title | Không `esc_html` — **cố ý** để Shortcode in Menus; rủi ro XSS nếu editor menu bị chiếm (chấp nhận có điều kiện) |
| `echo $loop` / shortcode recent | Template HTML / shortcode trusted — có `phpcs:ignore` |
| `footer.php` `echo $product_tskt` | **Pre-existing**, không do redesign |
| Hotline parse từ theme_mod | Strip tags + tel sanitize digits |

---

## 4. Findings (lỗi / rủi ro)

### H-01 — High — `front-page.php` thay thế hoàn toàn nội dung trang chủ trong DB

**File:** `front-page.php`  
**Vấn đề:** Template hierarchy ưu tiên `front-page.php` → `post_content` trang ID 23 (UX Builder: `ux_products`, `tabgroup`, `blog_posts`, …) **không còn render**. Shortcode vẫn *đăng ký*, nhưng hầu hết không còn được *gọi* trừ slider + recently viewed.  
**Ảnh hưởng:** Editor sửa trang chủ trong WP Admin sẽ không thấy thay đổi trên front. SEO copy trong page content mất.  
**Đề xuất sửa (không đổi nghiệp vụ section hiện tại):**

```php
// Tùy chọn A (khuyến nghị vận hành): document rõ “homepage = PHP template”;
// chỉnh nội dung qua filter tp_home_sections / ACF slider.

// Tùy chọn B: sau các section PHP, nếu cần giữ block phụ từ page:
// while ( have_posts() ) { the_post(); /* selectively the_content() */ }
```

Ưu tiên: xác nhận với business rằng UX Builder homepage đã chính thức retired.

---

### M-01 — Medium — Custom product loop thiếu thiết lập `$product` tường minh

**File:** `inc/tp-home.php` → `tp_home_render_products()`  
**Vấn đề:** Chỉ `setup_postdata( $post )`. Trên WP bình thường, `WP_Query::setup_postdata` fire `the_post` → `wc_setup_product_data`. Nếu plugin/unhook `the_post`, hoặc edge case `$wp_query` lỗi, `content-product.php` gặp `empty( $product )` và **return sớm** → section trống / card thiếu. Flatsome `ux_products` dùng `$products->the_post()` + `global $product`.  
**Đề xuất sửa:**

```php
$GLOBALS['product'] = $product;
$post = get_post( $product->get_id() );
setup_postdata( $post );
do_action( 'woocommerce_shop_loop' ); // optional, tương thích loop index
wc_get_template_part( 'content', 'product' );
```

Đồng thời chỉ `return true` khi đã render ≥ 1 card.

---

### M-02 — Medium — Homepage thiếu H1

**File:** `front-page.php` / `tp-home.php`  
**Vấn đề:** Toàn H2 (“Danh mục…”, “Điều hòa…”, …). Logo không phải H1.  
**Đề xuất:** Thêm một H1 ẩn visually hoặc brand H1 duy nhất, ví dụ tên site / “Tổng kho điện máy chính hãng”, không nhân bản H1.

---

### M-03 — Medium — Máy sấy lấy từ top popularity, dễ thiếu hàng

**File:** `inc/tp-home.php` + `front-page.php`  
**Vấn đề:** Pool `may-giat-may-say` limit 24 rồi filter title/slug “sấy”. Máy sấy xếp hạng thấp hơn top 24 sẽ không vào section.  
**Đề xuất:** Query riêng `wc_get_products` với `s`/meta hoặc tăng limit + cache; hoặc taxonomy/tag máy sấy nếu business tạo sau.

---

### M-04 — Medium — Walker escape `href` bằng `esc_attr`

**File:** `inc/class-tp-header-nav-walker.php`  
**Đề xuất:**

```php
if ( 'href' === $attr ) {
    $attributes .= ' href="' . esc_url( $value ) . '"';
} else {
    $attributes .= ' ' . $attr . '="' . esc_attr( $value ) . '"';
}
```

---

### M-05 — Medium — Chưa có bằng chứng runtime WooCommerce

Không boot được WP trên archive → add to cart, mini cart fragment, checkout, variation single **chưa pass E2E**.  
**Đề xuất:** Checklist staging (mục 6).

---

### L-01 — Low — Primary menu render 2 lần (desktop + drawer)

Cố ý cho mobile. HTML trùng link — chấp nhận nếu drawer `display:none` đúng breakpoint (đã có trong CSS).

### L-02 — Low — Nhiều query `wc_get_products` mỗi request homepage

Cân nhắc transient / object cache trên staging có traffic.

### L-03 — Low — Chuỗi tiếng Việt hardcode thiếu `__()` / `esc_html__`

Site `vi` — Low. Nên bọc để Loco/translate sau này.

### L-04 — Low — Focus ring nút menu / nút search chưa rõ

Thêm `:focus-visible { outline: 2px solid var(--tp-color-link); }` scoped `.tp-header`.

### L-05 — Low — `.tp-home .price` tô đỏ mọi giá

Chỉ target `.price ins`, `.price .woocommerce-Price-amount` trong ngữ cảnh sale, hoặc bỏ rule để Flatsome/`style.css` quyết định.

### L-06 — Low — `tp-home` CSS depends `tp-header`

Đổi dependency thành `array( 'tp-foundation' )` nếu muốn home độc lập.

---

## 5. Những gì đã PASS (điểm tốt)

1. Không hardcode sản phẩm / giá / ảnh — query WooCommerce thật, section ẩn khi rỗng.  
2. Không sửa parent theme / plugin / SQL.  
3. Shortcode đăng ký trong `functions.php` được giữ nguyên; slider + recently viewed vẫn được gọi.  
4. Header tái sử dụng logo, `get_product_search_form`, account, cart Flatsome — đúng hướng mini cart.  
5. CSS mới prefix `tp-`, hầu như không đụng class plugin vertical menu.  
6. PHP syntax sạch trên toàn bộ file redesign.  
7. Responsive foundation/header/home đã đo ở 390 / 768 / 1280 không horizontal overflow (layout CSS).  
8. Footer vẫn `do_action( 'flatsome_footer' )`.

---

## 6. Đề xuất test staging (bắt buộc trước production)

1. Mở trang chủ: đủ section, giá = admin Woo, ảnh = gallery sản phẩm.  
2. Card variable: giá min hiển thị; click vào single chọn variation thêm giỏ.  
3. Simple product: AJAX add to cart từ loop (nếu theme hiện nút).  
4. Icon giỏ → `#cart-popup` cập nhật số lượng / fragment.  
5. Checkout full (địa chỉ VN, cổng thanh toán đang bật).  
6. Search sản phẩm + live search Flatsome.  
7. Menu `tp_vertical_menu` + primary desktop/mobile; Escape đóng mega.  
8. Rank Math title/OG trang chủ; kiểm tra H1 sau khi fix M-02.  
9. Lighthouse mobile: CLS slider ACF, tap target 44px.  
10. Xác nhận business về H-01 (UX Builder retired).

---

## 7. Lệnh đã chạy trong phiên QA

```bash
php -l front-page.php
php -l inc/tp-home.php
php -l inc/tp-header.php
php -l inc/class-tp-header-nav-walker.php
php -l template-parts/header/header-wrapper.php
php -l functions.php
php -l header.php
php -l footer.php

# CSS/JS brace balance (Python)
# node --check assets/js/tp-header.js  → FAIL env (simdjson), không kết luận source

git status / git diff  → fatal: not a git repository
```

---

## 8. Khuyến nghị ưu tiên sửa (patch nhỏ, không đổi nghiệp vụ)

| Ưu tiên | ID | Việc |
|---|---|---|
| P0 | M-01 | Gán `$GLOBALS['product']` + đếm card trước khi in section |
| P0 | H-01 | Xác nhận vận hành / ghi chú editor; hoặc document trong README child |
| P1 | M-02 | Thêm một H1 trang chủ |
| P1 | M-04 | `esc_url` cho `href` trong walker |
| P1 | M-03 | Củng cố query máy sấy |
| P2 | L-04 L-05 L-06 | Focus, màu giá, dependency CSS |
| P2 | M-05 | E2E staging theo mục 6 |

Báo cáo này **không** thay đổi mã nguồn nghiệp vụ và **không** deploy production.
