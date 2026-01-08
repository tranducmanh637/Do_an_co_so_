<?php
require_once './app/models/Notification.php';

class NotificationController {

    // Danh sách thông báo
public function list() {
        $this->checkLogin();
        
        $notifModel = new Notification();
        $user_id = $_SESSION['user']['user_id'];
        $notifications = $notifModel->getMyNotifications($user_id); 
        require_once './app/views/notifications/list.php';
    }

    // Chi tiết thông báo
    public function detail() {
        $this->checkLogin();
        
        if(isset($_GET['id'])) {
            $notifModel = new Notification();
            $notif = $notifModel->getById($_GET['id']);
            require_once './app/views/notifications/detail.php';
        } else {
            header("Location: index.php?url=notification/list");
        }
    }

    // Gửi thông báo (Chỉ Staff)
public function send() {
        $this->checkStaff();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $title = $_POST['title'];
            $content = $_POST['content'];
            $sender_id = $_SESSION['user']['user_id'];
            $image_path = null;
            if (!empty($_FILES['image']['name'])) {
                $target_dir = "public/images/notifications/"; 
                if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
                
                $image_path = time() . "_" . basename($_FILES["image"]["name"]);
                move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image_path);
            }
            $file_path = null;
            if (!empty($_FILES['file']['name'])) {
                $target_dir_file = "public/uploads/notifications/files/"; 
                if (!file_exists($target_dir_file)) mkdir($target_dir_file, 0777, true);
                $file_path = time() . "_" . basename($_FILES["file"]["name"]);
                move_uploaded_file($_FILES["file"]["tmp_name"], $target_dir_file . $file_path);
            }

            $notifModel = new Notification();
            $receiver_id = null;
            if ($notifModel->create($sender_id, $receiver_id, $title, $content, $image_path, $file_path)) {
                echo "<script>alert('Đã gửi thông báo thành công!'); window.location.href='index.php?url=notification/list';</script>";
            } else {
                echo "<script>alert('Lỗi khi gửi!'); window.history.back();</script>";
            }
        }
    }

    // Xóa thông báo (Chỉ Staff)
    public function delete() {
        $this->checkStaff();
        if(isset($_GET['id'])) {
            $notifModel = new Notification();
            $notifModel->delete($_GET['id']);
            header("Location: index.php?url=notification/list");
        }
    }

    private function checkLogin() {
        if (!isset($_SESSION['user'])) { header("Location: index.php"); exit; }
    }

    private function checkStaff() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] == 'Student') { 
            header("Location: index.php"); exit; 
        }
    }

    public function edit() {
        $this->checkStaff();

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['notification_id'];
            $title = $_POST['title'];
            $content = $_POST['content'];
            
            $image_path = $_POST['current_image'];
            $file_path = $_POST['current_file'];

            if (!empty($_FILES['image']['name'])) {
                $target_dir = "public/images/notifications/";
                $image_path = time() . "_" . basename($_FILES["image"]["name"]);
                move_uploaded_file($_FILES["image"]["tmp_name"], $target_dir . $image_path);
            }

            if (!empty($_FILES['file']['name'])) {
                $target_dir_file = "public/uploads/notifications/files/";
                $file_path = time() . "_" . basename($_FILES["file"]["name"]);
                move_uploaded_file($_FILES["file"]["tmp_name"], $target_dir_file . $file_path);
            }

            $notifModel = new Notification();
            if ($notifModel->update($id, $title, $content, $image_path, $file_path)) {
                echo "<script>alert('Cập nhật thông báo thành công!'); window.location.href='index.php?url=notification/list';</script>";
            } else {
                echo "<script>alert('Lỗi khi cập nhật!'); window.history.back();</script>";
            }
        } 

        elseif (isset($_GET['id'])) {
            $notifModel = new Notification();
            $notif = $notifModel->getById($_GET['id']);
            require_once './app/views/notifications/edit.php';
        } 
        else {
            header("Location: index.php?url=notification/list");
        }
    }
}
?>