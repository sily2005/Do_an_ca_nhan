# 🌸 Nihongo N5 AI — Hệ thống Học tiếng Nhật Sơ cấp & Sinh đề Luyện tập Tự động

> **Nền tảng E-learning học tiếng Nhật sơ cấp (JLPT N5) bám sát giáo trình Minna no Nihongo I (25 bài), tích hợp trí tuệ nhân tạo Google Gemini API sinh đề trắc nghiệm động kèm giải thích và hệ thống quản trị học liệu tập trung.**

![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel-11.x-FF2D20?logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?logo=mysql&logoColor=white)
![TailwindCSS](https://img.shields.io/badge/Tailwind_CSS-3.x-38B2AC?logo=tailwind-css&logoColor=white)
![AlpineJS](https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?logo=alpinedotjs&logoColor=white)
![Gemini AI](https://img.shields.io/badge/Google_Gemini-API-8E75B2?logo=googlegemini&logoColor=white)

---

## 🌟 1. Tổng quan & Mục tiêu Đề tài

**Nihongo N5 AI** là sản phẩm phần mềm phục vụ Khóa luận tốt nghiệp: *"Xây dựng website học tiếng Nhật sơ cấp và sinh đề luyện tập tự động tích hợp AI"*.

### Vấn đề thực tiễn giải quyết
Các website và ứng dụng học tiếng Nhật sơ cấp hiện nay thường mắc phải hai hạn chế lớn:
1. **Dữ liệu bài tập tĩnh và lặp lại:** Câu hỏi trắc nghiệm được nhập cứng trong cơ sở dữ liệu; sau 2–3 lần làm lại, người học dễ rơi vào tình trạng nhớ vẹt vị trí đáp án thay vì hiểu bản chất ngữ pháp.
2. **Thiếu giải thích chi tiết từng lựa chọn:** Phần lớn hệ thống chỉ báo Đúng/Sai mà không phân tích lý do tại sao trợ từ hoặc thể chia động từ đó lại đúng trong ngữ cảnh câu.

### Giải pháp của hệ thống
- Kết hợp **kho học liệu chuẩn hóa 25 bài Minna no Nihongo N5** (hơn 1.000 từ vựng kèm âm Hán Việt, câu ví dụ và 81 mẫu ngữ pháp trọng tâm) với **Google Gemini API** để tự động biên soạn câu hỏi trắc nghiệm mới theo đúng phạm vi kiến thức của bài đang học.
- Cung cấp công cụ hỗ trợ **Quản trị viên (Admin)** dùng AI sinh nhanh bộ đề thi thử JLPT N5, cho phép kiểm duyệt, chỉnh sửa trước khi xuất bản chính thức.

---

## ✨ 2. Đặc tả Chức năng Chi tiết theo Phân hệ

### 👨‍🎓 A. Phân hệ Người học (User)

#### 1. Xác thực & Kiểm soát trạng thái tài khoản
- **Đăng ký / Đăng nhập:** Xác thực qua Email và Mật khẩu; tự động điều hướng về Trang chủ học tập (`role = user`) hoặc Trang quản trị Dashboard (`role = admin`).
- **Kiểm tra trạng thái hoạt động (`is_active`):** Nếu tài khoản bị Admin khóa (`is_active = false`), hệ thống tự động chặn đăng nhập (hoặc đăng xuất ngay lập tức nếu đang trong phiên) và hiển thị thông báo liên hệ quản trị viên.

#### 2. Bảng chữ cái Hiragana & Katakana
- Hiển thị đầy đủ 46 chữ cái cơ bản, biến âm (Dakuten/Handakuten) và ảo âm (Yoon) dưới dạng lưới trực quan.
- **Tích hợp phát âm bản địa (Web Speech API):** Nhấp vào từng ô chữ cái để nghe phát âm tiếng Nhật chuẩn (`ja-JP`) trực tiếp trên trình duyệt mà không cần tải file âm thanh nặng máy.

#### 3. Không gian Học 25 bài Minna no Nihongo (Bố cục 2 cột + 3 Tab)
- **Cột trái (Sidebar điều hướng):** Danh sách 25 bài học (`Bài 1` đến `Bài 25`) kèm ô tìm kiếm/lọc nhanh theo tên bài hoặc chủ đề.
- **Cột phải (Khu vực học tập chính chia 3 Tab):**
  - **Tab 1 — Từ vựng (Vocabulary Hub):**
    - Hiển thị danh sách từ vựng của bài gồm: *Từ gốc (Kanji/Kana)*, *Cách đọc (Hiragana/Katakana)*, *Âm Hán Việt*, *Nghĩa tiếng Việt* và *Câu ví dụ minh họa*.
    - Nút loa phát âm từng từ bằng Web Speech API.
    - Nút **Đánh dấu sao (`★`)**: Lưu từ vựng vào danh sách *"Từ vựng chưa nhớ"* của cá nhân (hỗ trợ bộ lọc theo từng bài học để ôn tập trọng tâm).
    - **Khung Video bài giảng YouTube:** Nhúng trực tiếp video hướng dẫn từ vựng của bài (nếu có).
    - **2 Chế độ ôn tập tương tác (Alpine.js):**
      1. *Thẻ Flashcard 3D:* Lật thẻ 2 chiều (mặt trước Kanji/Kana, mặt sau cách đọc + nghĩa + ví dụ), hỗ trợ phím tắt `Space` (lật thẻ), `←` / `→` (chuyển thẻ) và chế độ xáo trộn ngẫu nhiên.
      2. *Game Nối từ (Matching Game):* Chọn ghép cặp từ tiếng Nhật với nghĩa tiếng Việt tương ứng, tính thời gian hoàn thành và hiệu ứng phản hồi đúng/sai tức thì.
  - **Tab 2 — Ngữ pháp (Grammar Hub):**
    - Trình bày các mẫu cấu trúc ngữ pháp của bài dưới dạng thẻ trượt (Accordion): hiển thị *Cấu trúc (`pattern`)*, *Cách kết nối (`connection`)*, *Ý nghĩa (`meaning`)*, *Giải thích & Lưu ý sử dụng (`usage_notes`)* và *Các câu ví dụ (`examples`)*.
    - **Khung Video bài giảng Ngữ pháp YouTube:** Nhúng video giảng giải ngữ pháp riêng biệt của bài.
  - **Tab 3 — Bài tập Luyện tập AI (AI Practice Arena):**
    - Người học chọn số lượng câu hỏi (5 hoặc 10 câu) và bấm **"Tạo bài tập bằng AI"**.
    - Hệ thống gửi danh sách từ vựng và ngữ pháp của bài hiện tại tới **Google Gemini API** kèm ràng buộc trả về định dạng JSON chuẩn.
    - **Cơ chế chống trùng lặp trong phiên:** Lưu danh sách câu hỏi đã xuất hiện vào Session để yêu cầu AI không lặp lại câu cũ khi người học bấm *"Làm bộ câu hỏi mới"*.
    - **Trải nghiệm làm bài:** Chọn đáp án đổi màu xanh/đỏ tức thì, hiển thị ngay giải thích chi tiết ngữ pháp của câu đó; cuối bài tổng kết điểm số và hỗ trợ nút **"Làm lại riêng các câu vừa làm sai"**.

#### 4. Thi thử JLPT N5 & Lịch sử Kết quả
- Danh sách các bộ đề thi thử N5 chính thức do Admin xuất bản (hiển thị tên đề, thời gian làm bài, điểm đạt yêu cầu).
- **Phòng thi trực tuyến:** Đồng hồ đếm ngược tự động nộp bài khi hết giờ, bảng điều hướng câu hỏi đã làm/chưa làm.
- **Chấm điểm & Lưu lịch sử:** Tính điểm tự động, đối chiếu với `pass_score` để xếp loại **Đạt** hoặc **Chưa đạt**, lưu vào bảng `exam_results` và hiển thị chi tiết đáp án đúng/sai kèm giải thích sau khi nộp.

---

### 🛠️ B. Phân hệ Quản trị viên (Admin)

#### 1. Dashboard Thống kê Trực quan (Chart.js)
- **3 Thẻ chỉ số tổng quan (KPI Cards):**
  1. *Tổng số học viên* (tài khoản `role = user`).
  2. *Tổng số học liệu* (tổng số từ vựng & mẫu ngữ pháp trong hệ thống).
  3. *Tổng số đề thi thử N5* hiện có.
- **2 Biểu đồ phân tích dữ liệu:**
  1. *Biểu đồ cột (Bar Chart):* Thống kê số lượng lượt làm bài theo từng đề thi thử N5.
  2. *Biểu đồ tròn (Doughnut/Pie Chart):* Tỷ lệ phân bổ kết quả thi thử N5 toàn hệ thống (**Tỷ lệ Đạt %** vs **Tỷ lệ Chưa đạt %**).

#### 2. Quản lý Người dùng (User Management)
- Hiển thị danh sách học viên kèm tìm kiếm theo tên/email, trạng thái tài khoản (`Đang hoạt động` / `Đã khóa`).
- **Xem lịch sử thi thử:** Bấm vào từng học viên để xem bảng lịch sử các lần làm đề thi thử N5 (tên đề, điểm số, ngày thi, kết quả Đạt/Chưa đạt).
- **Khóa / Mở khóa tài khoản:** Thao tác bật/tắt trạng thái `is_active` ngay trên bảng quản lý.

#### 3. Quản lý Bài học & Học liệu (CRUD Lessons, Vocabularies, Grammars)
- Quản lý danh sách 25 bài học: Sửa tiêu đề, mô tả và cập nhật link nhúng YouTube (`vocab_youtube_url`, `grammar_youtube_url`).
- Quản lý chi tiết từng bài: Thêm mới, chỉnh sửa hoặc xóa từng từ vựng và mẫu ngữ pháp thuộc bài học đó.

#### 4. Biên soạn Đề thi thử N5 tích hợp AI (AI Exam Generator)
- **Quy trình 3 bước khép kín (Human-in-the-loop):**
  1. *Cấu hình đề thi:* Admin nhập tên đề thi, thời gian làm bài (phút), điểm đạt (%) và số lượng câu hỏi cần tạo.
  2. *Sinh câu hỏi tự động bằng Gemini AI:* Hệ thống lấy ngẫu nhiên từ vựng/ngữ pháp N5 gửi cho Gemini API để tạo danh sách câu hỏi trắc nghiệm 4 đáp án kèm giải thích.
  3. *Kiểm duyệt & Xuất bản:* Toàn bộ câu hỏi AI sinh ra được đổ lên giao diện Form chỉnh sửa — Admin có thể sửa lại câu chữ, thay đổi đáp án đúng hoặc xóa câu chưa ưng ý trước khi bấm **"Lưu đề thi chính thức"** vào cơ sở dữ liệu.

---

## 🗄️ 3. Thiết kế Cơ sở dữ liệu (8 Bảng chuẩn 3NF)

Hệ thống sử dụng mô hình quan hệ chuẩn hóa, loại bỏ hoàn toàn các bảng dư thừa và không lưu dữ liệu tĩnh dưới dạng JSON thô:

| STT | Tên bảng | Các trường dữ liệu chính | Mô tả quan hệ |
| :--- | :--- | :--- | :--- |
| 1 | `users` | `id`, `name`, `email`, `password`, `role`, `is_active` | `1-N` với `exam_results`; `N-N` với `vocabularies` |
| 2 | `lessons` | `id`, `lesson_number`, `title`, `description`, `vocab_youtube_url`, `grammar_youtube_url` | `1-N` với `vocabularies` và `grammars` |
| 3 | `vocabularies` | `id`, `lesson_id`, `word`, `reading`, `sino_vietnamese`, `meaning`, `example` | Thuộc về `lessons` (`cascadeOnDelete`) |
| 4 | `grammars` | `id`, `lesson_id`, `pattern`, `connection`, `meaning`, `usage_notes`, `examples` | Thuộc về `lessons` (`cascadeOnDelete`) |
| 5 | `user_vocabularies` | `id`, `user_id`, `vocabulary_id` | Bảng trung gian lưu từ vựng đánh dấu sao (`unique` cặp khóa) |
| 6 | `exams` | `id`, `title`, `duration_minutes`, `pass_score` | `1-N` với `exam_questions` và `exam_results` |
| 7 | `exam_questions` | `id`, `exam_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_answer`, `explanation` | Thuộc về `exams` (`cascadeOnDelete`) |
| 8 | `exam_results` | `id`, `user_id`, `exam_id`, `score`, `total_questions`, `is_passed` | Lưu lịch sử thi thử của `users` trên `exams` |

---

## 🤖 4. Cơ chế Tích hợp Google Gemini API

- **Endpoint sử dụng:** `https://generativelanguage.googleapis.com/v1beta/models/gemini-3.8-flash:generateContent` (tối ưu tốc độ phản hồi nhanh cho bài tập tương tác và miễn phí hạn mức phát triển).
- **Kỹ thuật Prompt Engineering & Ép kiểu dữ liệu:**
  - Sử dụng tham số `"responseMimeType": "application/json"` trong cấu hình gọi API để bắt buộc Gemini trả về chuỗi JSON thuần túy đúng schema (`question_text`, `options`, `correct_answer`, `explanation`), loại bỏ hoàn toàn văn bản thừa gây lỗi parse dữ liệu.
  - Truyền ngữ cảnh cụ thể (danh sách từ vựng & ngữ pháp của bài đang học) vào System Instruction để AI không sinh câu hỏi vượt quá trình độ N5.
- **Chuẩn hóa đa dạng bài (Mondai) theo cấu trúc đề thi JLPT N5 thực tế:**
  Hệ thống thiết kế Prompt điều hướng AI phân bổ câu hỏi theo **7 dạng bài đặc trưng** của kỳ thi JLPT N5 (gắn nhãn rõ từng Mondai trong nội dung câu hỏi):
  1. **Cách đọc Kanji (漢字読み):** Chọn cách đọc Hiragana đúng cho từ Kanji được gạch chân trong câu.
  2. **Biểu hiện chữ viết (表記):** Chọn chữ Kanji hoặc Katakana tương ứng với từ viết bằng Hiragana.
  3. **Chọn từ theo ngữ cảnh (文脈規定):** Điền từ vựng phù hợp nhất về mặt ý nghĩa vào chỗ trống `(  )`.
  4. **Từ đồng nghĩa / Diễn đạt tương đương (言い換え類義):** Chọn câu có ý nghĩa gần giống nhất với câu gốc.
  5. **Ngữ pháp trong câu (文の文法 1):** Chọn trợ từ (`は`, `が`, `を`, `に`, `で`...) hoặc dạng chia động từ/tính từ chính xác.
  6. **Sắp xếp thứ tự câu (文の文法 2 — Dạng dấu sao `★`):** Sắp xếp 4 mảnh ghép vào đúng trật tự ngữ pháp tiếng Nhật và chọn từ nằm ở vị trí dấu sao `★`.
  7. **Đọc hiểu ngắn (読解):** Đọc đoạn văn ngắn 3–4 câu (thông báo, tin nhắn, hội thoại N5) và trả lời câu hỏi kiểm tra mức độ hiểu nội dung.
---

## ⌨️ 5. Bảng Phím tắt Hỗ trợ Học tập

| Phím tắt | Chức năng | Khu vực áp dụng |
| :--- | :--- | :--- |
| `Space` | Lật mặt thẻ Flashcard (Nhật $\leftrightarrow$ Việt) | Tab Từ vựng $\rightarrow$ Flashcard |
| `←` / `→` | Chuyển về thẻ trước / sang thẻ tiếp theo | Tab Từ vựng $\rightarrow$ Flashcard |
| `S` | Đánh dấu sao / Bỏ đánh dấu từ vựng hiện tại | Tab Từ vựng $\rightarrow$ Flashcard |
| `1`, `2`, `3`, `4` | Chọn nhanh đáp án A, B, C, D | Tab Bài tập AI & Thi thử N5 |

---

## 📁 6. Cấu trúc Thư mục Dự án (Laravel Monolith)

```text
japanese-n5/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php          # Đăng nhập, Đăng ký, Đăng xuất
│   │   │   ├── User/
│   │   │   │   ├── HomeController.php      # Trang chủ & Bảng chữ cái
│   │   │   │   ├── LessonController.php    # Học 25 bài, Flashcard, Nối từ, Lưu sao
│   │   │   │   ├── AiQuizController.php    # Gọi Gemini API sinh bài tập theo bài
│   │   │   │   └── ExamController.php      # Thi thử JLPT N5 & Lịch sử điểm
│   │   │   └── Admin/
│   │   │       ├── DashboardController.php # Thống kê KPI & Biểu đồ Chart.js
│   │   │       ├── UserController.php      # Quản lý học viên, Khóa/Mở khóa
│   │   │       ├── LessonController.php    # CRUD Bài học, Từ vựng, Ngữ pháp
│   │   │       └── ExamController.php      # Tạo đề thi N5 tích hợp Gemini AI
│   │   └── Middleware/
│   │       ├── AdminMiddleware.php         # Bảo vệ các route quản trị /admin/*
│   │       └── CheckActiveUser.php         # Chặn tài khoản bị khóa
│   ├── Models/                             # 8 Eloquent Models ánh xạ bảng MySQL
│   └── Services/
│       └── GeminiService.php               # Đóng gói logic gọi Google Gemini API
├── database/
│   ├── data/
│   │   ├── minna-no-nihongo-n5/            # Dữ liệu JSON 25 bài Từ vựng N5
│   │   └── grammar/                        # Dữ liệu JSON 81 mẫu Ngữ pháp N5
│   ├── migrations/                         # 8 file định nghĩa cấu trúc bảng MySQL
│   └── seeders/
│       └── DatabaseSeeder.php              # Tự động nạp tài khoản & 25 bài học
├── resources/
│   └── views/
│       ├── layouts/                        # Khung giao diện User & Admin
│       ├── auth/                           # Form Đăng nhập, Đăng ký
│       ├── user/                           # Giao diện học tập người dùng
│       └── admin/                          # Giao diện quản trị viên
└── routes/
    └── web.php                             # Toàn bộ định tuyến hệ thống