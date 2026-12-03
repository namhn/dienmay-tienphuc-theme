# Giao diện V2 — Điện Máy Tiến Phúc

Ngày: 03/12/2026. Theme: `wp-content/themes/tienphuc-v2` (Flatsome child), đang kích hoạt trên local.
Bố cục tham khảo dienmaytienphong.com theo yêu cầu. Logo, ảnh, chữ và dữ liệu đều của Tiến Phúc.
Bản LION (`tienphuc-storefront`) giữ nguyên. Quay lại: Giao diện → Themes → kích hoạt “Tiến Phúc Storefront”.

## Màu và chữ (`assets/css/ds-tps.css`)

| Vai trò | Giá trị |
|---|---|
| Navy | `#2d3877` |
| Đỏ nút mua / hotline | `#94000e` |
| Giá | `#dd3333` |
| Nền trang | `#f1f1f1` |
| Footer / thanh cuối | `#282828` / `#4d4d4d` |
| Font | Inter (tải từ Google Fonts), dự phòng font hệ thống |

## Thang cỡ chữ (`assets/css/tps-type.css`, nạp sau cùng)

| Cỡ | Dùng cho |
|---|---|
| 12px | Nút trên thẻ, hãng, nhãn giảm giá, chip (nhỏ nhất) |
| 12.8px | Hotline, giỏ, tên ngành trong lưới |
| 13.6px | Tên sản phẩm (500), ô tìm kiếm, nút sắp xếp |
| 14.4px | Menu navy, nội dung trang sản phẩm, tiêu đề và link footer |
| 16px | Tiêu đề khối ngành |
| 18px | Giá trên thẻ |
| 24px | Tiêu đề “Ưu đãi nổi bật”, tên và giá ở trang sản phẩm |
| 28px | Tiêu đề “Giá sốc” |

## Bố cục đã dựng

| Khu vực | Nội dung | Nguồn dữ liệu |
|---|---|---|
| Header | Thanh khuyến mãi, logo, tìm kiếm, hotline, giỏ; thanh navy có menu danh mục | Menu, số sản phẩm đang giảm |
| Trang chủ | Slide thương hiệu (dựng bằng HTML) + slider ACF, 3 thẻ ưu đãi, dải 12 ô, lưới ngành 6×2, khối giá sốc, khối ngành khung màu cuộn ngang 10 sản phẩm, cặp banner sau mỗi hai khối, tin | ACF `th_home_slider`, WooCommerce, bài viết |
| Danh mục | Chip danh mục con, bộ lọc thu gọn, nút sắp xếp, lưới 5 cột | Widget cửa hàng sẵn có |
| Sản phẩm | Ảnh trái; tên, giá, gọi, giỏ, mua ngay, Zalo, ưu đãi, cam kết bên phải | ACF `product_km`, `product_baohanh` |
| Mobile | Ô tìm kiếm hiện sẵn; thanh Gọi / Zalo / Mua ngay ở trang sản phẩm | — |

## Đã kiểm trên local

- Desktop 1366px: trang chủ, menu danh mục, danh mục Tivi, một trang sản phẩm, Liên hệ, footer.
- Mobile 375px: trang chủ, danh mục, sản phẩm; không tràn ngang trên trang chủ, danh mục, sản phẩm.
- “Mua ngay” chuyển tới trang thanh toán có sản phẩm.

## Chưa kiểm

- Gửi đơn hàng, thanh toán, sản phẩm có biến thể, tìm kiếm, áp dụng bộ lọc, menu mobile, popup, tablet.

## Trang danh mục (rà soát 03/12/2026)

Đã thêm tiêu đề H1, canh đều ảnh và giá, xếp lại bộ lọc 3 cột (ẩn mục 0 sản phẩm), sửa link sắp xếp làm mất mức giá đang lọc, giữ tên danh mục khi lọc bằng WOOF.
Sản phẩm giá 0 hoặc trống hiện “Liên hệ” và không đặt mua được (`tps_has_no_price()` trong `inc/tps-shop.php`). Chủ shop đã đồng ý giữ cách này (03/12/2026).

## Trang sản phẩm (rà soát 03/12/2026)

Đã sửa: các khối trắng rộng bằng khối chính; thanh tab nằm ngang, gạch chân tab đang chọn; thông số kỹ thuật chia 2 cột, mỗi giá trị một dòng; ẩn tab thông số khi sản phẩm không có dữ liệu; sản phẩm tương tự canh giá và ảnh như trang danh mục; ảnh quá nhỏ (rộng dưới 300px) chỉ hiện tối đa 320px; nút “Mua ngay” gọn lại; nút đánh giá màu navy; thông báo thêm giỏ bằng tiếng Việt; ẩn tên file ảnh khi phóng to.

Đã thử: desktop 1366px và mobile 375px (không tràn ngang), đổi ảnh, phóng to ảnh, chuyển tab, thêm vào giỏ, “Mua ngay” tới trang thanh toán (không gửi đơn), sản phẩm không giá, sản phẩm không có thông số. Chưa thử: gửi đánh giá, sản phẩm có biến thể (không có sản phẩm nào), tablet.

## Trang sản phẩm: bố cục theo trang mẫu, Facebook và số điện thoại (03/12/2026)

- Bỏ thanh tab (phần tab ở mục rà soát phía trên không còn dùng). Mô tả bên trái, thông số bên phải (từ 850px), có “Xem thêm / Thu gọn”; đánh giá là khối riêng bên dưới. Sản phẩm không có thông số thì mô tả chiếm hết chiều ngang (`tps_product_detail()`).
- Tóm tắt nằm dưới ảnh; trên màn hẹp nằm sau khối mua.
- Ưu đãi, cam kết và nút Zalo gộp một hộp; cam kết trùng với chữ ưu đãi thì không lặp lại.
- Số 098.156.3126 và Facebook của shop: dòng gọi và hàng nút ở trang sản phẩm, chân trang. Sửa tại `tps_phone_extra()` và `tps_facebook_url()` trong `inc/tps-setup.php`.
- Giờ làm việc 8h00 - 22h00 (chủ shop cung cấp): dòng gọi ở trang sản phẩm và thanh cuối chân trang; sửa tại `tps_working_hours()`.
- Đã thử trên local: desktop 1366px, mobile 375px (không tràn ngang), “Xem thêm / Thu gọn”, mở khung đánh giá (không gửi). Chưa thử tablet; chưa mở thử link Facebook.

## Giá gốc (03/12/2026)

Theo yêu cầu chủ shop, giá gốc gạch ngang không hiện nữa ở trang chủ, cửa hàng/danh mục và trang sản phẩm (filter `woocommerce_format_sale_price` trong `inc/tps-shop.php`). Dữ liệu giá giữ nguyên. Nhãn “Giảm %” cũng đã bỏ theo yêu cầu sau đó. Thanh khuyến mãi đầu trang và khối “Giá sốc” vẫn còn.

## Bỏ đánh giá (03/12/2026)

Theo yêu cầu chủ shop, trang sản phẩm không còn khối đánh giá và sao (`tps_product_no_reviews()`). Đánh giá đã lưu vẫn còn trong dữ liệu.

## Sản phẩm tương tự (03/12/2026)

12 sản phẩm, 5 cột trên máy tính, tiêu đề canh trái, mã model đỏ ở góc thẻ. Mã được tách từ tên sản phẩm (`tps_model_code()` trong `inc/tps-product.php`) vì không sản phẩm nào có SKU; 32 sản phẩm không tách được mã nên không hiện.

## Banner trang chủ (03/12/2026)

Theo yêu cầu chủ shop, bỏ slider chạy ảnh; đầu trang chủ chỉ còn một banner đứng yên (`tps_home_brand_slide()`). Ảnh trong ACF `th_home_slider` vẫn còn nhưng không hiện.

## Giỏ hàng (03/12/2026)

Theo trang mẫu: đầu trang chỉ còn logo, các bước giỏ hàng, một hộp trắng, nút navy, chân trang chỉ còn thanh cuối; nhãn tiếng Việt; đổi số lượng thì giỏ tự cập nhật (`inc/tps-cart.php`, `assets/css/tps-cart.css`). Trang thanh toán chưa chỉnh.

## Khối “Ưu đãi nổi bật” (03/12/2026)

12 ô (điện thoại hiện 8), mỗi ô có ảnh một sản phẩm đang giảm của Tiến Phúc, tên danh mục và số mẫu giảm. Bấm ô mở danh mục kèm `?giam_gia=1`, chỉ liệt kê sản phẩm giảm giá, có link “Xem tất cả sản phẩm” (`tps_sale_only_query()` trong `inc/tps-shop.php`). Trang mẫu dùng ảnh banner thiết kế riêng; muốn giống hơn cần ảnh banner của Tiến Phúc.

## Chuyển động ở trang chủ (đo ngày 03/12/2026)

Trang chủ Tiến Phúc không còn phần nào tự chạy. Trang mẫu thì có: banner đầu trang (2 ảnh, tự đổi) và 3 thẻ ưu đãi (mỗi thẻ 2 ảnh, tự đổi); các hàng sản phẩm cũng khai báo tự chạy.

## Tự chuyển ảnh ở trang chủ (03/12/2026)

Theo yêu cầu chủ shop (thay cho quyết định “một ảnh đứng yên” và ghi chú đo chuyển động ở trên): banner đầu trang có 2 khung, 3 thẻ ưu đãi mỗi thẻ 2 khung, đổi sau 3 giây; có chấm chọn, banner có mũi tên trên máy tính; dừng khi rê chuột vào; không tự chạy nếu máy bật giảm chuyển động (`tps_home_rotate_script()`). Chữ và ảnh lấy từ sản phẩm đang giảm giá của Tiến Phúc. Hàng sản phẩm vẫn cuộn tay.

## Lưới 12 ngành (03/12/2026)

Theo hình chủ shop gửi từ trang mẫu: nền trắng, 6×2. Ảnh là ảnh sản phẩm của Tiến Phúc (`tps_home_icon_items()`), không dùng ảnh của trang mẫu. Shop không có máy rửa bát và quạt nên thay bằng máy lọc nước và điều hòa âm trần. Tủ lạnh, máy giặt, điều hòa, máy sấy, máy giặt cửa trên, tủ đông, tủ mát mở `/shop/?nhom=…`, lọc theo đầu tên sản phẩm (`tps_groups()` trong `inc/tps-shop.php`). Tủ đông và tủ mát hiện chỉ lọc được 1 sản phẩm mỗi nhóm.

## Chỉnh chuyển động (03/12/2026)

Theo yêu cầu chủ shop: banner to đứng yên trở lại (một khung, bỏ mũi tên và chấm). Chỉ 3 thẻ ưu đãi tự chạy: trượt ngang từ phải sang trong 0,6 giây, cả 3 cùng lúc, 3 giây một lần, giống nhịp trang mẫu; dừng ở thẻ đang rê chuột. Mục “Tự chuyển ảnh” phía trên không còn đúng phần banner.

## Giá điều hòa (03/12/2026)

Theo yêu cầu chủ shop, đối chiếu 267 sản phẩm điều hòa với 1.126 sản phẩm trang mẫu theo mã model và sửa giá 49 sản phẩm trên local; sau đó chủ shop duyệt đổi thêm 4 sản phẩm giữ lại (tổng 53). LG APUQ100LFA0 lấy giá bản ghi “3 pha” 80.200.000. Sau đợt rà soát, duyệt đổi thêm 4 sản phẩm cùng mã máy #960, #952, #3261, #3255 (tổng 57); 35 mã gần giống nằm trong `ra-soat-ma-gan-giong.csv`, chưa đổi. Bảng đối chiếu, giá cũ và lệnh áp/hoàn: thư mục `docs/gia-dieu-hoa-2026-12-03/` (`php ap-gia.php hoan` để trả giá cũ).

## Nạp dữ liệu web thật (03/12/2026)

Nguồn: gói UpdraftPlus 03/12/2026 của thegioidienmay360.com. Đã nạp database, ảnh và tệp tiếng Việt vào local; giữ mã nguồn, plugin và giao diện V2 trên local (web thật dùng WooCommerce 10.1.4, local 7.4.1). Địa chỉ web trong dữ liệu đổi sang `http://127.0.0.1:8080`. Database local cũ lưu ở `/Users/admin/Desktop/Cursor/tienphuc-db-backups/`. `wp-content/mu-plugins/tps-local-safety.php` chặn gửi thư và `DISABLE_WP_CRON` trong `wp-config.php` chỉ dành cho local.

Giá điều hòa đã sửa trước đó **không còn** trong dữ liệu mới; bảng so giá mới: `docs/gia-dieu-hoa-2026-12-03/doi-chieu-gia-du-lieu-moi.csv`. Các số liệu ở mục dưới đây tính trên dữ liệu cũ.

## Thay giá điều hòa trên dữ liệu mới (03/12/2026)

Theo yêu cầu chủ shop, lấy lại giá trang mẫu và thay 137 sản phẩm điều hòa trên local (130 khớp mã, 7 đã duyệt trước đó). Bảng và lệnh hoàn: `docs/gia-dieu-hoa-du-lieu-moi/` (`php ap-gia.php hoan`). Ngành khác chưa so giá.

## So giá tivi, tủ lạnh, máy giặt (03/12/2026)

So 470 sản phẩm với trang mẫu theo mã model. Chủ shop duyệt thay 111 sản phẩm khác giá mức vừa (bỏ ra 5 mã có thể khác màu); lệnh hoàn: `php ap-gia.php hoan` trong thư mục dưới. Bảng: `docs/so-gia-tivi-tulanh-maygiat/bang-so-gia.csv`.

## Thêm điều hòa dạng nháp (03/12/2026)

Theo yêu cầu chủ shop, thêm 893 máy điều hòa có ở trang mẫu mà shop chưa có, trạng thái **nháp**: chỉ tên, mã, giá, danh mục, hãng (nếu có sẵn). Không chép ảnh và bài mô tả. Thêm danh mục “Điều Hòa Multi”. Tệp duyệt và lệnh gỡ: `docs/them-dieu-hoa-tu-trang-mau/` (`php them-san-pham.php go`).

## Trang chi tiết làm theo trang mẫu (03/12/2026)

So với một trang chi tiết điều hòa của trang mẫu ở khổ 1366px, rồi chỉnh trong theme con:

- Tên 27px, gạch ngắn bên dưới; dòng “Giá tốt tại …”; giá 26px.
- Giá toàn trang ngoài cửa hàng viết dạng `20.800.000 ₫` (`inc/tps-setup.php`); trang quản trị giữ cài đặt cũ.
- Hai nút bằng nhau “Thêm vào giỏ hàng” và “Mua ngay”; ẩn ô số lượng (đổi số lượng ở giỏ hàng) và dòng phụ “Giao hàng tận nơi”.
- Một khung xám: ưu đãi (ACF, mỗi dòng một dấu tích), cam kết, dòng cho khách mua số lượng lớn (câu viết mới, chủ shop đã đồng ý giữ ngày 03/12/2026). Nút Zalo chuyển xuống hàng ba nút vuông Facebook, Zalo, gọi; không có TikTok, YouTube vì shop chưa cung cấp.
- Tóm tắt cao tối đa 150px, cuộn; ảnh có viền, ảnh nhỏ 72px.
- Mô tả và thông số nối liền khối trắng; tiêu đề mô tả là nhãn navy có gạch dưới, tiêu đề thông số là thanh navy; thông số xếp nhãn trên, giá trị dưới, xen nền xám.
- Khối “Hình ảnh tham khảo” trong mô tả bị ẩn khi mọi ảnh (lấy từ trang ngoài) không tải được.

Đã xem ở 1366px và 375px với sản phẩm Daikin FTHF50VVMV. “Mua ngay” đưa tới trang thanh toán; không đặt đơn thử.

## Danh mục điều hòa (03/12/2026)

Áp dụng cho `/shop/?nhom=dieu-hoa` (trang gộp) và các danh mục dưới “Điều Hòa Treo Tường”, “Điều Hòa Thương Mại” (`inc/tps-listing.php`).

- Lưới thương hiệu có logo (xem mục dưới). Thêm hoặc thay logo bằng tệp `wp-content/themes/tienphuc-v2/assets/images/brands/<slug>.png` (ví dụ `daikin.png`, `mitsubishi-heavy.png`).
- Bốn nút lọc: khoảng giá, công suất, loại điều hòa, tiện ích (Inverter, 1 chiều, 2 chiều). Giá trị đọc từ tên và danh mục sản phẩm, không sửa dữ liệu. Tham số: `hang`, `gia`, `cs`, `loai`, `tn`.
- Thẻ sản phẩm có mã model đỏ ở góc. Khung lọc cũ không dùng trên các trang này.
- Trang gộp lấy sản phẩm theo danh mục, bỏ mục không tên và thiết bị khác bị xếp nhầm.
- Các trang khác vẫn dùng khung lọc cũ: sửa nhãn giá “10 - 12 triệu” thành “7 - 12 triệu” và bật đếm theo danh mục đang xem (lọc qua option, không ghi vào dữ liệu).

## Danh mục điều hòa: làm theo trang mẫu (03/12/2026)

- Đầu trang: tên và đường dẫn bên trái; “Hiển thị 1–50 của N kết quả” và ô sắp xếp bên phải (thay bốn nút sắp xếp trên các trang điều hòa). 50 sản phẩm mỗi trang, phân trang nút tròn.
- Lưới 11 ô mỗi hàng, xếp theo tên hãng. Logo Casper, Daikin, Funiki, LG, Nagakawa, Panasonic, Samsung được cắt từ chính ảnh sản phẩm của shop; Gree, Mitsubishi Electric, Mitsubishi Heavy hiện tên chữ.
- Thẻ sản phẩm hiện logo hãng thay tên chữ.
- Không chép logo, ảnh, khối “Mọi người cũng tìm kiếm” hay nội dung của trang mẫu.

## Bố cục danh mục cho mọi ngành (03/12/2026)

Mọi trang danh mục sản phẩm và trang nhóm `/shop/?nhom=…` dùng chung bố cục của danh mục điều hòa (`inc/tps-listing.php`, thay `tps-ac.php`). Trang `/shop/` gốc và trang tìm kiếm giữ bố cục cũ. Bộ lọc theo ngành:

| Ngành | Bộ lọc ngoài khoảng giá | Tham số |
|---|---|---|
| Điều hòa | công suất, loại, tiện ích | `cs`, `loai`, `tn` |
| Tivi | kích thước, độ phân giải, loại | `kt`, `pg`, `loai` |
| Tủ lạnh, tủ đông | dung tích, loại tủ, Inverter | `dt`, `loai`, `tn` |
| Máy giặt, máy sấy | loại, khối lượng, Inverter | `loai`, `kg`, `tn` |
| Bình nóng lạnh (Đồ gia dụng) | dung tích | `dt` |
| Ngành khác | chỉ khoảng giá | |

- Giá trị đọc từ tên sản phẩm. Kích thước tivi Samsung và loại cửa máy giặt còn suy từ mã model khi tên không ghi. Khoảng 30/159 tủ lạnh và 15/110 máy giặt, sấy chưa xác định được loại.
- Logo cắt thêm từ ảnh sản phẩm: Aqua, Hitachi, Sharp, Sony, Toshiba (`assets/images/brands/`). Hãng còn lại hiện tên chữ.
- Với `?giam_gia=1`, số đếm bộ lọc chỉ tính sản phẩm đang giảm.

## Dữ liệu cần chủ shop sửa

- Đã sửa trên local (03/12/2026, chủ shop duyệt): gỡ máy giặt #5858 “LG AI DD Inverter FB1209S6M 9kg” khỏi danh mục “LG” dưới Điều Hòa Tủ Đứng (term 142, vẫn ở LG dưới Máy Giặt); chuyển sản phẩm không tên #3547 (giá 40.500.000, Mitsubishi Electric tủ đứng) sang nháp, cần đặt tên trước khi đăng lại. Sao lưu: `/Users/admin/Desktop/Cursor/tienphuc-db-backups/dienmay-truoc-khi-sua-san-pham-xep-nham-2026-12-03.sql.gz`. Web thật chưa sửa.

- 26 mục sản phẩm có giá trống hoặc 0 (một số Sony, nhiều điều hòa Daikin, Panasonic, Samsung).
- “Smart Tivi Samsung Neo QLED 4K 75 Inch QA75QN85B” giá 4.550.000, nên kiểm tra.

- Sản phẩm #710: giá 1.340.000 / 18.400.000, có vẻ thiếu một số.
- Breadcrumb trang Liên hệ trỏ về `thegioidienmay360.com`.
- Slider chỉ có ảnh nhỏ hoặc ảnh chụp dọc khung; nên thay banner ngang khoảng 1920×600.
- Ít sản phẩm được gán thương hiệu; thẻ đang đoán hãng theo tên sản phẩm.
- Slide đầu ghi “Bảo hành lắp đặt 6 tháng” (lấy từ menu “Main”) và miễn phí vận chuyển nội thành Hà Nội; viết cố định trong `tps_home_brand_slide()`.
- Ba cam kết ở trang sản phẩm (chính hãng, miễn phí vận chuyển nội thành, bảo hành tại nơi sử dụng) viết cố định trong `inc/tps-product.php`; cần xác nhận đúng cho mọi sản phẩm.
- 68 sản phẩm có ảnh đại diện rộng dưới 300px (ví dụ KD-85X85K chỉ 160×107); cần ảnh gốc lớn hơn.
- 58 sản phẩm không có thông số kỹ thuật.
- Trên local, cả ba cách thanh toán (chuyển khoản, séc, COD) đang tắt nên trang thanh toán không đặt được đơn; trang này còn chữ tiếng Anh.
- reCAPTCHA báo sai khoá trên local.

## Menu danh mục (2026-12-03)

Theo mẫu dienmaytienphong.com: menu con là một cột hẹp 260px, mỗi dòng một mục, viền xám 2px.

- Dòng danh mục chính: chữ thường 14.4px, màu xám; menu con 13.6px, ngăn cách bằng đường kẻ.
- Menu con lấy từ UX Block: chỉ hiện dòng hãng (`a.menu_lv1`), ẩn các link công suất / kích thước (`.ux-menu`) trên cả máy tính và điện thoại.
- Chỉ ẩn bằng CSS (`assets/css/tps-header.css`); nội dung UX Block và các trang con vẫn còn nguyên.
- Cuối menu điện thoại bỏ Login, Newsletter và biểu tượng mạng xã hội (lọc `theme_mod_mobile_sidebar` trong `inc/tps-setup.php`; thiết lập đã lưu không đổi).
- Cập nhật: chủ shop yêu cầu bỏ menu con. Danh mục có trang riêng giờ là link thẳng (`tps_catnav_flat_items()` trong `inc/tps-header.php`, áp dụng cả máy tính và điện thoại). Chỉ "Bảng Giá Lắp Đặt" giữ menu con vì mục này không có trang riêng. Menu trong WordPress không bị sửa.

## Tách điều hòa âm trần khỏi treo tường (2026-12-03, chỉ local)

- Sao lưu trước khi sửa: `tienphuc-db-backups/dienmay-truoc-khi-tach-am-tran-treo-tuong-2026-12-03.sql.gz`.
- 20 máy âm trần (8 Daikin FCNQ, 12 Funiki): gỡ khỏi Điều Hòa Treo Tường và mục hãng treo tường, gắn Điều Hòa Thương Mại + Âm trần Cassette (Funiki thêm mục hãng 134). Daikin gỡ thêm mục Áp Trần / Nối Ống Gió gắn nhầm.
- #5792 Mitsubishi Heavy treo tường: chuyển từ mục hãng âm trần (130) sang Treo Tường (26) + Mitsubishi Heavy (169).
- Web thật chưa sửa. Còn lại: vài máy Casper tên "âm trần" đang ở mục Áp Trần, chủ shop cần xác nhận.

## Chuyển 11 máy Casper cassette khỏi Áp Trần (2026-12-03, chỉ local)

- Sao lưu trước khi sửa: `tienphuc-db-backups/dienmay-truoc-khi-chuyen-casper-cassette-2026-12-03.sql.gz`.
- Máy #4792, 4789, 4785, 4784, 4782, 4781, 4777, 4775, 4772, 4771, 4769: gỡ mục Áp Trần (154, 155), gắn Âm trần Cassette (126) + Casper (128). Giữ Điều Hòa Thương Mại (20).
- Chủ shop cần xem: CH-36TL22 (#4789, #3344) và CH-50TL22 (#4792 giá 29.950.000, #3331 giá 37.700.000) đăng trùng; ảnh #4792 ghi "1 chiều"; ảnh CC-18/36/48IS35 in mã FS35.

## Ảnh sản phẩm Đồ Gia Dụng (2026-12-03)

- Ảnh bình nóng lạnh phần lớn là ảnh ngang (1020x680, 1366x910, 480x222); ảnh thu nhỏ vuông 300x300 của WooCommerce cắt mất hai đầu bình.
- `tps_uncropped_product_image()` trong `inc/tps-listing.php`: với sản phẩm thuộc Đồ Gia Dụng có ảnh không vuông (tỉ lệ ngoài 0.87–1.15), thẻ sản phẩm dùng ảnh cỡ `woocommerce_single` không cắt, khung vẫn vuông (object-fit: contain). Ảnh gần vuông giữ ảnh 300x300. File ảnh trong uploads không đổi.
- `router.php` (chỉ máy chủ PHP local, không đưa lên web thật): phục vụ được file có tên tiếng Việt có dấu (ví dụ ảnh "Ảnh-chụp-Màn-hình…" của bình Ariston ANDRIS2 30R).

## Thêm vào giỏ hàng (2026-12-03)

- Nút "Thêm vào giỏ hàng" (thẻ sản phẩm và trang chi tiết) chuyển thẳng sang trang giỏ hàng: lọc `pre_option_woocommerce_cart_redirect_after_add` = yes trong `inc/tps-setup.php`; thiết lập WooCommerce trong DB vẫn là "no". "Mua ngay" vẫn sang trang thanh toán.
- Thông báo trên trang giỏ hàng bỏ nút "Xem giỏ hàng".

## Giỏ hàng so với mẫu (2026-12-03)

- Bước: "Giỏ hàng > Chi tiết thanh toán > Đơn hàng hoàn tất" (gettext trong `inc/tps-cart.php`).
- `tps-cart.css`: cột sản phẩm 56% / cột tổng 44%, tên sản phẩm #333, nút "Tiến hành thanh toán" vuông góc, cao 39px, chữ 15.5px; ảnh thu nhỏ rộng 76px, giữ tỉ lệ (object-fit: contain).
- Không lấy: logo chữ, dòng GPKD và biểu tượng Visa/PayPal/Stripe ở chân trang của mẫu (thông tin riêng của họ; shop chưa nhận các hình thức này).

## Thay ảnh sản phẩm quá nhỏ (2026-12-03, chỉ local)

- Rà ảnh đại diện 883 sản phẩm: 97 ảnh có cạnh dài dưới 400px (62 tivi, 15 điều hòa treo tường, 11 máy giặt…).
- Chủ shop đồng ý lấy ảnh sản phẩm bên dienmaytienphong.com cho máy cùng mã model. Ghép chặt theo mã model được 25 máy; bỏ 2 ảnh không tốt hơn (#4868 ảnh 550x160, #4045 ảnh 300x300). Đã thay 23 ảnh; đã xem từng ảnh, không có logo/chữ Tiên Phong.
- Sao lưu trước khi sửa: `tienphuc-db-backups/dienmay-truoc-khi-thay-anh-2026-12-03.sql.gz`. Danh sách sản phẩm, ảnh cũ, ảnh mới, nguồn: `docs/thay-anh-2026-12-03.json`; bảng so sánh: `docs/thay-anh-2026-12-03-truoc-sau.jpg`. Ảnh cũ vẫn trong thư viện (đổi lại bằng set_post_thumbnail).
- Còn 74 sản phẩm ảnh nhỏ chưa có nguồn (58 tivi đời cũ, 6 Daikin FTKY/FTKF, 4 bình nóng lạnh…): cần ảnh từ trang hãng hoặc shop tự chụp.
- Web thật chưa đổi: cần tải 23 ảnh lên thư viện ảnh web thật và đặt làm ảnh đại diện theo file JSON.
