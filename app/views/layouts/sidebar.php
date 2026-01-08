<?php 
    $current_url = isset($_GET['url']) ? $_GET['url'] : 'book/list';
    $role = isset($_SESSION['user']) ? $_SESSION['user']['role'] : 'Guest';
?>

<aside class="sidebar">
    <div class="logo">LMS <?php echo strtoupper($role); ?></div>
    <ul class="menu">
        
        <?php if($role == 'Student'): ?>
            <li><a href="index.php?url=book/list" class="<?php echo (strpos($current_url, 'book/list') !== false) ? 'active' : ''; ?>"><i class="fa fa-book"></i> Danh sách sách</a></li>
            <li><a href="index.php?url=borrow/list" class="<?php echo (strpos($current_url, 'borrow') !== false) ? 'active' : ''; ?>"><i class="fa fa-history"></i> Lịch sử mượn</a></li>
            <li><a href="index.php?url=user/profile" class="<?php echo (strpos($current_url, 'user') !== false) ? 'active' : ''; ?>"><i class="fa fa-user"></i> Thông tin cá nhân</a></li>
            <li><a href="index.php?url=payment/qr" class="<?php echo (strpos($current_url, 'payment/qr') !== false) ? 'active' : ''; ?>"><i class="fa fa-qrcode"></i> Thanh toán QR</a></li>
            <li><a href="index.php?url=payment/history" class="<?php echo (strpos($current_url, 'payment/history') !== false) ? 'active' : ''; ?>"><i class="fa fa-receipt"></i> Lịch sử thanh toán</a></li>
            <li><a href="index.php?url=notification/list" class="<?php echo (strpos($current_url, 'notification') !== false) ? 'active' : ''; ?>"><i class="fa fa-bell"></i> Thông báo</a></li>
        <?php elseif($role == 'Staff' || $role == 'Admin'): ?>
            <li><a href="index.php?url=book/manage" class="<?php echo (strpos($current_url, 'book/manage') !== false) ? 'active' : ''; ?>"><i class="fa fa-book"></i> Quản lý sách</a></li>
            <li><a href="index.php?url=borrow/manage" class="<?php echo (strpos($current_url, 'borrow/manage') !== false) ? 'active' : ''; ?>"><i class="fa fa-list-check"></i> Quản lý mượn trả</a></li>
            <li><a href="index.php?url=user/manage" class="<?php echo (strpos($current_url, 'user/manage') !== false) ? 'active' : ''; ?>"><i class="fa fa-users"></i> Quản lý độc giả</a></li>
            <li><a href="index.php?url=user/profile" class="<?php echo (strpos($current_url, 'user') !== false) ? 'active' : ''; ?>"><i class="fa fa-user"></i> Thông tin cá nhân</a></li>
            <li><a href="index.php?url=payment/manage" class="<?php echo (strpos($current_url, 'payment/manage') !== false) ? 'active' : ''; ?>"><i class="fa fa-money-bill-wave"></i> Xác nhận thanh toán</a></li>
            <li><a href="index.php?url=notification/list" class="<?php echo (strpos($current_url, 'notification') !== false) ? 'active' : ''; ?>"><i class="fa fa-bell"></i> Gửi thông báo</a></li>
            <a href="index.php?url=report/statistics" class="<?php echo (strpos($current_url, 'report') !== false) ? 'active' : ''; ?>"><i class="fa fa-chart-line"></i> Báo cáo thống kê</a>
        <?php endif; ?>

    </ul>
</aside>