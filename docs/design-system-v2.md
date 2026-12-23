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

## Ẩn tivi ảnh mờ (2026-12-03, chỉ local)

- 58 tivi có ảnh đại diện dưới 300px (đa số 160x107), đều model 2021–2022 (Sony A80K/A90J/X95J, LG C1/G1/C2/G2, Samsung Q70A/QN85A/AU8000…). Bên Tiên Phong không còn các model này.
- Chủ shop chọn chuyển về nháp (không xóa). Danh sách: `docs/an-tivi-anh-mo-2026-12-03.json`. Sao lưu trước khi sửa: `tienphuc-db-backups/dienmay-truoc-khi-an-tivi-anh-mo-2026-12-03.sql.gz`.
- Tivi đang bán: 195 → 137. Muốn bán lại: thay ảnh lớn rồi Đăng lại trong WP Admin.

## Ảnh tivi cùng kích thước (2026-12-03)

- Ảnh thu nhỏ vuông 300x300 cắt mất hai bên ảnh tivi ngang (ví dụ Sony 85X85K mất chữ BRAVIA), nên các thẻ trong cùng hàng trông lệch nhau.
- `tps_uncropped_product_image()` (inc/tps-listing.php) nay áp cho cả Tivi - Âm Thanh (hàm `tps_is_uncropped_product()`): ảnh không vuông hiện đầy đủ, đặt giữa khung vuông như nhau. File ảnh không đổi.
- Còn khác nhau do bản thân ảnh: một số ảnh Samsung có sẵn khung logo "SAMSUNG QLED" và nền trắng rộng nên tivi trông nhỏ hơn.

## Giá sốc đang diễn ra (2026-12-03)

- Trước: 10 sản phẩm giảm giá mới nhất, gần như toàn điều hòa âm trần Daikin.
- Nay (`tps_home_hot_ids()` trong `inc/tps-home.php`): 4 điều hòa treo tường + 3 máy giặt + 3 tivi đang giảm nhiều nhất (% giảm), còn hàng, có ảnh; xếp xen kẽ điều hòa / máy giặt / tivi. Tự cập nhật khi giá thay đổi.

## Nhập thử sản phẩm từ Greenair (2026-12-03)

- Được phép dùng ảnh và mô tả của greenair.com.vn (chủ shop xác nhận).
- Greenair có 1.211 sản phẩm; ước tính khoảng 218 đã có trên web, khoảng 993 chưa có.
- Thử 20 tủ lạnh (Aqua, LG, Samsung, Sharp) ở dạng **nháp**, mục Tủ Lạnh - Tủ Đông + hãng. Danh sách: `docs/nhap-greenair-thu-2026-12-03.json`.
- Mỗi sản phẩm: tên, mã (`_sku`), giá bán Greenair (giá hãng là giá gốc nếu cao hơn), ảnh tải về thư viện, đặc điểm nổi bật (mô tả ngắn), bài mô tả, bảng thông số (`product_tskt`), bảo hành. Khuyến mãi và cam kết lấy như sản phẩm cũ. Nguồn lưu ở `_tps_source_url`.
- Bỏ các link trỏ về Greenair trong bài. Sao lưu trước: `dienmay-truoc-khi-nhap-greenair-thu-2026-12-03.sql.gz`.

## Bộ lọc danh mục điều hoà giống Tiên Phong (2026-12-04)

- Hai khung riêng: "Thương hiệu" và thanh lọc. Bấm một nút lọc thì mở bảng chọn trải hết chiều ngang khung, các lựa chọn là ô có viền, viết hoa chữ đầu (như Tiên Phong). Mỗi lần chỉ mở một bảng. Không hiện số đếm (để trong `title`).
- Khoảng giá (mọi danh mục): dưới 3tr, 3–5, 5–10, 10–12, 12–15, 15–20, 20–30, 30–50, 50–85, trên 85 triệu.
- Điều hoà: Công Suất; Loại Điều Hòa = 1 chiều / 2 chiều (từ tên, nếu tên không có thì từ nội dung); Kiểu Lắp Đặt (chỉ hiện khi danh mục có nhiều kiểu, ví dụ Điều Hòa Thương Mại); Tiện Ích = Inverter + 12 tiện ích như Tiên Phong.
- Tiện ích đọc từ mô tả ngắn, thông số và bài mô tả bằng từ khoá (`tps_ac_feature_rules()`), lưu tạm 12 giờ (`tps_ac_text_v1`), xoá khi lưu sản phẩm. Không đổi dữ liệu sản phẩm.
- Bộ lọc chỉ có 0–1 lựa chọn thì ẩn.

## Giá điều hoà theo Greenair (2026-12-04)

- 79 điều hoà đang bán (55 mẫu, nhiều mẫu đăng 2 lần) đổi giá bán bằng giá Greenair, so theo mã model. 4 sản phẩm đã bằng giá, giữ nguyên.
- Giá gốc (gạch ngang, web không in ra) giữ mức cao hơn giữa giá gốc cũ và "giá hãng" Greenair; nếu không cao hơn giá mới thì bỏ giá khuyến mãi.
- Danh sách giá cũ/mới: `docs/doi-gia-dieu-hoa-theo-greenair-2026-12-04.json`. Sao lưu: `dienmay-truoc-khi-doi-gia-dieu-hoa-theo-greenair-2026-12-04.sql.gz`.

## Thêm tivi Tiên Phong có mà Tiến Phúc chưa có (2026-12-04)

- Tiên Phong có 477 tivi (lấy qua Store API của họ); trùng 7 mẫu đang bán, 150 mẫu đã có trong bản nháp (Greenair/cũ), 320 mẫu chưa có.
- Nhập 290 tivi (ngày 04/12 đã chuyển sang **Đã đăng**, sao lưu trước: `dienmay-truoc-khi-dang-tivi-tien-phong-2026-12-04.sql.gz`) (30 mẫu bỏ qua vì trùng mã với bản nháp Greenair): tên, mã, giá Tiên Phong, tối đa 6 ảnh (ảnh sản phẩm, không logo Tiên Phong), danh mục Tivi + hãng. Tạo Tivi Aqua, Tivi Asher, Tivi Falcon.
- **Không chép** mô tả/mô tả ngắn của Tiên Phong (chưa có quyền dùng nội dung viết của họ) — bài viết của họ không dùng.
- Ngày 04/12: 286/290 tivi đã có bảng thông số (`product_tskt`, chia nhóm bằng dòng `th`), mô tả ngắn "Tính năng nổi bật" và bài giới thiệu (Tổng quan / Hình ảnh / Âm thanh / Tiện ích và kết nối). Thông số là dữ kiện lấy từ trang Tiên Phong; câu chữ viết mới từ thông số. Chỉ ghi vào ô đang trống. 4 tivi Tiên Phong không đăng thông số: 65UN7400PTA, KD-65X80J/S, 98C755, 65C715. Sao lưu: `dienmay-truoc-khi-them-thong-so-tivi-tien-phong-2026-12-04.sql.gz`.
- Cùng ngày, sửa cách đọc thông số rồi ghi lại cho các tivi (chỉ ghi đè ô vẫn còn đúng nội dung lần trước đã ghi): bỏ dấu ":" thừa ở đầu giá trị; tên dòng bị cắt đôi ("Tiện ích" + "thông minh khác…" → "Tiện ích thông minh khác"); bỏ chữ lặp kiểu "USB – A USB"; tách các mục bị viết liền ("AirPlay 2Chromecast" → "AirPlay 2, Chromecast"). Những dòng gốc viết liền không có dấu ngăn thì giữ nguyên. Sao lưu: `dienmay-truoc-khi-sua-thong-so-tivi-tien-phong-2026-12-04.sql.gz`.
- Danh sách: `docs/them-tivi-tien-phong-2026-12-04.json`. Sao lưu: `dienmay-truoc-khi-them-tivi-tien-phong-2026-12-04.sql.gz`.

## Thêm tủ lạnh Tiên Phong có mà Tiến Phúc chưa có (2026-12-04)

- Tiên Phong có 486 tủ lạnh (danh mục Tủ lạnh, lấy qua Store API của họ); so theo mã model: 56 mẫu Tiến Phúc đang bán, 202 mẫu đã có trong bản nháp Greenair, 228 mẫu chưa có.
- Nhập 228 tủ ở dạng **nháp** vào Tủ Lạnh - Tủ Đông + mục hãng: tên, mã model (lấy mã đầy đủ trong tên khi mã của Tiên Phong bị cắt, ví dụ NR-XZ550HGWV), giá Tiên Phong, tối đa 6 ảnh (948 ảnh; đã xem hết, không có logo/chữ Tiên Phong). Tủ đông Toshiba GR-RC470CM không có giá bên Tiên Phong nên để trống giá.
- Tạo 10 mục hãng mới dưới Tủ Lạnh - Tủ Đông: Liebherr #288, Miele #289, Klarstein #290, Malloca #291, Teka #292, Electrolux #293, Bosch #294, Kaff #295, Hafele #296, Beko #297. Thêm Liebherr, Miele, Kaff, Teka, Malloca, Klarstein vào `tps_list_brands()` (`inc/tps-listing.php`).
- 198/228 tủ có bảng thông số (`product_tskt`, chia nhóm bằng dòng `th`), mô tả ngắn "Tính năng nổi bật" và bài giới thiệu (Tổng quan / Làm lạnh và bảo quản / Tiết kiệm điện / Tiện ích / Thiết kế và kích thước). Thông số là dữ kiện lấy từ trang Tiên Phong; câu chữ viết mới từ thông số, **không chép** bài viết của Tiên Phong. 30 tủ Tiên Phong không đăng thông số nên chỉ có tên, giá, ảnh. Bảo hành (`product_baohanh`) lấy theo dòng "Bảo hành" trong thông số (91 tủ); tủ không ghi thì để trống.
- Đã xem thử trên web (đăng tạm #18429 rồi trả về nháp).
- **Đã đăng cả 228 tủ ngày 04/12/2026** trên web local (chỉ đăng bản nháp có `_tps_source_url` khớp danh sách). Tủ Lạnh - Tủ Đông từ 159 lên 387 sản phẩm đang bán; bộ lọc 10 hãng mới ra đúng số tủ, sắp xếp theo giá chạy đúng, cả 228 trang sản phẩm đều mở được. Tủ đông Toshiba GR-RC470CM không có giá nên hiện "Liên hệ". **Chưa đưa lên web thật.**
- Danh sách: `docs/them-tu-lanh-tien-phong-2026-12-04.json`. Báo cáo: `docs/bao-cao-them-tu-lanh-tien-phong-2026-12-04.xlsx` (có link xem từng tủ trên web local). Sao lưu: `dienmay-truoc-khi-them-tu-lanh-tien-phong-2026-12-04.sql.gz` (trước khi nhập), `dienmay-truoc-khi-them-thong-so-tu-lanh-tien-phong-2026-12-04.sql.gz` (trước khi ghi thông số), `dienmay-truoc-khi-dang-tu-lanh-tien-phong-2026-12-04.sql.gz` (trước khi đăng).

## So sánh máy giặt và thêm 16 máy giặt Aqua từ Tiên Phong (2026-12-04)

- So sánh toàn bộ máy giặt (372) và máy sấy quần áo (74) của Tiên Phong với Tiến Phúc theo mã model: 93 đang bán, 131 có trong nháp Greenair, 4 có mẫu cùng dòng khác đời, 218 chưa có. Báo cáo: `docs/so-sanh-may-giat-tien-phong-2026-12-04.xlsx` (chỉ so sánh, không sửa giá). Tiên Phong ghi mã không thống nhất (cắt mã, thêm dấu cách), nên số "chưa có" thực tế có thể thấp hơn một chút.
- Riêng máy giặt Aqua (48 mẫu): 15 đang bán (giá khớp), 15 nháp Greenair, 18 không khớp mã; kiểm tra tay thì AQW-DR150UGT PS là mẫu Tiên Phong đăng trùng (đã có nháp #9595), AQD-DW1100J.BK có thể là AQD-DDW1100J.BK (nháp #8330).
- Đã thêm **16 máy giặt Aqua ở dạng nháp** (#19601–#19681) vào Máy Giặt - Máy Sấy > Aqua: tên, mã đầy đủ, giá Tiên Phong, 71 ảnh (đã xem, chỉ có ảnh của hãng, không có logo Tiên Phong), khuyến mãi và cam kết lấy theo máy giặt Aqua đang bán (#5622). Cả 16 có bảng thông số, "Tính năng nổi bật" và bài giới thiệu viết mới từ thông số (Tổng quan / Giặt sạch / Động cơ và tiết kiệm điện / Tiện ích / Thiết kế và kích thước); bảo hành điền cho 6 máy có ghi. Đã xem thử #19618 trên web rồi trả về nháp.
- **Đã đăng cả 16 máy ngày 04/12/2026** trên web local. Máy Giặt - Máy Sấy từ 98 lên 114 sản phẩm đang bán, lọc hãng Aqua từ 18 lên 34 máy; cả 16 trang sản phẩm đều mở được. **Chưa đưa lên web thật.**
- Danh sách: `docs/them-may-giat-aqua-tien-phong-2026-12-04.json`. Sao lưu: `dienmay-truoc-khi-them-may-giat-aqua-tien-phong-2026-12-04.sql.gz` (trước khi thêm), `dienmay-truoc-khi-dang-may-giat-aqua-tien-phong-2026-12-04.sql.gz` (trước khi đăng).

## Đăng 902 sản phẩm Greenair (2026-12-04, chỉ local)

- Trước khi đăng đã rà 903 bản nháp Greenair đủ điều kiện và làm sạch 438 bài (bài viết, mô tả ngắn, bảng thông số `product_tskt`):
  - Bỏ mục quảng cáo của Greenair ("Ưu đãi khi mua hàng tại Điện máy Green Air", "Nhận ưu đãi…", "GreenAir Việt Nam cam kết", "Mua … tại Green Air"), hotline 024.999.55.888 và 024 2283 3377, fanpage, địa chỉ cửa hàng Greenair. Câu nhắc Greenair nằm giữa đoạn giới thiệu thì chỉ bỏ câu đó.
  - Bỏ lời mời mua của cửa hàng khác còn sót trong bài (Siêu thị Điện máy HC, Điện máy - Nội thất Chợ Lớn, Sandienmayonline), dòng "Địa điểm bảo hành: GreenAir / Nguyễn Kim" trong thông số và câu "Mua ngay … tại đây!" (link đã mất).
  - Bỏ 209 ảnh hỏng (ảnh thư viện Greenair không tải về được), 15 ảnh lấy thẳng từ web khác, 14 video hỏng hoặc của kênh Điện máy XANH. Giữ video YouTube của hãng.
  - 28 bài lưu chữ tiếng Việt dạng tổ hợp (NFD) được chuẩn hóa về NFC để ô tìm kiếm tìm thấy. 29 bảng thông số chỉ gồm ảnh hỏng hoặc thẻ rỗng thì để trống (trang sản phẩm tự ẩn khung thông số).
- Đăng 902 bản (chỉ bản nháp có `_tps_source_url` khớp danh sách). Giữ nháp #7307 (không còn thông số lẫn bài viết). Đổi đường dẫn #6802 bỏ đuôi "-thu" còn từ lần nhập thử.
- Sản phẩm đang bán từ 1.359 lên 2.261. 902 sản phẩm mới: Tủ Lạnh - Tủ Đông 318, Tivi - Âm Thanh 214, Máy Giặt - Máy Sấy 142, Đồ Gia Dụng 95, Thiết bị bếp 91, Máy Lọc Không Khí 23, Điều Hòa Treo Tường 19.
- Kiểm tra: slug không trống, không trùng; đủ dòng `wc_product_meta_lookup`, giá, ảnh đại diện; 902/902 trang sản phẩm đã kiểm (curl) mở được (200), 0 lỗi. #7307 được đăng sau, ngày 05/12, khi đã có bài viết và giá; 26 bản nháp Greenair còn lại (24 chưa có giá, 2 trùng mã) vẫn để nháp. Bộ lọc hãng ra đúng số (ví dụ Tủ lạnh: Hòa Phát 43, Sanaky 79; Tivi: Sony 80).
- Không có hãng nào thiếu trong `tps_list_brands()`. 10 sản phẩm không hiện khi lọc hãng vì tên: 6 tủ mát viết "Hoà Phát" (danh sách là "Hòa Phát"), 2 tủ lạnh chỉ ghi "Mitsubishi", #10045 máy hút mùi Bosch không ghi hãng, #10272 ghi "JG" thay vì "Junger".
- Danh sách: `docs/dang-greenair-2026-12-04.json`. Báo cáo: `docs/bao-cao-dang-greenair-2026-12-04.xlsx`; nháp còn lại: `docs/san-pham-chua-dang-2026-12-04.xlsx` (998). Sao lưu: `dienmay-truoc-khi-dang-greenair-2026-12-04.sql.gz` (22:32, có trước khi tạo danh mục Thiết bị bếp lúc 22:33). **Chưa đưa lên web thật.**

## Danh mục Thiết bị bếp và 2.604 thiết bị bếp từ Tiên Phong (2026-12-04/05, chỉ local)

- Danh mục gốc mới **Thiết bị bếp** (`thiet-bi-bep`), đứng sau Đồ Gia Dụng trong menu "Danh mục". Chuyển sang đây 4 nhóm cũ của Đồ Gia Dụng (Bếp Điện Từ, Máy Rửa Bát, Lò Nướng - Lò Vi Sóng, Máy Hút Mùi) cùng sản phẩm. Thêm 2 nhóm mới: Chậu Rửa (`chau-rua`), Vòi Rửa (`voi-rua`), và danh mục hãng trong từng nhóm (slug `<hãng>-<nhóm>`).
- `inc/tps-listing.php`: hồ sơ lọc `kitchen` cho Thiết bị bếp, gồm Khoảng Giá và Loại Sản Phẩm (theo nhóm con, `tps_kitchen_groups()`). Thêm các hãng bếp vào `tps_list_brands()` (Canzy, Eurosun, Faster, Konox, GrandX, Kocher, Fandi, Eurogold…). Ảnh sản phẩm bếp không bị cắt (`tps_is_uncropped_product`).
- Lấy 7 nhóm trong mục "Thiết bị bếp" của Tiên Phong (2.685 mẫu). 79 mẫu đã có trên web theo mã model: không nhập lại. Bỏ 2 mẫu xếp nhầm (máy hút bụi, máy giặt). Thêm 2.604 **bản nháp** (`_tps_batch` = `bep-tien-phong-2026-12-04`): tên đã chuẩn hoá (chữ hoa, tên hãng), mã, giá Tiên Phong, tối đa 4 ảnh, nhóm và hãng. 2.436 mẫu có bảng thông số. Mô tả ngắn và bài giới thiệu được viết từ thông số, không chép văn Tiên Phong. Bỏ các dòng thông số nhắc tên cửa hàng hoặc số điện thoại.
- Báo cáo: `docs/them-thiet-bi-bep-tien-phong-2026-12-05.xlsx`. Danh sách: `docs/them-thiet-bi-bep-tien-phong-2026-12-05.json`. Sao lưu: `dienmay-truoc-khi-them-danh-muc-thiet-bi-bep-2026-12-04.sql.gz`, `dienmay-truoc-khi-nhap-thiet-bi-bep-tien-phong-2026-12-04.sql.gz`. **Chưa đưa lên web thật.**
- 2026-12-05: **đã đăng** cả 2.604 bản (chỉ bản nháp có `_tps_source_url` khớp danh sách nhập), 0 lỗi. Số mẫu đang bán trong Thiết bị bếp: Bếp Điện Từ 842, Máy Hút Mùi 713, Chậu Rửa 349, Máy Rửa Bát 292, Vòi Rửa 257, Lò Nướng - Lò Vi Sóng 242. Báo cáo đã cập nhật: thêm cột link xem trên web. Sao lưu trước khi đăng: `dienmay-truoc-khi-dang-thiet-bi-bep-2026-12-05.sql.gz`. **Chưa đưa lên web thật.**
- 2026-12-05: menu "Thiết bị bếp" trỏ link ngắn `/thiet-bi-bep/` (woo-permalink-manager bỏ phần `danh-muc-san-pham`) nhưng bị chuyển về trang chủ vì bảng đường dẫn (`rewrite_rules`) chưa có danh mục mới. Đã làm mới bảng (`flush_rewrite_rules`); 198 link danh mục bếp (nhóm + hãng) đều mở được. **Khi đưa lên web thật: vào Cài đặt → Đường dẫn tĩnh, bấm Lưu một lần để làm mới bảng này.**
- 2026-12-05: menu "Danh mục sản phẩm" có **menu con 2 cấp cho Thiết bị bếp** (như Tiên Phong): Bếp từ, Máy hút mùi, Máy rửa bát, Lò vi sóng, Lò nướng, Chậu rửa, Vòi rửa (7 mục con của mục #19688 trong menu "Danh mục"; sửa ở Giao diện → Menu). Lò vi sóng và Lò nướng chung danh mục `lo-nuong-lo-vi-song`, nên 2 mục này là link tự tạo (`/lo-nuong-lo-vi-song/?loai=lo-vi-song`, `?loai=lo-nuong`, đường dẫn tương đối để chạy được trên cả web thật).
  - `inc/tps-header.php` `tps_catnav_flat_items()`: chỉ bỏ mục shortcode `[e_menu]` (menu lớn cũ, kiểu `gs_sim`) dưới các danh mục có trang riêng; link thường thêm dưới một danh mục được giữ và hiện thành khung bên phải (CSS sẵn có `.tps-cats__list > .menu-item > .sub-menu`). Trên điện thoại, mục có nút mở để xem 7 mục con.
  - `inc/tps-listing.php`: bộ lọc "Loại Sản Phẩm" của Thiết bị bếp tách Lò vi sóng (tên bắt đầu "lò vi sóng", 120 mẫu) và Lò nướng (còn lại: lò nướng, lò hấp nướng, nồi/lò chiên nướng, 122 mẫu).
  - Sao lưu: `dienmay-truoc-khi-them-menu-con-thiet-bi-bep-2026-12-05.sql.gz`.
- 2026-12-05: **mọi mục của menu "Danh mục sản phẩm" đều có menu con 2 cấp** như Thiết bị bếp (thêm 62 mục con trong menu "Danh mục", chỉ dữ liệu, không sửa code). Theo kiểu Tiên Phong: mỗi danh mục liệt kê hãng hoặc loại đang có hàng, nhiều sản phẩm xếp trước, tối đa 12 dòng.
  - Tivi – Âm Thanh: 12 hãng (Tivi Samsung… Tivi FFalcon). Điều Hòa Treo Tường: 11 hãng. Máy Giặt – Máy Sấy: 11 hãng "Máy giặt …" + "Máy sấy quần áo" (`/shop/?nhom=may-say`). Tủ Lạnh – Tủ Đông: 10 hãng "Tủ lạnh …" + "Tủ đông", "Tủ mát" (`/shop/?nhom=tu-dong|tu-mat`); không đưa vào menu: Hisense, Kaff, Casper, Bosch, Beko, Liebherr, Hafele, Teka, Malloca, Miele, Klarstein (tủ lạnh), Sanaky, Hòa Phát (tủ đông/tủ mát, có trong trang Tủ đông/Tủ mát). Máy Lọc Không Khí: 4 hãng. Máy Lọc Nước: Karofi, Kangaroo, "Cây nước nóng lạnh Sumikura". Điều Hòa Thương Mại: âm trần, tủ đứng, áp trần, nối ống gió (Multi chưa có hàng). Đồ Gia Dụng: Bình nóng lạnh, Quạt điện, Máy hút ẩm, "Robot hút bụi" (danh mục Máy Hút Bụi chỉ có robot).
  - Mục trỏ tới danh mục mà tên trùng tên danh mục thì WordPress lưu tên trống và tự lấy tên danh mục (đổi tên danh mục là menu đổi theo).
  - Các mục shortcode `[e_menu]` cũ vẫn còn trong menu nhưng bị ẩn (`tps_catnav_flat_items`).
  - Script: `add_all_menu.php` (scratchpad). Sao lưu: `dienmay-truoc-khi-them-menu-con-tat-ca-2026-12-05.sql.gz`.
- 2026-12-05: trang danh mục con của Tủ Lạnh - Tủ Đông (trang hãng: Aqua, LG, Sanaky…) **không hiện tiêu đề lớn** (tên danh mục chỉ là tên hãng). `inc/tps-listing.php` `tps_list_hide_title()`: thẻ H1 vẫn có nhưng mang lớp `screen-reader-text` (công cụ tìm kiếm và trình đọc màn hình vẫn đọc được). Đường dẫn "Trang chủ / Tủ Lạnh - Tủ Đông / Aqua" giữ nguyên. Các nhóm khác không đổi.
- 2026-12-05: ẩn tiêu đề lớn như trên, mở rộng cho các trang hãng của Máy Giặt - Máy Sấy, Máy Lọc Không Khí, Máy Lọc Nước (cùng `tps_list_hide_title()`). Trang chung của các nhóm và các nhóm khác (Tivi, Điều hòa, Thiết bị bếp…) vẫn hiện tiêu đề.
- 2026-12-05: trên cùng các trang hãng đó (tủ lạnh, máy giặt, máy lọc không khí, máy lọc nước) **ẩn luôn ô "Thương hiệu"** (chỉ có một ô hãng). `tps_list_filters()` bỏ ô khi `tps_list_hide_title()` đúng; bộ lọc Khoảng Giá, Dung Tích, Loại… vẫn giữ.
- 2026-12-05: **ô "Thương hiệu" ẩn trên mọi trang hãng** (Tivi Samsung, Điều hòa Daikin, Bosch trong Lò nướng…) và mọi trang chỉ có một hãng: `tps_list_is_brand_page()` (danh mục con có tên chứa một hãng trong `tps_list_brands()`) hoặc danh sách hãng dưới 2. Trang chung và trang loại (Tủ Lạnh - Tủ Đông, Bếp Điện Từ, Điều Hòa Tủ Đứng…) vẫn có ô. Kiểm 302 trang danh mục Tivi/Điều hòa/Thiết bị bếp/Đồ gia dụng: 285 ẩn, 17 trang loại còn ô.
  - Sản phẩm xếp nhầm hãng (chưa sửa): Tivi Samsung có #18357 (Sony), #18411 (LG); Tivi LG có #779 (Sony), #16699, #16828, #16850 (TCL); Tivi TCL có #17029 (Toshiba); Điều hòa tủ đứng Mitsubishi Heavy có #3495 (Mitsubishi Electric).
- 2026-12-05: **menu cấp 2 của Thiết bị bếp làm lại theo Tiên Phong.** Chữ và thứ tự 7 mục đã giống, nhưng "Lò vi sóng" và "Lò nướng" cùng mở trang "Lò Nướng - Lò Vi Sóng". Giờ mỗi mục có danh mục riêng như Tiên Phong:
  - **Lò Vi Sóng** (`lo-vi-song`, danh mục mới, 120 mẫu, 22 hãng) và **Lò Nướng** (`lo-nuong`, chính là #237 "Lò Nướng - Lò Vi Sóng" đổi tên, 122 mẫu, 24 hãng). Chia theo tên: tên bắt đầu "Lò vi sóng" là lò vi sóng, còn lại (kể cả lò nướng kết hợp vi sóng, lò hấp nướng) là lò nướng. Không theo danh sách của Tiên Phong vì bên đó xếp nhầm vài mẫu. Danh mục hãng con đổi slug thành `<hãng>-lo-vi-song` / `<hãng>-lo-nuong`.
  - "Bếp Điện Từ" (#228) đổi tên thành **Bếp Từ** cho khớp menu; slug `bep-dien-tu` giữ nguyên.
  - Mục menu #29301 / #29302 trỏ thẳng vào 2 danh mục (`/lo-vi-song/`, `/lo-nuong/`), không còn là link tự tạo.
  - `inc/tps-listing.php`: bộ lọc "Loại Sản Phẩm" đọc thẳng 7 danh mục con trong `tps_kitchen_groups()`. `tps_kitchen_old_oven_redirect()` chuyển 301 link cũ `/lo-nuong-lo-vi-song/` sang `/lo-nuong/` (có `?loai=lo-vi-song` thì sang `/lo-vi-song/`); chạy ở hook `wp` trước Rank Math, vì Rank Math đưa mọi link không tồn tại về trang chủ.
  - Sao lưu: `dienmay-truoc-khi-tach-lo-vi-song-lo-nuong-2026-12-05.sql.gz`. **Khi đưa lên web thật:** chuyển cùng dữ liệu, rồi vào Cài đặt → Đường dẫn tĩnh bấm Lưu một lần.
- 2026-12-05 — Menu "Danh mục sản phẩm" (máy tính): khi rê chuột chéo từ "Thiết bị bếp" lên "Bếp từ", chuột đi qua các dòng khác nên menu con đổi sang Máy giặt…, bấm thành "Máy giặt Aqua". `assets/js/tps-catnav.js` (nạp trong `inc/tps-header.php`, `tps_catnav_enqueue()`) giữ menu con đang mở khi chuột đang đi về phía nó; dừng trên dòng khác 0,3 giây thì mới đổi. CSS: dòng mở là `.is-open` trong `.tps-cats__list--aim` (cuối `tps-header.css`), không còn theo `:hover`. Không có JS thì menu vẫn chạy theo `:hover` như cũ.
- 2026-12-05 — Logo hãng đồ bếp: thêm 49 tệp `assets/images/brands/<slug>.png` (Bosch, Electrolux, Kaff, Teka, Hafele, Canzy, Junger, Malloca…; cả Comfee, Ferroli, Philips, Beko, Whirlpool, Xiaomi). Lấy logo hãng ở ô thương hiệu trang bếp của Tiên Phong, bỏ nền trắng, cắt sát, PNG trong suốt; không có dấu Tiên Phong. Còn hiện chữ vì chưa có logo: Fandi, Forci, Habibullet, Joyoung, Kipor, Klarstein, Miele, Rudiger, Siemens, Nobinox (thêm tệp đúng slug là tự hiện).
- 2026-12-05 — Trang Bếp Từ (`/bep-dien-tu/`, menu Thiết bị bếp → Bếp từ) không hiện ô "Thương hiệu" theo yêu cầu shop: `tps_list_no_brand_grid()` trong `inc/tps-listing.php`. Muốn ẩn thêm ở trang khác thì thêm slug vào danh sách trong hàm đó.
- 2026-12-05 — Mở rộng: cả 7 trang bếp của menu (Bếp từ, Máy hút mùi, Máy rửa bát, Lò vi sóng, Lò nướng, Chậu rửa, Vòi rửa) không hiện ô "Thương hiệu"; `tps_list_no_brand_grid()` dùng `tps_kitchen_groups()`. Trang gốc Thiết bị bếp vẫn có ô thương hiệu.
- 2026-12-05 — Logo Tiến Phúc ở cột "Thông tin liên hệ" (chân trang) nền trong suốt: `assets/images/logo-tien-phuc.png` (214×210, cắt từ bản PNG trong suốt của logo), `inc/tps-footer.php` dùng tệp này; bỏ ô nền trắng trong `tps-footer.css` (chỉ còn ở `.tps-footer__logo--boxed`, khi theme thiếu tệp và phải dùng logo JPG nền trắng).
- 2026-12-05 — Banner trang chủ mùa Noel và năm mới: từ 1/12 đến 31/1 (giờ shop) `tps_home_brand_slide()` thêm lớp `tps-hero__brand--festive`. Nền đỏ, tuyết rơi, dây trang trí và quả châu treo (CSS thuần, không có ảnh). Chữ: "<tên shop> kính chúc quý khách", "Giáng sinh an lành", "Chúc mừng năm mới <năm>" (tháng 12 lấy năm sau). Hết mùa thì tự về banner "Bảo hành lắp đặt 6 tháng". Bật hoặc tắt sớm bằng filter `tps_hero_festive_year` (trả 0 để tắt). Màn hình hẹp và điện thoại ẩn bớt quả châu đè lên chữ; người dùng bật "giảm chuyển động" thì tuyết và quả châu đứng yên.

## Thanh toán và đơn hàng hoàn tất (2026-12-05)

- Trang thanh toán và "Đơn hàng hoàn tất" dùng chung khung với giỏ hàng: đầu trang chỉ logo, các bước, hộp trắng, chân trang ngắn (`tps_is_cart_page()` gồm cả `is_checkout()`).
- Form ngắn theo kịch bản: Họ và tên, Số điện thoại, Email (không bắt buộc), Địa chỉ nhận hàng, Ghi chú. Quốc gia gửi ẩn là VN; bỏ họ, công ty, địa chỉ 2, thành phố, tỉnh, mã bưu chính (`tps_checkout_fields()` trong `inc/tps-cart.php`).
- Chữ tiếng Việt cho form, thông báo lỗi ("Vui lòng nhập …"), nút "Đặt hàng", trang hoàn tất; tiêu đề tab "Thanh toán" / "Đặt hàng thành công". Trên điện thoại ô "Cảm ơn quý khách" lên đầu.
- Lỗi đơn có 82 dòng "Dummy Product": bảng `woocommerce_order_items` của web thật có 82 dòng mẫu với order_id = 0 (có vẻ do bản xem trước email của WooCommerce mới tạo ra). WooCommerce 7.4.1 trên local gắn chúng vào đơn mới đầu tiên (#29367). Đã sao lưu rồi xóa 82 dòng trên local. Theo dữ liệu đơn, web thật chạy WooCommerce 10.1.4 nên đơn thật không bị (các đơn từ 09/2025 đều đúng 1–2 sản phẩm); local nên cập nhật WooCommerce cho giống web thật.
- Đã đặt đơn thử #29368 trên local (dữ liệu giả, không email), hiện đúng, rồi chuyển vào thùng rác.
- Cùng ngày: WooCommerce trên local được cập nhật 7.4.1 → 10.1.4 cho giống web thật (gói từ downloads.wordpress.org, khớp checksum). Bản cũ để ở `tienphuc-db-backups/woocommerce-7.4.1-cu-2026-12-05/`. Đặt đơn thử lại (#29370, đã chuyển vào thùng rác): form, lỗi, trang hoàn tất đúng; WooCommerce 10 hiện thêm khối "Thông tin người nhận".

## Một số điện thoại cho mọi chỗ (2026-12-05, chỉ local)

- Chủ shop yêu cầu: mọi chỗ trên web dùng **0981563126** (hiện "0981.563.126"), có link gọi và Zalo.
- Đã đổi trong DB: khối chân trang #164 ("Tư vấn bán hàng" trước là 0866061168 - 0981593126 - 0384133168, nay là 0981.563.126 với link Gọi và Zalo; "Khiếu nại" trước là 098.594.8021); các trang Chính sách bảo mật #3 (085.34.31.333), Chính sách bảo hành #348, Chính sách vận chuyển #350, Hướng dẫn đặt hàng #806, Hình thức thanh toán #808, Chính sách đổi trả hàng #812 (098.594.8021, nay là link `tel:`); mô tả mục menu Tivi - Âm Thanh #3486. Xoá 9 transient còn giữ số cũ. Trước và sau từng bài: `docs/doi-so-dien-thoai-2026-12-05.json`. Sao lưu: `dienmay-truoc-khi-doi-so-dien-thoai-2026-12-05.sql.gz`.
- Theme: `tps_phone_extra()` hiện "0981.563.126" cho giống header; `tps-footer.css` gạch chân link gọi/Zalo trong khối liên hệ chân trang. Nút Zalo/gọi nổi, header, trang sản phẩm vốn đã dùng số này (`pzf_phone`, `pzf_zalo`, `topbar_right`).
- Rà lại trang chủ, giỏ hàng, danh mục, trang sản phẩm, các trang chính sách: chỉ còn 0981563126 và mã số doanh nghiệp 0109534899. **Web thật chưa đổi**: cần sửa cùng các bài trên (hoặc chạy lại theo file JSON).

## Thêm 38 máy giặt, máy sấy Samsung từ Tiên Phong (2026-12-05, chỉ local)

- Lấy lại máy giặt (372) và máy sấy (89) của Tiên Phong qua Store API; Samsung có 70 mẫu (63 trong Máy giặt, gồm 3 tủ AirDresser; 7 máy sấy). So theo mã model: 32 Tiến Phúc đã bán, 3 chỉ khác mã màu (WA14CG5886BD, WW12CGP44DSH, WW10TP44DSH), 35 chưa có.
- Thêm và **đăng** 38 mẫu (3 khác màu + 35 chưa có), #29371–#29624, vào Máy Giặt - Máy Sấy > Samsung (#214), `_tps_batch` = `samsung-mg-tien-phong-2026-12-05`: tên và giá Tiên Phong, mã đầy đủ, 222 ảnh (đã xem hết: ảnh của hãng, không có logo Tiên Phong; ảnh 300px của 5 mẫu dời xuống cuối), khuyến mãi và cam kết như máy giặt Aqua #5622.
- 37/38 có bảng thông số (DV10BB9440GB bên Tiên Phong chỉ ghi một dòng). "Tính năng nổi bật" và bài giới thiệu viết mới từ thông số, không chép văn Tiên Phong; máy sấy và tủ AirDresser có câu chữ riêng (`ss_specs.py`). Bảo hành điền cho 7 mẫu có ghi.
- Lọc hãng Samsung trong Máy Giặt - Máy Sấy từ 33 lên 71; cả 38 trang sản phẩm mở được (200).
- Danh sách: `docs/them-may-giat-samsung-tien-phong-2026-12-05.json`. Sao lưu trước khi nhập: `dienmay-truoc-khi-them-may-giat-samsung-tien-phong-2026-12-05.sql.gz`. **Chưa đưa lên web thật.**

## Điều hòa Funiki so với Greenair (2026-12-05, chỉ local)

- Greenair bán 24 mẫu điều hòa treo tường Funiki (âm trần, tủ đứng Funiki của họ trống); Tiến Phúc có đủ 24 mẫu.
- Đổi giá theo Greenair: HIC12TMU (#1174, #4819) và HIC12TMM-6 (#7153) từ 5.860.000 lên 5.950.000 (giá gốc giữ nguyên).
- 16 mẫu dòng TMU bị đăng 2 lần: chuyển 16 bản #48xx (1 ảnh dùng chung, không có "Tính năng nổi bật", thông số ngắn) về **nháp**, giữ bản #11xx đầy đủ. Danh mục Điều hòa Funiki (`/dieu-hoa-mitsubishi-electric/`, slug cũ) từ 42 còn 26 sản phẩm.
- Thêm 16 chuyển hướng 301 trong Rank Math → Chuyển hướng: link cũ của bản #48xx sang bản được giữ (trước đó link cũ về trang chủ).
- Danh sách: `docs/sua-dieu-hoa-funiki-2026-12-05.json`. Sao lưu: `dienmay-truoc-khi-sua-dieu-hoa-funiki-2026-12-05.sql.gz`. **Chưa đưa lên web thật.**

## Điều hòa treo tường: thêm 82 mẫu Greenair còn thiếu (2026-12-05, chỉ local)

- Greenair có 152 điều hòa treo tường (12 hãng). So theo mã model: 70 mẫu Tiến Phúc đã đăng; 81 mẫu chỉ có **bản nháp trống** (tạo ngày 03/12, không ảnh, không bài, không thông số); 1 mẫu chưa có (Casper MC-12IS33).
- Điền dữ liệu Greenair vào 81 bản nháp đó (không tạo bản trùng) và tạo mới #30008 MC-12IS33: tên, mã, giá Greenair (giá hãng làm giá gốc nếu cao hơn), tối đa 8 ảnh (405 ảnh, đã xem: ảnh sản phẩm/ảnh hãng, không logo Greenair), "Tính năng nổi bật", bài viết, bảng thông số, bảo hành; khuyến mãi và cam kết lấy như #7153. Nguồn `_tps_source_url`, lô `_tps_batch` = `dieu-hoa-greenair-2026-12-05`.
- Làm sạch bài như lần đăng Greenair trước (32 bài): bỏ câu/mục quảng cáo Greenair, hotline, ảnh hỏng thư viện Greenair, 1 ảnh lấy từ web khác.
- 10 mẫu Greenair không có bảng thông số, 11 mẫu gần như không có bài viết: giữ như vậy.
- Tạo danh mục **Điều hòa Nagakawa** #495 và **Điều hòa AUX** #496 dưới Điều Hòa Treo Tường; đã làm mới bảng đường dẫn (`flush_rewrite_rules`). **Khi đưa lên web thật: Cài đặt → Đường dẫn tĩnh → Lưu.**
- Đã đăng cả 82; Điều Hòa Treo Tường từ 172 lên 254 sản phẩm đang bán; cả 152 mẫu Greenair đều có trên web. Cả 82 trang mở được.
- Danh sách: `docs/them-dieu-hoa-treo-tuong-greenair-2026-12-05.json`. Sao lưu: `dienmay-truoc-khi-nhap-dieu-hoa-treo-tuong-greenair-2026-12-05.sql.gz`, `dienmay-truoc-khi-dang-dieu-hoa-treo-tuong-greenair-2026-12-05.sql.gz`. **Chưa đưa lên web thật.**

## Máy giặt, máy sấy: thêm 169 mẫu Tiên Phong còn thiếu (2026-12-05, chỉ local)

- So sánh Máy Giặt - Máy Sấy (#25) với 453 mẫu Tiên Phong (máy giặt, máy sấy quần áo, tủ chăm sóc quần áo, tủ sấy): 169 mẫu chưa có, đã thêm và đăng (lô `mg-tien-phong-2026-12-05`). Bỏ qua 2 máy sấy giày FujiHome SD128, SD68.
- Mô tả và tính năng nổi bật viết lại từ thông số, không chép văn Tiên Phong. 158/169 có bảng thông số; 11 mẫu Tiên Phong không có bảng. Ảnh đã kiểm, không có logo Tiên Phong.
- Đăng thêm 2 nháp Toshiba TD-H80SEV (SK) #9674, (WK) #10996 (hai màu).
- 13 danh mục hãng mới #497–#509 (Roborock, Miele, Bosch, Midea, Mabe, Kaff, Lumias, TCL, Sowun, Sunhouse, Tiross, Speed Queen, Elmich); thêm Lumias, Mabe, Roborock, Speed Queen, Elmich vào `tps_list_brands()` trong `inc/tps-listing.php`. **Khi đưa lên web thật: Cài đặt → Đường dẫn tĩnh → Lưu.**
- Máy Giặt - Máy Sấy từ 306 lên 477 sản phẩm đang bán. Danh sách: `docs/them-may-giat-tien-phong-2026-12-05.json`. Sao lưu: `dienmay-truoc-khi-them-may-giat-tien-phong-2026-12-05.sql.gz`, `dienmay-truoc-khi-dang-may-giat-tien-phong-2026-12-05.sql.gz`. **Chưa đưa lên web thật.**

## Tủ lạnh, tủ đông: thêm 563 mẫu Tiên Phong còn thiếu (2026-12-05, chỉ local)

- So sánh Tủ Lạnh - Tủ Đông (#24) với 1.179 mẫu Tiên Phong (tủ lạnh, tủ đông, tủ mát, tủ rượu): thêm và đăng 563 mẫu (lô `tl-tien-phong-2026-12-05`) — 414 tủ đông, 118 tủ mát, 30 tủ rượu, 1 tủ lạnh. Bỏ qua Darling DL-2800A (không có ảnh) và các bản trùng trong Tiên Phong.
- Mô tả viết lại từ thông số, không chép văn Tiên Phong. 472/563 có bảng thông số; 91 mẫu Tiên Phong không có bảng. 2.456 ảnh đã xem, không có logo Tiên Phong.
- Đăng thêm 10 nháp tủ lạnh Aqua khác màu (#6951, #8506, #6966, #8185, #6935, #9643, #10371, #10612, #8186, #8350) sau khi dọn quảng cáo Greenair và ảnh hỏng; điền thông số và đăng LG LTB31BLMA #7307.
- 9 danh mục hãng mới #510–#518 (Darling, Alaska, Kangaroo, Pinimax, Kocher, Faster, Sumikura, Denver, Nishu); thêm Darling, Denver, Pinimax, Nishu vào `tps_list_brands()`. **Khi đưa lên web thật: Cài đặt → Đường dẫn tĩnh → Lưu.**
- Tủ Lạnh - Tủ Đông từ 705 lên 1.279 sản phẩm đang bán. Danh sách: `docs/them-tu-lanh-tu-dong-tien-phong-2026-12-05.json`. Sao lưu: `dienmay-truoc-khi-them-tu-lanh-tu-dong-tien-phong-2026-12-05.sql.gz`, `dienmay-truoc-khi-dang-tu-lanh-tu-dong-tien-phong-2026-12-05.sql.gz`. **Chưa đưa lên web thật.**

## Đồ gia dụng: thêm 823 mẫu Tiên Phong còn thiếu (2026-12-05, chỉ local)

- So sánh Đồ Gia Dụng (#204: Bình Nóng Lạnh, Máy Hút Bụi, Quạt Điện, Máy Hút Ẩm) với 892 mẫu Tiên Phong: thêm 823 mẫu (lô `gd-tien-phong-2026-12-05`), đăng 822 — 249 máy hút bụi, 227 bình nóng lạnh, 175 quạt và máy làm mát, 169 máy hút ẩm, 3 bình thủy điện. Giữ nháp Ecovacs T5 Hero #36935 (Tiên Phong không có ảnh).
- Sửa hãng Tiên Phong ghi sai (Ferroli ghi Rapido, Ecovacs ghi Neato, Roborock/New Widetech ghi Xiaomi, Hòa Phát ghi Funiki…), tên viết hoa/"New Version", mã số nội bộ Ferroli/Rapido thành mã model. Máy hút ẩm LG MD16GQSE0 chuyển về Máy Hút Ẩm; 3 bình thủy điện chỉ để trong Đồ Gia Dụng.
- Mô tả viết lại từ thông số, không chép văn Tiên Phong. 699/823 có bảng thông số. 2.767 ảnh đã xem, không có logo Tiên Phong.
- Đăng thêm 4 nháp quạt cây Toshiba F-LSA10/F-LSA20 (#7636, #7654, #7687, #7717).
- 85 danh mục hãng mới #519–#604 dưới 4 nhóm; thêm 39 hãng vào `tps_list_brands()`, đưa Ferroli, Dreame, New Widetech, Mi-Lux, Apollo, Sharp lên đầu để "Ferroli Aqua", "Dreame Aqua 10", "Xiaomi New Widetech", "Apollo Sumikura" nhận đúng hãng. Slug có "m²" đổi sang "m2" (3 mẫu). **Khi đưa lên web thật: Cài đặt → Đường dẫn tĩnh → Lưu.**
- Đồ Gia Dụng từ 128 lên 954 sản phẩm đang bán (Bình Nóng Lạnh 74→301, Máy Hút Bụi 4→252, Quạt Điện 34→213, Máy Hút Ẩm 16→185). Danh sách: `docs/them-do-gia-dung-tien-phong-2026-12-05.json`. Sao lưu: `dienmay-truoc-khi-them-do-gia-dung-tien-phong-2026-12-05.sql.gz`, `dienmay-truoc-khi-dang-do-gia-dung-tien-phong-2026-12-05.sql.gz`. **Chưa đưa lên web thật.**

## Đồ gia dụng: 16 nhóm mới và 843 mẫu Tiên Phong (2026-12-05, chỉ local)

- 15 nhóm mới dưới Đồ Gia Dụng (#605–#619): Nồi Cơm Điện, Nồi Chiên Không Dầu, Nồi Áp Suất, Nồi Lẩu - Nồi Hấp, Bàn Là, Ấm Siêu Tốc - Bình Thủy, Máy Xay - Máy Trộn, Máy Ép Trái Cây, Máy Pha Cà Phê, Máy Làm Sữa Hạt, Thiết Bị Sưởi, Tủ Chống Ẩm, Máy Sấy Bát, Máy Tạo Độ Ẩm, Máy Nướng - Làm Bánh. Cây Nước Nóng Lạnh #620 đặt dưới Máy Lọc Nước, cùng chỗ với các cây nước đã có. 167 danh mục hãng mới (#621–#787).
- Thêm 843 mẫu (lô `gd2-tien-phong-2026-12-05`), đã đăng hết. Bỏ qua máy lọc nước và máy làm đá Tiên Phong xếp chung nhóm cây nước (110 mẫu), để dành cho việc so sánh Máy Lọc Nước riêng.
- Chuyển 3 bình thủy và tủ chống ẩm Fujie AD040 vào nhóm mới; 4 cây nước Kangaroo, Sumikura có thêm nhóm Cây Nước Nóng Lạnh.
- Menu danh mục: thêm 16 mục. Menu thả nào có hơn 10 mục (Đồ Gia Dụng, 19 mục) chia 2 cột: lớp `tps-cats__wide` trong `tps_catnav_flat_items()` và CSS ở `tps-header.css`.
- Thêm 14 hãng vào `tps_list_brands()` (Tiger, Cuckoo, Braun, Delonghi, Nikatei, Unie, Olivo, Kalpen, Tapuho, Andbon, Heizen, Korihome, Erito, 2Good); không sản phẩm cũ nào đổi hãng.
- Đồ Gia Dụng từ 954 lên 1.615 sản phẩm, Máy Lọc Nước từ 30 lên 212. Danh sách: `docs/them-gia-dung-nho-tien-phong-2026-12-05.json`. Sao lưu: `dienmay-truoc-khi-them-gia-dung-nho-tien-phong-2026-12-05.sql.gz`. **Chưa đưa lên web thật.**

## Máy lọc nước: 425 mẫu Tiên Phong (2026-12-06, chỉ local)

- So với Tiên Phong (435 mẫu: mục máy lọc nước và các máy lọc nằm trong mục cây nước): web đã có 7 mẫu; thêm 425 mẫu (lô `mln-tien-phong-2026-12-06`), đã đăng hết. Bỏ qua 2 máy lọc không khí A.O.Smith và 1 mẫu Tiên Phong đăng 2 lần.
- Máy lọc xếp thẳng dưới Máy Lọc Nước > hãng (thêm 24 danh mục hãng #788–#811); 4 cây nước vào Cây Nước Nóng Lạnh. Máy KG10A5 cũ (#3924) chuyển từ Sản phẩm khác sang Máy Lọc Nước > Kangaroo.
- Thêm 7 hãng vào `tps_list_brands()` (A.O.Smith, Chungho, Coway, Geyser, Etugi, Cleansui, Perfect); không sản phẩm cũ nào đổi hãng. Menu: thêm 6 mục hãng dưới Máy Lọc Nước.
- Máy Lọc Nước từ 212 lên 638 sản phẩm. Danh sách: `docs/them-may-loc-nuoc-tien-phong-2026-12-06.json`. Sao lưu: `dienmay-truoc-khi-them-may-loc-nuoc-tien-phong-2026-12-06.sql.gz`.

- 2026-12-06 — Banner trang chủ: làm lại hiệu ứng ngày lễ, thay mục 2026-12-05 ở trên. `tps_hero_season()` (inc/tps-home.php) chọn kiểu theo giờ shop: Noel từ 1 đến 26/12, Tết từ 27/12 đến mùng 10 Tết âm lịch (bảng ngày mùng 1 cho 2027–2035 trong `tps_tet_last_day()`), ngoài mùa thì về banner thường. Filter `tps_hero_festive_year` bỏ, thay bằng `tps_hero_season` (trả `array( 'noel'|'tet'|'', năm )`). Xem thử bằng `?tps_hero=noel`, `?tps_hero=tet`, `?tps_hero=off` (chỉ đổi phần trang trí).
- Noel: tuyết rơi lắc lư có bông tuyết, dây đèn nhấp nháy, quả châu bóng và ngôi sao, đốm sáng nền, lớp tuyết dưới đáy, mũ Noel trên sản phẩm giữa; điện thoại có cây thông bên phải (chỗ ảnh sản phẩm bị ẩn). Tết: nền đỏ hoa văn vòng vàng, cành đào bên trái, cành mai bên phải, đèn lồng đung đưa, pháo hoa, cánh hoa rơi, chùm mai trên sản phẩm giữa; chữ "Chúc mừng năm mới / Xuân <can chi> <năm>" (`tps_can_chi()`).
- Ảnh sản phẩm trong banner nay bọc trong `span.tps-hero__prod`. Tất cả là SVG và CSS, không thêm ảnh hay JS; "giảm chuyển động" thì mọi thứ đứng yên.
- 2026-12-06 — Banner Noel và Tết cùng lúc: từ 1 đến 26/12 `tps_hero_season()` trả kiểu `both` (lớp `tps-hero__brand--both`). Dây đèn và quả châu bên trái, cành mai, đèn lồng và pháo hoa bên phải, tuyết rơi lẫn cánh hoa, mũ Noel trên sản phẩm giữa và chùm mai trên sản phẩm thứ ba. Chữ: "Giáng sinh an lành / Chúc mừng năm mới <năm>", dòng phụ "Đón Xuân <can chi> · …". Điện thoại có cây thông và cành mai. Từ 27/12 vẫn chỉ còn kiểu Tết; kiểu Noel riêng chỉ còn để xem thử (`?tps_hero=noel`), kiểu chung xem bằng `?tps_hero=both`.
- 2026-12-06 — Mục "Giá sốc đang diễn ra" lấy y nguyên khối giá sốc trên trang chủ Tiên Phong: 10 sản phẩm, cùng thứ tự, cùng giá. Danh sách lưu ở option `tps_home_hot_ids`; `tps_home_hot_ids()` dùng nó trước (bỏ sản phẩm chưa đăng, hết hàng, không ảnh), xóa option thì về cách chọn tự động cũ. Sửa giá #6595 (8.000.000 / 7.000.000), #1941 (giá gốc 17.000.000), #6695; đăng #6695 Panasonic CU/CS-N9WKH-8 (trước là nháp trống). Chi tiết: `docs/dong-bo-gia-soc-tien-phong-2026-12-06.json`. Sao lưu: `dienmay-truoc-khi-dong-bo-gia-soc-tien-phong-2026-12-06.sql.gz`.
- 2026-12-06 — Đổi tên #1941 thành "Tủ lạnh LG Inverter 506 lít GN-L702GB" (theo Tiên Phong); bảng thông số giữ dung tích tổng 547 / thực 506, đường dẫn giữ nguyên. Sao lưu: `dienmay-truoc-khi-doi-ten-lg-gn-l702gb-2026-12-06.sql.gz`.
- 2026-12-06 — Giá sốc: Tiên Phong thật ra xoay vòng ngẫu nhiên 10 trong 69 sản phẩm mỗi lần tải trang. `tps_home_hot_ids` nay chứa cả 69 id, `tps_home_hot_ids()` xáo trộn và lấy 10. Sửa 11 giá cho khớp Tiên Phong; đăng 23 điều hòa nháp (viết đủ mô tả, ảnh, bảng thông số khi Tiên Phong có), Midea #6713 giữ nháp vì ảnh trên Tiên Phong hỏng; thêm danh mục Điều hòa Sharp #812, có trong menu Danh mục (mục #43359, cuối nhóm Điều Hòa Treo Tường); nhập Sony K-75XR90 #43352. Chi tiết: mục `bo_69` trong `docs/dong-bo-gia-soc-tien-phong-2026-12-06.json`. Sao lưu: `dienmay-truoc-khi-dong-bo-69-gia-soc-tien-phong-2026-12-06.sql.gz`.
- 2026-12-06 — Giá sốc: ghim 10 sản phẩm theo ảnh khối giá sốc Tiên Phong (option `tps_home_hot_pin`, đúng thứ tự: Funiki FC50, Samsung 75DU7000, Midea MSAB1-24HRN1, Panasonic NR-BV369QSV2, Hitachi R-WB475PGV2 GBW, LG V10ENV, Sharp AH-XP18WMW, Toshiba TW-BK95S3V, Aqua AQR-SW541XA, LG FV1411S4P). `tps_home_hot_ids()` hiện sản phẩm ghim trước, chỗ trống lấy ngẫu nhiên từ `tps_home_hot_ids`; xóa option ghim thì về xoay 10/69. Đăng Midea #6713 với ảnh lấy từ meta.vn và dienmaydieuhoa.vn (ảnh Tiên Phong hỏng). Chi tiết: mục `ghim_10` trong `docs/dong-bo-gia-soc-tien-phong-2026-12-06.json`. Sao lưu: `dienmay-truoc-khi-ghim-gia-soc-midea-2026-12-06.sql.gz`.
- 2026-12-06 — Ảnh thẻ sản phẩm cắt vuông 300x300 (`woocommerce_thumbnail`), nên ảnh đại diện nằm ngang bị mất hai bên. Đã bù nền trắng thành ảnh vuông cho 24 sản phẩm nhập hôm nay (23 điều hòa, Midea #6713, Sony #43352). Khi nhập sản phẩm mới, ảnh đại diện nên vuông. Chi tiết: mục `anh_vuong` trong `docs/dong-bo-gia-soc-tien-phong-2026-12-06.json`. Sao lưu: `dienmay-truoc-khi-sua-anh-vuong-dieu-hoa-2026-12-06.sql.gz`.
- 2026-12-06 — Bỏ ghim giá sốc: xóa option `tps_home_hot_pin`, mục giá sốc về xoay ngẫu nhiên 10/69. Mã ghim vẫn còn trong `tps_home_hot_ids()`, đặt lại option là ghim lại được. Sao lưu: `dienmay-truoc-khi-bo-ghim-gia-soc-2026-12-06.sql.gz`.
- 2026-12-06 — Tốc độ (đo local, chưa có cache trang): `tps_sale_ids()` lấy sản phẩm giảm giá bằng 1 truy vấn thay vì ~1.330; `tps_list_index()` nạp mọi danh mục một lần trước `get_ancestors()`; `tps_home_hot_ids()` nạp trước sản phẩm trong danh sách; `tps_sale_by_category()` tìm sản phẩm có ảnh bằng 1 truy vấn; `tps_render_products()` nạp trước ảnh đại diện; bộ lọc WOOF không đếm động trên trang chi tiết sản phẩm (`option_woof_show_count_dynamic` trong tps-shop.php, số hiển thị không đổi). Trang chủ 2.945 → 502 truy vấn, danh mục 1.754 → 462, trang sản phẩm 3.779 → 324 (3,0 → 0,55 giây).
- Cache web thật (WP Fastest Cache, cài đặt có sẵn trong DB): giỏ hàng trên header tự cập nhật khi bật cache trang: `tps_cart_fragments_enqueue()` (inc/tps-header.php) tải `wc-cart-fragments` trên mọi trang trừ giỏ hàng và thanh toán, không cần loại trừ cookie; mục giá sốc ngẫu nhiên và banner theo mùa chỉ đổi khi cache trang chủ làm mới, nên đặt hạn cache trang chủ ngắn. Sau khi đưa theme lên phải xóa cache.
- 2026-12-06 — Địa chỉ văn phòng mới "Số 67 Nhà Vườn 1, Tổng cục 5, Thanh Liệt, Hà Nội": sửa ở khối Footer #164 và 4 trang chính sách (#348, #350, #808 hai chỗ, #812); link "Xem bản đồ đường đi" đổi sang https://maps.app.goo.gl/ZwCzVK3ttoxHzQki6. Trang #808 có chữ tổ hợp (NFD) nên tìm theo chuỗi thường không thấy. Chi tiết: `docs/doi-dia-chi-van-phong-2026-12-06.json`. **Chưa đưa lên web thật.**
- 2026-12-06 — Địa chỉ theo tên phường mới: công ty "Số 35 ngõ 259 Chiến Thắng, Phường Hà Đông, TP Hà Nội" (Footer, Chính sách bảo mật #3, Giới thiệu #103, Rank Math Local SEO), văn phòng "Số 67 Nhà Vườn 1, Tổng cục 5, Phường Thanh Liệt, TP Hà Nội" (Footer, #348, #350, #808, #812). Mục `dot_2_phuong_moi` trong `docs/doi-dia-chi-van-phong-2026-12-06.json`.
- 2026-12-06 — Banner ngày lễ: dòng "… kính chúc quý khách" to hơn (máy tính `clamp(18px, 1.7vw, 23px)`, có bóng chữ; nội dung lùi xuống 34px để dây đèn không đè chữ). Điện thoại chia 2 dòng "Điện Máy Tiến Phúc / kính chúc quý khách" (hai `span` trong `.tps-hero__kicker`), chữ `clamp(12.5px, 3.6vw, 16px)`.
- 2026-12-06 — Trang Liên hệ #105: khối `.tps-contact` (CSS trong ds-tps.css) với địa chỉ văn phòng, hotline/Zalo, giờ làm việc, email và bản đồ nhúng vị trí văn phòng mới, thay bản đồ cũ ở Văn Quán; form giữ nguyên. Lưu ý: lưu nội dung bằng script phải tắt kses, nếu không iframe bị xoá. Sao lưu: `dienmay-truoc-khi-sua-trang-lien-he-2026-12-06.sql.gz`.
- 2026-12-06 — Trang tìm kiếm sản phẩm nhanh lại (đo local): `?s=daikin&post_type=product` từ 15,8 giây / 1,57 MB xuống khoảng 0,7–1 giây / 225 KB, ngang trang danh mục; trang sau khi chọn hãng hoặc danh mục 0,4–0,5 giây. Mã ở cuối `inc/tps-shop.php`: danh sách dùng kết quả tìm kiếm của WordPress (tra 1 lần) thay cho tìm kiếm chữ của WOOF (by_text); WOOF và bảng "Khoảng giá" đếm bằng vài truy vấn tính sẵn (`tps_count` qua `posts_pre_query`); không vẽ form WOOF ẩn; bảng lọc chỉ giữ mục có kết quả. Sản phẩm, thứ tự và số đếm WOOF như cũ, kể cả sau khi chọn hãng/danh mục (`woof_text` vẫn mang chữ tìm theo). Khác duy nhất: "Khoảng giá" trên trang tìm kiếm đếm trong kết quả tìm kiếm thay vì cả cửa hàng. Trang danh mục, trang sản phẩm không đổi; không sửa plugin, không đổi DB.
- 2026-12-06 — Tối ưu sau khi rà toàn web (đo local): trang sản phẩm không vẽ hộp lọc ẩn của Flatsome nữa (`tps_no_hidden_product_sidebar`, 870 KB → 185 KB, bớt 714 ảnh); bỏ form WOOF ẩn phía trên danh sách trên mọi trang (`option_woof_set_automatically` = 0, nút mở đã bị ẩn trong tps-shop.css) → `/shop/?nhom=…` 990 KB / 1,6 giây → 300 KB / 0,7 giây; số đếm WOOF tính theo từng taxonomy cả ngoài trang tìm kiếm (`/shop/` lọc hãng 2,9 → 0,5 giây, số đếm giống hệt); ảnh sản phẩm trong lưới trang chủ (`tps_render_products`) tải lười; logo đầu trang dùng cỡ 300px thay bản gốc 372 KB. Trang chủ lúc mở: 131 ảnh / 5,9 MB → 55 ảnh / 1,8 MB.
- 2026-12-06 — Rà code lần 2 (đo local): bảng "Khoảng giá" (DevVN) đếm bằng giá tính sẵn trên mọi trang, không riêng trang tìm kiếm (`tps_price_list_counts`; plugin tải toàn bộ sản phẩm kèm meta cho mỗi mức giá) → `/shop/` 2,4 giây / 208 MB bộ nhớ → khoảng 0,9 giây / 34 MB, số đếm giống hệt. `tps_trim_assets` (tps-setup.php) bỏ file không dùng: WOOF + chosen + iCheck ngoài trang danh sách, Font Awesome và CSS widget lọc thuộc tính ở mọi trang (không trang nào vẽ), slick/Owl/jsthem.js trừ trang có `owl-carousel` trong nội dung (415 mô tả sản phẩm còn khối ảnh tham khảo Owl). Trang chủ 70 → 35 file CSS/JS (~1 MB → ~550 KB), trang sản phẩm 83 → 48.
- 2026-12-06 — Điện thoại: WP Fastest Cache trên web thật đang bật "Mobile" (bản miễn phí) nên điện thoại không nhận trang cache; HTML điện thoại và máy tính giống nhau nên Bước 6 của hướng dẫn đưa lên web thật bảo bỏ chọn ô này. Trong theme: ảnh sản phẩm trên banner (ẩn trên điện thoại) tải lười, `sizes` 170px; ảnh thẻ khuyến mãi `sizes` 120px (lấy bản 300px thay 600px); ảnh ô "Ưu đãi nổi bật" tải lười, `sizes` 75px (bản 150px); icon trong menu điện thoại tải khi mở menu (`tps_lazy_menu_icons`, lọc `walker_nav_menu_start_el`). Trang chủ trên điện thoại lúc mở: 51 ảnh / 1,5 MB, 16 ảnh ẩn vẫn tải → không còn ảnh ẩn nào tải, dưới 0,9 MB.
- 2026-12-06 — Điện thoại lần 2 (đo local, giả lập 375px): Contact Form 7 và Google reCAPTCHA chỉ nạp ở trang có form (`tps_trim_form_scripts`, tps-setup.php) → JS trang chủ ~667 → ~286 KB, thanh toán ~764 → ~306 KB; selectWoo/select2 bỏ ở thanh toán (ô quốc gia là trường ẩn) và giỏ hàng (khi không có ô tính phí ship). Ảnh: thẻ sản phẩm `sizes` 150px trên điện thoại (`tps_card_image_sizes`); ảnh giỏ hàng `sizes` 75px, logo trang giỏ/thanh toán `sizes` 64px; ảnh trong footer tải lười; trang tin chỉ tải ngay ảnh đầu (`tps_blog_lazy_threshold`). Trang sản phẩm (tps-product.php): ảnh nhỏ dưới ảnh chính dùng bản 150px; các ảnh trượt khác tải lười và có src giữ chỗ (`tps_gallery_slide_placeholder`) vì imagesLoaded của Flatsome tải src 600px của mọi ảnh chưa tải → bớt ~1,7 MB mỗi trang.
- Chữ trang tin tiếng Việt (`tps_blog_gettext`; Flatsome chưa có file tiếng Việt). Các chỗ còn Lato/Dancing Script (h6, `.alt-font`, menu điện thoại) chuyển sang Inter (tps-type.css). Vùng bấm ≥ 24px cho link breadcrumb, footer, chip khối sản phẩm, chấm banner, nút xoá trong giỏ, dấu mở nhánh WOOF (WOOF bắt click trên `span`); ô số lượng giỏ hàng cao 40px chữ 16px, ô sắp xếp danh mục chữ 16px để iPhone không tự phóng to.
- 2026-12-06 — Điện thoại lần 3 (đo local, giả lập 375px): font Inter lưu trong theme (`assets/fonts/`, chỉ bộ latin và vietnamese, khai báo và preload trong `tps_font_face()`, functions.php) thay Google Fonts: bớt 2 tên miền ngoài và file latin-ext 85 KB mà trình duyệt vẫn tải. `/shop/`: WOOF dùng ô chọn thường thay iCheck (`tps_woof_plain_inputs`, tps-shop.php), vì iCheck vẽ 714 ô mất ~0,7 giây làm trang đứng. Bỏ script emoji của WordPress (22 KB) ở mọi trang (`tps_no_emoji_script`); ảnh đại diện bình luận tải lười; trang tài khoản bỏ selectWoo (trừ trang sửa địa chỉ). Banner trang chủ dừng hiệu ứng khi cuộn khuất (lớp `is-offscreen`); trên điện thoại bớt một nửa tuyết/cánh hoa, chữ ánh kim chạy 2 lần rồi dừng; thẻ khuyến mãi không xoay khi khuất. Giỏ hàng gắn lớp `tps-autocart` ở `wp_body_open` nên tổng tiền không nhảy (CLS 0,018 → 0). Gợi ý tìm kiếm Flatsome lấy 12 sản phẩm + 3 bài viết thay vì 100 (`tps_live_search_limit`): JSON 48 → 6 KB, ảnh ~387 → ~90 KB.
- 2026-12-09 — Ảnh PNG sản phẩm → WebP: mỗi PNG (mọi cỡ, ảnh đại diện + thư viện sản phẩm đang bán) có bản `<tên>.png.webp` nằm cạnh, tạo bằng `cwebp -q 80 -alpha_q 90`, chỉ giữ khi nhỏ hơn 90% PNG. `inc/tps-webp.php` đổi địa chỉ sang bản WebP khi file có sẵn (`wp_get_attachment_image_src`, `wp_calculate_image_srcset`, `wp_content_img_tag`); không đổi ở wp-admin, AJAX, cron, REST, feed. DB không đổi; xoá file `.png.webp` hoặc bỏ dòng require là quay lại PNG. Mẫu: PNG trung bình giảm ~92% (Sony K-75XR90 300px 123 KB → 13 KB).
- 2026-12-09 — Nút nổi Facebook và Messenger (plugin button-contact-vr, `#fanpage-vr`, `#messenger-vr`): logo đã tròn sẵn nên phủ kín vòng 40px (34px trên điện thoại), bỏ nền đỏ và padding (tps-footer.css). Zalo và Gọi giữ như cũ.

- 2026-12-09 — Header điện thoại (≤849px): nền navy, logo tròn + tên cửa hàng (chữ thường có hoa đầu, 18px; 15px dưới 375px) và khẩu hiệu (tách từ tên site ở dấu `|`) bên trái; giỏ hàng chỉ còn icon trắng có số lượng đỏ (`.tps-header__count`, ẩn khi giỏ trống) và nút menu 3 gạch bên phải; ô tìm kiếm trắng bo 8px cao 46px ở hàng dưới. Màn hình <375px thu nhỏ logo và chữ. Máy tính giữ nguyên.
- 2026-12-09 — Khi đổi HTML nút giỏ hàng, đổi hậu tố trong `tps_cart_fragment_name()` (inc/tps-header.php, hiện `_h2`); nếu không, trình duyệt của khách đã có hàng trong giỏ vẫn dùng HTML cũ lưu trong sessionStorage.
- 2026-12-09 — Điện thoại (≤849px) không gợi ý sản phẩm khi gõ trong ô tìm kiếm: `tps_mobile_no_live_search()` (inc/tps-header.php) tắt live search của Flatsome; chỉ tìm khi bấm kính lúp hoặc Enter. Máy tính vẫn gợi ý như cũ.
- 2026-12-09 — Menu điện thoại: đầu menu trắng có logo tròn + "Điện Máy Tiến Phúc" + khẩu hiệu, nút X nằm trong đầu menu (`tps_mobile_menu_head()` qua hook `flatsome_before_sidebar_menu`); bỏ ô tìm kiếm trong menu (lọc `theme_mod_mobile_sidebar`, phần tử `search-form`); menu rộng min(340px, 86vw), 90vw dưới 375px.
- 2026-12-09 — Chặn bot khỏi giỏ hàng (inc/tps-bots.php): log 30/11–09/12 có 16.176 lượt `?add-to-cart=` và 13.806 lượt `/cart/`, gần như toàn bộ là bot Meta (meta-webindexer, meta-externalagent), làm CPU hosting cao. Nút "Thêm vào giỏ hàng" ở danh sách trỏ về trang sản phẩm (vẫn thêm bằng AJAX qua `data-product_id`); bot gọi `?add-to-cart=`, `/cart/`, `/checkout/` nhận 403 trước khi WooCommerce tạo giỏ/phiên; robots.txt thêm Disallow cho 3 đường dẫn này.
- 2026-12-09 — Ngoài theme, trên web thật: cron cPanel 5 phút/lần chạy `wp-cron.php` (log ở /home/nhthetpk/wp-cron-log.txt) + mu-plugin `wp-content/mu-plugins/tps-real-cron.php` đặt DISABLE_WP_CRON; `.htaccess` có khối "TPS chan xmlrpc" chặn xmlrpc.php (bản sao lưu: /home/nhthetpk/htaccess-sao-luu-2026-12-09.txt). Bản sao mu-plugin ở tienphuc-header-dien-thoai-2026-12-09/mu-plugins/.
- 2026-12-09 (chiều) — CPU: `tps_list_index()` lưu transient `tps_list_index_v1` 6 giờ (xóa khi lưu/xóa sản phẩm hoặc danh mục); trang danh mục local 0,7 s → 0,34 s. robots.txt thêm Disallow cho ?p=, min/max_price, orderby, giam_gia, feed và chặn hẳn AhrefsBot/SemrushBot/DotBot/MJ12bot/BLEXBot/DataForSeoBot/serpstatbot/Barkrowler; `.htaccess` live có khối "TPS chan bot" trả 403 cho các bot SEO đó và cho bot vào add-to-cart/cart/checkout (sao lưu: /home/nhthetpk/htaccess-sao-luu-2026-12-09-b.txt).
- 2026-12-09 — WP Fastest Cache bị tắt lúc ~13:37 (không rõ ai); đã bật lại plugin + Cache System, và bỏ chọn "Mobile" (không dùng cache bản desktop cho điện thoại) vì HTML điện thoại và máy tính giống nhau — chỉ HUSKY in thêm biến JS `woof_is_mobile` không được dùng.
- 2026-12-09 — Trang giỏ/thanh toán: logo header (file nền trắng) dùng `mix-blend-mode: multiply` để nền xám hiện qua; nút "Quay trở lại cửa hàng" ở giỏ trống về trang chủ (`woocommerce_return_to_shop_redirect`). Lưu ý deploy: `Fileman/get_file_content` của cPanel tự chèn `<meta charset="utf-8">` sau thẻ `<header` khi ĐỌC — kiểm tra file thật qua `/viewer/` chứ không qua get_file_content.
- 2026-12-09 — Menu điện thoại: mục "Thiết bị bếp" (danh mục `thiet-bi-bep`) chưa có icon Flatsome, nên theme gắn sẵn `assets/images/menu-thiet-bi-bep.svg` (bộ lọc `get_post_metadata` trong `inc/tps-header.php`). Nếu chọn icon cho mục này trong Giao diện > Menu thì icon đã chọn sẽ được dùng thay.
- 2026-12-09 — Trang chủ: phần dưới banner (`tps_home_body()` trong `inc/tps-home.php`) được lưu transient `tps_home_body_v1` 30 phút, xóa khi sửa sản phẩm/danh mục/bài viết/cài đặt ACF; chỉ lượt xem chưa đăng nhập mới ghi. Trên web thật: tạo trang chủ không cache 6,5 s → ~2,5 s; admin đăng nhập 7,5 s → 3,4 s.
- 2026-12-09 — Header máy tính (≥850px): hiện tên shop + slogan (`.tps-header__brand`) cạnh logo, màu navy; bỏ `#logo { width:200px }` của Flatsome. Sửa lỗi khi đăng nhập (có admin bar): Flatsome đặt `.stuck { top:32px }` làm hàng logo đè thanh "Danh mục sản phẩm" lúc cuộn → `.tps-header .header-wrapper.stuck { top:0 !important }`.
- 2026-12-09 — Google Tag Manager `GTM-KMXP2VBP` (chứa GA4 `G-MNXNTVWHH2` + Google Ads `AW-11130655248`) nằm trong Customizer scripts của theme cũ `flatsome-child`, bị mất khi đổi sang `tienphuc-v2`. Gắn lại trong `inc/tps-setup.php` (`wp_head` ưu tiên 1 + noscript ở `wp_body_open`), chỉ chạy khi tên miền là thegioidienmay360.com.
- 2026-12-10 — Trang `/shop/` (không chọn nhóm, không phải tìm kiếm) dùng giao diện danh sách có lưới thương hiệu (profile `plain`, phạm vi = mọi sản phẩm) thay cho sidebar shop của Flatsome, vốn in toàn bộ danh mục thành ô tích WOOF. HTML 850 KB → ~300 KB; tạo trang trên web thật ~6,5 s → ~2 s. Trang kết quả tìm kiếm giữ giao diện cũ.
- 2026-12-10 — Tối ưu tốc độ sau lần đo lại (báo cáo `Báo cáo tốc độ/thegioidienmay360-toc-do-10-12.xlsx`):
  - Làm nóng cache (`inc/tps-speed.php`): wp-cron 5 phút/lần (lịch `tps_5min`, sự kiện `tps_warm`) mở trang chủ, /shop/ và các danh mục cấp 1 khi file cache WP Fastest Cache (`wp-content/cache/all/<đường dẫn>/index.html`) chưa có, tối đa 6 trang và ~40 giây mỗi lượt. Chạy thêm 1 phút sau khi WPFC xoá cache (`wpfc_delete_cache`) hoặc lưu sản phẩm. Preload của WPFC (4 trang/phút, đi lần lượt cả nghìn sản phẩm) vẫn giữ.
  - Tawk.to (nằm trong plugin Insert Headers and Footers) được viết lại lúc in footer: chỉ tải khi khách cuộn, chạm, gõ phím, hoặc sau 8 giây. Cài đặt plugin không đổi. Nút Messenger và Facebook của button-contact-vr dùng `assets/images/contact/*.webp` 80px (messenger.png gốc 20 KB → 2 KB). Cả hai đi qua bộ đệm quanh `wp_footer` (`tps_footer_filter`).
  - Logo hãng: `assets/images/brands/<slug>.webp` cao 48px làm từ PNG (61 file, 813 → 215 KB), có width/height, `loading="lazy"`. `tps_list_brand_face()` ưu tiên .webp, không có thì dùng .png. /shop/ trước đó tải ngay ~90 logo PNG.
  - Ảnh JPEG → WebP: `inc/tps-webp.php` đổi cả `.jpg/.jpeg` sang `<tên>.jpg.webp` khi file có sẵn. File được tạo ngay trên hosting bằng GD (`tps_webp_make_run`, sự kiện `tps_webp_make`, 5 phút/lần, tối đa 15 giây, chất lượng 80, bỏ ảnh > 12 MP, chỉ giữ khi < 90% JPEG; bỏ qua ảnh CMYK và ảnh có EXIF xoay khác 1 vì GD không xử lý đúng — `tps_webp_jpeg_orientation()` đọc thẳng khối APP1, không cần extension exif, khớp exif_read_data trên 3.000 ảnh). 500 ảnh mẫu: 23 MB → 6,1 MB. Vị trí đang làm lưu ở option `tps_webp_jpg_cursor`. Mẫu: 300x300 8 KB → 2,7 KB; ảnh gốc 298 KB → 39 KB. Xoá file `.jpg.webp` là quay về JPEG.
  - Trang chủ: `.tps-block, .tps-news` có `content-visibility: auto` (chừa 456px máy tính, 405px điện thoại, đo thật) để trình duyệt bỏ qua dựng khối ngoài màn hình. HTML không đổi.
  - Không làm: defer jQuery trong `<head>` (nhiều script nội tuyến của WooCommerce/Flatsome/plugin dùng jQuery ngay, dễ hỏng giỏ hàng và menu). Đếm lại: trang chủ in 100 thẻ sản phẩm (báo cáo 09/12 ghi 200 do đếm trùng lớp), danh mục và /shop/ 50/trang.
  - Ngoài theme, cần làm trên cPanel/Cloudflare: nâng PHP 7.4 → 8.2/8.3 (bản local chạy PHP 8.6 không lỗi theme), Cache Rule cho HTML trên Cloudflare.
  - Đã kiểm tra trước khi đưa lên: mọi file CSS/JS của theme trên web khớp từng byte bản local (trừ tps-home.css vừa sửa); lớp/id `tps-*` và script nạp trên 5 trang web thật và local giống nhau. Luồng thêm giỏ → giỏ → thanh toán chạy trên local không lỗi JS. Tawk.to trên web trả 404 (widget không còn), có từ trước. Script kiểm tra sau khi đưa lên: `WEB_TIEN_PHUC/kiem-tra-sau-khi-dua-len.sh`.
  - Đã đưa lên web 10/12/2026 lúc 14:52 (giờ VN). Bản sao lưu 4 file cũ ở `/home/nhthetpk/sao-luu-theme-2026-12-10/`, đã xóa cache WPFC kèm CSS/JS nén. Kiểm tra sau khi đưa lên: 14 ĐẠT, mục cache tự làm nóng lại trong 2 phút; lượt cron đầu tạo 358 ảnh .jpg.webp (20 MB → 7,3 MB). Ngay lúc xóa cache có 1 lỗi 520 và 1 lỗi 525 từ Cloudflare do PHP đang tải nặng, sau đó các trang đều 200. Error log không có lỗi PHP nào từ theme; chỉ có cảnh báo lặp lại của Duplicator Pro (đã có từ trước).
  - 10/12/2026 15:52 (giờ VN): đổi PHP 7.4 → 8.2.36 trong CloudLinux PHP Selector (Account Global; Per Domain bị host khóa; dienmaytienphuc.com chỉ chuyển hướng 301 nên không ảnh hưởng). Extension 8.2 bật giống 7.4 (pdo_mysql → nd_pdo_mysql do xung đột), thêm max_execution_time 600, max_input_time 300, post/upload 128M, short_open_tag On. Lưu ý: lệnh set extensions của selector thay toàn bộ danh sách, không cộng thêm. Kiểm tra sau khi đổi: 21 ĐẠT/0 LỖI, thêm giỏ → giỏ → thanh toán chạy đúng, 10 trang wp-admin mở không lỗi, error log không có lỗi mới. OPcache chưa bật (7.4 cũng không bật) nên thời gian tạo trang không cache chưa nhanh hơn (trang chủ 3,8–5,5 s, /shop/ ~2,8 s). Quay lại: PHP Selector → chọn 7.4.
  - 10/12/2026 16:01: bật OPcache cho PHP 8.2 (128 MB, validate_timestamps=1, revalidate_freq=2 nên sửa file có hiệu lực sau ~2 s). Trang tạo mới không cache: /shop/ 2,8 → 1,5–2,3 s; danh mục ~3 → 1,4–2,1 s; sản phẩm 2,8–4,2 → 1,25–1,6 s; giỏ 2,0 → 1,0–1,2 s; trang chủ ~3,1 s. Kiểm tra lại 21 ĐẠT/0 LỖI, luồng giỏ hàng chạy đúng, error log không lỗi mới.
- 2026-12-10 — Khối UX của Flatsome (`/blocks/...`) không còn là trang: bỏ khỏi sitemap Rank Math (`rank_math/sitemap/exclude_post_type`) và trả 404 cho người không sửa được bài (`inc/tps-setup.php`). Trước đó 7 URL này trả trang trắng mã 200 và nằm trong `blocks-sitemap.xml`.
- 2026-12-19 — Tìm kiếm rồi lọc: bấm một hãng/danh mục trong "Bộ lọc sản phẩm" của trang tìm kiếm mở `/?swoof=1&woof_text=…&brand=…`. Từ 10/12 trang này rơi vào giao diện danh sách của `/shop/` (lưới ~100 hãng và số đếm của cả cửa hàng, không còn ô "Khoảng giá"), vì WOOF bỏ `s` khỏi link nên `is_search()` sai. `tps_list_profile()` nay coi chữ tìm `woof_text` cũng là tìm kiếm → giữ giao diện kết quả tìm kiếm, số đếm như 06/12. Link "Khoảng giá" (DevVN, chỉ giữ `s`/`post_type`/giá) nay giữ thêm `swoof`, `woof_text` và các mục đã chọn (`tps_price_list_keep_filters`, lọc `post_type_archive_link` khi widget đang vẽ): "daikin" + LG + 12–25 triệu ra đúng 3 sản phẩm thay vì cả cửa hàng. `/shop/`, danh mục, nhóm, trang sản phẩm và trang tìm kiếm chưa lọc không đổi. `/shop/` đã nhanh từ 06–10/12 (local ~0,4–0,65 giây).
- 2026-12-23 — Tăng tốc trang tìm kiếm: widget "Khoảng giá" lấy min/max từ kết quả đã tìm (`inc/tps-price-widget.php`, lớp con của widget DevVN) thay cho câu truy vấn ~0,3 giây; id kết quả tìm nhớ 1 giờ (transient `tps_search_*`), lưu/xoá sản phẩm thì bỏ (option `tps_search_generation`). Local: lần đầu ~0,7 → 0,5 giây, tìm lại ~0,3 giây. So 8 trang trước/sau: giống nhau. Gói: `tienphuc-v2-toc-do-tim-kiem-2026-12-23.zip`.
  - Đã đưa lên web 23/12/2026 cùng bản sửa 19/12 (trước đó web vẫn chạy bản 10/12): `tps-shop.php`, `tps-listing.php`, `tps-price-widget.php`. Sao lưu trên hosting: `inc/tps-shop.php.bak-2026-12-23`, `inc/tps-listing.php.bak-2026-12-23`. Kiểm tra trên web: "daikin" + LG ra 4 sản phẩm, Khoảng giá 0/1/3/0; không lỗi PHP mới. Tìm "daikin" ~2,9 → ~2 giây; từ nhiều kết quả vẫn 2,5–4 giây.
- 2026-12-23 — Cache cả trang kết quả tìm kiếm cho khách chưa có giỏ hàng (`inc/tps-search-cache.php`, file trong `wp-content/cache/tps-search/`, 1 giờ, tối đa 400 trang; lưu sản phẩm hoặc xoá cache WPFC thì làm mới). Local: trang lặp lại ~0,4-0,6 → ~0,1 giây; lần đầu không đổi. Đã đưa lên web 23/12/2026 (`tps-search-cache.php`, `tps-shop.php`; sao lưu `inc/tps-shop.php.bak-2026-12-23b`). Trên web: trang đã lưu ~1,0–1,7 giây (đôi lúc 3–4), lần đầu 2,8–7 giây.
- 2026-12-23 — Gửi trang tìm kiếm đã lưu trước khi nạp plugin (`mu-plugins/tps-search-early.php` + `inc/tps-search-cache.php`, header `X-Tps-Search-Cache: EARLY`). Local: trang đã lưu ~0,1 → ~0,01-0,03 giây. Đã đưa lên web 23/12/2026 (sao lưu `inc/tps-search-cache.php.bak-2026-12-23`; gỡ: xoá file mu-plugin). Trên web: trang đã lưu ~0,5-0,9 giây, lần đầu ~1,9-2,5 giây.
