<?php
require_once './config/database.php';

class Payment {
    private $conn;
    private $table_name = "payments";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // Lấy lịch sử thanh toán của user
    public function getPaymentHistory($user_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE user_id = :user_id ORDER BY payment_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    public function getAllPayments() {
        $query = "SELECT p.*, u.full_name, u.student_id 
                  FROM " . $this->table_name . " p
                  JOIN users u ON p.user_id = u.user_id
                  ORDER BY p.status ASC, p.payment_date DESC"; 
        
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    //  Xác nhận thanh toán & Ghi chú
    public function confirmPayment($payment_id, $note) {
        $query = "UPDATE " . $this->table_name . " 
                  SET status = 'Completed', description = :note 
                  WHERE payment_id = :id";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':note', $note);
        $stmt->bindParam(':id', $payment_id);
        
        return $stmt->execute();
    }

    // Tạo hóa đơn phạt
    public function createFine($user_id, $borrow_id, $amount) {
        $description = "Phạt quá hạn trả sách (Tự động tạo)";
        
        $query = "INSERT INTO " . $this->table_name . " 
                  (user_id, borrow_id, amount, payment_date, payment_method, status, description) 
                  VALUES (:user_id, :borrow_id, :amount, NOW(), 'Cash', 'Pending', :desc)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':borrow_id', $borrow_id);
        $stmt->bindParam(':amount', $amount);
        $stmt->bindParam(':desc', $description);
        
        return $stmt->execute();
    }
}
?>