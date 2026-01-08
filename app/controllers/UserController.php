<?php
require_once './app/models/User.php';

class UserController {

    public function profile() {
        if (!isset($_SESSION['user'])) {
            header("Location: index.php?url=auth/login");
            exit;
        }

        $userModel = new User();
        $message = "";
        $user_id = $_SESSION['user']['user_id'];
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $full_name = $_POST['full_name'];
            $dob = $_POST['date_of_birth'];
            $gender = $_POST['gender'];
            $phone = $_POST['phone'];
            $email = $_POST['email'];
            $new_password = $_POST['password']; 
            $avatar_path = null;
            if (isset($_FILES['avatar_file']) && $_FILES['avatar_file']['error'] == 0) {
                $filename = "user_" . $user_id . "_" . time() . ".png";
                $target_dir = "public/images/users_avatar/";
          
                if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
                
                move_uploaded_file($_FILES["avatar_file"]["tmp_name"], $target_dir . $filename);
                $avatar_path = $filename;
            }

            if ($userModel->updateProfile($user_id, $full_name, $dob, $gender, $phone, $email, $avatar_path, $new_password)) {
                $message = "Cập nhật hồ sơ thành công!";
   
                $_SESSION['user'] = $userModel->getUserById($user_id);
            } else {
                $message = "Có lỗi xảy ra, vui lòng thử lại.";
            }
        }

        $user = $userModel->getUserById($user_id);
        
        require_once './app/views/users/profile.php';
    }

    public function manage() {
        $this->checkStaff(); 

        $userModel = new User();
        $students = $userModel->getAllStudents();

        require_once './app/views/users/manage.php';
    }

    private function checkStaff() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] == 'Student') {
            header("Location: index.php"); 
            exit;
        }
    }
}
?>