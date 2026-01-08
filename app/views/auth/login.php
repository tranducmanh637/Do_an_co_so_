<!DOCTYPE html>
<html>
<head>
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body class="login-body">
    <div class="login-box">
        <h2>Đăng Nhập Thư Viện</h2>
        <?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>
        <form action="index.php?url=auth/login" method="POST">
            <input type="text" name="username" placeholder="Tên đăng nhập" required>
            <input type="password" name="password" placeholder="Mật khẩu" required>
            <button type="submit">Đăng nhập</button>
        </form>
        <div style="margin-top: 15px; font-size: 0.9em;">
            <span>Chưa có tài khoản? </span>
            <a href="index.php?url=auth/register" style="color: #3498db; text-decoration: none; font-weight: bold;">Đăng ký ngay</a>
        </div>
    </div>
    
</body>
</html>