<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/config/database.php';

$database = new Database();
$db = $database->getConnection();

// Xử lý thêm user
if ($_POST && isset($_POST['add_user'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    
    if (!empty($name) && !empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        if ($database->addUser($name, $email)) {
            $success_message = "Đã thêm user thành công!";
        } else {
            $error_message = "Lỗi khi thêm user!";
        }
    } else {
        $error_message = "Vui lòng nhập thông tin hợp lệ!";
    }
}

// Xử lý xóa user
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    if ($database->deleteUser($delete_id)) {
        $success_message = "Đã xóa user thành công!";
    } else {
        $error_message = "Lỗi khi xóa user!";
    }
}

$users = $database->getAllActiveUsers();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý Users - Bài 3</title>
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
    </style>
</head>
<body>
    <div class="container">
        <div class="text-center mb-4">
            <h3>👥 Quản lý Users</h3>
            <p class="text-muted">Bài 3 - Quản lý danh sách người nhận</p>
        </div>

        <?php if (isset($success_message)): ?>
            <div class="alert alert-success"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Thêm user mới</h5>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label class="form-label">Tên:</label>
                                <input type="text" name="name" class="form-control" placeholder="Nhập tên" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email:</label>
                                <input type="email" name="email" class="form-control" placeholder="email@example.com" required>
                            </div>
                            <button type="submit" name="add_user" class="btn btn-success w-100">Thêm user</button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">Danh sách users (<?php echo count($users); ?>)</h5>
                    </div>
                    <div class="card-body">
                        <?php if (count($users) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>ID</th>
                                            <th>Tên</th>
                                            <th>Email</th>
                                            <th>Thao tác</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($users as $user): ?>
                                            <tr>
                                                <td><?php echo $user['id']; ?></td>
                                                <td><?php echo htmlspecialchars($user['name']); ?></td>
                                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                                <td>
                                                    <a href="?delete_id=<?php echo $user['id']; ?>" 
                                                       class="btn btn-sm btn-danger"
                                                       onclick="return confirm('Xóa user <?php echo htmlspecialchars($user['name']); ?>?')">
                                                        Xóa
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="text-center text-muted py-4">
                                <p>Chưa có user nào</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="text-center mt-3">
            <a href="send_bulk_db.php" class="btn btn-outline-primary me-2">Gửi email</a>
            <a href="../bài2/index.php" class="btn btn-outline-secondary">← Bài 2</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>