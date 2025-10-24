<?php
// Tự động load Composer autoload
if (file_exists(__DIR__ . '/../vendor/autoload.php')) {
    require_once __DIR__ . '/../vendor/autoload.php';
} else {
    die("<div class='alert alert-danger'>
        <h5>❌ Thiếu thư viện PHPMailer</h5>
        <p>Vui lòng chạy lệnh: <code>composer require phpmailer/phpmailer</code></p>
    </div>");
}

function loadPHPMailer() {
    // Đã được load qua Composer autoload
    return true;
}

function createMailer() {
    // Sử dụng PHPMailer phiên bản mới
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    // Cấu hình SMTP
    $mail->isSMTP();
    $mail->CharSet = "utf-8";
    $mail->Host = SMTP_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = SMTP_USER;
    $mail->Password = SMTP_PASS;
    $mail->SMTPSecure = SMTP_SECURE;
    $mail->Port = SMTP_PORT;
    
    // Người gửi
    $mail->setFrom(SMTP_USER, SENDER_NAME);
    
    // SSL config (như trong PDF)
    $mail->SMTPOptions = [
        "ssl" => [
            "verify_peer" => false,
            "verify_peer_name" => false,
            "allow_self_signed" => true
        ]
    ];
    
    return $mail;
}
?>