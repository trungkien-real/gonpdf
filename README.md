# GọnPDF

Website công cụ PDF: HTML/CSS/JavaScript thuần (không cần build) và PHP.

## Chạy trên máy (Windows)

1. Cài **PHP 8.1 trở lên** (XAMPP hoặc Laragon đều được). Trong `php.ini` bật: `curl`, `mbstring`, `zip`, `pdo_sqlite`.
2. Cài thêm để dùng đủ chức năng:

   | Phần mềm | Dùng cho |
   |---|---|
   | [LibreOffice](https://www.libreoffice.org/download/) | Word, Excel, PPT... sang PDF; PDF sang Word/PPT giữ bố cục |
   | [qpdf](https://github.com/qpdf/qpdf/releases) | Đặt mật khẩu, mở khóa, gộp file trong ZIP |
   | [Ghostscript](https://ghostscript.com/releases/gsdnld.html) | PDF/A, nén trên máy chủ |

3. Chép `config.example.php` thành `config.php`. Nếu website không tự tìm thấy 3 phần mềm trên, điền đường dẫn vào đây.
4. Bấm đúp `start.bat` rồi mở <http://localhost:8000>. Trên macOS/Linux chạy `./start.sh`.

Với XAMPP: chép thư mục `gonpdf` vào `htdocs` rồi mở `http://localhost/gonpdf/`.

Không mở trực tiếp `index.html` bằng cách bấm đúp, trình duyệt sẽ chặn.

## Bật công cụ AI

Điền `ai.api_key` trong `config.php`. Mặc định dùng API của Anthropic. Muốn dùng dịch vụ tương thích OpenAI thì đổi `provider` thành `openai`, rồi điền `base_url` và `model`. API tính phí theo lượt dùng.

## Tài khoản và cơ sở dữ liệu

Mặc định dùng SQLite, tự tạo trong `storage/`. Muốn dùng MySQL: tạo database rỗng rồi điền `db.dsn`, `db.user`, `db.pass`. Bảng được tạo tự động.

## Cấu trúc

```
public/            thư mục web
  index.html
  assets/js/       app.js (định tuyến), core.js (hàm chung), registry.js (danh sách công cụ), tools/
  assets/vendor/   thư viện: pdf-lib, pdf.js, tesseract.js, docx, exceljs, pptxgenjs, JSZip, UTIF
  api/             các điểm cuối PHP
src/               mã PHP dùng chung
storage/           dữ liệu: tài khoản, file lưu, link chia sẻ
```

Thêm công cụ mới: viết một hàm trong `tools/` trả về `{ el, action, run }`, rồi thêm một dòng vào `registry.js`.
