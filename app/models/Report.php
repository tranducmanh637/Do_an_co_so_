<?php
require_once './config/database.php';

class Report {
    private $conn;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    //  Thống kê tổng quan 
    public function getGeneralStats() {
        $stats = [];

        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM books");
        $stmt->execute();
        $stats['total_books'] = $stmt->fetchColumn();

        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM users WHERE role = 'Student'");
        $stmt->execute();
        $stats['total_students'] = $stmt->fetchColumn();

        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM borrows");
        $stmt->execute();
        $stats['total_borrows'] = $stmt->fetchColumn();

        $stmt = $this->conn->prepare("SELECT SUM(amount) FROM payments WHERE status = 'Completed'");
        $stmt->execute();
        $stats['total_revenue'] = $stmt->fetchColumn() ?: 0; 

        return $stats;
    }

    // thống kê trạng thái mượn (Để vẽ biểu đồ)
    public function getBorrowStatusStats() {
        // Đếm số lượng theo từng trạng thái
        $query = "SELECT status, COUNT(*) as count FROM borrows GROUP BY status";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_KEY_PAIR); // Trả về mảng dạng [Status => Count]
    }

    // Top 5 sách được mượn nhiều nhất
    public function getTopBooks() {
        $query = "SELECT k.title, COUNT(b.borrow_id) as borrow_count 
                  FROM borrows b
                  JOIN books k ON b.book_id = k.book_id
                  GROUP BY b.book_id
                  ORDER BY borrow_count DESC
                  LIMIT 5";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>