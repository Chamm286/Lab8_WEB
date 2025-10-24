<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

loadPHPMailer();

$mail = createMailer();

try {
    // Người nhận cố định
    $mail->addAddress('Thanhcong160406@gmail.com', 'Bích Trâm');
    
    // Tiêu đề và nội dung
    $mail->isHTML(true);
    $mail->Subject = 'NGÀY 24/10/2025';
    $mail->Body = '
        <h2>Chào bạn!</h2>
        <p>Chúc bạn một ngày tốt lành!</p>
    ';
    $mail->AltBody = 'Chào bạn! Đây là email test từ Bài 1 - Gửi email cố định';
    
    // File đính kèm (nếu có)
    if (file_exists(__DIR__ . '/../assets/images/4.jpg')) {
        $mail->addAttachment(__DIR__ . '/../assets/images/4.jpg', 'picture.jpg');
    }
    
    // Gửi email
    $mail->send();
    echo 'Đã gửi mail thành công đến Bích Trâm!';
    
} catch (Exception $e) {
    echo 'Mail không gửi được. Lỗi: ', $mail->ErrorInfo;
}
?>