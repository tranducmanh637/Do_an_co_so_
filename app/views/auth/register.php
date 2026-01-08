<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body class="login-body">
    <div class="login-box" style="width: 400px;"> <h2>Đăng Ký Thành Viên</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        
        <form action="index.php?url=auth/register" method="POST">
            <input type="text" name="full_name" placeholder="Họ và tên đầy đủ" required>
            <input type="text" name="student_id" placeholder="Mã sinh viên (Ví dụ: 24IT...)" required>
            <input type="email" name="email" placeholder="Email liên hệ" required>
            <input type="text" name="username" placeholder="Tên đăng nhập" required>
            <input type="password" name="password" placeholder="Mật khẩu" required>
            <input type="password" name="confirm_password" placeholder="Nhập lại mật khẩu" required>
            
            <button type="submit" style="background-color: #27ae60;">Đăng Ký</button>
        </form>
        
        <div style="margin-top: 15px; font-size: 0.9em;">
            <a href="index.php?url=auth/login" style="color: #3498db; text-decoration: none;">Đã có tài khoản? Đăng nhập ngay</a>
        </div>
    </div>
</body>
</html>