<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/config/database.php';

loadPHPMailer();

// Khởi tạo database
$database = new Database();
$db = $database->getConnection();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bài 3</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            padding: 20px;
        }
        .container {
            max-width: 1000px;
        }
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        .btn-send {
            background: #28a745;
            border: none;
            padding: 10px 30px;
        }
        .btn-send:hover {
            background: #218838;
        }
        .user-list {
            max-height: 400px;
            overflow-y: auto;
        }
        .email-item {
            padding: 8px 12px;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }
        .email-item:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="text-center mb-4">
            <h3>Gửi Email Hàng Loạt</h3>
            <p class="text-muted">Bài 3 - Gửi email cho nhiều người từ CSDL</p>
        </div>

        <?php
        // Xử lý gửi email
        if ($_POST && isset($_POST['send_emails'])) {
            $tieude = trim($_POST['tieude']);
            $content = trim($_POST['content']);
            
            $success_count = 0;
            $error_count = 0;

            // Lấy danh sách users
            $users = $database->getAllActiveUsers();

            echo '<div class="card mb-4">';
            echo '<div class="card-header bg-primary text-white">';
            echo '<h5 class="mb-0">Kết quả gửi email</h5>';
            echo '</div>';
            echo '<div class="card-body">';

            if (empty($users)) {
                echo '<div class="alert alert-warning">Không có user nào để gửi email.</div>';
            } else {
                foreach ($users as $user) {
                    try {
                        $mail = createMailer();
                        $mail->addAddress($user['email'], $user['name']);
                        $mail->isHTML(true);
                        $mail->Subject = $tieude;
                        $mail->Body = '
                            <div style="font-family: Arial, sans-serif; padding: 20px;">
                                <h3>' . htmlspecialchars($tieude) . '</h3>
                                <p><strong>Xin chào ' . htmlspecialchars($user['name']) . ',</strong></p>
                                ' . nl2br(htmlspecialchars($content)) . '
                                <hr>
                                <p><small>Email được gửi tự động từ hệ thống</small></p>
                            </div>
                        ';
                        $mail->AltBody = strip_tags($content);

                        if ($mail->send()) {
                            $success_count++;
                        } else {
                            $error_count++;
                        }
                    } catch (Exception $e) {
                        $error_count++;
                    }
                }

                // Hiển thị kết quả
                echo '<div class="alert alert-info">';
                echo '<h6>Kết quả gửi email:</h6>';
                echo '<p>Thành công: <strong>' . $success_count . '</strong> | ';
                echo 'Thất bại: <strong>' . $error_count . '</strong> | ';
                echo 'Tổng số: <strong>' . count($users) . '</strong></p>';
                echo '</div>';
            }
            echo '</div>';
            echo '</div>';
        }

        // Lấy danh sách user từ CSDL
        $users = $database->getAllActiveUsers();
        $total_users = count($users);
        ?>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Soạn email</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Tiêu đề:</label>
                                <input type="text" name="tieude" class="form-control" 
                                       value="Thông báo từ hệ thống" required>
                            </div>
                            
                            <div class="mb-3">
                                <label class="form-label">Nội dung:</label>
                                <textarea name="content" class="form-control" rows="6" required>Kính gửi Quý khách hàng,

Chúng tôi gửi thông tin này đến Quý khách.

Trân trọng!</textarea>
                            </div>

                            <button type="submit" name="send_emails" class="btn btn-send text-white">
                                Gửi cho <?php echo $total_users; ?> users
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Danh sách users (<?php echo $total_users; ?>)</h5>
                    </div>
                    <div class="card-body user-list">
                        <?php if ($total_users > 0): ?>
                            <?php foreach ($users as $user): ?>
                                <div class="email-item">
                                    <div class="fw-bold"><?php echo htmlspecialchars($user['name']); ?></div>
                                    <div class="text-muted small"><?php echo htmlspecialchars($user['email']); ?></div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="text-center text-muted">
                                <p>Không có user nào</p>
                                <a href="manage_users.php" class="btn btn-sm btn-outline-primary">Thêm user</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-3">
            <a href="../bài2/index.php" class="btn btn-outline-secondary me-2">← Bài 2</a>
            <a href="manage_users.php" class="btn btn-outline-primary">Quản lý users</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>