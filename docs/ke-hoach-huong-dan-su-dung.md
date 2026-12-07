# Kế hoạch tài liệu hướng dẫn sử dụng Boopickleball

- Ngày lập: 05/12/2026.
- Trạng thái: đã triển khai tài liệu chi tiết và ảnh thao tác ngày 05/12/2026. Xem [Hướng dẫn sử dụng](huong-dan-su-dung.md).
- Ngôn ngữ hướng dẫn: tiếng Việt; giữ nguyên tên menu, trường nhập và nút tiếng Anh như trên giao diện.
- Người đọc: người quản trị và người biên tập nội dung, không cần biết lập trình.
- Định dạng bàn giao: Markdown (`.md`) và ảnh minh họa đi kèm. Chủ website tự chuyển sang PDF hoặc HTML khi cần.

## 1. Mục tiêu

Hướng dẫn người dùng tự vận hành toàn bộ chức năng đã phát triển: thêm, sửa, xóa, nhân bản, di chuyển hoặc sắp xếp nội dung; cấu hình trong WordPress Admin; lưu, xuất bản và kiểm tra kết quả ngoài website.

Mỗi hướng dẫn phải chỉ rõ vị trí vào chức năng, ý nghĩa trường nhập, tác động của thao tác và cách khôi phục khi cần. Phân biệt các thao tác có sẵn trong Admin với phần cần người phát triển sửa code.

## 2. Định dạng và tổ chức thư mục

Cấu trúc dự kiến khi thực hiện tài liệu:

```text
docs/
├── ke-hoach-huong-dan-su-dung.md
├── huong-dan-su-dung.md
└── images/
    ├── 01-tong-quan/
    ├── 02-elementor/
    ├── 03-trang-chu/
    ├── 04-media/
    ├── 05-video/
    ├── 06-gallery-slider/
    ├── 07-faq/
    ├── 08-coach-so-lieu/
    ├── 09-programs-pricing/
    ├── 10-trang-chuong-trinh/
    ├── 11-guides/
    ├── 12-lien-he/
    ├── 13-chinh-sach-menu/
    ├── 14-thuong-hieu-seo/
    └── 15-sao-luu-dong-bo/
```

- Một tài liệu hướng dẫn chính, chia chương bằng heading và có mục lục.
- Dùng Markdown phổ thông: heading, danh sách đánh số, bảng và ảnh; tránh HTML riêng hoặc tính năng chỉ có ở một trình đọc.
- Ảnh dùng PNG/JPG với đường dẫn tương đối. Khi chuyển hoặc gửi tài liệu phải giữ thư mục ảnh đi kèm.
- Tên file ảnh không dấu, có số chương và số thứ tự để dễ quản lý.
- Ghi ngày cập nhật và môi trường chụp hình ở đầu tài liệu.
- Chưa tạo ảnh hoặc liên kết ảnh giả trong giai đoạn lập kế hoạch.

Ví dụ cú pháp ảnh khi đã có ảnh thật:

```markdown
![Bước 2: chọn nhóm Fast Exchanges trong Elementor](images/05-video/05-02-chon-nhom-fast-exchanges.png)

Hình 5.2 — ① Mở Content; ② Chọn Groups; ③ Mở Fast Exchanges.
```

## 3. Danh mục nội dung cần hướng dẫn

| Chương | Chức năng | Thao tác và cấu hình cần trình bày |
| --- | --- | --- |
| 01 | Bắt đầu sử dụng | Đăng nhập, phân biệt local/live, Dashboard, quyền tài khoản, mở Boopickleball Content và tìm đúng trang cần sửa. |
| 02 | Thao tác Elementor | Edit with Elementor, Navigator, chọn section/column/widget, sửa chữ và liên kết, thêm, nhân bản, xóa, kéo đổi vị trí, ẩn/hiện theo thiết bị, Preview, Update/Publish, History và Revisions theo giao diện thực tế. |
| 03 | Trang chủ | Chỉnh tiêu đề, mô tả, nội dung mở đầu, Homepage Buttons, Training Shortcuts, đích nút và vị trí các section. Xác định vị trí chỉnh menu điều hướng hiện có. |
| 04 | Media Library | Upload ảnh/video, tìm kiếm, lọc nhóm Training/Match Play/Activities/Feedback, gắn nhiều nhóm, sửa tên và alt ảnh, chọn lại media, phân biệt bỏ khỏi widget với xóa file khỏi thư viện. |
| 05 | Video | Personalized Pro Drill, Practice Plyometric, Match Play và Pro Athlete Collaboration: thêm/sửa/xóa video; chọn video, poster, tiêu đề, mô tả, thời lượng; thêm/sửa/xóa và sắp xếp nhóm; sắp xếp video; Open by default. Kiểm chứng cách chuyển video giữa nhóm trước khi viết hướng dẫn. |
| 06 | Gallery và slider | Activities, Player Feedback, Pro Player Collab và Custom Gallery: thêm/bỏ/sắp xếp ảnh, sửa tiêu đề, chọn Grid/Slider, bật/tắt Autoplay photos, đặt Slide interval (seconds), kiểm tra Preview và khung xem ảnh lớn. |
| 07 | FAQ trang chủ | Thêm/sửa/xóa/nhân bản và sắp xếp nhóm, thêm/sửa/xóa/nhân bản và sắp xếp câu hỏi, sửa Answer, Open by default, điều kiện để nhóm/câu hỏi hiển thị. |
| 08 | Coach, nhà tài trợ và số liệu | Meet Coach Bo và các tab Coach/Player/Organizer; ảnh và video; Student Testimonials/Quality & Trust; logo và nội dung nhà tài trợ; quote và người trích dẫn; thêm/sửa/xóa/sắp xếp Metrics trong Coaching in Numbers. |
| 09 | Programs & Pricing | Sửa ba chương trình hiện có, ảnh, giá, thời lượng, thứ tự, đích nút và Show on homepage; thêm/sửa/xóa/sắp xếp/ẩn hiện Private Coaching Packages; giải thích cách lấy giá From. |
| 10 | Trang chi tiết chương trình | Private Coaching, Introduction to Pickleball, 3-Day Pickleball Camp: nội dung, video, nút, FAQ; thêm/sửa/xóa/sắp xếp accordion và trạng thái mở sẵn ở những widget hỗ trợ. |
| 11 | Guides | Tạo/sửa trang Guides, nội dung bài, Guide topic, Card summary, Choose Cover, Featured Image, Pin to top of Guides, Do not list in Guides; xuất bản, chuyển nháp, đưa vào thùng rác và khôi phục. |
| 12 | Liên hệ và đặt lịch | Settings → Boopickleball Contact: WhatsApp, Facebook, email; tắt kênh bằng cách để trống; sửa tin nhắn và nhãn nút trong Let's Connect; kiểm tra nút nổi và liên kết đặt lịch trên các trang chương trình. |
| 13 | Chính sách và menu footer | Sửa nội dung các trang chính sách, Draft/Publish, chọn mẫu Boopickleball Policy; Appearance → Menus → Footer Policies: thêm/bỏ liên kết, đổi nhãn/thứ tự và gán vị trí menu; kiểm tra bằng khách chưa đăng nhập. |
| 14 | Thương hiệu, SEO và cấu hình chung | Tên website, Site Icon/favicon, vị trí quản lý logo, SEO title/description, ảnh chia sẻ theo trường thực có, alt ảnh, Content readiness, Recommended next steps, URL website, Post name, Reading, sitemap và Search Console. |
| 15 | Sao lưu, đồng bộ và khôi phục | Sao lưu database, export/import, thay URL local/live bằng công cụ hỗ trợ dữ liệu WordPress, chuyển theme/uploads, phân biệt dữ liệu và file, xử lý cache và kiểm tra sau triển khai. |

### Những điểm cần giải thích chính xác

- Chỉ hướng dẫn thêm/xóa ở nơi chức năng đó thực sự được hỗ trợ. Danh sách chương trình hiện có và danh sách gói Private Coaching có khả năng chỉnh sửa khác nhau.
- Tách di chuyển cả section, đổi thứ tự nhóm, đổi thứ tự mục trong nhóm và chuyển mục sang nhóm khác. Không mặc định mọi danh sách đều kéo thả được qua nhóm.
- Gallery dùng chung quản lý ảnh qua Media; Custom Gallery quản lý danh sách riêng trong widget.
- Bỏ ảnh/video khỏi một danh sách không đồng nghĩa với xóa file khỏi Media Library.
- Xóa một nhóm có thể bỏ toàn bộ mục con khỏi widget; minh họa phạm vi tác động trước thao tác.
- Autoplay có thiết lập bật/tắt và số giây trong Elementor; slider ảnh không có nút Play/Pause ngoài website. Autoplay không chạy trong chế độ chỉnh sửa Elementor.
- Một số nội dung có bố cục cố định hoặc số trường cố định; không mô tả như danh sách có thể thêm vô hạn.
- Chính sách đã Publish mới hiển thị với khách. Người có quyền sửa có thể thấy liên kết xem trước bản nháp khi đăng nhập.
- Sitemap WordPress tự cập nhật theo trang đã xuất bản; không cần sửa XML thủ công. Gửi sitemap không đồng nghĩa với đã được lập chỉ mục hoặc có thứ hạng tìm kiếm.
- Thay đổi nội dung, menu và cấu hình thường nằm trong database; CSS/JS/PHP nằm trong theme; ảnh/video nằm trong uploads và có bản ghi Media đi kèm.
- Đối chiếu nơi cấu hình logo thực tế: phân biệt favicon đổi được trong Admin với biểu tượng thương hiệu hiện dùng asset của theme.
- Thao tác thay URL hệ thống, import database và khôi phục phải có bước sao lưu và giải thích tác động tới môi trường đích.

## 4. Mẫu thống nhất cho mỗi bài hướng dẫn

1. **Tên công việc:** ví dụ “Thêm video vào Fast Exchanges”.
2. **Kết quả:** người dùng sẽ thay đổi được gì và thay đổi xuất hiện ở đâu.
3. **Điều kiện:** quyền tài khoản, trang cần mở, media cần chuẩn bị nếu có.
4. **Đường dẫn vào:** menu → màn hình → widget → nhóm thiết lập.
5. **Các bước thao tác:** mỗi bước có một hành động chính, ghi rõ nút/trường và giá trị cần nhập.
6. **Ảnh minh họa:** ảnh thật, đánh số vị trí bấm/nhập, chú thích khớp các bước.
7. **Lưu:** chỉ rõ Save Changes, Update hoặc Publish tương ứng màn hình.
8. **Kiểm tra:** reload để xác nhận đã lưu; mở website và kiểm tra kết quả; kiểm tra mobile hoặc chế độ khách khi phù hợp.
9. **Hoàn tác:** History/Revisions, Trash/Restore hoặc thao tác khôi phục tương ứng đã kiểm chứng.
10. **Lỗi thường gặp:** nêu nguyên nhân và cách xử lý liên quan đúng chức năng.

Không chỉ viết “chỉnh trong Elementor”; phải chỉ ra đúng trang, tên widget và nhóm trường.

## 5. Quy cách ảnh minh họa

- Chụp trực tiếp WordPress Admin, Elementor và kết quả ngoài website trên môi trường local đầy đủ chức năng.
- Kiểm tra các mục chính trên live ở chế độ công khai để tài liệu không nhầm giữa dữ liệu local và live. Không ghi rằng đã truy cập Admin live nếu chưa có phiên truy cập.
- Ưu tiên ảnh desktop rõ chữ; thêm ảnh mobile cho bước có khác biệt về cách hiển thị.
- Dự kiến 40–60 ảnh; số lượng điều chỉnh sau kiểm kê, ưu tiên đủ để làm theo.
- Mỗi quy trình cần ảnh đường dẫn vào, ảnh thao tác quan trọng và ảnh kết quả. Quy trình dài chia thành nhiều ảnh.
- Dùng vòng tròn số ① ② ③ hoặc nhãn số nổi bật, khung khoanh trường nhập và mũi tên chỉ thao tác kéo/thả.
- Với di chuyển, có ảnh trước/sau và chỉ rõ tay nắm kéo, vị trí thả.
- Số trên ảnh phải trùng phần giải thích cạnh ảnh; thứ tự bước trong bài không bị nhảy.
- Giữ đủ giao diện xung quanh để người dùng nhận ra màn hình, không crop quá sát.
- Che mật khẩu, cookie/token, thông tin tài khoản và dữ liệu cá nhân không cần thiết.
- Tên file có cấu trúc `chuong-thu-tu-hanh-dong.png`, ví dụ `07-03-them-cau-hoi.png`.
- Ghi chú ảnh chụp ở local; URL và một số nhãn trên live có thể khác theo cấu hình thực tế.

## 6. Cách thực hiện và kiểm chứng

### Giai đoạn 1 — Kiểm kê giao diện thực tế

- Mở từng màn hình Admin và widget trong danh mục chương 01–15.
- Lập bảng đối chiếu: chức năng → vị trí quản lý → quyền cần có → thao tác hỗ trợ → ảnh cần chụp.
- Kiểm tra tên nút, trường nhập và đường dẫn thực tế, đặc biệt các danh sách lồng nhau.
- Xác nhận phần nào thuộc cấu hình Admin và phần nào cần sửa theme.

### Giai đoạn 2 — Hoàn thành hai bài mẫu

- Bài 1: thêm video vào Fast Exchanges, chọn poster, đặt tên/thời lượng, sắp xếp, lưu và kiểm tra.
- Bài 2: thêm nhóm FAQ, thêm câu hỏi/câu trả lời, chọn trạng thái mở, sắp xếp và lưu.
- Dùng hai bài để chốt mức chi tiết, cách đánh số và cách đặt ảnh trong Markdown trước khi áp dụng cho toàn bộ tài liệu.

### Giai đoạn 3 — Viết và chụp toàn bộ tài liệu

- Hoàn thiện theo thứ tự: thao tác cơ bản → nội dung/media → chương trình/liên hệ → SEO/chính sách → sao lưu/đồng bộ.
- Dùng bản nháp hoặc bản sao trang cho thao tác thêm/xóa phục vụ minh họa; dọn dữ liệu minh họa sau khi hoàn tất.
- Không thay đổi nội dung đang dùng trên live để tạo ảnh hướng dẫn.
- Đặt ảnh ngay sau bước liên quan; có alt và chú thích tiếng Việt.

### Giai đoạn 4 — Làm lại theo tài liệu

- Thực hiện lại từng quy trình từ đầu theo các bước đã viết.
- Kiểm tra thêm/sửa/xóa/sắp xếp ở từng chức năng có hỗ trợ, không chỉ kiểm tra nút Save.
- Reload để xác nhận trạng thái lưu và thứ tự vẫn đúng.
- Kiểm tra website ở chế độ khách, desktop và mobile khi liên quan.
- Với slider, kiểm tra autoplay ở Preview/trang công khai; với chính sách, kiểm tra khi chưa đăng nhập.
- Rà lại đường dẫn ảnh tương đối và mục lục trong Markdown.

### Giai đoạn 5 — Bàn giao

- Bàn giao `huong-dan-su-dung.md` cùng thư mục `images/`.
- Có bảng tra cứu nhanh “Muốn sửa gì → vào đâu”.
- Có phụ lục xử lý lỗi và ghi chú những phần cần người phát triển hỗ trợ.
- Kiểm tra tài liệu mở được bằng trình đọc Markdown thông thường.
- Không yêu cầu xuất PDF/HTML trong phạm vi hiện tại; chủ website tự convert sau.

## 7. Phụ lục xử lý lỗi dự kiến

| Tình huống | Nội dung cần hướng dẫn |
| --- | --- |
| Section bị mờ hoặc ẩn trong Elementor | Kiểm tra Responsive/Visibility của section và phần tử cha, thiết bị đang xem; đối chiếu Preview. |
| Slider không tự chạy | Kiểm tra bật autoplay, số giây, chế độ editor/Preview, hover/focus, khung ảnh lớn và tùy chọn giảm chuyển động của thiết bị. |
| Đã sửa nhưng website chưa đổi | Kiểm tra Update/Publish, đúng local/live, dữ liệu đã đồng bộ, cache và phiên khách. |
| Mất ảnh/video sau khi import | Kiểm tra file uploads, bản ghi Media, URL và ID được chọn trong widget/gallery. |
| Không thấy chính sách ngoài website | Kiểm tra Publish, menu Footer Policies, vị trí menu, theme hiện hành và cache. |
| URL vẫn có index.php | Kiểm tra Post name và rewrite trên hosting, lưu Permalinks, kiểm tra chuyển hướng. |
| Sitemap có cảnh báo XSLT | Phân biệt cảnh báo hiển thị của trình duyệt với dữ liệu XML và lỗi tải của Google. |
| Search Console báo không thể tìm nạp | Kiểm tra sitemap con, HTTP/redirect/robots, độ ổn định hosting và lỗi chi tiết trong Search Console. |
| Gửi sitemap thành công nhưng chưa thấy Google | Kiểm tra URL Inspection và Page Indexing; giải thích quá trình thu thập/lập chỉ mục và thứ hạng là các bước khác nhau. |
| Xóa nhầm hoặc sắp xếp sai | Dùng cơ chế khôi phục có sẵn của từng màn hình; nêu rõ trường hợp cần bản sao lưu. |

## 8. Tiêu chí hoàn thành

- Tất cả nhóm chức năng trong danh mục được đối chiếu với giao diện thực tế và có hướng dẫn tương ứng.
- Mọi thao tác thêm/sửa/xóa/nhân bản/sắp xếp được hỗ trợ đều có ví dụ thực hiện và bước lưu.
- Các màn cấu hình Admin được giải thích trường nhập, phạm vi ảnh hưởng và kết quả kiểm tra.
- Các thao tác quan trọng có ảnh thật với số bước rõ ràng, không dùng ảnh minh họa giả giao diện.
- Không bịa nút cấu hình hoặc khả năng kéo/thả chưa kiểm chứng.
- Nội dung tiếng Việt rõ ràng, người mới có thể thao tác theo mà không phải đọc code.
- Không để lộ thông tin đăng nhập hoặc dữ liệu riêng trong ảnh và tài liệu.
- Không để dữ liệu minh họa làm thay đổi nội dung sử dụng thực tế sau khi hoàn tất.
- File Markdown và toàn bộ ảnh có thể chuyển thư mục cùng nhau mà không mất liên kết.

## 9. Phạm vi giai đoạn hiện tại

Kế hoạch ban đầu đã được triển khai tiếp theo yêu cầu của chủ website: viết hướng dẫn đầy đủ bằng Markdown, thao tác trực tiếp trên local và chụp ảnh thật có đánh số. Tài liệu không bao gồm tự xuất PDF/HTML, cài thêm plugin tài liệu hoặc tạo menu hướng dẫn mới trong WordPress Admin.
