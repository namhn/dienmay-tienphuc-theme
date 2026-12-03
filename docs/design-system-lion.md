# Design System — tongkhodienmaylion.vn

Nguồn đo: https://tongkhodienmaylion.vn/ (desktop 1440×900, 2026-03-02).  
Chỉ ghi token/layout **có trên trang demo**. Không bổ sung token ngoài site.

Stack demo: WordPress + **Flatsome** + `flatsome-child` + WooCommerce + Max Mega Menu (`catalog-mode` trên LION).

---

## 1. Color

| Token | Hex | RGB (đo) | Dùng trên LION |
|---|---|---|---|
| `--lion-navy` | `#1F3356` | `rgb(31, 51, 86)` | Header bg (`.header-bg-color`), text ticker / nhấn mạnh |
| `--lion-navy-deep` | `#0A2556` | `rgb(10, 37, 86)` | Absolute footer bar |
| `--lion-price` | `#BF081F` | `rgb(191, 8, 31)` | Giá sale (`.woocommerce-Price-amount`, fw 700) |
| `--lion-text` | `#333333` | `rgb(51, 51, 51)` | Body text mặc định |
| `--lion-muted` | `#666666` | `rgb(102, 102, 102)` | Footer / mega menu text |
| `--lion-search-icon` | `#999999` | `rgb(153, 153, 153)` | Nút search icon |
| `--lion-promo-sub` | `#D0EFFF` | `rgb(208, 239, 255)` | Subtext “Giảm giá cực sâu” trên header |
| `--lion-fab-red` | `#FF3333` | `rgb(255, 51, 51)` | Dot / ping liên hệ nổi |
| `--lion-fab-ping` | `rgba(238,46,36,0.2)` | — | Vòng ping FAB |
| `--lion-surface` | `#FFFFFF` | `rgb(255, 255, 255)` | Panel danh mục, card nền |
| `--lion-page` | `#F0F0F0` | `rgb(240, 240, 240)` | Nền `#main` (đo lại 2026-12-03) |
| `--lion-line` | `#E6E6E6` | — | Đường kẻ ô card / menu |
| `--lion-footer-text` | `#F1F1F1` | `rgb(241, 241, 241)` | Chữ footer trên nền navy |

---

## 2. Typography

| Token | Giá trị đo |
|---|---|
| Font stack | `-apple-system, system-ui, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif` |
| Body size | `16px` / weight `400` / color `#333` |
| Footer text | `14px` / `#666` |
| Ticker / navy text | `14px` |
| Giá sale | `14px` / weight `700` / `#BF081F` |
| Giá gốc | `14px` / weight `400` / `#333` |
| Promo sub header | `12px` / `#D0EFFF` |
| Heading login lightbox | `20px` / `700` |

---

## 3. Layout & spacing (desktop 1440)

| Vùng | Đo |
|---|---|
| Container | **1200px** (`.container` / `.row` width) |
| Header tổng | **120px** = hàng navy **68px** (sticky) + `.header-bottom` trắng **~52px** (Danh mục + ticker, ẩn khi sticky) |
| Header main row | **68px** (`.header-main`) |
| Logo | ~**220×68** |
| Category vertical mega | ~**230×364**, x≈120 (mép container), y≈120 (dưới header) |
| Product column | ~**170px** rộng (grid nhiều cột trong hàng 1200) |
| Absolute footer | **83px** cao, bg `#0A2556` |
| Footer block tổng | ~576px, nền `#1F3356`, padding 30px, cột 5/3/2/2 |
| Nền trang | `#F0F0F0` |

Breakpoints Flatsome dùng trên demo: **550 / 850** (medium / large).

---

## 4. Components có trên LION (inventory)

Chỉ những khối quan sát được — làm task theo danh sách này.

### 4.1 Header
- Logo trái
- Ô tìm kiếm giữa
- Hotline (số điện thoại)
- Mục “Khuyến mãi” + sub “Giảm giá cực sâu”
- Nền navy `#1F3356`, sticky header

### 4.2 Homepage body
- Mega menu dọc “Danh mục” (Điều hòa, Máy giặt, Máy sấy, Tivi, Tủ lạnh, Tủ đông, Tủ mát, Máy hút ẩm, Bình nóng lạnh, Đồ gia dụng + submenu)
- Banner / slider chính cạnh cột danh mục
- Ticker khuyến mãi (vd. miễn phí vận chuyển, ưu đãi ngành)
- Các hàng sản phẩm (card: ảnh, tên, rating, giá sale/giá gốc, badge giảm)
- Khối tin / “Kinh nghiệm hay – Video”
- FAB liên hệ (Zalo, Messenger, TikTok, gọi) + back-to-top

### 4.3 Category archive
- Breadcrumb
- Sort (phổ biến / giá)
- Filter nhóm: thương hiệu, dung tích/kg, loại máy, khoảng giá, công nghệ, xuất xứ (theo attribute/taxonomy site)
- Lưới sản phẩm + phân trang

### 4.4 Product single
- Gallery + thông tin giá + CTA (trên LION catalog-mode — Tiến Phúc **giữ cart** nếu site đang bán; không tự thêm marketplace)
- Mô tả / thông số theo layout Flatsome hiện có của demo

### 4.5 Footer
- 4 nhóm: Thông tin liên hệ, Chính sách, Hệ thống sản phẩm, Tin tức & kết nối
- Absolute footer bar navy deep

---

## 5. CSS variables đề xuất (map 1:1)

```css
:root {
  --lion-navy: #1f3356;
  --lion-navy-deep: #0a2556;
  --lion-price: #bf081f;
  --lion-text: #333333;
  --lion-muted: #666666;
  --lion-search-icon: #999999;
  --lion-promo-sub: #d0efff;
  --lion-fab-red: #ff3333;
  --lion-surface: #ffffff;
  --lion-container: 1200px;
  --lion-header-height: 120px;
  --lion-header-main: 68px;
  --lion-cat-width: 230px;
  --lion-radius: 0px; /* card đo được radius 0 */
  --lion-font: -apple-system, system-ui, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
}
```

---

## 6. Quy tắc tái sử dụng

1. **Layout/token** theo file này.
2. **Nội dung/data** lấy từ WooCommerce + menu + ACF Tiến Phúc — không lấy copy/ảnh LION.
3. **Không tự thêm** khối không có trong mục 4 (không invent section mới).
4. Theme code: `wp-content/themes/tienphuc-storefront` (Flatsome child).
