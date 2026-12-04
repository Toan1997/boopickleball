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
- **Pro Player Collab Gallery** hiển thị toàn bộ ảnh theo lưới, 5 cột trên màn hình lớn và 3 cột trên mobile. Nút chuyển ảnh chỉ có trong khung xem lớn. **Activities** và **Player Feedback** dùng slider ảnh thu nhỏ và có thể mở từng ảnh để xem lớn.
- Lưu gallery bằng ID ảnh của WordPress Media Library. Dùng `wp_get_attachment_image()` cho ảnh thu nhỏ và URL bản đầy đủ cho khung xem. Người quản trị thay ảnh gallery dùng chung trong menu Media. Nút **Remove** chỉ bỏ ảnh khỏi gallery đang sửa và giữ ảnh trong Media Library.

| Widget hoặc shortcode trong Elementor | Quản lý ảnh trong WordPress | Option trong database |
| --- | --- | --- |
| Boopickleball Gallery → Activities | Media → Activities Gallery | `bp_activities_gallery_ids` |
| Boopickleball Gallery → Player Feedback | Media → Player Feedback Gallery | `bp_player_feedback_gallery_ids` |
| Boopickleball Gallery → Pro Player Collab Gallery | Media → Pro Player Collab Gallery | `bp_training_gallery_ids` |
| Boopickleball Gallery → Custom Gallery | Elementor → Content → Gallery → Gallery images | Dữ liệu Elementor của từng widget |

Các shortcode và trang quản lý nằm trong `wp-content/themes/becca-child/inc/activities-gallery.php`. Giao diện chọn và tải ảnh trong admin dùng `boopickleball-activities-admin.js` trong cùng theme.

- Chỉnh tiêu đề của ba gallery qua **Elementor → Boopickleball Gallery → Content → Gallery → Gallery title**. Các shortcode cũ `[bp_training_gallery]`, `[bp_activities_section]` và `[bp_player_feedback_gallery]` vẫn dùng cùng danh sách ảnh trong Media.
- Với một bộ ảnh riêng, kéo **Boopickleball Gallery** vào trang trong Elementor, chọn **Custom Gallery**, nhập **Gallery title**, chọn **Layout** (**Grid** hoặc **Slider**) rồi thêm, bỏ hoặc sắp xếp ảnh trong **Gallery images**. Khi dùng lại section, có thể đổi danh sách ảnh ngay trong widget mới. Mỗi widget lưu danh sách riêng.
- **Autoplay photos** mặc định tắt cho mọi slider ảnh. Bật riêng từng mục tại **Boopickleball Gallery → Content → Gallery** cho **Activities**, **Player Feedback** và **Custom Gallery** ở chế độ **Slider**, hoặc **Student Testimonials → Content → Slider**. Khi bật, `boopickleball-reviews.js` chuyển ảnh sau mỗi 5 giây trong vùng xem, có nút dừng và chạy tiếp, tạm dừng khi tương tác hoặc xem ảnh lớn và tôn trọng cài đặt giảm chuyển động.

### Lọc ảnh và video trong Media Library

- Trong **Media → Library** hoặc cửa sổ **Media Library** khi chọn tệp ở Elementor, dùng **All media groups** để lọc theo **Training**, **Match Play**, **Activities** hoặc **Feedback**. Có thể kết hợp với ô tìm kiếm và bộ lọc loại tệp của WordPress. Ở dạng danh sách, chọn nhóm rồi bấm **Filter**.
- Chọn hoặc sửa một ảnh hoặc video, rồi tích các nhóm tại **Media groups** trong chi tiết tệp. Có thể chọn nhiều nhóm cho cùng một tệp. Ở trang **Edit Media**, bấm **Update** để lưu.
- Nhóm dùng taxonomy `bp_media_group` và gắn với ID tệp trong Media Library. Khi quản trị viên lần đầu mở Media Library trên một database chưa được phân nhóm, theme gắn nhóm theo các gallery và widget video hiện có. Media tải lên sau đó chọn nhóm trong chi tiết tệp. Nếu ảnh bìa cũ chỉ có trên FTP, cần có bản ghi Media Library của ảnh đó để lọc theo nhóm. Chuyển các bản ghi Media cùng dữ liệu nhóm khi đồng bộ giữa local và server.

## Chỉnh nội dung trong Elementor

Mở trang với **Edit with Elementor**, chọn widget rồi vào **Content**. Chỉnh tiêu đề của widget **Heading** tại **Content → Title**.

| Trang | Widget | Nội dung chỉnh được |
| --- | --- | --- |
| Home | Homepage Buttons, Training Shortcuts | Nhãn và đích của các nút |
| Home | Personalized Pro Drill Videos, Practice Plyometric Videos | Thêm, xóa và sắp xếp nhóm hoặc video. Chỉnh tiêu đề, mô tả, ảnh bìa, thời lượng và trạng thái mở sẵn. |
| Home | Match Play Videos, Pro Athlete Collaboration Videos | Thêm, xóa và sắp xếp video. Chỉnh tiêu đề, mô tả, ảnh bìa và thời lượng. |
| Home | Student Testimonials | Tiêu đề, lời nhận xét, tên, dòng **From** và ảnh học viên |
| Home | Meet Coach Bo | Tiêu đề, nội dung và ảnh của các tab **Coach**, **Player**, **Organizer**, cùng video thi đấu |
| Home | Let’s Connect | Tiêu đề, mô tả, nhãn nút và tin nhắn WhatsApp của từng thẻ. Đích liên hệ lấy từ **Settings → Boopickleball Contact**. |
| Private Coaching | Private Coaching Content | Nội dung giới thiệu, video, FAQ và điều hướng. Chỉnh tiêu đề trang, thời lượng và gói học tại **Settings → Programs & Pricing**. |
| Introduction to Pickleball, 3-Day Pickleball Camp | Boopickleball Course Accordion | Thêm, xóa và sắp xếp các mục. Chỉnh tiêu đề, nội dung định dạng và trạng thái mở sẵn. |

- Với video hoặc ảnh, chọn tệp trong Media Library. Khi thay ảnh bìa hoặc ảnh nội dung, cập nhật mô tả ảnh trong cùng nhóm nếu có.
- Các widget dùng bố cục cố định đọc cấu hình ô chỉnh sửa từ `wp-content/themes/becca-child/inc/content-layouts/fields.json` và dùng mẫu `.html` trong cùng thư mục. Dùng đường dẫn nội bộ hoặc ID Media cho dữ liệu mặc định.
- Tiêu đề FAQ chỉnh tại **Boopickleball FAQ → Content → Heading → Section title**. Tên nhà tài trợ và tiêu đề kinh nghiệm chỉnh trong các nhóm **Sponsor** và **Experience** của widget nhà tài trợ.

## Thêm section ảnh hoặc video

Đặt tiêu đề và mô tả section bằng Elementor, rồi chọn widget theo cách sắp xếp nội dung.

| Bố cục | Cách làm trong Elementor |
| --- | --- |
| Ảnh dạng lưới hoặc slider | Thêm **Boopickleball Gallery → Custom Gallery**. Chọn **Layout** và dùng **Gallery images** để thêm, bỏ hoặc kéo sắp xếp. Nếu có nhiều nhóm ảnh riêng, đặt một widget **Custom Gallery** cho mỗi nhóm. |
| Danh sách video dạng thẻ | Dùng **Match Play Videos** hoặc **Pro Athlete Collaboration Videos**, rồi vào **Content → Videos → Add Video**. Chọn **Video**, thêm **Poster image** và nhập tiêu đề, mô tả, thời lượng khi có. Kéo để sắp xếp hoặc bấm **×** để bỏ một video khỏi danh sách. |
| Video chia nhóm đóng mở | Dùng **Personalized Pro Drill Videos** hoặc **Practice Plyometric Videos**. Vào **Content → Groups → Add Group** rồi mở nhóm và chọn **Videos → Add Video**. Mỗi nhóm có **Open by default**. Bấm **×** trên nhóm để bỏ cả nhóm khỏi widget. |

- Khi tạo biến thể video mới trong theme con, kế thừa `Boopickleball_Flat_Videos_Widget` cho danh sách video hoặc `Boopickleball_Training_Videos_Widget` cho nhóm đóng mở. Hai lớp nằm trong `wp-content/themes/becca-child/inc/training-videos-widget.php` và dùng chung thẻ video `.bp-media-item`, nút `.bp-play` và `boopickleball-video.js` để tải video khi người xem bấm phát. Khai báo tên và dữ liệu mặc định của layout trong `fields.json` rồi đăng ký lớp widget cùng các widget hiện có. Layout mới có thể bắt đầu với danh sách rỗng.
- Khi chuyển widget cũ sang danh sách chỉnh sửa được, chuyển dữ liệu cũ theo thứ tự hiện có và giữ ID ảnh, URL video, tiêu đề, mô tả, thời lượng và trạng thái mở. Lưu danh sách Elementor, kể cả danh sách đã xóa hết. Dùng ID Media và các tiện ích hiển thị ảnh theo mục **Ảnh và gallery** cho section ảnh mới.

## Các mục đóng mở (accordion)

| Trang | Mục | Trạng thái khi tải trang | Chỗ chỉnh |
| --- | --- | --- | --- |
| Home | Personalized Pro Drill | Mở sẵn **Fast Exchanges** theo thiết lập gốc. Các nhóm đóng mở độc lập. | **Personalized Pro Drill Videos → Content → Groups → chọn nhóm → Open by default**. Có thể bật cho nhiều nhóm. |
| Home | Practice Plyometric | Mở sẵn **Beginner** theo thiết lập gốc. Các nhóm đóng mở độc lập. | **Practice Plyometric Videos → Content → Groups → chọn nhóm → Open by default**. Có thể bật cho nhiều nhóm. |
| Home | Frequently Answered Questions, 7 câu trong 2 nhóm | FAQ cũ giữ câu hợp lệ đầu tiên mở sẵn. Các câu đóng mở độc lập. | **Boopickleball FAQ → Content → nhóm câu hỏi → Questions → Open by default**, ngay dưới **Answer**. Có thể bật cho nhiều câu hoặc tắt hết. |
| Private Coaching | FAQ, 5 câu | Tất cả thu gọn. Các câu đóng mở độc lập. | Chỉnh nội dung trong **Private Coaching Content → Content → FAQ 1–5**. Trạng thái mặc định nằm trong `.bp-pv-faq-list` của `wp-content/themes/becca-child/inc/content-layouts/private-coaching.html`. |
| Introduction to Pickleball | FAQ | Ban đầu tất cả thu gọn. Các câu đóng mở độc lập. | **Boopickleball Course Accordion → Content → Accordion → Items**. Dùng bố cục **Lesson FAQ**. |
| 3-Day Pickleball Camp | Thông tin và câu hỏi về camp | Ban đầu mở **Camp Program Information**. Các nhóm đóng mở độc lập. | **Boopickleball Course Accordion → Content → Accordion → Items**. Dùng bố cục **Camp information**. |

**Guides**, **Pickleball Kitchen Control Drill** và **Where to Play Pickleball in Da Nang** có nút **Menu** thu gọn trên mobile. Các trang trong bảng cũng có menu mobile riêng với trạng thái mặc định thu gọn.

- Trong widget **Boopickleball Course Accordion**, chọn **Add Item** để thêm, bấm **×** để bỏ và kéo để đổi thứ tự. Mỗi mục có **Title**, **Content** hỗ trợ danh sách, chữ đậm và liên kết, cùng **Open by default**. Có thể bật mở sẵn cho nhiều mục.
- Widget nằm trong `wp-content/themes/becca-child/inc/course-accordion-widget.php`. Sau khi cập nhật theme, mở từng trang cũ bằng Elementor để `inc/course-accordion-upgrade.php` chuyển khối HTML theo bố cục tương ứng. Quá trình chuyển giữ vị trí widget, nội dung và trạng thái mở hiện có.

## FAQ trang chủ

- Chỉnh nội dung trong Elementor qua widget **Boopickleball FAQ**. Widget có hai danh sách câu hỏi riêng **Bookings & Cancellation.** và **Equipments & Additional Players.**. Thêm, sửa, xóa hoặc kéo để đổi thứ tự các mục trong từng danh sách.
- Widget dùng `wp-content/themes/becca-child/inc/faq-widget.php` và các class `.bp-home-faq` trong `style.css`. Giữ nguyên hai tiêu đề nhóm. Câu hỏi và câu trả lời lưu trong dữ liệu Elementor của trang chủ, nên cần đồng bộ dữ liệu trang khi đưa thay đổi nội dung lên server.

## Nhà tài trợ và kinh nghiệm

- Chỉnh widget **Boopickleball Sponsor & Experience** trong Elementor để thay logo, lời giới thiệu, trích dẫn và số liệu. Logo lấy từ Media Library. Dùng phiên bản màu chính thức và ghi đúng nguồn hoặc ngữ cảnh cho các số liệu, ví dụ ảnh chụp hồ sơ DUPR.
- Trong **Content → Experience → Metrics**, bấm **Add Metric**, nhập **Value** và **Label**, kéo để đổi thứ tự hoặc bấm **×** để xóa. Khung tự xuống hàng theo chiều rộng và chỉ hiển thị các mục có đủ giá trị và nhãn. Xóa hết mục để ẩn khung số liệu.

## Guides tự cập nhật

- Thêm hoặc sửa bài tại **Pages**. Tiêu đề thẻ lấy từ tiêu đề trang WordPress. Trong **Guides Library**, chọn **Guide topic**, nhập **Card summary** và dùng **Choose Cover** nếu muốn chọn ảnh riêng cho thẻ. Khi để trống ảnh riêng, thẻ dùng **Featured Image**.
- Chọn **Pin to top of Guides** để đưa bài lên đầu. Trang **Guides** tự lấy trang đã xuất bản theo nhóm **Drills & Training** hoặc **Where to Play**. Chọn **Do not list in Guides** để bỏ thẻ khỏi danh sách. Khách vẫn vào được trang chi tiết bằng URL nếu trang còn xuất bản.
- Khu vực danh sách dùng shortcode `[bp_guides_library]` trong Elementor. Phần nội dung bên trong shortcode là khối giới thiệu lớp học bên cạnh danh sách. Danh sách lấy dữ liệu từ meta `_bp_guide_card` trong WordPress. Hai bài cũ giữ URL, nhóm, ảnh bìa và mô tả hiện có khi nâng cấp.

## Content Hub trong WordPress Admin

- Mở **Boopickleball Content** trên thanh quản trị để tìm nhanh các trang chính, trang coaching, bài Guides, gallery ảnh, **Programs & Pricing**, thông tin liên hệ, Pages và Media Library.
- Bấm **Edit with Elementor** để sửa nội dung và bố cục của trang; **Page settings** mở trình sửa trang WordPress; **View page** chỉ hiện với trang đã xuất bản. Trạng thái trang hiển thị cạnh tên.
- Trong **Photo Galleries**, bấm **Manage gallery** để thêm, bỏ hoặc sắp xếp ảnh của Activities, Player Feedback hoặc Pro Player Collab Gallery. Thao tác Remove khỏi gallery không xóa tệp trong Media Library.
- **Manage programs** và **Manage contact details** mở màn cài đặt chung. Menu ẩn các khu vực mà tài khoản hiện tại không có quyền sửa.
- Các thẻ trang cho biết đủ hay thiếu **SEO title**, **SEO description**, **Featured image** và **Image alt text**. Mở **Page settings** rồi tìm hộp **Search & Social Preview** để sửa SEO title và description. Chỉnh alt text của ảnh trong Media Library.
- Phần **Content readiness** phía đầu trang đếm số trang đạt checklist, số trang cần xem lại và tổng mục còn thiếu. **Recommended next steps** có nút **Open** dẫn tới trang WordPress hoặc tệp ảnh tương ứng. Đây là gợi ý kiểm tra thủ công, không tự thay đổi hay xuất bản nội dung.
- Trang quản lý nằm trong `wp-content/themes/becca-child/inc/content-hub.php` và chỉ hiển thị trong Admin; dashboard không thay đổi giao diện công khai. Khi thêm trang hoặc gallery mới, cập nhật `bp_content_hub_page_groups()` hoặc danh sách Photo Galleries rồi cập nhật mục này.

## Footer chính sách

- Chỉnh thứ tự hoặc nhãn liên kết tại **Appearance → Menus → Footer Policies**. Nội dung từng trang chỉnh tại **Pages** với mẫu **Boopickleball Policy**.
- Menu dùng đích là trang WordPress. Người có quyền sửa trang có thể xem trước các bản nháp khi đăng nhập. Khách truy cập chỉ thấy liên kết tới các trang đã xuất bản.

## Programs & Pricing

- Chỉnh thẻ chương trình, giá, ảnh và đích đặt lịch tại **Settings → Programs & Pricing**. Trường **Display order** có số nhỏ hiển thị trước. Khi để trống **Homepage link**, nút trên trang chủ tự dùng URL của trang chi tiết. **Show on homepage** chỉ điều khiển thẻ trên trang chủ.
- Trong **Private Coaching Packages**, dùng **Add Package**, **Remove Package** hoặc **Show this package**. Giá **From** lấy từ gói đang hiển thị có giá thấp nhất. Với **Introduction to Pickleball** và **3-Day Pickleball Camp**, giá nhập một lần áp dụng cho cả trang chủ và khu vực giá ở trang chi tiết.
- Dữ liệu lưu trong option `bp_program_catalog`. Khi mở **Settings → Programs & Pricing** lần đầu trên một database chưa có option, theme đọc ba chương trình và ba gói hiện tại từ dữ liệu Elementor của môi trường đó. Khi đồng bộ giữa local và server, chuyển option cùng các bản ghi Media tương ứng nếu muốn dùng lại dữ liệu đã chỉnh.

## Thông tin liên hệ và đặt lịch

- Vào **WordPress Admin → Settings → Boopickleball Contact** để đổi số WhatsApp, URL Facebook và email công việc. Số Việt Nam bắt đầu bằng `0` được chuyển sang định dạng `84`. Để trống một kênh để tắt nút của kênh đó. Khi nâng cấp, trang lấy các liên kết hợp lệ đã lưu trong widget **Let’s Connect** làm giá trị ban đầu.
- **Let’s Connect**, cụm nút nổi và nút liên hệ ở bước đặt lịch của **Private Coaching**, **Introduction to Pickleball** và **3-Day Pickleball Camp** dùng cài đặt chung. Đổi nội dung tin nhắn WhatsApp của từng thẻ trong **Let’s Connect → Content**. Các liên kết menu tới `#contact` và nút chọn gói dẫn người xem đến đúng mục trên trang.
- Khi thêm nút liên hệ trong Elementor, dùng shortcode như `[boopickleball_contact channel="whatsapp" message="Hi Coach Bo, I’d like to book a lesson."]Book via WhatsApp[/boopickleball_contact]`. Các kênh là `whatsapp`, `facebook` và `email`. Code và option `bp_contact_settings` nằm trong `wp-content/themes/becca-child/inc/contact-settings.php`. Cài đặt được lưu theo từng website trong database.

## Đồng bộ local và server

- CSS, JavaScript, PHP thuộc theme con. Vị trí widget, nội dung Elementor và danh sách ảnh của gallery thuộc database. File ảnh thuộc `wp-content/uploads/`. Khi đưa thay đổi lên server, chuyển theo đúng phần đã sửa. Với gallery, đồng bộ dữ liệu Media Library và các ID đã chọn cùng file ảnh.
- Dùng `home_url()`, `get_permalink()` và API Media của WordPress để tạo URL theo môi trường. Khi chuyển dữ liệu Elementor sang domain khác, dùng công cụ thay URL xử lý được dữ liệu WordPress đã serialize. Sao lưu database trước khi đồng bộ và giữ các chỉnh sửa chỉ có trên server.

### Tự xuất SQL đã đổi URL qua WordPress

1. Trên **web nguồn**, cài [WP Migrate Lite](https://wordpress.org/plugins/wp-migrate-db/) và mở **Tools → WP Migrate → Migrate → Export**. Chọn **Database** và **Tables → Export all tables with prefix `wp_odinbi`**. Bỏ các bộ lọc loại dữ liệu nếu muốn sao lưu đầy đủ. Tiền tố của bản dump hiện tại là `wp_odinbi` và có 76 bảng. Số bảng có thể thay đổi khi cài hoặc gỡ plugin.
2. Để trống ô thay URL trong **Standard Find & Replace** vì dòng đó chỉ tìm phần bắt đầu bằng `//`. Thay vào đó, thêm một dòng trong **Custom Find & Replace** theo chiều cần chuyển để đổi cả `http` và `https`. Dùng URL đầy đủ, không thêm dấu `/` ở cuối. Ô đường dẫn thư mục có thể để trống nếu chưa biết đường dẫn thật của đích. Bấm **Export** để tạo SQL đã đổi URL. [Hướng dẫn Find & Replace](https://deliciousbrains.com/wp-migrate-db-pro/doc/find-and-replace/)

   | Chiều chuyển | Find | Replace |
   | --- | --- | --- |
   | Local → Server | `http://localhost:8888` | `https://boopickleball.com` |
   | Server → Local | `https://boopickleball.com` | `http://localhost:8888` |

3. Sao lưu database đích. Trong **phpMyAdmin**, chọn database đích rồi dùng **Import** để tải SQL lên. Nếu dùng database mới, cập nhật `wp-config.php` ở đích với thông tin kết nối và `$table_prefix = 'wp_odinbi';`. Giữ riêng cấu hình cho mỗi môi trường.
4. Nếu hosting báo `#1273` với `utf8mb4_0900_ai_ci`, đổi riêng các khai báo `COLLATE` trong `CREATE TABLE` sang `utf8mb4_unicode_520_ci` trên bản sao SQL. Nếu file có `CREATE DATABASE` hoặc `USE` trỏ về database nguồn, bỏ hai dòng đó để phpMyAdmin dùng database đang chọn. Dùng **Find & Replace** của plugin cho URL trong dữ liệu thay vì thay chuỗi toàn file SQL.
5. Chuyển ảnh và video mới trong `wp-content/uploads/` cùng phiên bản theme con. Mở trang chủ, kiểm tra ảnh, FAQ và gallery, rồi kiểm tra **Settings → General** để xác nhận hai URL của website đúng với môi trường đích.
