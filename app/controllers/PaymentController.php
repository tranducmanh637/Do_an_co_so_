<?php
require_once './app/models/Borrow.php';
require_once './app/models/Payment.php';

class PaymentController {

    // Trang Thanh toán QR
    public function qr() {
        $this->checkStudent();

        $borrowModel = new Borrow();
        $borrows = $borrowModel->getBorrowsByUserId($_SESSION['user']['user_id']);

        $listFines = []; 
        $totalFine = 0; 

        foreach ($borrows as $item) {
            if ($item['status'] != 'Returned' && $item['status'] != 'Wait' && $item['status'] != 'Reserved') {
                
                $due_date = strtotime($item['due_date']);
                $today = time();

                if ($today > $due_date) {
                    $diff = $today - $due_date;
                    $days = ceil($diff / (60 * 60 * 24));
                    $fine = $days * 3000; 

                    $listFines[] = [
                        'title' => $item['title'],
                        'days_overdue' => $days,
                        'fine_amount' => $fine
                    ];
                    $totalFine += $fine;
                }
            }
        }

        require_once './app/views/payments/qr.php';
    }

    //Trang Lịch sử thanh toán
    public function history() {
        $this->checkStudent();
        $paymentModel = new Payment();
        $payments = $paymentModel->getPaymentHistory($_SESSION['user']['user_id']);
        require_once './app/views/payments/history.php';
    }

    private function checkStudent() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?url=auth/login");
            exit;
        }
    }

    // TRANG QUẢN LÝ THANH TOÁN 
    public function manage() {
        $this->checkStaff(); 

        $paymentModel = new Payment();
        $payments = $paymentModel->getAllPayments();

        require_once './app/views/payments/manage.php';
    }

    // xử lí xác nhận thanh toán
    public function confirm() {
        $this->checkStaff();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $payment_id = $_POST['payment_id'];
            $note = $_POST['note']; 

            $paymentModel = new Payment();
            if ($paymentModel->confirmPayment($payment_id, $note)) {
                echo "<script>alert('Đã xác nhận thanh toán thành công!'); window.location.href='index.php?url=payment/manage';</script>";
            } else {
                echo "<script>alert('Lỗi hệ thống!'); window.history.back();</script>";
            }
        }
    }

    private function checkStaff() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] == 'Student') {
            header("Location: index.php"); exit;
        }
    }
}
?>