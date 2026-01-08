<?php
require_once './config/database.php';

class Borrow {
    private $conn;
    private $table_name = "borrows";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

//  NGƯỜI DÙNG GỬI YÊU CẦU MƯỢN
public function createBorrow($user_id, $book_id) {
        $checkQuery = "SELECT borrow_id FROM " . $this->table_name . " 
                       WHERE user_id = :user_id 
                       AND book_id = :book_id 
                       AND status IN ('Wait', 'Borrowed')";
        
        $stmtCheck = $this->conn->prepare($checkQuery);
        $stmtCheck->execute([':user_id' => $user_id, ':book_id' => $book_id]);

        if ($stmtCheck->rowCount() > 0) {
            return "Bạn đang mượn hoặc đang chờ duyệt cuốn sách này rồi, không thể mượn thêm!";
        }
        $query = "INSERT INTO " . $this->table_name . " 
                  (user_id, book_id, borrow_date, due_date, status, created_at) 
                  VALUES (:user_id, :book_id, NOW(), NOW(), 'Wait', NOW())";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':book_id', $book_id);

        if($stmt->execute()) {
            return true;
        }
        return "Lỗi hệ thống khi tạo phiếu mượn.";
    }

    // STAFF DUYỆT YÊU CẦU 
    public function confirmBorrow($borrow_id) {
        $this->conn->beginTransaction();
        try {
            $getBk = "SELECT book_id FROM " . $this->table_name . " WHERE borrow_id = :borrow_id";
            $stmtBk = $this->conn->prepare($getBk);
            $stmtBk->execute([':borrow_id' => $borrow_id]);
            $book = $stmtBk->fetch(PDO::FETCH_ASSOC);

            $checkStock = "SELECT available_copies FROM books WHERE book_id = ? FOR UPDATE";
            $stmtStock = $this->conn->prepare($checkStock);
            $stmtStock->execute([$book['book_id']]);
            $stock = $stmtStock->fetch(PDO::FETCH_ASSOC);

            if ($stock['available_copies'] < 1) {
                $this->conn->rollBack();
                return "Sách đã hết, không thể duyệt!";
            }

            $updateStock = "UPDATE books SET available_copies = available_copies - 1 WHERE book_id = ?";
            $this->conn->prepare($updateStock)->execute([$book['book_id']]);

            $query = "UPDATE " . $this->table_name . " 
                      SET status = 'Borrowed', 
                          borrow_date = NOW(), 
                          due_date = DATE_ADD(NOW(), INTERVAL 14 DAY) 
                      WHERE borrow_id = :borrow_id";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(':borrow_id', $borrow_id);
            $stmt->execute();

            $this->conn->commit();
            return true;

        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }
    public function getBorrowsByUserId($user_id) {
        $query = "SELECT b.*, k.title, k.book_cover_path 
                  FROM borrows b 
                  JOIN books k ON b.book_id = k.book_id 
                  WHERE b.user_id = :user_id 
                  ORDER BY b.created_at DESC";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // LẤY DANH SÁCH CHỜ DUYỆT 
    public function getPendingBorrows() {
        $query = "SELECT b.*, k.title, u.full_name, u.student_id 
                  FROM borrows b 
                  JOIN books k ON b.book_id = k.book_id 
                  JOIN users u ON b.user_id = u.user_id 
                  WHERE b.status = 'Wait' 
                  ORDER BY b.created_at ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    public function cancelBorrow($borrow_id, $user_id) {      
        $query = "DELETE FROM " . $this->table_name . " 
                  WHERE borrow_id = :borrow_id 
                  AND user_id = :user_id 
                  AND status = 'Wait'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':borrow_id', $borrow_id);
        $stmt->bindParam(':user_id', $user_id);

        if($stmt->execute()) {
            if($stmt->rowCount() > 0) {
                return true;
            }
        }
        return false;
    }

    public function getAllBorrows() {
        $query = "SELECT b.*, k.title, u.full_name, u.student_id 
                  FROM borrows b 
                  JOIN books k ON b.book_id = k.book_id 
                  JOIN users u ON b.user_id = u.user_id 
                  ORDER BY b.created_at DESC"; 
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

 public function createReservation($user_id, $book_id) {
        $check = "SELECT borrow_id FROM " . $this->table_name . " 
                  WHERE user_id = :uid AND book_id = :bid AND status IN ('Wait', 'Borrowed', 'Reserved')";
        $stmtCheck = $this->conn->prepare($check);
        $stmtCheck->execute([':uid' => $user_id, ':bid' => $book_id]);
        
        if ($stmtCheck->rowCount() > 0) {
            return "Bạn đã mượn hoặc đang đặt trước sách này rồi!";
        }

        $query = "INSERT INTO " . $this->table_name . " 
                  (user_id, book_id, borrow_date, due_date, status, created_at) 
                  VALUES (:user_id, :book_id, NOW(), NOW(), 'Reserved', NOW())";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->bindParam(':book_id', $book_id);

        if($stmt->execute()) return true;
        return "Lỗi hệ thống.";
    }

    // CẬP NHẬT HÀM TRẢ SÁCH 
    public function returnBook($borrow_id) {
        $this->conn->beginTransaction();
        try {
            $queryGet = "SELECT book_id FROM " . $this->table_name . " WHERE borrow_id = :id";
            $stmtGet = $this->conn->prepare($queryGet);
            $stmtGet->execute([':id' => $borrow_id]);
            $borrow = $stmtGet->fetch(PDO::FETCH_ASSOC);

            if (!$borrow) {
                $this->conn->rollBack(); return false;
            }
            $book_id = $borrow['book_id'];
            $queryUpdate = "UPDATE " . $this->table_name . " 
                            SET status = 'Returned', return_date = NOW() 
                            WHERE borrow_id = :id";
            $this->conn->prepare($queryUpdate)->execute([':id' => $borrow_id]);
            $queryStock = "UPDATE books SET available_copies = available_copies + 1 WHERE book_id = :book_id";
            $this->conn->prepare($queryStock)->execute([':book_id' => $book_id]);

            $queryReserve = "SELECT b.borrow_id, b.user_id, k.title, k.book_cover_path 
                             FROM borrows b
                             JOIN books k ON b.book_id = k.book_id
                             WHERE b.book_id = :book_id AND b.status = 'Reserved'
                             ORDER BY b.created_at ASC LIMIT 1";
            
            $stmtRes = $this->conn->prepare($queryReserve);
            $stmtRes->execute([':book_id' => $book_id]);
            $reservation = $stmtRes->fetch(PDO::FETCH_ASSOC);
            if ($reservation) {
                $queryDel = "DELETE FROM borrows WHERE borrow_id = :rid";
                $this->conn->prepare($queryDel)->execute([':rid' => $reservation['borrow_id']]);
                require_once './app/models/Notification.php'; 
                $notifModel = new Notification();         
                $sender_id = $_SESSION['user']['user_id']; 
                $receiver_id = $reservation['user_id'];    
                
                $title = "Sách bạn đặt trước đã có hàng!";
                $content = "Cuốn sách: " . $reservation['title'] . " hiện đã có tại thư viện. Vui lòng đến nhận sách sớm.";
                $image = $reservation['book_cover_path'];
                $file = null;
                $notifModel->create($sender_id, $receiver_id, $title, $content, $image, $file);
            }

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    public function getBorrowById($borrow_id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE borrow_id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $borrow_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>