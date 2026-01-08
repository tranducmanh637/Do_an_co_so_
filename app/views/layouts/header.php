<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Hệ thống Quản lý Thư viện</title>
    <link rel="stylesheet" href="public/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body>
    <header class="main-header">
        
        <div class="header-left" style="display: flex; align-items: center; gap: 20px;">
            <a href="index.php" class="logo-link">
                <img src="public/images/other/LMS_logo.png" alt="LMS Logo" style="height: 40px; object-fit: contain;">
            </a>

            <button id="theme-toggle" onclick="toggleTheme()" title="Chổi đổi giao diện" 
                    style="background: none; border: 1px solid #8e8888ff; padding: 5px 10px; border-radius: 20px; cursor: pointer; transition: 0.3s;">
                <i id="theme-icon" class="fa fa-moon" style="color: #555;"></i>
            </button>
        </div>

        <div class="header-right">
            <?php if(isset($_SESSION['user'])): ?>
                <span class="username" style="text-transform: uppercase; font-weight: bold; font-size: 0.9em;">
                    <?php echo $_SESSION['user']['full_name']; ?>
                </span>
                
                <div class="avatar-circle" style="width: 35px; height: 35px; border-radius: 50%; overflow: hidden; margin-left: 10px;">
                    <?php 
                        $avatarSrc = 'public/images/users_avatar/default.png';
                        if (!empty($_SESSION['user']['avatar'])) {
                            $avatarSrc = 'public/images/users_avatar/' . $_SESSION['user']['avatar'];
                        }
                    ?>
                    
                    <img src="<?php echo $avatarSrc; ?>" 
                         alt="Avatar" 
                         style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                
                <a href="index.php?url=auth/logout" class="logout-btn"><i class="fa fa-sign-out"></i></a>
            <?php endif; ?>
        </div>
    </header>
    <div class="container">