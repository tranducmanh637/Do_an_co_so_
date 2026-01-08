<?php
require_once './app/models/Borrow.php';
require_once './app/models/Payment.php';
class BorrowController {

    // Xử lý  bấm nút "Mượn"
public function add() {
        if (!isset($_SESSION['user'])) {
             header("Location: index.php?url=auth/login");
             exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user_id = $_SESSION['user']['user_id'];
            $book_id = $_POST['book_id'];
            
            $borrowModel = new Borrow(); 
            $result = $borrowModel->createBorrow($user_id, $book_id);

            if ($result === true) { 
                echo "<script>alert('Đã gửi yêu cầu mượn! Vui lòng chờ thủ thư xác nhận.'); window.location.href='index.php?url=borrow/list';</script>";
            } else {
                echo "<script>alert('$result'); window.history.back();</script>";
            }
        }
    }

    //  Hiển thị danh sách mượn và TÍNH TIỀN PHẠT
 public function list() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?url=auth/login");
            exit;
        }

        $borrowModel = new Borrow();
        $borrows = $borrowModel->getBorrowsByUserId($_SESSION['user']['user_id']);

        foreach ($borrows as &$item) {
            $item['days_overdue'] = 0;
            $item['estimated_fine'] = 0;
            if ($item['status'] != 'Returned' && $item['status'] != 'Wait') {
                
                $due_date = strtotime($item['due_date']);
                $today = time(); 

                if ($today > $due_date) {
                    $diff = $today - $due_date;
                    $days = ceil($diff / (60 * 60 * 24));
                    
                    $item['days_overdue'] = $days;
                    $item['estimated_fine'] = $days * 3000; 
                }
            }
        }
        unset($item);
        require_once './app/views/borrow/list.php';
    }

public function manage() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] == 'Student') {
            header("Location: index.php"); exit;
        }
        $borrowModel = new Borrow();
        $borrows = $borrowModel->getAllBorrows();

        foreach ($borrows as &$item) {
            $item['days_overdue'] = 0;
            $item['estimated_fine'] = 0;

                if ($item['status'] != 'Returned' && $item['status'] != 'Wait' && $item['status'] != 'Reserved') {
                $due_date = strtotime($item['due_date']);
                $today = time();

                if ($today > $due_date) {
                    $days = ceil(($today - $due_date) / (60 * 60 * 24));
                    $item['days_overdue'] = $days;
                    $item['estimated_fine'] = $days * 3000;
                }
            }
        }
        unset($item); 

        require_once './app/views/borrow/manage.php';
    }

public function returnBook() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] == 'Student') {
            die("Access Denied");
        }

        if (isset($_GET['id'])) {
            $borrow_id = $_GET['id'];
            $borrowModel = new Borrow();
            $paymentModel = new Payment();
            $borrow = $borrowModel->getBorrowById($borrow_id);

            if ($borrow && $borrow['status'] != 'Returned') {
                $due_date = strtotime($borrow['due_date']);
                $today = time();
                $fine = 0;

                if ($today > $due_date) {
                    $diff = $today - $due_date;
                    $days_overdue = ceil($diff / (60 * 60 * 24));
                    $fine = $days_overdue * 3000; 
                }

                if ($fine > 0) {
                    $paymentModel->createFine($borrow['user_id'], $borrow_id, $fine);
                }
            }

            if ($borrowModel->returnBook($borrow_id)) {
                $msg = "Đã nhận trả sách thành công!";
                if(isset($fine) && $fine > 0) {
                    $msg .= "\\nĐã tạo biên lai phạt: " . number_format($fine) . " đ. Vui lòng kiểm tra ở mục 'Xác nhận thanh toán'.";
                }
                
                echo "<script>alert('$msg'); window.location.href='index.php?url=borrow/manage';</script>";
            } else {
                echo "<script>alert('Lỗi hệ thống!'); window.location.href='index.php?url=borrow/manage';</script>";
            }
        }
    }

    //  Hành động duyệt sách
    public function confirm() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] == 'Student') {
            die("Không có quyền truy cập");
        }

        if (isset($_GET['id'])) {
            $borrowModel = new Borrow();
            $result = $borrowModel->confirmBorrow($_GET['id']);

            if ($result === true) {
                echo "<script>alert('Đã duyệt sách thành công!'); window.location.href='index.php?url=borrow/manage';</script>";
            } else {
                echo "<script>alert('$result'); window.location.href='index.php?url=borrow/manage';</script>";
            }
        }
    } 

    public function cancel() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?url=auth/login");
            exit;
        }

        if (isset($_GET['id'])) {
            $borrow_id = $_GET['id'];
            $user_id = $_SESSION['user']['user_id'];

            $borrowModel = new Borrow();
            $result = $borrowModel->cancelBorrow($borrow_id, $user_id);

            if ($result) {
                echo "<script>alert('Đã hủy yêu cầu mượn sách thành công!'); window.location.href='index.php?url=borrow/list';</script>";
            } else {
                echo "<script>alert('Không thể hủy! Có thể sách đã được duyệt hoặc không tồn tại.'); window.location.href='index.php?url=borrow/list';</script>";
            }
        } else {
            header("Location: index.php?url=borrow/list");
        }
    }

     public function reserve() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?url=auth/login");
            exit;
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user_id = $_SESSION['user']['user_id'];
            $book_id = $_POST['book_id'];
            
            $borrowModel = new Borrow();
            $result = $borrowModel->createReservation($user_id, $book_id);

            if ($result === true) {
                echo "<script>alert('Đã đặt trước thành công! Khi có sách hệ thống sẽ thông báo cho bạn.'); window.location.href='index.php?url=borrow/list';</script>";
            } else {
                echo "<script>alert('$result'); window.history.back();</script>";
            }
        }
    }
}
?>