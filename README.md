# GọnPDF

Bộ công cụ PDF trực tuyến viết bằng **JavaScript thuần và PHP**, gồm 49 công cụ: nén, ghép, cắt, chỉnh sửa, ký, chuyển đổi định dạng, OCR và AI. Phần lớn công cụ chạy ngay trên trình duyệt, file không rời máy người dùng.

Đây là dự án cá nhân để học và thực hành, lấy cảm hứng từ các website công cụ PDF phổ biến. Dự án không liên kết với bất kỳ dịch vụ thương mại nào, và toàn bộ tên, giao diện, mã nguồn đều viết riêng.

## Điểm nổi bật

- **49 công cụ** chia thành 9 nhóm, tìm kiếm được cả khi gõ không dấu.
- **Xử lý trên trình duyệt**: ghép, cắt, xoay, chỉnh sửa, ký, OCR, chuyển PDF sang ảnh/Word/Excel/PPT đều không cần tải file lên máy chủ.
- **Không cần build**: không npm, không bundler. Thư viện nằm sẵn trong `public/assets/vendor`.
- **Tiếng Việt đầy đủ**: giao diện, phông chữ, OCR tiếng Việt, chèn chữ có dấu vào PDF.
- **Làm tiếp liên hoàn**: kết quả của công cụ này có thể chuyển thẳng sang công cụ khác (ví dụ ghép xong thì nén, rồi ký).
- **Tài khoản, lưu trữ, link chia sẻ, yêu cầu chữ ký** với backend PHP nhỏ gọn, mặc định dùng SQLite.

## Chức năng

### Nén
| Công cụ | Mô tả |
|---|---|
| Nén PDF | 3 mức trên trình duyệt (nhẹ, vừa, mạnh) hoặc nén bằng Ghostscript trên máy chủ. Báo rõ dung lượng trước và sau, giữ bản gốc nếu không giảm được. |

### Chuyển sang PDF
| Công cụ | Mô tả |
|---|---|
| Chuyển đổi sang PDF | Nhận Word, Excel, PowerPoint, văn bản và nhiều loại khác. Có thể gộp kết quả thành một file. |
| JPG sang PDF | Ghép ảnh JPG, PNG, BMP, GIF, WebP, TIFF (cả TIFF nhiều trang). Chọn khổ giấy và lề. |
| Word, Excel, PPT, ODT, ODS, ODP, TXT, RTF, HTML, EPUB, CSV, Pages, HWP, ZIP sang PDF | Chuyển bằng LibreOffice trên máy chủ. File ZIP được giải nén và gộp các tài liệu bên trong. |

### Chuyển từ PDF
| Công cụ | Mô tả |
|---|---|
| PDF sang Word | Chế độ chỉnh sửa dễ (chạy trên trình duyệt) hoặc giữ bố cục (LibreOffice). |
| PDF sang Excel | Tự nhận dạng cột, mỗi trang một sheet hoặc gộp một sheet. |
| PDF sang PPT | Mỗi trang là một ảnh giống hệt bản gốc, hoặc bản sửa được chữ qua LibreOffice. |
| PDF sang JPG / PNG | Chọn độ phân giải đến 300 DPI và khoảng trang. |
| PDF sang PDF/A | Chuẩn lưu trữ lâu dài (PDF/A-2b) bằng Ghostscript. |
| PDF OCR | Nhận dạng chữ trong bản scan (tiếng Việt, tiếng Anh) ngay trên trình duyệt. Xuất PDF tìm kiếm được và file `.txt`. |

### Sắp xếp
| Công cụ | Mô tả |
|---|---|
| Ghép PDF | Gộp nhiều file, kéo thả để đổi thứ tự. |
| Cắt PDF | Tách theo khoảng trang, mỗi N trang hoặc từng trang. |
| Xoay, Xóa, Trích xuất trang | Chọn trực tiếp trên ảnh thu nhỏ của từng trang. |
| Sắp xếp PDF | Kéo thả đổi thứ tự trang, thêm trang trắng, thêm PDF khác, xoay và xóa. |

### Xem và chỉnh sửa
| Công cụ | Mô tả |
|---|---|
| Chỉnh sửa PDF | Thêm chữ (có dấu), ảnh, chữ ký, tô sáng, nét vẽ, khung, hình tròn, đường thẳng, vùng che trắng. Di chuyển và đổi kích thước đối tượng, hoàn tác. |
| Chú thích PDF | Tô sáng và ghi chú lên tài liệu. |
| Trình đọc PDF | Đọc, phóng to, chọn và sao chép chữ, tìm kiếm. |
| Đánh số trang | Chọn vị trí, kiểu số ("Trang 1 / 10"), số bắt đầu. Đúng cả với trang bị xoay. |
| Cắt lề PDF | Kéo chuột chọn vùng giữ lại. |
| Biên tập PDF | Bôi đen thông tin nhạy cảm. Trang được dựng lại từ ảnh nên nội dung bị che không còn trong file. |
| Watermark PDF | Đóng dấu chữ hoặc ảnh, một dấu giữa trang hoặc lặp khắp trang, chọn góc xoay và độ đậm. |
| Chia sẻ PDF | Tạo link xem và tải, tự hết hạn sau 1 đến 30 ngày. |

### Điền và ký
| Công cụ | Mô tả |
|---|---|
| Ký tên vào PDF | Vẽ tay, gõ tên hoặc tải ảnh chữ ký rồi đặt lên trang. |
| Yêu cầu chữ ký | Gửi link cho người khác ký, nhận lại bản đã ký trong mục "Link của tôi". |
| Điền biểu mẫu PDF | Điền ô chữ, hộp chọn, danh sách thả xuống; có thể giữ hoặc khóa biểu mẫu. |

### Bảo vệ
| Công cụ | Mô tả |
|---|---|
| Bảo vệ PDF | Đặt mật khẩu mở file, mã hóa AES 256-bit, cấm in hoặc sao chép. |
| Mở khóa PDF | Gỡ mật khẩu khi người dùng biết mật khẩu. |
| Làm phẳng PDF | Gộp ô biểu mẫu hoặc toàn bộ trang vào nội dung. |

### AI PDF
Cần cấu hình API key (xem phần [Bật công cụ AI](#bật-công-cụ-ai)).

| Công cụ | Mô tả |
|---|---|
| Trò chuyện với PDF | Hỏi đáp về nội dung tài liệu, có nhắc số trang. |
| Tóm tắt PDF | Chọn ngôn ngữ và độ dài. |
| Dịch PDF | Dịch sang 6 ngôn ngữ, tài liệu dài được chia phần tự động. |
| Tạo câu hỏi | Trắc nghiệm, đúng/sai hoặc tự luận kèm đáp án. |

### Quét
| Công cụ | Mô tả |
|---|---|
| Quét tài liệu | Chụp bằng camera hoặc tải ảnh, kéo 4 góc để nắn thẳng giấy, chọn bộ lọc (màu, xám, đen trắng) rồi xuất PDF nhiều trang. |

### Tài khoản và tiện ích
- Đăng ký, đăng nhập, lưu tài liệu trong tài khoản (hạn mức mặc định 200 MB), đổi tên, tải về, xóa.
- Trang "Link của tôi" quản lý các link chia sẻ và yêu cầu chữ ký.
- Trang giá (mẫu, chưa có thanh toán) và trang trợ giúp.
- Giao diện dùng được trên điện thoại.

## Công nghệ

| Phần | Dùng |
|---|---|
| Giao diện | HTML, CSS, JavaScript (ES modules), không framework |
| PDF trên trình duyệt | [pdf-lib](https://github.com/Hopding/pdf-lib), [pdf.js](https://github.com/mozilla/pdf.js), [fontkit](https://github.com/foliojs/fontkit) |
| Chuyển định dạng trên trình duyệt | [docx](https://github.com/dolanmiu/docx), [ExcelJS](https://github.com/exceljs/exceljs), [PptxGenJS](https://github.com/gitbrent/PptxGenJS), [JSZip](https://github.com/Stuk/jszip), [UTIF](https://github.com/photopea/UTIF.js) |
| OCR | [Tesseract.js](https://github.com/naptha/tesseract.js) (WebAssembly, dữ liệu tiếng Việt và tiếng Anh) |
| Phông chữ | Be Vietnam Pro (giao diện), DejaVu Sans (chữ chèn vào PDF) |
| Backend | PHP 8.1+, SQLite hoặc MySQL |
| Công cụ ngoài | LibreOffice, qpdf, Ghostscript |
| AI | Anthropic API hoặc dịch vụ tương thích OpenAI (Gemini, OpenAI...) |

## Cách xử lý file

| Việc | Nơi xử lý |
|---|---|
| Ghép, cắt, xoay, xóa, sắp xếp, chỉnh sửa, ký, chú thích, đánh số, watermark, cắt lề, biên tập, làm phẳng, đọc, quét | Trình duyệt |
| Nén (3 mức đầu), PDF sang ảnh/Word/Excel/PPT (chế độ mặc định), OCR | Trình duyệt |
| Office sang PDF, PDF/A, nén Ghostscript, Word/PPT giữ bố cục | Máy chủ (xử lý xong là xóa) |
| Đặt mật khẩu, mở khóa | Máy chủ (qpdf) |
| Công cụ AI | Văn bản của tài liệu được gửi tới nhà cung cấp AI |
| Chia sẻ link, lưu vào tài khoản | File được lưu trên máy chủ |

## Cài đặt và chạy

### Yêu cầu
- **PHP 8.1 trở lên** với các extension `curl`, `mbstring`, `zip`, `pdo_sqlite` (XAMPP hoặc Laragon đều đủ).
- Tùy chọn, để dùng đủ chức năng:

| Phần mềm | Dùng cho |
|---|---|
| [LibreOffice](https://www.libreoffice.org/download/) | Chuyển file Office sang PDF, PDF sang Word/PPT giữ bố cục |
| [qpdf](https://github.com/qpdf/qpdf/releases) | Đặt mật khẩu, mở khóa, gộp file trong ZIP |
| [Ghostscript](https://ghostscript.com/releases/gsdnld.html) | PDF/A, nén trên máy chủ |

Ghép, cắt, chỉnh sửa, ký, OCR và các công cụ chạy trên trình duyệt hoạt động mà không cần ba phần mềm này.

### Các bước
```sh
git clone <địa-chỉ-repo-của-bạn>
cd gonpdf
cp config.example.php config.php     # Windows: copy config.example.php config.php
./start.sh                           # Windows: start.bat
```
Mở <http://localhost:8000>.

Mở <http://localhost:8000/api/health.php> để kiểm tra máy đã có đủ phần mềm chưa (`office`, `qpdf`, `gs`, `ai`).

> Không mở `index.html` bằng cách bấm đúp, và không dùng Live Server của VS Code: các tính năng cần PHP sẽ không chạy.

### Bật công cụ AI
Điền khối `ai` trong `config.php`.

Anthropic:
```php
'ai' => ['provider' => 'anthropic', 'api_key' => '...', 'model' => 'claude-haiku-5-5', 'base_url' => '', 'per_hour' => 60],
```

Dịch vụ tương thích OpenAI (ví dụ Gemini):
```php
'ai' => ['provider' => 'openai', 'api_key' => '...', 'model' => 'tên-model',
         'base_url' => 'https://generativelanguage.googleapis.com/v1beta/openai', 'per_hour' => 60],
```
Kiểm tra tên model trong tài liệu của nhà cung cấp, vì tên model thay đổi theo thời gian. `config.php` đã nằm trong `.gitignore`, **không bao giờ đưa API key lên GitHub**.

### MySQL (không bắt buộc)
Mặc định dùng SQLite, tự tạo trong `storage/`. Muốn dùng MySQL: tạo database rỗng rồi điền `db.dsn`, `db.user`, `db.pass` trong `config.php`. Bảng được tạo tự động.

## Triển khai bằng Docker

```sh
docker build -t gonpdf .
docker run -d -p 80:80 \
  -v "$PWD/config.php:/var/www/app/config.php:ro" \
  -v gonpdf-data:/var/www/app/storage gonpdf
```
Image đã gồm LibreOffice, qpdf và Ghostscript.

## Cấu trúc thư mục

```
public/                 thư mục web (document root)
  index.html
  assets/css/           giao diện
  assets/js/
    app.js              định tuyến, trang chủ, khung chạy công cụ, tài khoản
    core.js             hàm dùng chung (đọc/ghi PDF, kéo thả, tải file, gọi API)
    registry.js         danh sách toàn bộ công cụ
    tools/              organize, transform, editor, convert, other
  assets/vendor/        thư viện bên thứ ba
  assets/fonts/         phông chữ
  api/                  các điểm cuối PHP (convert, security, ai, share, auth, files, health)
src/                    mã PHP dùng chung (cấu hình, chuyển đổi, tài khoản)
storage/                dữ liệu chạy (không đưa lên git)
config.example.php      mẫu cấu hình
```

### Thêm một công cụ mới
1. Viết một hàm trong `public/assets/js/tools/` nhận danh sách file và trả về `{ el, action, run }`: `el` là giao diện tùy chọn, `action` là chữ trên nút chính, `run()` trả về danh sách `{ name, blob }`.
2. Thêm một dòng vào `registry.js` với id, tên, mô tả, nhóm và định dạng file nhận. Trang chủ, tìm kiếm và định tuyến tự cập nhật.

## Bảo mật

- Endpoint ghi dữ liệu yêu cầu header `X-Requested-With` để chặn CSRF, giới hạn lượt gọi theo IP.
- Mật khẩu người dùng băm bằng `password_hash`; mật khẩu PDF truyền cho qpdf qua file tham số, không lộ trong danh sách tiến trình.
- File Office được chuyển bằng LibreOffice với macro bị tắt; HTML và EPUB được lọc bỏ script, liên kết ngoài và tài nguyên cục bộ trước khi chuyển. Đã kiểm thử trường hợp file Word chứa ảnh liên kết tới file trên máy chủ.
- Link chia sẻ dùng token ngẫu nhiên, tự hết hạn; chỉ chủ link mới tải được bản đã ký.

**Trước khi mở cho người lạ**
- Dùng HTTPS (camera quét tài liệu cũng yêu cầu HTTPS).
- Chạy LibreOffice trong container tách biệt, không cho truy cập mạng nội bộ.
- Đặt giới hạn dung lượng, lượt dùng và thêm xác nhận email, quên mật khẩu.
- Ở `public/api/ai.php`, chi tiết lỗi AI chỉ hiện khi truy cập từ chính máy chạy website.

## Hạn chế đã biết

- Chưa có thanh toán, quản lý nhóm, ứng dụng di động hoặc desktop, tiện ích trình duyệt và đa ngôn ngữ.
- Chữ ký là hình ảnh đặt lên trang, **không phải chữ ký số** có chứng thư, nên không dùng cho văn bản cần giá trị pháp lý cao.
- Chỉnh sửa chỉ thêm nội dung lên trang, không sửa được chữ có sẵn trong PDF.
- PDF sang Word và Excel với bố cục phức tạp kém chính xác hơn dịch vụ thương mại. Ảnh scan cần chạy OCR trước.
- OCR chạy trên máy người dùng nên chậm với tài liệu dài.
- Pages và HWP phụ thuộc bộ lọc của LibreOffice (HWP đời mới thường không đọc được); hai định dạng này chưa được kiểm thử.
- Công cụ AI mới được kiểm thử với máy chủ giả, chưa kiểm thử với từng nhà cung cấp thật.
- Chưa có bộ kiểm thử tự động nằm trong repo.

## Giấy phép và lưu ý

Chưa chọn giấy phép; hãy thêm file `LICENSE` (ví dụ MIT) trước khi công khai. Các thư viện trong `public/assets/vendor` giữ giấy phép riêng của chúng (phần lớn là MIT hoặc Apache 2.0). Phông Be Vietnam Pro theo giấy phép OFL. Ghostscript dùng giấy phép AGPL và không đi kèm trong repo, hãy xem điều khoản nếu dùng thương mại.
