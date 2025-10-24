<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'email_project';
    private $username = 'root';
    private $password = '';
    private $port = 3307; // Port của bạn là 3307
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            // Thêm port vào kết nối PDO
            $this->conn = new PDO("mysql:host=" . $this->host . ";port=" . $this->port . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            return $this->conn;
        } catch(PDOException $exception) {
            echo "<div class='alert alert-danger'>";
            echo "<h5>❌ Lỗi kết nối CSDL</h5>";
            echo "<p><strong>Thông báo:</strong> " . $exception->getMessage() . "</p>";
            echo "<p><strong>Chi tiết kết nối:</strong></p>";
            echo "<ul>
                    <li>Host: " . $this->host . "</li>
                    <li>Port: " . $this->port . "</li>
                    <li>Database: " . $this->db_name . "</li>
                    <li>Username: " . $this->username . "</li>
                    <li>Password: " . (empty($this->password) ? 'Không có' : '***') . "</li>
                  </ul>";
            echo "<p><strong>Vui lòng đảm bảo:</strong></p>";
            echo "<ol>
                    <li>MySQL đang chạy trong XAMPP trên port " . $this->port . "</li>
                    <li>Database 'email_project' đã được tạo</li>
                    <li>Bảng 'users' đã được tạo với cấu trúc phù hợp</li>
                  </ol>";
            echo "</div>";
            return null;
        }
    }

    // Lấy tất cả user có status = 1
    public function getAllActiveUsers() {
        if (!$this->conn) {
            echo "<div class='alert alert-warning'>Không có kết nối CSDL</div>";
            return [];
        }
        
        try {
            $sql = "SELECT id, name, email FROM users WHERE status = 1 ORDER BY name";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute();
            $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            if (empty($users)) {
                echo "<div class='alert alert-info'>Không có user nào trong CSDL</div>";
            }
            
            return $users;
        } catch(PDOException $e) {
            echo "<div class='alert alert-warning'>";
            echo "<h6>Bảng users chưa được tạo</h6>";
            echo "<p>Vui lòng chạy SQL sau trong phpMyAdmin:</p>";
            echo "<pre><code>
CREATE TABLE users (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    status TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name, email) VALUES 
('Nguyễn Văn An', 'nguyenvanan@example.com'),
('Trần Thị Bình', 'tranthibinh@example.com'),
('Lê Văn Cường', 'levancuong@example.com');
            </code></pre>";
            echo "</div>";
            return [];
        }
    }

    // Lấy user theo ID
    public function getUserById($id) {
        if (!$this->conn) return null;
        
        try {
            $sql = "SELECT * FROM users WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $stmt->execute([$id]);
            return $stmt->fetch(PDO::FETCH_ASSOC);
        } catch(PDOException $e) {
            return null;
        }
    }

    // Thêm user mới
    public function addUser($name, $email) {
        if (!$this->conn) {
            echo "<div class='alert alert-danger'>Không thể kết nối CSDL để thêm user</div>";
            return false;
        }
        
        try {
            $sql = "INSERT INTO users (name, email) VALUES (?, ?)";
            $stmt = $this->conn->prepare($sql);
            $result = $stmt->execute([$name, $email]);
            
            if ($result) {
                echo "<div class='alert alert-success'>Đã thêm user thành công!</div>";
            }
            
            return $result;
        } catch(PDOException $e) {
            echo "<div class='alert alert-danger'>Lỗi thêm user: " . $e->getMessage() . "</div>";
            return false;
        }
    }

    // Xóa user (soft delete)
    public function deleteUser($id) {
        if (!$this->conn) {
            echo "<div class='alert alert-danger'>Không thể kết nối CSDL để xóa user</div>";
            return false;
        }
        
        try {
            $sql = "UPDATE users SET status = 0 WHERE id = ?";
            $stmt = $this->conn->prepare($sql);
            $result = $stmt->execute([$id]);
            
            if ($result) {
                echo "<div class='alert alert-success'>Đã xóa user thành công!</div>";
            }
            
            return $result;
        } catch(PDOException $e) {
            echo "<div class='alert alert-danger'>Lỗi xóa user: " . $e->getMessage() . "</div>";
            return false;
        }
    }
}

// Khởi tạo database
$database = new Database();
$db = $database->getConnection();

// Kiểm tra kết nối và hiển thị thông báo
if ($db) {
    echo "<div class='alert alert-success'>Kết nối CSDL thành công!</div>";
    
    // Kiểm tra xem có user nào không
    $users = $database->getAllActiveUsers();
    if (!empty($users)) {
        echo "<div class='alert alert-info'>Tìm thấy " . count($users) . " user trong CSDL</div>";
    }
}
?>