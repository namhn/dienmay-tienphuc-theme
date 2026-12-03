# Redesign tasks — LION layout trên Tiến Phúc

Nguồn design: `docs/design-system-lion.md`  
Tiến độ: `docs/progress.md`  
Theme: `wp-content/themes/tienphuc-storefront`  
Demo: https://tongkhodienmaylion.vn/

**Quy tắc:** Chỉ làm đúng khối có trên LION. Không tự thêm section/tính năng ngoài inventory. Data = Woo/menu/ACF Tiến Phúc.

---

## Phase A — Nền tảng theme

| ID | Task | Done when |
|---|---|---|
| A1 | Scaffold Flatsome child `tienphuc-storefront` + `style.css` / `functions.php` | Theme hiện trong Appearance |
| A2 | Nạp CSS variables từ design system (`assets/css/ds-lion.css`) | Token `--lion-*` load front |
| A3 | Bật theme trên local (không deploy production) | Site local dùng theme mới |
| A4 | Giữ shortcode/hook Woo hiện có khi chuyển child | Search, cart/account, shortcode không mất đăng ký |

---

## Phase B — Header (khớp LION)

| ID | Task | Done when |
|---|---|---|
| B1 | Header nền `#1F3356`, cao ~120 / main 68, container 1200 | Visual khớp DS |
| B2 | Logo trái (logo Tiến Phúc, kích thước ~220×68 khung) | Logo đúng vị trí |
| B3 | Search giữa (Woo product search) | Submit / live search Flatsome hoạt động |
| B4 | Hotline phải (từ theme mod / options sẵn có) | Số gọi được, không hardcode giả |
| B5 | Chip/link Khuyến mãi + sub text kiểu LION | Dùng menu/link thật Tiến Phúc |
| B6 | Sticky header | Sticky như demo |

---

## Phase C — Homepage

| ID | Task | Done when |
|---|---|---|
| C1 | Cột danh mục dọc ~230px (menu WP / mega) | Submenu ngành như LION |
| C2 | Banner/slider cạnh danh mục | Shortcode/ACF slider sẵn có |
| C3 | Ticker ưu đãi dưới header | Nội dung từ data Tiến Phúc |
| C4 | Lưới sản phẩm (card: ảnh, tên, rating, giá `#BF081F`, giá cũ, badge giảm) | `content-product` + CSS; giá Woo thật |
| C5 | Các hàng ngành/brand **chỉ khi** map được category/brand thật | Section rỗng → ẩn |
| C6 | Khối tin / kinh nghiệm | Post thật |
| C7 | Responsive 550 / 850 | Không tràn ngang |

---

## Phase D — Category / Shop

| ID | Task | Done when |
|---|---|---|
| D1 | Layout archive: title, breadcrumb, sort | Giống cấu trúc LION |
| D2 | Style filter (WOOF / attribute hiện có) | Không viết engine mới; không invent filter thiếu data |
| D3 | Grid sản phẩm + pagination | Woo loop |

---

## Phase E — Product single

| ID | Task | Done when |
|---|---|---|
| E1 | Gallery + summary giá `#BF081F` | Khớp DS |
| E2 | CTA theo site Tiến Phúc (giữ add-to-cart / buy-now đang có — LION catalog-mode không bắt buộc copy) | Không thêm nút marketplace |
| E3 | Tab/thông số / related bằng hook & shortcode sẵn | Không invent tab mới |

---

## Phase F — Footer & chrome

| ID | Task | Done when |
|---|---|---|
| F1 | Footer 4 cột: liên hệ, chính sách, hệ SP, tin & kết nối | Nội dung Tiến Phúc |
| F2 | Absolute footer `#0A2556` | Bar cuối trang |
| F3 | FAB liên hệ (plugin sẵn có) z-index không che header/CTA | Không tự code FAB mới nếu plugin đã có |
| F4 | Back-to-top | Như Flatsome/LION |

---

## Phase G — Kiểm thử

| ID | Task | Done when |
|---|---|---|
| G1 | So layout desktop với LION theo checklist DS | Diff ghi trong progress |
| G2 | Mobile 390 / tablet 768 | Pass |
| G3 | Cart, mini cart, checkout, variation | Pass local |
| G4 | Cập nhật `docs/progress.md` 100% phase A–F | Progress phản ánh thật |

---

## Thứ tự thực hiện

```text
A1 → A2 → A3 → A4 → B* → C* → D* → E* → F* → G*
```

Mỗi task xong: đánh dấu trong `docs/progress.md` (`todo` → `doing` → `done`) + ghi file đã đụng.
