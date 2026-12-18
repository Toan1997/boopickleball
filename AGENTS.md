# Boopickleball — Quy ước phát triển

Dùng file này làm điểm tham chiếu khi thêm trang, section hoặc tính năng. Các đường dẫn dưới đây tính từ thư mục gốc của repo. Khi đổi quy ước chung, cập nhật cả mã đang chạy và file này.

## Tài liệu cho người quản trị

- Hướng dẫn chỉnh sửa nội dung hằng ngày bằng tiếng Việt nằm tại `docs/huong-dan-su-dung.md`, ảnh thao tác thật có đánh số nằm trong `docs/images/`. Tài liệu dành cho người dùng, giữ thao tác nội dung/ảnh/video/FAQ/giá/liên hệ; không đưa các bước triển khai, database, cấu hình hệ thống hoặc sửa mã vào tài liệu này. Giữ đường dẫn ảnh tương đối khi chuyển hoặc convert tài liệu. `docs/README.md` là trang bắt đầu đọc.
- Khi thay đổi giao diện hoặc chức năng quản trị, cập nhật mục hướng dẫn và ảnh liên quan. Gallery dùng chung trong Media hiện không kéo thả trực tiếp các thẻ; có thể bỏ khỏi danh sách chưa lưu rồi chọn lại theo thứ tự, giữ Cmd/Ctrl để chọn nhiều ảnh, xác nhận và Save. Custom Gallery của Elementor có màn chỉnh gallery riêng.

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

- Dùng tiền tố `bp-` cho class mới và giới hạn CSS vào trang Boopickleball (`body.boopickleball-page`). Section dùng `.bp-row` có vùng nội dung tối đa `1240px` và khoảng lề ngang `--bp-inset`. Dùng `--bp-space` cho khoảng cách dọc giữa các section. Mốc mobile phổ biến là `767px`; các trang có menu dài chuyển sang menu thu gọn từ `1399px` trở xuống để tránh mục điều hướng xuống dòng hoặc chồng lên nội dung. Dùng nút `.bp-action` cho CTA chung và giữ trạng thái focus dễ nhận ra khi dùng bàn phím.
- Giữ kiểu chữ của trang đang sửa. Giao diện chung dùng `--bp-serif` cho tiêu đề và Inter cho nội dung. Các mẫu Camp, Guides và Private có kiểu chữ riêng trong `style.css`.
- Nội dung hiển thị trên website dùng tiếng Anh. Giữ một H1 mô tả trang, dùng H2 cho section và alt mô tả cho ảnh nội dung.

### Tải CSS và JavaScript

- Dùng LiteSpeed Cache cho page cache trên hosting LiteSpeed. Plugin và cấu hình được cài sẵn trên local để đồng bộ cùng source/database. Bật Enable Cache và Browser Cache (7 ngày), TTL HTML 24 giờ; tắt cache người dùng đăng nhập, REST, trang đăng nhập, cache riêng mobile, Object Cache và Guest Mode. Giữ các tùy chọn CSS/JS minify/combine/defer, LQIP, lazy load thêm và image optimization của LiteSpeed ở trạng thái tắt vì theme con và Converter for Media đã xử lý tương ứng. Local MAMP dùng Apache nên Page Cache chỉ hoạt động trên server có LSCache. Sau khi chuyển môi trường, mở **LiteSpeed Cache → Cache**, lưu lại để plugin cập nhật các quy tắc theo domain đích rồi **Toolbox → Purge → Purge All**; kiểm tra bằng header `X-LiteSpeed-Cache: hit` trên trang công khai. Không chuyển thư mục cache sinh tự động `wp-content/litespeed/` hoặc `.htaccess.bk`.
- LiteSpeed bật tự xóa toàn bộ cache khi cập nhật trang vì Guides và các trang coaching dùng dữ liệu chung. `bp_purge_shared_content_cache()` trong `inc/frontend-performance.php` gọi API LiteSpeed khi sửa Programs & Pricing, liên hệ, ba gallery dùng chung hoặc menu. Khi thêm dữ liệu chung mới ảnh hưởng nhiều trang, bổ sung hook xóa cache tương ứng. Khi chỉ upload code CSS/JS/PHP qua FTP, xóa cache sau khi upload.

- `inc/frontend-performance.php` chỉ bỏ tài nguyên demo/plugin dư trên trang Boopickleball dùng **Elementor Canvas** hoặc mẫu **Boopickleball Policy** và nội dung tự hiển thị bằng widget/shortcode của theme con. Giữ CSS nền của Becca, CSS/JS nền của Elementor và các font đang dùng. Không sửa trực tiếp theme cha hoặc plugin để tối ưu tải trang.
- Kiểm tra cả dữ liệu Elementor và nội dung trang trước khi bỏ các thư viện Qi, Becca Core/Membership, Slider Revolution, WooCommerce, Contact Form 7 và feed mạng xã hội. Khi có widget ngoài danh sách hỗ trợ, shortcode bên ngoài hoặc markup plugin, giữ lại tài nguyên bình thường cho trang đó. Khi thêm widget/shortcode tự hiển thị mới, cập nhật danh sách hỗ trợ trong file này; không cho phép widget phụ thuộc plugin chỉ để giảm số tệp. Trang có header/footer theme cha, WordPress Preview, Customizer và Elementor Preview giữ tài nguyên bình thường.
- JavaScript công khai của Boopickleball dùng chiến lược `defer` qua API WordPress, giữ thứ tự phụ thuộc. Không dùng bộ lọc chuỗi HTML để ép `async` cho toàn bộ script. Video chỉ tải khi bấm phát. CSS `custom-style` của theme cha dùng `filemtime()` làm phiên bản trên các trang được tối ưu, tránh URL cache thay đổi ở mỗi lượt tải.
- Font web trên trang Boopickleball được lưu ở `wp-content/themes/becca-child/assets/fonts/`: Inter, Overpass, Instrument Serif và các font mặc định Roboto/Roboto Slab của Elementor, cùng giấy phép của từng bộ font. Dùng `fonts.css`, định dạng WOFF2, variable font khi có, `unicode-range` và `font-display: swap` để trình duyệt chỉ tải phần font cần sử dụng. `inc/local-fonts.php` chuyển các yêu cầu Google Fonts đã có bản local thành phụ thuộc của một stylesheet dùng chung. Giữ yêu cầu gốc nếu người dùng chọn font khác chưa có trong bộ local. Khi thêm font hoặc đổi độ đậm, cập nhật các tệp WOFF2, giấy phép và danh sách nhận diện cùng nhau. Chuyển toàn bộ thư mục font và mã nạp font lên server khi triển khai.
- Sau khi đổi cách tải, kiểm tra trang chủ, các trang coaching, Guides và chính sách; thử menu mobile, gallery/khung xem ảnh, tab hồ sơ, FAQ, phát video và Elementor Preview. So sánh số tệp và dung lượng CSS/JS trước/sau; tách số đo phản hồi server khỏi thời gian tải tài nguyên, không dùng dung lượng trước nén để khẳng định tốc độ thực tế trên hosting.
- Bộ plugin đang kích hoạt trên local gồm **Elementor**, **Becca Core**, **Becca Membership**, **Qode Framework**, **Converter for Media** và **WP Migrate Lite**. Các trang hiện tại không dùng Contact Form 7, Custom Twitter Feeds, Instagram Feed, Slider Revolution, Qi Addons, Qi Blocks hoặc WooCommerce; Envato Market chưa cấu hình token/tài khoản trên local. Các plugin này đã được tắt, giữ file để có thể bật lại khi cần. Becca Membership phải giữ: Becca Core truy cập hằng `BECCA_MEMBERSHIP_SHORTCODES_PATH` trong lúc đăng ký widget Elementor, nên tắt Membership gây lỗi PHP trên trang công khai. Theme Becca khai báo một số plugin demo là bắt buộc, có thể hiện thông báo kích hoạt lại trong admin. Khi thêm chức năng cần plugin mới, kiểm tra lại nội dung, trình sửa và các phụ thuộc trước khi đồng bộ lên server.

### Logo, favicon và tiêu đề tab

- Logo dùng biểu tượng bóng pickleball màu cherry, cùng chữ **Boopickleball**. Các file vector nằm trong `wp-content/themes/becca-child/assets/brand/`: `boopickleball-mark.svg` cho biểu tượng và `boopickleball-logo.svg` cho bản ngang. Class `.bp-brand` dùng biểu tượng SVG qua CSS cho cả header và footer, giữ tên thương hiệu dưới dạng chữ đọc được.
- Bản PNG nền trong suốt `boopickleball-site-icon.png` có kích thước 512 × 512. Favicon được đăng ký qua option WordPress `site_icon` và Media Library để WordPress tạo icon cho tab, thiết bị di động và trang quản trị. Có thể thay tại **Appearance → Customize → Site Identity → Site Icon**. Khi đưa lên server, chuyển cả media và option cùng với theme.
- Tên website trong **Settings → General** là **Boopickleball**. Tiêu đề tab trang chủ là **Pickleball Coaching in Da Nang, Vietnam | Coach Bo**, lưu tại `_boopickleball_seo_title`; sửa qua **Pages → Home → Search & Social Preview**. Các trang con giữ SEO title riêng. Dùng bộ thẻ SEO hiện có trong `functions.php`, tránh thêm một bộ `<title>` hoặc meta description khác.

### Nội dung SEO và liên kết nội bộ

- Nhắm đến khách quốc tế tìm dịch vụ pickleball tại Da Nang. Trang chủ dùng H1 **Pickleball Coaching in Da Nang, Vietnam**; tiêu đề trang Private, Introduction và Camp lấy tại **Settings → Programs & Pricing → Detail title**. SEO title và description sửa riêng trong **Search & Social Preview**. Bài Guides mới có topic sẽ tự tham gia bộ Schema và dùng Card summary khi bỏ trống SEO description.
- `inc/seo-content.php` cung cấp một graph `Organization`, `Person`, `WebSite`, `WebPage`, `BreadcrumbList`, `Service`, `CollectionPage` hoặc `Article` theo loại trang. Riêng Service của Private Coaching được render trong widget để lấy đúng địa điểm đang hiển thị, dùng cùng `@id` với liên kết từ graph. Logo, URL, tác giả và liên hệ lấy từ dữ liệu website. Chỉ dùng `VideoObject` khi có dữ liệu video hợp lệ; trang hiện có chủ yếu dùng video minh họa trong nội dung huấn luyện. Không tạo rating hoặc ngày đăng giả.
- Dùng `[bp_breadcrumb]` cho điều hướng cấp trang và `[bp_related_content]` để hiển thị các liên kết tới chương trình, Guides và bài liên quan. Dùng URL từ `boopickleball_page_url()`, loại trang chưa xuất bản khỏi link công khai. Có thể chuyển hoặc xóa widget shortcode liên kết trong Elementor; Private Coaching dùng khối trong template riêng. Khi thêm trang nội dung chính, bổ sung mapping nếu có link liên quan phù hợp. Hai bài Guides hiện có dùng `[bp_article_meta]` lấy ngày xuất bản thật và thông tin tác giả.
- `inc/seo-upgrade.php` áp dụng một lần khi quản trị viên mở WordPress Admin sau khi cập nhật theme; option `bp_seo_content_version` theo dõi phiên bản. Migration thay các giá trị mặc định cũ, giữ giá trị đã tùy chỉnh, cập nhật Elementor và autosave nếu có. Khi deploy riêng source lên server, mở Admin để thực hiện cập nhật rồi xóa LiteSpeed Cache và kiểm tra nội dung tại domain đích. Không cần ghi đè toàn bộ database chỉ để nhận các thay đổi SEO mặc định này.

### Sitemap và lập chỉ mục

- Dùng sitemap tự động của WordPress tại `/wp-sitemap.xml`; không tạo bản XML tĩnh. `inc/seo-sitemap.php` lọc bỏ các trang giỏ hàng, thanh toán, tài khoản và trang có mật khẩu, đồng thời bỏ sitemap tác giả. Trang cửa hàng được loại khi chưa có sản phẩm đã xuất bản, và tự được đưa lại vào sitemap khi có sản phẩm. Các trang tiện ích, cửa hàng rỗng, trang có mật khẩu và trang tác giả dùng `noindex` qua bộ thẻ robots của WordPress.
- Website đặt lịch qua WhatsApp/Facebook, dữ liệu chương trình lưu ở `bp_program_catalog`, không phụ thuộc WooCommerce. WooCommerce đã được tắt trên local sau khi kiểm tra không có sản phẩm hoặc đơn hàng; bốn trang Shop, Cart, Checkout và My Account chuyển về Draft để có thể khôi phục. `inc/seo-sitemap.php` vẫn loại các ID trang WooCommerce lấy từ option khi plugin đã tắt. Khi áp dụng trên server riêng, kiểm tra sản phẩm/đơn hàng ở server trước, cập nhật theme con, chuyển bốn trang tương ứng về Draft và tắt WooCommerce. Bật lại plugin và xuất bản các trang cần thiết nếu sau này triển khai thanh toán qua WooCommerce.
- Giữ các trang nội dung đã xuất bản trong sitemap, bao gồm trang chính, chương trình coaching, Guides và các trang nội dung mới được xuất bản sau này. WordPress tự phân trang sitemap, tạo URL theo domain/permalink hiện tại và xuất `lastmod` từ ngày sửa bài. Không chặn các trang `noindex` bằng `robots.txt`, vì crawler cần đọc được thẻ này.
- Sau khi đưa code và cấu hình lên domain thật, kiểm tra `/wp-sitemap.xml`, các sitemap con và `/robots.txt`, rồi gửi `https://boopickleball.com/wp-sitemap.xml` trong Google Search Console. Local không thể được Google thu thập. Việc chuẩn bị sitemap không tự gửi lên Google hoặc tự triển khai lên server. Khi website sẵn sàng lập chỉ mục, **Settings → Reading → Discourage search engines from indexing this site** phải tắt; nếu chủ website muốn tạm ngăn lập chỉ mục, cần giữ sitemap/robots nhất quán với lựa chọn đó.

## Ảnh và gallery

- Dùng `wp-content/themes/becca-child/boopickleball-photo-viewer.js` cho khung xem ảnh lớn. Với nút mở ảnh riêng, đặt `data-bp-lightbox` bằng URL ảnh đầy đủ. Ảnh thường trong nội dung Elementor và liên kết tới file ảnh được script nhận diện.
- Nhập alt tiếng Anh mô tả ảnh thật tại Media Library, hoặc trường alt riêng của widget. Poster video dùng alt Media Library nếu có; ảnh chỉ trang trí trong liên kết đã có nhãn Play và avatar cạnh tên có thể để `alt=""` để tránh đọc lặp. Ảnh hero hoặc ảnh minh họa nội dung cần alt phù hợp với ảnh đã chọn.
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
- Bật/tắt **Autoplay photos** riêng từng mục tại **Boopickleball Gallery → Content → Gallery** cho **Activities**, **Player Feedback** và **Custom Gallery** ở chế độ **Slider**, hoặc **Student Testimonials → Content → Slider**. Khi bật, đặt **Slide interval (seconds)** từ 1–120 giây, mặc định 5 giây. Widget mới mặc định tắt; Activities trên trang chủ local đã bật ở mức 5 giây. Shortcode nhận `autoplay="yes" interval="5"`. `boopickleball-reviews.js` chỉ tự chuyển trong vùng xem, không hiển thị nút Play/Pause trên slider ảnh, tạm dừng khi trỏ chuột, tương tác hoặc xem ảnh lớn và tôn trọng cài đặt giảm chuyển động. Autoplay tạm dừng trong trình chỉnh sửa Elementor; kiểm tra chuyển ảnh ở Preview hoặc trang công khai. Các thiết lập được lưu riêng trong dữ liệu Elementor của mỗi widget.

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
| Home | Student Testimonials | Tiêu đề, mô tả phương pháp huấn luyện, tiêu đề thẻ, dòng phụ và ảnh |
| Home | Meet Coach Bo | Tiêu đề, nội dung và ảnh của các tab **Coach**, **Player**, **Organizer**, cùng video thi đấu |
| Home | Let’s Connect | Tiêu đề, mô tả, nhãn nút và tin nhắn WhatsApp của từng thẻ. Đích liên hệ lấy từ **Settings → Boopickleball Contact**. |
| Private Coaching | Private Coaching Content | Nội dung giới thiệu, video, địa điểm sân, tiện ích, FAQ và điều hướng. Chỉnh tiêu đề trang, thời lượng và gói học tại **Settings → Programs & Pricing**. |
| Introduction to Pickleball, 3-Day Pickleball Camp | Boopickleball Course Accordion | Thêm, xóa và sắp xếp các mục. Chỉnh tiêu đề, nội dung định dạng và trạng thái mở sẵn. |

- Với video hoặc ảnh, chọn tệp trong Media Library. Khi thay ảnh bìa hoặc ảnh nội dung, cập nhật mô tả ảnh trong cùng nhóm nếu có.
- Các widget dùng bố cục cố định đọc cấu hình ô chỉnh sửa từ `wp-content/themes/becca-child/inc/content-layouts/fields.json` và dùng mẫu `.html` trong cùng thư mục. Dùng đường dẫn nội bộ hoặc ID Media cho dữ liệu mặc định.
- Giữ nhãn **Student Testimonials** và tiêu đề **Quality & Trust** theo yêu cầu. Nội dung ba thẻ **Practice with Purpose**, **Clarity in Every Lesson**, **Take It into the Game** giới thiệu phương pháp huấn luyện. Widget giữ ID nội bộ `boopickleball-content-testimonials` để tương thích dữ liệu cũ. Không gắn tên hoặc quốc gia học viên vào nội dung tự viết như một lời đánh giá thật. Khi sửa dữ liệu trực tiếp, cập nhật cả trang chủ và autosave Elementor của trang đó, giữ các chỉnh sửa khác của bản nháp.
- Tiêu đề FAQ chỉnh tại **Boopickleball FAQ → Content → Heading → Section title**. Tên nhà tài trợ và tiêu đề kinh nghiệm chỉnh trong các nhóm **Sponsor** và **Experience** của widget nhà tài trợ.

## Địa điểm huấn luyện

- Trang Private Coaching có section **Premium Location** sau bảng giá. Chỉnh tiêu đề, tên sân, địa chỉ, liên kết Maps, điểm đánh giá của sân và ghi chú tại **Private Coaching Content → Content → Premium Location**. Bản đồ Google Maps lấy địa điểm từ tên sân và địa chỉ, dùng iframe `loading="lazy"`. Khi đổi địa điểm, cập nhật liên kết Maps và rating cùng lúc. Xóa giá trị **Venue rating (out of 5)** để ẩn điểm đánh giá.
- Tại **Premium Location Amenities**, dùng **Add Amenity**, kéo sắp xếp hoặc bấm **×** để xóa thẻ tiện ích. Mỗi thẻ có tiêu đề và mô tả; danh sách rỗng sẽ ẩn lưới.
- Điểm Google Maps hiển thị là điểm của sân Picklehead My Khe Beach Club, kèm liên kết về hồ sơ sân; đây là giá trị tại thời điểm cập nhật, không đồng bộ tự động. Dữ liệu có cấu trúc `Service` liên kết `SportsActivityLocation` theo thông tin địa điểm đang hiển thị. Chỉ khai báo `AggregateRating` khi có dữ liệu đánh giá trực tiếp và đủ điều kiện theo Google Review Snippet. Sitemap không quyết định việc Google hiển thị sao.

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
| Home | Frequently Answered Questions, các nhóm và câu hỏi tùy chỉnh | FAQ cũ giữ trạng thái mở hiện có. Các câu đóng mở độc lập. | **Boopickleball FAQ → Content → Groups → chọn nhóm → Questions → Open by default**, ngay dưới **Answer**. Có thể bật cho nhiều câu hoặc tắt hết. |
| Private Coaching | FAQ, 5 câu | Tất cả thu gọn. Các câu đóng mở độc lập. | Chỉnh nội dung trong **Private Coaching Content → Content → FAQ 1–5**. Trạng thái mặc định nằm trong `.bp-pv-faq-list` của `wp-content/themes/becca-child/inc/content-layouts/private-coaching.html`. |
| Introduction to Pickleball | FAQ | Ban đầu tất cả thu gọn. Các câu đóng mở độc lập. | **Boopickleball Course Accordion → Content → Accordion → Items**. Dùng bố cục **Lesson FAQ**. |
| 3-Day Pickleball Camp | Thông tin và câu hỏi về camp | Ban đầu mở **Camp Program Information**. Các nhóm đóng mở độc lập. | **Boopickleball Course Accordion → Content → Accordion → Items**. Dùng bố cục **Camp information**. |

**Guides**, **Pickleball Kitchen Control Drill** và **Where to Play Pickleball in Da Nang** có nút **Menu** thu gọn trên mobile. Các trang trong bảng cũng có menu mobile riêng với trạng thái mặc định thu gọn.

- Trong widget **Boopickleball Course Accordion**, chọn **Add Item** để thêm, bấm **×** để bỏ và kéo để đổi thứ tự. Mỗi mục có **Title**, **Content** hỗ trợ danh sách, chữ đậm và liên kết, cùng **Open by default**. Có thể bật mở sẵn cho nhiều mục.
- Widget nằm trong `wp-content/themes/becca-child/inc/course-accordion-widget.php`. Sau khi cập nhật theme, mở từng trang cũ bằng Elementor để `inc/course-accordion-upgrade.php` chuyển khối HTML theo bố cục tương ứng. Quá trình chuyển giữ vị trí widget, nội dung và trạng thái mở hiện có.

## FAQ trang chủ

- Chỉnh nội dung trong Elementor qua widget **Boopickleball FAQ → Content → Groups**. Bấm **Add Group**, nhập **Group title**, rồi bấm **Add Question** trong nhóm để nhập **Question** và **Answer**. Bấm **Update** để lưu. Có thể thêm nhiều nhóm và câu hỏi, đổi tên nhóm, nhân bản, xóa hết hoặc kéo để đổi thứ tự ở từng cấp. **Open by default** điều khiển trạng thái mở ban đầu của từng câu. Mục **Heading** có hướng dẫn sử dụng.
- Widget dùng `wp-content/themes/becca-child/inc/faq-widget.php` và các class `.bp-home-faq` trong `style.css`. Danh sách lưu ở `faq_groups`, mỗi nhóm có `group_title` và `questions`. Hai nhóm cũ **Bookings & Cancellation.** và **Equipments & Additional Players.** được chuyển sang danh sách mới, giữ câu hỏi, câu trả lời, ID và trạng thái mở hiện có. Danh sách nhóm đã xóa hết phải được lưu rỗng, không tự tạo lại nhóm cũ. Nhóm chỉ hiển thị khi có tiêu đề và ít nhất một câu hỏi, câu trả lời đầy đủ. Điều khiển lồng nhau dùng chung `bp_training_groups` và `boopickleball-training-editor.js` để thao tác thêm/sắp xếp câu hỏi không tác động lên danh sách nhóm.
- Câu hỏi và câu trả lời lưu trong dữ liệu Elementor của trang chủ, nên cần đồng bộ dữ liệu trang khi đưa thay đổi nội dung lên server. Khi cập nhật trực tiếp, giữ nội dung khác của trang và mọi autosave hiện có.

## Nhà tài trợ và kinh nghiệm

- Chỉnh widget **Boopickleball Sponsor & Experience** trong Elementor để thay logo, lời giới thiệu, trích dẫn và số liệu. Logo lấy từ Media Library. Dùng phiên bản màu chính thức và ghi đúng nguồn hoặc ngữ cảnh cho các số liệu, ví dụ ảnh chụp hồ sơ DUPR.
- Trong **Content → Experience → Metrics**, bấm **Add Metric**, nhập **Value** và **Label**, kéo để đổi thứ tự hoặc bấm **×** để xóa. Khung chỉ hiển thị các mục có đủ giá trị và nhãn. Xóa hết mục để ẩn khung số liệu.
- Khung số liệu **Coaching in Numbers** hiển thị 4 cột trên một hàng ở màn hình từ 768px; màn hình nhỏ hơn dùng 2 cột. Các mục thêm sau tự xuống hàng tiếp theo.

## Guides tự cập nhật

- Thêm hoặc sửa bài tại **Pages**. Tiêu đề thẻ lấy từ tiêu đề trang WordPress. Trong **Guides Library**, chọn **Guide topic**, nhập **Card summary** và dùng **Choose Cover** nếu muốn chọn ảnh riêng cho thẻ. Khi để trống ảnh riêng, thẻ dùng **Featured Image**.
- Chọn **Pin to top of Guides** để đưa bài lên đầu. Trang **Guides** tự lấy trang đã xuất bản theo nhóm **Drills & Training** hoặc **Where to Play**. Chọn **Do not list in Guides** để bỏ thẻ khỏi danh sách. Khách vẫn vào được trang chi tiết bằng URL nếu trang còn xuất bản.
- Khu vực danh sách dùng shortcode `[bp_guides_library]` trong Elementor. Phần nội dung bên trong shortcode là khối giới thiệu lớp học bên cạnh danh sách. Danh sách lấy dữ liệu từ meta `_bp_guide_card` trong WordPress. Hai bài cũ giữ URL, nhóm, ảnh bìa và mô tả hiện có khi nâng cấp.
- Sáu bài Guides dành cho khách quốc tế được tạo từ `inc/guides-content.php` và các bài tiếng Anh trong `inc/guide-content/`. Sau khi mở WordPress Admin trên môi trường mới, seeder tạo trang Elementor Canvas, ảnh từ Media Library, SEO title, description, topic, byline Boopickleball và liên kết nội bộ. Option `bp_guide_content_seeded_v1` lưu trạng thái; bài đã tạo được sửa độc lập trong Elementor, không ghi đè nội dung hoặc tạo lại bài đã xóa khi deploy lại. Bài giới thiệu khách quốc tế được ghim đầu Guides, sửa/ bỏ ghim tại **Guides Library**. Các bài mới dùng key `guide-*` để nhận giao diện và Article Schema như các bài cũ.
- Với sáu bài này, sửa Heading trong phần đầu, Image để thay ảnh bìa, Text Editor để chỉnh nội dung định dạng, và Search & Social Preview để chỉnh SEO. Đổi cả tên trang và Heading nếu cần đổi tiêu đề. Bài giá dùng shortcode `[bp_guide_prices]` lấy mức giá chương trình và gói học đang hiển thị từ `bp_program_catalog`, không nhập lại giá trong bài. Các liên kết nội bộ dùng shortcode `boopickleball_link` theo key của trang, và khối liên quan dùng `[bp_related_content]`. Khi thêm bài mới, ưu tiên câu hỏi thực tế của khách quốc tế, ảnh thật, dữ liệu nội bộ và nguồn chính thức cho luật chơi/địa điểm; giá, ngôn ngữ, lịch và phụ phí cần xác nhận theo thông tin đang có.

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

- Local dùng **Settings → Permalinks → Post name** (`/%postname%/`), ví dụ `http://localhost:8888/private-coaching/`, không có `/index.php/` trong URL công khai. Apache cần `mod_rewrite` và cho phép `.htaccess`; sau khi đổi permalink, lưu lại để WordPress tạo rewrite rules. WordPress chuyển hướng 301 từ URL trang cũ có `/index.php/` sang URL mới. Khi triển khai lên server, kiểm tra lại rewrite, chuyển hướng, canonical và sitemap theo domain đích; không tự coi cấu hình local đã được áp dụng lên server.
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
