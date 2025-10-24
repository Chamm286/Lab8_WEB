<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

loadPHPMailer();

if ($_POST) {
    $mail = createMailer();

    try {
        // Lấy dữ liệu từ form
        $to = trim($_POST['email']);
        $tieude = trim($_POST['tieude']);
        $content = trim($_POST['content']);
        
        // Validate email
        if (!filter_var($to, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Email không hợp lệ: " . $to);
        }
        
        // Người nhận chính
        $mail->addAddress($to, "Quý khách");
        
        // CC thêm email (tùy chọn)
        $mail->addAddress("nlquan@vku.udn.vn", "Admin System");
        
        // Nội dung email
        $mail->isHTML(true);
        $mail->Subject = $tieude;
        
        $noidungthu = '
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <style>
                body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 20px; text-align: center; border-radius: 10px 10px 0 0; }
                .content { background: #f8f9fa; padding: 30px; border-radius: 0 0 10px 10px; }
                .footer { text-align: center; margin-top: 20px; padding: 20px; color: #666; font-size: 12px; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h2>📧 ' . htmlspecialchars($tieude) . '</h2>
                </div>
                <div class="content">
                    ' . nl2br(htmlspecialchars($content)) . '
                    <div class="footer">
                        <hr>
                        <p><strong>Hệ thống gửi email tự động</strong><br>
                        Đại học Việt Hàn - VKU<br>
                        Email: tramntb.24it@vku.udn.vn</p>
                    </div>
                </div>
            </div>
        </body>
        </html>';
        
        $mail->Body = $noidungthu;
        $mail->AltBody = strip_tags($content); // Nội dung text thuần

        // Xử lý file đính kèm
        if (isset($_FILES['file']['name']) && $_FILES['file']['error'] == 0) {
            $file_name = $_FILES['file']['name'];
            $file_tmp = $_FILES['file']['tmp_name'];
            $file_size = $_FILES['file']['size'];
            
            // Kiểm tra kích thước file (max 10MB)
            if ($file_size > 10 * 1024 * 1024) {
                throw new Exception("File đính kèm quá lớn. Tối đa 10MB.");
            }
            
            // Tạo file tạm
            $uploadfile = tempnam(sys_get_temp_dir(), 'email_attach_');
            
            if (move_uploaded_file($file_tmp, $uploadfile)) {
                $mail->addAttachment($uploadfile, $file_name);
                $attachment_info = "✅ Đã đính kèm file: " . $file_name;
            } else {
                throw new Exception("Không thể upload file đính kèm.");
            }
        }

        // Gửi email
        $mail->send();
        
        // Hiển thị thông báo thành công
        echo '<!DOCTYPE html>
        <html lang="vi">
        <head>
            <meta charset="UTF-8">
            <title>Gửi Email Thành Công</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                body { 
                    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                    min-height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                .success-card {
                    background: white;
                    border-radius: 20px;
                    padding: 40px;
                    text-align: center;
                    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
                    max-width: 500px;
                    width: 100%;
                }
                .success-icon {
                    font-size: 80px;
                    color: #28a745;
                    margin-bottom: 20px;
                }
            </style>
        </head>
        <body>
            <div class="success-card">
                <div class="success-icon">✅</div>
                <h2 class="text-success">Gửi Email Thành Công!</h2>
                <p class="lead">Email đã được gửi đến: <strong>' . htmlspecialchars($to) . '</strong></p>';
                
        if (isset($attachment_info)) {
            echo '<p class="text-muted">' . $attachment_info . '</p>';
        }
        
        echo '<div class="mt-4">
                    <a href="index.php" class="btn btn-primary me-2">📧 Gửi Email Khác</a>
                    <a href="../bài3/send_bulk_db.php" class="btn btn-success">👥 Gửi Hàng Loạt</a>
                </div>
            </div>
        </body>
        </html>';
        
        // Hoặc redirect về trang chủ với thông báo thành công
        // header("Location: index.php?success=1");
        // exit();
        
    } catch (Exception $e) {
        // Hiển thị lỗi chi tiết
        echo '<!DOCTYPE html>
        <html lang="vi">
        <head>
            <meta charset="UTF-8">
            <title>Lỗi Gửi Email</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <style>
                body { 
                    background: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
                    min-height: 100vh;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                }
                .error-card {
                    background: white;
                    border-radius: 20px;
                    padding: 40px;
                    text-align: center;
                    box-shadow: 0 20px 40px rgba(0,0,0,0.1);
                    max-width: 600px;
                    width: 100%;
                }
                .error-icon {
                    font-size: 80px;
                    color: #dc3545;
                    margin-bottom: 20px;
                }
            </style>
        </head>
        <body>
            <div class="error-card">
                <div class="error-icon">❌</div>
                <h2 class="text-danger">Lỗi Gửi Email</h2>
                <p class="lead"><strong>Thông báo lỗi:</strong> ' . $e->getMessage() . '</p>';
                
        if (strpos($e->getMessage(), 'Password') !== false) {
            echo '<div class="alert alert-warning mt-3">
                    <h5>🔐 Hướng dẫn sửa lỗi:</h5>
                    <p>Vui lòng kiểm tra:</p>
                    <ol class="text-start">
                        <li>Email và mật khẩu ứng dụng trong file <code>includes/config.php</code></li>
                        <li>Đã bật xác minh 2 bước trong Gmail</li>
                        <li>Đã tạo mật khẩu ứng dụng cho SMTP</li>
                    </ol>
                  </div>';
        }
        
        echo '<div class="mt-4">
                    <a href="index.php" class="btn btn-primary">↩ Quay Lại</a>
                </div>
                <div class="mt-3">
                    <small class="text-muted">Chi tiết lỗi: ' . $mail->ErrorInfo . '</small>
                </div>
            </div>
        </body>
        </html>';
    }
} else {
    // Nếu không có POST data, redirect về trang chủ
    header("Location: index.php");
    exit();
}
?>