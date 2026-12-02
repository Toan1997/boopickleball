# Boopickleball — Quy ước phát triển

Dùng file này làm điểm tham chiếu khi thêm trang, section hoặc tính năng. Các đường dẫn dưới đây tính từ thư mục gốc của repo. Khi đổi quy ước chung, cập nhật cả mã đang chạy và file này.

## Theme và giao diện

- Sửa giao diện trong theme **Becca Child** tại `wp-content/themes/becca-child/`. `functions.php` nạp CSS, JavaScript và shortcode. Dùng các component có sẵn trong theme con để giữ giao diện nhất quán.
- Lấy token từ `wp-content/themes/becca-child/style.css` và dùng `var(...)` cho section mới. `--bp-navy` và `--bp-blue` là tên cũ hiện theo màu cherry. Dùng tên `--bp-cherry` cho mã mới. Khi đổi bảng màu, rà khối `Unified warm palette` và các nhóm biến `--bp-ref-*`, `--bp-pv-*` của mẫu trang cũ để màu không bị ghi đè.

| Mục đích | Token dùng chung | Giá trị hiện tại |
| --- | --- | --- |
| Màu chính và tiêu đề | `--bp-cherry`, `--bp-ink` | `#7a1835` |
| Nút khi hover | `--bp-cherry-hover` | `#5d1028` |
| Nền trang | `--bp-paper` | `#f8f5f2` |
| Nền chuyển nhẹ | `--bp-surface-gradient` | `#f8f5f2` → `#f2eeeb` |
| Nền thẻ | `--bp-card-surface` | `#fff` |
| Chữ phụ và đường viền | `--bp-muted`, `--bp-line` | `#674650`, `#e8dfdc` |

- Dùng tiền tố `bp-` cho class mới và giới hạn CSS vào trang Boopickleball (`body.boopickleball-page`). Section dùng `.bp-row` có vùng nội dung tối đa `1240px` và khoảng lề ngang `--bp-inset`. Dùng `--bp-space` cho khoảng cách dọc giữa các section. Mốc mobile phổ biến là `767px`. Dùng nút `.bp-action` cho CTA chung và giữ trạng thái focus dễ nhận ra khi dùng bàn phím.
- Giữ kiểu chữ của trang đang sửa. Giao diện chung dùng `--bp-serif` cho tiêu đề và Inter cho nội dung. Các mẫu Camp, Guides và Private có kiểu chữ riêng trong `style.css`.
- Nội dung hiển thị trên website dùng tiếng Anh. Giữ một H1 mô tả trang, dùng H2 cho section và alt mô tả cho ảnh nội dung.

## Ảnh và gallery

- Dùng `wp-content/themes/becca-child/boopickleball-photo-viewer.js` cho khung xem ảnh lớn. Với nút mở ảnh riêng, đặt `data-bp-lightbox` bằng URL ảnh đầy đủ. Ảnh thường trong nội dung Elementor và liên kết tới file ảnh được script nhận diện.
- Khung xem dùng `object-fit: contain` để hiển thị trọn ảnh. Khi có nhiều ảnh, chuyển bằng nút ← / → hoặc phím mũi tên trong cùng gallery hoặc section. Ảnh bìa video vẫn là nút phát. Với ảnh thẻ Guides, nút `+` mở ảnh lớn và ảnh dẫn vào bài viết.
- **Training Gallery** hiển thị toàn bộ ảnh theo lưới, 5 cột trên màn hình lớn và 3 cột trên mobile. Nút chuyển ảnh chỉ có trong khung xem lớn. **Activities** và **Player Feedback** dùng slider ảnh thu nhỏ và có thể mở từng ảnh để xem lớn.
- Lưu gallery bằng ID ảnh của WordPress Media Library. Dùng `wp_get_attachment_image()` cho ảnh thu nhỏ và URL bản đầy đủ cho khung xem. Người quản trị thay ảnh trong menu Media. Nút **Remove** chỉ bỏ ảnh khỏi gallery đang sửa và giữ ảnh trong Media Library.

| Widget Shortcode trong Elementor | Quản lý ảnh trong WordPress | Option trong database |
| --- | --- | --- |
| `[bp_activities_section]` | Media → Activities Gallery | `bp_activities_gallery_ids` |
| `[bp_player_feedback_gallery]` | Media → Player Feedback Gallery | `bp_player_feedback_gallery_ids` |
| `[bp_training_gallery]` | Media → Training Gallery | `bp_training_gallery_ids` |

Các shortcode và trang quản lý nằm trong `wp-content/themes/becca-child/inc/activities-gallery.php`. Giao diện chọn và tải ảnh trong admin dùng `boopickleball-activities-admin.js` trong cùng theme.

## FAQ trang chủ

- Chỉnh nội dung trong Elementor qua widget **Boopickleball FAQ**. Widget có hai danh sách câu hỏi riêng **Bookings & Cancellation.** và **Equipments & Additional Players.**. Thêm, sửa, xóa hoặc kéo để đổi thứ tự các mục trong từng danh sách.
- Widget dùng `wp-content/themes/becca-child/inc/faq-widget.php` và các class `.bp-home-faq` trong `style.css`. Giữ nguyên hai tiêu đề nhóm. Câu hỏi và câu trả lời lưu trong dữ liệu Elementor của trang chủ, nên cần đồng bộ dữ liệu trang khi đưa thay đổi nội dung lên server.

## Đồng bộ local và server

- CSS, JavaScript, PHP thuộc theme con. Vị trí widget, nội dung Elementor và danh sách ảnh của gallery thuộc database. File ảnh thuộc `wp-content/uploads/`. Khi đưa thay đổi lên server, chuyển theo đúng phần đã sửa. Với gallery, đồng bộ dữ liệu Media Library và các ID đã chọn cùng file ảnh.
- Dùng `home_url()`, `get_permalink()` và API Media của WordPress để tạo URL theo môi trường. Khi chuyển dữ liệu Elementor sang domain khác, dùng công cụ thay URL xử lý được dữ liệu WordPress đã serialize. Sao lưu database trước khi đồng bộ và giữ các chỉnh sửa chỉ có trên server.
