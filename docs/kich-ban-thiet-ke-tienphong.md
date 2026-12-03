# Phân tích và kịch bản thiết kế — dienmaytienphong.com

Ngày khảo sát: 03/12/2026. Đã xem: trang chủ (desktop 1366px, mobile 375px), danh mục `/tivi` (desktop), một trang sản phẩm tivi (desktop). Chưa thử: tìm kiếm, mở menu danh mục, giỏ hàng, thanh toán, trang chính sách, danh mục và sản phẩm trên mobile.

---

## Phần 1. Phân tích hiện trạng

### 1.1 Tổng quan

| Mục | Hiện trạng |
|---|---|
| Đơn vị | Công ty CP Đầu tư Quốc tế Tiên Phong, Lĩnh Nam, Hà Nội |
| Định vị | “Tổng kho điện máy giá tốt”, bán lẻ và đại lý, thợ, nhà thầu |
| Nền tảng | WordPress + WooCommerce + Flatsome (child theme) |
| Ngành hàng | Tivi, tủ lạnh, máy giặt, máy sấy, điều hòa, tủ đông, tủ mát, máy rửa bát, bếp, gia dụng, âm thanh |
| Màu và chữ | Navy `#2D3877`, đỏ `#94000E`, giá `#DD3333`, nền `#F1F1F1`, font Inter |

### 1.2 Điểm mạnh (nên giữ)

- Logo và cặp màu navy / đỏ nhận diện rõ.
- Header gọn: logo, tìm kiếm, hotline, giỏ hàng.
- Trang danh mục có hàng logo thương hiệu và bộ lọc theo ngành (giá, kích thước, độ phân giải, loại, tiện ích).
- Trang sản phẩm có đủ “Thêm vào giỏ”, “Mua ngay”, hotline, mua kèm ưu đãi, cam kết.
- Có nút gọi và Zalo nổi, thông báo Bộ Công Thương, thông tin doanh nghiệp đầy đủ.

### 1.3 Vấn đề

**Mức cao (ảnh hưởng trực tiếp đến mua hàng)**

| # | Vấn đề | Quan sát |
|---|---|---|
| 1 | Sản phẩm sai danh mục | `/tivi` báo 483 kết quả, hàng đầu có bình thủy điện, điều hòa âm trần, điều khiển điều hòa |
| 2 | Khuyến mãi không chứng minh được | Khối “Giảm giá sock đến 50%” và danh mục đã xem không có giá gốc gạch ngang hay nhãn % giảm |
| 3 | Banner lỗi thời | Thanh trên cùng vẫn là “10.10 Sale giữa tháng” |
| 4 | Tổng tiền mua kèm khó đọc | Trên trang sản phẩm, số tổng tạm tính gần như chìm vào nền |
| 5 | Gợi ý mua kèm không liên quan | Tivi 85 inch gợi ý máy nấu ăn |
| 6 | Trang nặng | Một lần đo trang chủ: phản hồi máy chủ khoảng 2,0s, tải xong khoảng 6,6s, 179 request, khoảng 10,8 MB, 192 ảnh |
| 7 | Ảnh hiện chậm | Nhiều ô sản phẩm trắng vài giây sau khi cuộn tới |

**Mức trung bình (trải nghiệm)**

- Trang chủ dài khoảng 6.700px (desktop), 9.200px (mobile).
- Hai hàng ô khuyến mãi nhiều màu, lặp lại, không rõ ô nào bấm để làm gì.
- Mobile: header không có ô tìm kiếm hiển thị sẵn; tiêu đề ưu đãi quá to; nút gọi và Zalo nổi che nội dung; nhiều vùng bấm thấp hơn 32px.
- Thẻ sản phẩm thiếu đánh giá, thông số nhanh, tình trạng hàng, quà tặng.
- Trang sản phẩm: tiêu đề viết hoa toàn bộ, chưa thấy phí lắp đặt và thời gian giao ở vùng đầu trang.

**Nội dung và SEO**

- Lỗi chữ: “sock”, “HAI CHỀU”, “ĐIÊU HÒA MULTI”; dưới khối tủ lạnh ghi “XEM TẤT CẢ TIVI”.
- Trang chủ không có thẻ H1; tiêu đề trang lặp tên; mô tả meta chỉ là câu khẩu hiệu ưu đãi.
- 96/192 ảnh trang chủ không có alt.
- Giờ hotline không khớp: footer 6h–23h, trang sản phẩm 8h–21h.
- Cơ quan cấp phép ghi khác nhau trong footer (“Sở tài chính” và “Sở KH và ĐT”), địa chỉ còn chú thích “đang đổi lại giấy phép”.
- Footer có biểu tượng PayPal, Stripe; cần xác nhận có thật sự nhận hai hình thức này.

---

## Phần 2. Kịch bản thiết kế

### 2.1 Ý tưởng chủ đạo

**“Giá kho rõ ràng, giao lắp yên tâm.”** Mỗi màn hình trả lời được: giá bao nhiêu, rẻ hơn thế nào, bao giờ lắp xong, hỏi ai.

### 2.2 Mục tiêu (đề xuất, cần số liệu gốc để chốt)

| Mục tiêu | Chỉ số | Đích |
|---|---|---|
| Tăng liên hệ | Lượt bấm gọi / Zalo trên mỗi phiên | +30% |
| Tăng đơn | Tỷ lệ thêm giỏ từ trang sản phẩm | +20% |
| Nhanh hơn | LCP mobile | dưới 2,5s |
| Nhẹ hơn | Dung lượng trang chủ | dưới 2,5 MB |

### 2.3 Chân dung người dùng (giả định, cần xác nhận)

| Người dùng | Cần gì | Rào cản |
|---|---|---|
| Gia đình mua lẻ | So giá, trả góp, bảo hành | Sợ không chính hãng, phí lắp phát sinh |
| Người cần gấp (hỏng tủ lạnh, nắng nóng) | Còn hàng, giao hôm nay | Không biết thời gian giao |
| Thợ, đại lý, nhà thầu | Giá sỉ, mã máy, bảng giá lắp | Phải gọi mới biết giá |

### 2.4 Ba kịch bản hành trình

**A. Mua điều hòa lúc nắng nóng (mobile, từ Facebook)**
1. Vào trang đích ngành điều hòa, thấy ngay bộ chọn theo diện tích phòng.
2. Lọc 12.000 BTU, thẻ máy hiện giá, % giảm, “lắp trong 24h”.
3. Trang sản phẩm: bảng chi phí lắp dự kiến.
4. Bấm Zalo, tin nhắn điền sẵn mã máy.

**B. So sánh tivi (desktop, từ Google)**
1. Vào `/tivi` chỉ có tivi, chọn kích thước và hãng.
2. Tích 2–3 mẫu để so sánh.
3. Trang sản phẩm: thông số tóm tắt, mua kèm giá treo hoặc loa.
4. Thêm giỏ, đặt hàng không cần tạo tài khoản.

**C. Đại lý hỏi giá số lượng**
1. Bấm “Đại lý / Thợ” trên menu.
2. Xem bảng giá lắp đặt và chính sách sỉ.
3. Gửi form ngắn (tên, số điện thoại, mã máy, số lượng).

### 2.5 Sơ đồ trang

```text
Trang chủ
├── Danh mục ngành → Danh mục con (hãng / loại) → Sản phẩm
├── Khuyến mãi (gồm Hàng tồn kho)
├── Bảng giá lắp đặt
├── Đại lý & Hợp tác (gồm Phân phối độc quyền)
├── Kinh nghiệm hay
├── Chính sách & Liên hệ
└── Giỏ hàng → Đặt hàng → Cảm ơn
```

Mục “Hàng tồn kho – Giảm tới 70%” trên menu đang trỏ `#`; cần có trang đích thật.

### 2.6 Bố cục từng trang

**Trang chủ (thứ tự từ trên xuống)**
1. Header: logo, tìm kiếm lớn, hotline, giỏ. Thanh chiến dịch chỉ hiện khi còn hạn.
2. Danh mục dọc + slider chính (tối đa 3 slide) + 2 banner phụ.
3. Dải 4 cam kết: chính hãng, giá kho, lắp nhanh, bảo hành lắp đặt 6 tháng.
4. Lưới biểu tượng ngành (thay các ô màu).
5. Giá sốc hôm nay: 10 sản phẩm có giá gốc và % giảm thật, đếm ngược nếu có hạn thật.
6. Khối ngành chủ lực theo mùa (tối đa 4): chip hãng, 8 sản phẩm, “Xem tất cả”.
7. Dành cho đại lý, thợ.
8. Kinh nghiệm hay, video.
9. Footer.

**Danh mục**
Breadcrumb → H1 và mô tả ngắn → chip hãng → bộ lọc dính khi cuộn → chip “đang lọc” → lưới 4–5 cột (mobile 2) → xem thêm → nội dung SEO thu gọn.

**Thẻ sản phẩm**
Ảnh vuông, nhãn % giảm, logo hãng, tên tối đa 2 dòng, 2–3 thông số, giá bán, giá gốc, quà tặng, tình trạng hàng, một nút chính.

**Sản phẩm**
- Cột trái: ảnh, video, ảnh lắp thực tế.
- Cột phải: tên (viết thường), mã, giá, tiết kiệm, quà, “Mua ngay” (đỏ), “Thêm giỏ” (viền navy), Gọi và Zalo, ước tính giao và phí lắp.
- Dưới: mua kèm đúng ngành, thông số, mô tả thu gọn, đánh giá, sản phẩm tương tự.
- Mobile: thanh cố định đáy gồm Gọi, Zalo, Mua ngay.

**Giỏ hàng và đặt hàng**
Một trang; chỉ hỏi họ tên, số điện thoại, địa chỉ, ghi chú; hiện rõ phí vận chuyển và hình thức thanh toán đang nhận.

**Mobile**
Header 2 hàng (menu, logo, giỏ / tìm kiếm). Thanh đáy: Trang chủ, Danh mục, Gọi, Zalo. Bỏ hai nút nổi.

### 2.7 Hệ thống hình ảnh

| Thành phần | Quy định đề xuất |
|---|---|
| Màu chính | Navy `#2D3877` cho header, tiêu đề, nút phụ |
| Màu hành động | Đỏ `#C8161D` cho nút mua và giá |
| Màu nhấn | Vàng `#FFC20E` chỉ cho nhãn khuyến mãi |
| Nền | `#F5F6F8`, thẻ trắng, viền `#E5E7EB` |
| Chữ | Inter; H1 24–28, H2 20–22, nội dung 15–16, phụ 13 |
| Khoảng cách | Bội số 4; container 1200 |
| Bo góc | 8px |
| Vùng bấm | tối thiểu 44px trên mobile |
| Banner | Tối đa 2 màu chủ đạo mỗi banner, một thông điệp, một nút |

### 2.8 Lời viết giao diện

- Nút: “Mua ngay”, “Thêm vào giỏ”, “Gọi tư vấn”, “Chat Zalo”.
- Ưu đãi ghi rõ điều kiện và ngày hết hạn.
- Không viết hoa toàn bộ tên sản phẩm.

---

## Phần 3. Lộ trình

| Giai đoạn | Thời gian ước tính | Việc | Nghiệm thu |
|---|---|---|---|
| 0. Sửa nhanh | 3–5 ngày | Phân lại danh mục, gỡ banner cũ, sửa lỗi chữ và giờ hotline, sửa màu tổng tiền mua kèm, thêm giá gốc thật, sửa link `#` | `/tivi` chỉ còn tivi và phụ kiện tivi |
| 1. Hiệu năng | 1 tuần | Nén ảnh WebP, giảm số sản phẩm trang chủ, cache, rà plugin | LCP mobile dưới 2,5s |
| 2. Thiết kế | 2 tuần | Wireframe và mockup: chủ, danh mục, sản phẩm, đặt hàng (desktop + mobile) | Được duyệt |
| 3. Dựng theme | 3 tuần | Làm trên child theme, môi trường thử | Đạt bố cục mục 2.6 |
| 4. Kiểm thử, phát hành | 1 tuần | Đặt hàng thử, đo tốc độ, SEO, theo dõi chuyển đổi | Giữ URL cũ, không lỗi 404 mới |

## Cần chủ website cung cấp

- Số liệu truy cập và đơn hàng hiện tại.
- Giá gốc, chính sách trả góp, phí và thời gian lắp đặt theo khu vực.
- Giờ hotline và thông tin pháp lý chính xác.
- File logo gốc, ảnh kho, ảnh lắp đặt thực tế.
