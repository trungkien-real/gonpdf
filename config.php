<?php
// Chép file này thành config.php rồi sửa. config.php chứa API key, không đưa lên Git.
return [
    // Đường dẫn chương trình. Để '' thì tự tìm.
    'soffice' => '',   // Windows: 'C:\\Program Files\\LibreOffice\\program\\soffice.exe'
    'qpdf'    => '',
    'gs'      => '',   // Windows: 'C:\\Program Files\\gs\\gs10.xx.x\\bin\\gswin64c.exe'

    // AI: để api_key trống thì các công cụ AI bị tắt.
    'ai' => [
    'provider' => 'openai',   // giữ chữ 'openai', Gemini dùng chung định dạng
    'api_key'  => 'AQ.Ab8RN6LVraOFczXW9OWMgQhTunTVvUaOnrQBB6jagDmdNmn9WQ',
    'model'    => 'gemini-3.8-flash',
    'base_url' => 'https://generativelanguage.googleapis.com/v1beta/openai',
    'per_hour' => 60,
],

    // Cơ sở dữ liệu tài khoản. Mặc định SQLite; muốn dùng MySQL thì điền dsn.
    'db' => [
        'dsn'  => '',                       // 'mysql:host=127.0.0.1;dbname=gonpdf;charset=utf8mb4'
        'user' => '',
        'pass' => '',
    ],

    'max_upload_mb' => 100,
    'quota_mb'      => 200,
];
