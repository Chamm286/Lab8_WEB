<?php
// Hiển thị thông báo thành công nếu có
if (isset($_GET['success'])) {
    echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Thành công!</strong> Email của bạn đã được gửi đi!
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
          </div>';
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gửi Email - Bài 2</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Hoặc dùng file local -->
    <!-- <link href="../assets/css/bootstrap.min.css" rel="stylesheet"> -->
    
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body>
    <div class="container-fluid">
        <div class="email-container">
            <!-- Header -->
            <div class="email-header text-center">
                <h3 class="mb-1"><i class="bi bi-envelope-fill me-2"></i>Email tới bạn</h3>
                <p class="mb-0">Gửi email đến người nhận</p>
            </div>

            <!-- Body -->
            <div class="email-body">
                <form action="mail.php" enctype="multipart/form-data" method="POST">
                    <!-- Email -->
                    <div class="mb-4">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" 
                               placeholder="Nhập địa chỉ email người nhận" required
                               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : 'tramntb.24it@vku.udn.vn'; ?>">
                    </div>
                    
                    <!-- Subject -->
                    <div class="mb-4">
                        <label class="form-label">Subject</label>
                        <input type="text" class="form-control" name="tieude" 
                               placeholder="Nhập tiêu đề email" required
                               value="<?php echo isset($_POST['tieude']) ? htmlspecialchars($_POST['tieude']) : ''; ?>">
                    </div>
                    
                    <!-- Nội dung với toolbar -->
                    <div class="mb-4">
                        <label class="form-label">Nội dung</label>
                        
                        <!-- Toolbar -->
                        <div class="editor-toolbar">
                            <button type="button" class="btn btn-sm" title="Bold"><strong>B</strong></button>
                            <button type="button" class="btn btn-sm" title="Italic"><em>I</em></button>
                            <button type="button" class="btn btn-sm" title="Strikethrough"><s>S</s></button>
                            <button type="button" class="btn btn-sm" title="Insert Table">T</button>
                            <button type="button" class="btn btn-sm" title="Format">F</button>
                            <button type="button" class="btn btn-sm" title="Insert Image">🖼️</button>
                            <button type="button" class="btn btn-sm" title="Yes">✓</button>
                            <span style="color: #666; margin: 0 10px;">-</span>
                            <button type="button" class="btn btn-sm" title="Format">Format</button>
                            <span style="color: #666; margin: 0 10px;">-</span>
                            <button type="button" class="btn btn-sm" title="More">⋮</button>
                        </div>
                        
                        <textarea name="content" class="form-control" rows="12" 
                                  placeholder="Nhập nội dung email..." required><?php echo isset($_POST['content']) ? htmlspecialchars($_POST['content']) : ''; ?></textarea>
                    </div>
                    
                    <!-- File đính kèm -->
                    <div class="mb-4">
                        <label class="form-label">File đính kèm</label>
                        <input type="file" class="form-control" name="file" id="fileInput">
                        <div class="form-text">Chọn file đính kèm (hỗ trợ mọi định dạng file)</div>
                        
                        <!-- Hiển thị preview file -->
                        <div class="attachment-preview" id="attachmentPreview" style="display: none;">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="bi bi-file-earmark-text me-2"></i>
                                    <span id="fileName"></span>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-danger" onclick="clearFile()">
                                    <i class="bi bi-x"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Nút gửi -->
                    <div class="text-center">
                        <button type="submit" class="btn btn-send text-white">
                            <i class="bi bi-send-fill me-2"></i>Gửi
                        </button>
                    </div>
                </form>
            </div>

            <!-- Navigation -->
            <div class="nav-buttons">
                <div class="row g-2">
                    <div class="col-md-3">
                        <a href="../bài1/send_email_fixed.php" class="btn btn-outline-primary w-100">
                            <i class="bi bi-envelope me-1"></i> Bài 1
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="../bài3/send_bulk_db.php" class="btn btn-outline-success w-100">
                            <i class="bi bi-people me-1"></i> Bài 3
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="../bài3/manage_users.php" class="btn btn-outline-info w-100">
                            <i class="bi bi-gear me-1"></i> Quản lý Users
                        </a>
                    </div>
                    <div class="col-md-3">
                        <a href="#" class="btn btn-outline-secondary w-100" onclick="clearForm()">
                            <i class="bi bi-arrow-clockwise me-1"></i> Làm mới
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JS -->
    <script src="../assets/js/script.js"></script>
</body>
</html>