<?php
require_once './app/models/User.php';

class AuthController {
    public function login() {
        if (isset($_SESSION['user'])) {
            $this->redirectBasedOnRole();
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];

            $userModel = new User();
            $user = $userModel->login($username, $password);

            if ($user) {
                $_SESSION['user'] = $user;
                $this->redirectBasedOnRole();
            } else {
                $error = "Sai tên đăng nhập hoặc mật khẩu!";
                require_once './app/views/auth/login.php';
            }
        } else {
            require_once './app/views/auth/login.php';
        }
    }

    public function logout() {
        session_destroy();
        header("Location: index.php?url=auth/login");
    }

    private function redirectBasedOnRole() {
        if ($_SESSION['user']['role'] == 'Student') {
            header("Location: index.php?url=book/list");
        } else {
            header("Location: index.php?url=book/manage"); 
        }
    }
    
    public function register() {
        if (isset($_SESSION['user'])) {
            header("Location: index.php");
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $username = $_POST['username'];
            $password = $_POST['password'];
            $confirm_password = $_POST['confirm_password'];
            $full_name = $_POST['full_name'];
            $email = $_POST['email'];
            $student_id = $_POST['student_id'];

            if ($password !== $confirm_password) {
                $error = "Mật khẩu nhập lại không khớp!";
                require_once './app/views/auth/register.php';
                return;
            }

            $userModel = new User();
            if ($userModel->register($username, $password, $full_name, $email, $student_id)) {
                echo "<script>alert('Đăng ký thành công! Vui lòng đăng nhập.'); window.location.href='index.php?url=auth/login';</script>";
            } else {
                $error = "Tên đăng nhập đã tồn tại hoặc có lỗi xảy ra!";
                require_once './app/views/auth/register.php';
            }
        } else {
            require_once './app/views/auth/register.php';
        }
    }
}
?>