# JVS — Thiết bị Giáo dục & Văn phòng

Website B2B giới thiệu sản phẩm và giải pháp thiết bị giáo dục, thiết bị văn phòng cho JVS, xây dựng trên nền tảng **WordPress + WooCommerce** và chạy qua **Docker**.

---

## Phần 1: Cấu hình kỹ thuật & Triển khai (Dành cho Dev / Ops)

### 1. Môi trường & Cài đặt (WAMP / XAMPP / Laragon hoặc Docker)

#### Cách A: Chạy trên WAMP / XAMPP / Laragon
1. Copy source vào thư mục web root:
   - **WAMP**: `C:\wamp64\www\jvs`
   - **XAMPP**: `C:\xampp\htdocs\jvs`
   - **Laragon**: `C:\laragon\www\jvs` (chạy qua `http://jvs.test` hoặc `http://localhost/jvs`)
2. Bật **Apache** (hoặc **Nginx** trên Laragon) và **MySQL**.
3. Mở **phpMyAdmin** (hoặc **HeidiSQL** trên Laragon), tạo database `jvs_db` (UTF-8 / `utf8mb4_unicode_ci`) và import file `.sql` của dự án.
4. Kiểm tra thông số kết nối & URL trong `wp-config.php` (khi dùng Laragon `http://jvs.test` hoặc đưa lên hosting/server mới thì đổi lại cho khớp):
   - `DB_NAME`: `jvs_db`
   - `DB_HOST`: `127.0.0.1`
   - `WP_HOME` / `WP_SITEURL`: `http://localhost/jvs` (hoặc `http://jvs.test` / domain thực tế)
5. Truy cập website: `http://localhost/jvs` (hoặc `http://jvs.test`) — trang quản trị thêm `/wp-admin`.

#### Cách B: Chạy qua Docker
- **WordPress (`jvs_wp_app`)**: `wordpress:7.1.5-php8.3-apache` — `http://wordpress.local:8090`
- **Database (`jvs_wp_db`)**: MySQL 8
- **phpMyAdmin (`jvs_wp_phpmyadmin`)**: `http://localhost:8081`

Khởi động dự án:

```powershell
docker compose up -d
```

### 2. Cấu trúc giao diện (`blocksy-child`)
Giao diện sử dụng child theme `wp-content/themes/blocksy-child/` trên nền **Blocksy**, viết bằng **CSS thuần** (không dùng Tailwind hay framework CSS ngoài).

- `front-page.php`: Bố cục trang chủ gồm 12 khối theo thiết kế B2B.
- `header.php`, `footer.php`: Header 2 hàng (tìm kiếm theo tên/model/thương hiệu, hotline, báo giá, menu) và Footer 4 cột.
- `page-gioi-thieu.php`, `page-giai-phap.php`, `page-du-an.php`, `single-jvs_project.php`, `page-dich-vu.php`, `home.php` (`/tin-tuc/`), `page-lien-he.php`: Các template trang con dùng chung header/footer JVS.
- `woocommerce/archive-product.php`, `woocommerce/single-product.php`: Catalog B2B và trang chi tiết sản phẩm.
- `template-parts/home/`: Các phần nội dung cấu hình được của trang chủ (`hero-bento.php`, `commitments.php`, `solutions.php`, `process.php`, `cta-banner.php`).
- `inc/jvs-home-settings.php`: Trang cài đặt **JVS Trang chủ** trong WP Admin (6 tab) cho phép chỉnh sửa chữ, ảnh và thông tin liên hệ không cần chạm code.
- `inc/jvs-inner-customizer.php`: Customizer **Header trang con (JVS)** (ảnh nền header cho Giải pháp, Dự án, Dịch vụ, Tin tức, Liên hệ; tông chữ; bật/tắt mục **Dịch vụ** trên menu).
- `inc/jvs-footer-customizer.php`: Customizer **Footer (JVS)** (số cột, tỷ lệ cột, tông màu nền, bản quyền).
- `inc/jvs-shortcodes.php`, `inc/jvs-page-blocks.php`, `inc/jvs-projects.php`, `inc/jvs-news.php`, `inc/jvs-catalog.php`, `inc/jvs-contact-form.php`: Shortcode, block và custom post types (`jvs_project`, `jvs_lead`).
- `assets/css/`: `jvs-layout.css`, `jvs-home.css`, `jvs-inner-pages.css`, `jvs-catalog.css`, `jvs-pdp.css`, `jvs-news.css`, `jvs-contact.css`, `jvs-about.css`.

### 3. Khóa phiên bản & Bảo vệ hệ thống
- `Dockerfile`: Cố định image `wordpress:7.1.5-php8.3-apache`.
- `wp-config.php`: Khóa cập nhật tự động và khóa cài/sửa plugin, theme từ trang quản trị (`DISALLOW_FILE_MODS`, `AUTOMATIC_UPDATER_DISABLED`, `WP_AUTO_UPDATE_CORE`).
- `wp-content/mu-plugins/disable-update-notices.php`: Ẩn thông báo cập nhật trong WP Admin.

---

## Phần 2: Hướng dẫn quản trị Website (`wp-admin`)

### 1. Đăng nhập quản trị
- Truy cập: `/wp-admin`
- Lưu ý: Website đã khóa tính năng tự động cập nhật và cài/sửa plugin, theme trong quản trị để đảm bảo ổn định giao diện.

### 2. Chỉnh nội dung Trang chủ (**JVS Trang chủ**)
Trong menu trái WP Admin, chọn **JVS Trang chủ** (`jvs-home-settings`). Giao diện gồm **6 tab**:
1. **1. Banner chính**: Chỉnh tiêu đề, mô tả, nút bấm, ảnh banner chính và các khối hero trên trang chủ.
2. **2. Giải pháp**: Chỉnh tiêu đề và các nhóm giải pháp hiển thị ở trang chủ (và đồng bộ sang trang `/giai-phap/`).
3. **3. Dự án & Thương hiệu**: Chỉnh phần giới thiệu dự án và logo/thương hiệu đối tác.
4. **4. Liên hệ & Hotline**: Chỉnh số hotline, email, địa chỉ hiển thị trên header/footer/form.
5. **5. Footer**: Chỉnh logo, mô tả ngắn, thông tin bản quyền mặc định cho chân trang.
6. **6. Sản phẩm nổi bật**: Chọn hoặc cấu hình danh sách sản phẩm hiển thị nổi bật trên trang chủ.

> Sau khi chỉnh ở từng tab, bấm **Lưu cài đặt** ở cuối trang.

### 3. Tùy biến Header trang con, Menu Dịch vụ & Footer (**Giao diện → Tùy biến**)
Vào **Giao diện (Appearance) → Tùy biến (Customize)**:

#### A. **Header trang con (JVS)**
Dùng để thêm/đổi **ảnh nền phần tiêu đề + breadcrumb** của các trang con:
- **Ảnh nền trang Giải pháp** (`/giai-phap/`)
- **Ảnh nền trang Dự án (và Chi tiết dự án)** (`/du-an/`, `/du-an/...`)
- **Ảnh nền trang Dịch vụ** (`/dich-vu/`)
- **Ảnh nền trang Tin tức** (`/tin-tuc/`)
- **Ảnh nền trang Liên hệ** (`/lien-he/`)
- **Ảnh nền mặc định (dự phòng)**: Tự áp dụng cho các trang trên nếu chưa chọn ảnh riêng. Nếu để trống cả hai, nền sẽ giữ màu xám nhạt mặc định.
- **Tông chữ khi có ảnh nền**:
  - *Chữ trắng + lớp phủ tối mờ*: Phù hợp khi dùng ảnh chụp hoặc ảnh tối.
  - *Chữ tối + lớp phủ sáng mờ*: Phù hợp khi dùng ảnh nền sáng/nhạt.
- **Hiển thị mục "Dịch vụ" trên menu chính**:
  - Bỏ chọn = Ẩn liên kết **Dịch vụ** khỏi thanh menu đầu trang.
  - Tích chọn = Hiện lại liên kết **Dịch vụ** trên thanh menu đầu trang.

#### B. **Footer (JVS)**
- Chọn **Số cột hiển thị** (2 / 3 / 4 cột), **Tỷ lệ chiều rộng cột**, **Tông màu nền Footer** (Sáng / Tối / Đỏ thương hiệu JVS) và **Dòng bản quyền (Bottom)**.
- Để chỉnh nội dung từng cột linh hoạt (Menu, Form, Ảnh, QR, Giờ làm việc...), vào **Tùy biến → Widgets → Footer — Cột 1..4**.

> Sau khi chỉnh trong Customizer, bấm **Đăng (Publish)** ở góc trên cùng để áp dụng ra website.

### 4. Quản lý Sản phẩm & Danh mục (**Sản phẩm / Products**)
Vào **Sản phẩm (Products)**:
- **Thêm / sửa sản phẩm**: Nhập tên sản phẩm, **SKU / Mã model** (hỗ trợ tìm kiếm nhanh theo model), ảnh sản phẩm, mô tả ngắn, thông số kỹ thuật và tình trạng kho.
- **Giá bán**:
  - Nhập giá > `0`: hiển thị giá tiền tệ (`₫`).
  - Nhập `0`: hiển thị `0₫`.
  - **Để trống giá**: Website tự hiển thị chữ **`Liên hệ`** kèm nút **Yêu cầu báo giá sản phẩm này** (tự động điền sẵn tên sản phẩm và model vào form ở trang `/lien-he/`).
- **Danh mục & Thương hiệu**: Quản lý trong **Sản phẩm → Danh mục (Categories)**. Bộ lọc ở trang `/san-pham/` tự phân tách danh mục thiết bị, thương hiệu và tình trạng hàng.

### 5. Quản lý Dự án (**Dự án**)
Vào **Dự án** trong menu trái WP Admin (và **Dự án → Nhóm giải pháp** để thêm/sửa các nhóm lọc như `Giáo dục`, `Phòng họp`, `An ninh`). Khi thêm mới hoặc bấm **Sửa dự án**, điền đủ 3 phần rồi bấm **Save / Cập nhật**:
1. **Cột cài đặt bên phải (tab Dự án)**:
   - **Chọn ảnh đại diện dự án**: Ảnh hiển thị ở danh sách `/du-an/` và khung ảnh lớn bên trái trang chi tiết.
   - **Add an excerpt...** *(Tóm tắt)*: Đoạn giới thiệu ngắn hiển thị ngay dưới tiêu đề ở trang chi tiết dự án (tùy chọn).
   - **Nhóm giải pháp** *(cuộn cột bên phải xuống dưới nút Move to trash)*: Tích chọn nhóm (`Giáo dục`, `Phòng họp`, `An ninh`...) để khách hàng lọc được trên `/du-an/` và hiển thị đúng badge thay cho chữ mặc định `Dự án`.
2. **Hộp Meta Boxes → Thông tin công trình** *(nửa dưới màn hình soạn thảo)*:
   - **Mô tả ngắn trên thẻ danh sách**: Hiện dưới tiêu đề ở trang `/du-an/` (nếu để trống sẽ tự lấy phần Tóm tắt).
   - **Đơn vị triển khai**, **Khu vực**, **Phạm vi thực hiện**, **Thiết bị chủ lực**: Hiển thị trong bảng *Thông tin công trình* ở trang chi tiết.
   - **Điểm nhấn triển khai & hiệu quả vận hành**: Nhập **mỗi ý trên 1 dòng** (nhấn `Enter` để xuống dòng).
3. **Khung viết bài phía trên**: Có thể nhập thêm mô tả chi tiết, hình ảnh thực tế công trình (tùy chọn; để trống vẫn hiển thị đầy đủ các mục trên).

> Nếu không thấy hộp **Nhóm giải pháp** hoặc **Thông tin công trình**, bấm biểu tượng **`⋮`** (góc trên bên phải trình soạn thảo) → **Tùy chọn (Preferences) → Bảng (Panels)** và bật lại.

### 6. Quản lý Tin tức (**Bài viết / Posts**)
- Vào **Bài viết (Posts)** để thêm/sửa bài viết tin tức, tư vấn và gắn chuyên mục.
- Trang danh sách `/tin-tuc/` lấy tiêu đề từ **Trang → Tin tức**. Nếu nội dung trang để trống sẽ dùng bố cục mặc định; nếu muốn đổi kiểu hiển thị, có thể chèn shortcode/pattern như `[jvs_news_editorial]`, `[jvs_news_hover_zoom]`, `[jvs_news_image_overlay]`, `[jvs_news_card_grid]`, hoặc `[jvs_news_minimal_cards]`.

### 7. Quản lý Các trang nội dung (**Trang / Pages**)
Vào **Trang (Pages)** để sửa nội dung bằng trình soạn thảo khối (Gutenberg):
- **Giới thiệu** (`/gioi-thieu/`): Chỉnh tiêu đề, số liệu, chứng nhận phân phối, nội dung giới thiệu.
- **Giải pháp** (`/giai-phap/`): Nếu để trống nội dung, hệ thống tự hiển thị 4 gói giải pháp mặc định + quy trình + dự án liên quan + form tư vấn.
- **Dịch vụ** (`/dich-vu/`): Nếu để trống nội dung, hệ thống tự hiển thị 4 nhóm dịch vụ B2B mặc định + quy trình + CTA liên hệ.
- **Liên hệ** (`/lien-he/`): Có sẵn form tư vấn và bản đồ; có thể chèn/sắp xếp lại bằng shortcode `[jvs_contact_form]` và `[jvs_contact_map]`.

### 8. Xem Yêu cầu tư vấn / Báo giá (**Yêu cầu tư vấn**)
- Khi khách hàng gửi form yêu cầu báo giá hoặc tư vấn trên website, thông tin sẽ được lưu tại mục **Yêu cầu tư vấn** trong menu trái WP Admin để nhân viên kinh doanh theo dõi và phản hồi.
