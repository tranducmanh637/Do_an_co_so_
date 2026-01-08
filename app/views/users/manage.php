<?php require_once './app/views/layouts/header.php'; ?>

<div class="main-layout">
    <?php require_once './app/views/layouts/sidebar.php'; ?>
    
    <main class="content">
        <h2>Quản Lý Độc Giả</h2>
        
        <div style="margin: 20px 0;">
             <input type="text" placeholder="Tìm kiếm theo tên hoặc mã SV..." style="padding: 12px; width: 100%; max-width: 400px; border: 1px solid #ddd; border-radius: 6px;">
        </div>

        <?php if(empty($students)): ?>
            <p style="text-align:center; color: #7f8c8d;">Chưa có dữ liệu độc giả.</p>
        <?php else: ?>
            
            <div class="user-grid">
                <?php foreach($students as $st): ?>
                <div class="user-card">
                    
                    <div style="position: absolute; top: 15px; right: 15px;">
                        <?php if($st['is_active']): ?>
                            <span title="Hoạt động" style="display:block; width:12px; height:12px; background:#2ecc71; border-radius:50%;"></span>
                        <?php else: ?>
                            <span title="Đã khóa" style="display:block; width:12px; height:12px; background:#e74c3c; border-radius:50%;"></span>
                        <?php endif; ?>
                    </div>

                    <img src="<?php echo !empty($st['avatar']) ? 'public/images/users_avatar/' . $st['avatar'] : 'public/images/users_avatar/default.png'; ?>" 
                         alt="Avatar" 
                         class="avatar-large">

                    <h3><?php echo $st['full_name']; ?></h3>
                    
                    <span class="student-id"><?php echo $st['student_id']; ?></span>

                    <p title="<?php echo $st['email']; ?>">
                        <i class="fa fa-envelope" style="color:#bdc3c7;"></i> <?php echo $st['email']; ?>
                    </p>
                    
                    <p>
                        <i class="fa fa-phone" style="color:#bdc3c7;"></i> 
                        <?php echo !empty($st['phone']) ? $st['phone'] : '---'; ?>
                    </p>
                    
                    <div style="margin-top: 15px; border-top: 1px solid #eee; padding-top: 10px; width: 100%;">
                        <span style="color: #7f8c8d; font-size: 0.85rem;">Tên người dùng:</span>
                    <div style="color: #2c3e50; font-weight: bold; font-size: 1rem; margin-top: 2px;">
                    <?php echo $st['username']; ?>
    </div>
</div>

                </div>
                <?php endforeach; ?>
            </div>

        <?php endif; ?>
    </main>
</div>

<?php require_once './app/views/layouts/footer.php'; ?>