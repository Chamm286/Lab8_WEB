<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';

loadPHPMailer();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Gửi Email từ Text - Bài 3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .container {
            max-width: 800px;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .btn-send {
            background: #28a745;
            border: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="text-center mb-4">
            <h3>📧 Gửi Email từ Text</h3>
            <p class="text-muted">Bài 3 - Gửi email từ danh sách text</p>
        </div>

        <?php
        if ($_POST && isset($_POST['send_emails'])) {
            $emails = $_POST['emails'];
            $tieude = $_POST['tieude'];
            $content = $_POST['content'];
            
            $email_array = explode(",", $emails);
            $success_count = 0;
            $error_count = 0;
            
            echo '<div class="card mb-4">';
            echo '<div class="card-header bg-light">';
            echo '<h5 class="mb-0">Kết quả gửi email</h5>';
            echo '</div>';
            echo '<div class="card-body">';
            
            foreach ($email_array as $email) {
                $email = trim($email);
                
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    try {
                        $mail = createMailer();
                        $mail->addAddress($email, "Khách hàng");
                        $mail->isHTML(true);
                        $mail->Subject = $tieude;
                        $mail->Body = '<div>' . nl2br(htmlspecialchars($content)) . '</div>';
                        
                        if ($mail->send()) {
                            $success_count++;
                        } else {
                            $error_count++;
                        }
                    } catch (Exception $e) {
                        $error_count++;
                    }
                } else {
                    $error_count++;
                }
            }
            
            echo '<div class="alert alert-info">';
            echo '<p>Thành công: <strong>' . $success_count . '</strong> | ';
            echo 'Thất bại: <strong>' . $error_count . '</strong></p>';
            echo '</div>';
            echo '</div>';
            echo '</div>';
        }
        ?>
        
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">Nhập danh sách email</h5>
            </div>
            <div class="card-body">
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Danh sách email:</label>
                        <textarea name="emails" class="form-control" rows="3" 
                                  placeholder="email1@example.com, email2@example.com" required></textarea>
                        <div class="form-text">Mỗi email cách nhau bằng dấu phẩy</div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Tiêu đề:</label>
                        <input type="text" name="tieude" class="form-control" placeholder="Tiêu đề email" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nội dung:</label>
                        <textarea name="content" class="form-control" rows="5" placeholder="Nội dung email" required></textarea>
                    </div>
                    
                    <button type="submit" name="send_emails" class="btn btn-send text-white w-100">Gửi email</button>
                </form>
            </div>
        </div>

        <div class="text-center mt-3">
            <a href="send_bulk_db.php" class="btn btn-outline-primary me-2">Gửi từ CSDL</a>
            <a href="../bài2/index.php" class="btn btn-outline-secondary">← Bài 2</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>