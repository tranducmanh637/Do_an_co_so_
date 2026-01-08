<?php
require_once './config/database.php';

class Notification {
    private $conn;
    private $table_name = "notifications";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    //  Lấy danh sách thông báo 
    public function getMyNotifications($user_id) {
        $query = "SELECT n.*, u.full_name, u.role 
                  FROM " . $this->table_name . " n
                  JOIN users u ON n.sender_id = u.user_id
                  WHERE n.receiver_id = :uid OR n.receiver_id IS NULL
                  ORDER BY n.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':uid', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // chi tiết 1 thông báo
    public function getById($id) {
        $query = "SELECT n.*, u.full_name, u.role 
                  FROM " . $this->table_name . " n
                  JOIN users u ON n.sender_id = u.user_id
                  WHERE n.notification_id = :id
                  LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Tạo thông báo mới 
    public function create($sender_id, $receiver_id, $title, $content, $image, $file) {
        $query = "INSERT INTO " . $this->table_name . " 
                  (sender_id, receiver_id, title, content, image_path, file_path, created_at) 
                  VALUES (:sender_id, :receiver_id, :title, :content, :image, :file, NOW())";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':sender_id', $sender_id);
        if (empty($receiver_id)) {
            $val = null;
            $stmt->bindParam(':receiver_id', $val, PDO::PARAM_NULL);
        } else {
            $stmt->bindParam(':receiver_id', $receiver_id);
        }

        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':file', $file);

        return $stmt->execute();
    }

    // Cập nhật thông báo
    public function update($id, $title, $content, $image, $file) {
        $query = "UPDATE " . $this->table_name . " 
                  SET title = :title, 
                      content = :content, 
                      image_path = :image, 
                      file_path = :file 
                  WHERE notification_id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':content', $content);
        $stmt->bindParam(':image', $image);
        $stmt->bindParam(':file', $file);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    //  Xóa thông báo
    public function delete($id) {
        $query = "DELETE FROM " . $this->table_name . " WHERE notification_id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
    
    // Lấy tất cả thông báo 
    public function getAll() {
        $query = "SELECT n.*, u.full_name 
                  FROM " . $this->table_name . " n
                  JOIN users u ON n.sender_id = u.user_id
                  ORDER BY n.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>