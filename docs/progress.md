# Progress — Redesign theo LION

> **03/12/2026:** local đang dùng theme `tienphuc-v2` (bố cục mới), xem `docs/design-system-v2.md`. Nội dung dưới đây là của bản LION.

| Field | Value |
|---|---|
| Updated | 2026-12-03 |
| Theme | `tienphuc-storefront` (**active** on local) |
| Design system | `docs/design-system-lion.md` |
| Tasks | `docs/redesign-tasks.md` |
| Local URL | http://127.0.0.1:8080/ |

## Status legend

`todo` · `doing` · `done` · `blocked`

---

## Phase A — Nền tảng

| ID | Status | Notes | Files |
|---|---|---|---|
| A1 | done | Scaffold Flatsome child | `wp-content/themes/tienphuc-storefront/*` |
| A2 | done | CSS variables LION | `assets/css/ds-lion.css` |
| A3 | done | `switch_theme(tienphuc-storefront)`; template=flatsome | DB options stylesheet/template |
| A4 | done | Bridge `require` flatsome-child `functions.php` (shortcodes + helpers). Paths dùng `__DIR__` / `get_theme_root()` | `tienphuc-storefront/functions.php`, `flatsome-child/functions.php`, `inc/tp-header.php`, `inc/tp-home.php` |

## Phase B — Header

| ID | Status | Notes | Files |
|---|---|---|---|
| B1 | done | Hàng navy 68px sticky + thanh trắng 52px (Danh mục + ticker) = 120px. Container 1200 (`site_width` 1230) | `assets/css/lion-header.css`, `header.php` |
| B2 | done | Logo attachment 402, khung 220 | `template-parts/header/header-wrapper.php` |
| B3 | done | Ô tìm kiếm viền trắng 30%, cao 43px, chữ trắng, icon #999. Đo 1440: form 574×43 | `lion-header.css` |
| B4 | done | Số `098.594.8021` (16/700) và dòng `Bán buôn - Bán lẻ` (#D0EFFF, 12/300) | `inc/lion-header.php` |
| B5 | done | “Khuyến mãi HOT” cùng kiểu chữ trắng 16/700. Menu không có description nên không có dòng phụ | `header-wrapper.php` |
| B6 | done | `#header.lion-header { position: sticky }`; thanh trắng nằm ngoài header nên cuộn đi như LION | `lion-header.css` |

## Phase C — Homepage

| ID | Status | Notes | Files |
|---|---|---|---|
| C1 | done | “Danh mục” 230px ở thanh trắng, menu `tp_vertical_menu`. Trang chủ mở sẵn, trang khác mở khi hover. Submenu bay ngang 970px, 4 cột | `inc/lion-header.php`, `lion-header.css` |
| C2 | done | Slider ACF `th_home_slider` (shortcode cũ `[echo_home_slider]`) + tab tiêu đề dưới ảnh; cột phải 260px “Tin tức – Kinh nghiệm hay” | `front-page.php`, `inc/lion-home.php`, `assets/css/lion-home.css` |
| C3 | done | Ticker có chấm đỏ ping: bài “Tin Khuyến Mại” + cam kết của Tiến Phúc (lấy từ block sản phẩm). Filter `lion_ticker_items` | `inc/lion-header.php` |
| C4 | done | Khối “Khuyến mãi HOT” viền navy bo 10px, 10 SP đang sale, 5 cột. Card: ảnh, tên đậm 3 dòng, sao, giá `#BF081F`, giá cũ xám, pill “Giảm X%” | `inc/lion-setup.php`, `inc/lion-shop.php`, `assets/css/lion-products.css` |
| C5 | done | Mỗi danh mục cấp 1 trong menu dọc một khối: thanh navy + chip danh mục con + “Xem tất cả”, 8 SP 4 cột. Danh mục rỗng ẩn | `inc/lion-home.php` |
| C6 | done | Lưới 4 bài mới + cột “Tin Khuyến Mại”; thêm “Tìm kiếm nhiều” = danh mục con nhiều SP nhất | `inc/lion-home.php` |
| C7 | done | 375 và 768: không tràn ngang (scrollWidth = viewport) | `lion-home.css`, `lion-header.css` |

## Phase D — Category / Shop

| ID | Status | Notes | Files |
|---|---|---|---|
| D1 | done | Breadcrumb “Trang chủ /…”, panel trắng, nút “Xếp theo” (Phổ biến / Mới nhất / Giá ↑ / Giá ↓) thay dropdown | `inc/lion-shop.php`, `assets/css/lion-shop.css` |
| D2 | done | Sidebar phải: widget khoảng giá devvn + WOOF sẵn có, tiêu đề navy, 2 cột. Không thêm filter mới | `lion-shop.css` |
| D3 | done | Lưới 4 cột kẻ ô, 20 SP/trang, phân trang navy | `lion-setup.php`, `lion-products.css` |

## Phase E — Product single

| ID | Status | Notes | Files |
|---|---|---|---|
| E1 | done | Banner navy (ảnh SP mờ) + H1 + breadcrumb; gallery 5/12; giá đỏ; hộp thông tin: tên, “Bảo hành” (ACF), khuyến mãi (ACF `product_km`), mô tả ngắn | `inc/lion-product.php`, `assets/css/lion-product.css` |
| E2 | done | Giữ Add to cart + “Mua ngay” (code cũ, đã test chuyển sang checkout). Thêm “Gọi tư vấn & báo giá” (hotline) và “Chat Zalo” (`pzf_zalo`). Không làm nút Shopee | `inc/lion-product.php` |
| E3 | done | Tab Mô tả / Thông số kỹ thuật (ACF cũ) / Đánh giá giữ nguyên, style lại. Sidebar phải “Sản phẩm” cùng danh mục | `inc/lion-product.php` |

## Phase F — Footer & chrome

| ID | Status | Notes | Files |
|---|---|---|---|
| F1 | done | Nền navy, 4 cột 5/3/2/2: liên hệ (đọc từ UX Block `footer`), Hỗ trợ khách hàng, Hệ thống sản phẩm (menu dọc), Thông tin & Kết nối (+ Zalo) | `inc/lion-footer.php`, `assets/css/lion-footer.css` |
| F2 | done | Thanh cuối `#0A2556` cao 83px: © công ty, điện thoại, email | `inc/lion-footer.php` |
| F3 | done | Plugin button-contact-vr đổi thành rail dọc bên phải nền navy (Zalo, gọi) | `lion-footer.css` |
| F4 | done | Back-to-top Flatsome, màu navy | `lion-setup.php`, `lion-footer.css` |

## Phase G — Kiểm thử

| ID | Status | Notes | Files |
|---|---|---|---|
| G1 | done | So desktop 1440 với LION: header, hero, khối sale, khối ngành, tin, footer, danh mục, sản phẩm khớp bố cục. Khác: xem mục “Khác LION” | — |
| G2 | done | 375 / 768: menu mobile Flatsome mở được, filter off-canvas, không tràn ngang | — |
| G3 | partial | “Mua ngay” → giỏ 1 SP → checkout OK. Checkout báo không có phương thức thanh toán (cấu hình Woo sẵn có, không phải theme). Chưa test biến thể (không tìm thấy SP variable) | — |
| G4 | done | File này | — |

---

## Log

| Date | Event |
|---|---|
| 2026-03-02 | Tạo DS + tasks + scaffold (A1–A2). |
| 2026-03-02 | **A3** activate `tienphuc-storefront`. **A4** bridge shortcodes. |
| 2026-03-02 | **Phase B done.** Header navy 120px, logo, search, hotline, khuyến mãi, sticky. Đo desktop 1440. Next: Phase C Homepage. |
| 2026-12-02 | **C1 done.** Cột danh mục trang chủ lấy menu `tp_vertical_menu`, rộng 230px. Next: C2 banner cạnh cột. |
| 2026-12-03 | **P1** popup nhận ưu đãi. |
| 2026-12-03 | **C2–G4.** Trang chủ `front-page.php`, danh mục, sản phẩm, footer theo LION. Tắt CSS/JS redesign cũ `tp-*` của flatsome-child (vẫn giữ shortcode). Sửa lỗi `owlCarousel is not a function`. CSS LION nạp sau Flatsome. Header đổi thành 68 navy + 52 trắng (đo lại). |

## Bổ sung

| ID | Status | Notes | Files |
|---|---|---|---|
| P1 | done | Popup nhận ưu đãi (kiểu LION): panel navy, trái = “Khuyến mãi HOT” + số SP đang giảm giá thật, phải = form CF7 “Popup nhận ưu đãi” (id 4691: Họ tên, SĐT → mail admin). Mở sau 6s; đóng (X / nền / Esc) ẩn 1 ngày; gửi xong ẩn 30 ngày. Không hiện ở giỏ / checkout / tài khoản. Link `#lion-popup` mở thủ công. Filter: `lion_popup_form_id`, `lion_popup_delay`, `lion_popup_dismiss_days`, `lion_popup_sent_days` | `inc/lion-popup.php`, `assets/css/lion-popup.css`, `assets/js/lion-popup.js` |

Ghi chú P1: trên local reCAPTCHA v3 của CF7 báo “Invalid site key” (key gắn domain thegioidienmay360.com) nên mọi form CF7 ở 127.0.0.1 bị submit thường; trên domain thật hoạt động. Đã test validate qua REST và hành vi đóng/ẩn; chưa gửi mail thật. Lead chỉ đi qua email (site không có Flamingo).

Dữ liệu cần sửa: SP #710 “Smart Tivi Sony LED 4K 50 inch KD-50X80K” giá sale 1.340.000 / giá gốc 18.400.000 (hiện “Giảm 93%”) — có vẻ thiếu 1 số.

## Khác LION (cố ý)

| Hạng mục | Lý do |
|---|---|
| Tiêu đề khối là ảnh banner trên LION | Dựng bằng CSS (thanh navy), không dùng ảnh LION |
| Hàng banner nhỏ cuối trang, logo thương hiệu trong filter | Không có ảnh banner/logo brand trong dữ liệu |
| Nút “Mua ngay trên Shopee” | Tiến Phúc bán trực tiếp, giữ giỏ hàng |
| Nội dung UX Builder trang “Trang chủ” | `front-page.php` thay phần thân bằng khối dựng từ dữ liệu. Slider vẫn sửa ở “Cài đặt website”, SEO meta vẫn ở trang |
