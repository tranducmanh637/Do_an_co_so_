<?php require_once './app/views/layouts/header.php'; ?>

<div class="main-layout">
    <?php require_once './app/views/layouts/sidebar.php'; ?>
    
    <main class="content">
        <h2>Hồ Sơ Cá Nhân</h2>
        <?php if(!empty($message)) echo "<p style='color:green; font-weight:bold; background:#e8f8f5; padding:10px; border-radius:5px;'>$message</p>"; ?>

        <form action="index.php?url=user/profile" method="POST" enctype="multipart/form-data">
            <div class="profile-container" style="display: flex; gap: 40px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                
                <div class="profile-left" style="flex: 1; text-align: center;">
                    <div class="avatar-wrapper" style="margin-bottom: 20px;">
                        <img id="avatar-preview" 
                             src="<?php echo !empty($user['avatar']) ? 'public/images/users_avatar/' . $user['avatar'] : 'https://via.placeholder.com/200'; ?>" 
                             alt="Avatar" 
                             style="width: 200px; height: 200px; object-fit: cover; border-radius: 50%; border: 5px solid #ecf0f1;">
                    </div>
                    <label for="avatar_file" style="cursor: pointer; background: #3498db; color: white; padding: 10px 20px; border-radius: 5px;">
                        <i class="fa fa-camera"></i> Đổi ảnh đại diện
                    </label>
                    <input type="file" name="avatar_file" id="avatar_file" accept="image/*" style="display: none;" onchange="previewImage(this)">
                    <p style="margin-top: 15px; color: #7f8c8d; font-size: 0.9em;">Vai trò: <strong><?php echo $user['role']; ?></strong></p>
                    <?php if($user['role'] == 'Student'): ?>
                        <p style="color: #7f8c8d; font-size: 0.9em;">Mã SV: <strong><?php echo $user['student_id']; ?></strong></p>
                    <?php endif; ?>
                </div>

                <div class="profile-right" style="flex: 2;">
                    <h3 style="border-bottom: 2px solid #3498db; padding-bottom: 10px; margin-bottom: 20px; color: #2c3e50;">Thông tin cơ bản</h3>
                    
                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Họ và tên:</label>
                        <input type="text" name="full_name" value="<?php echo $user['full_name']; ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                    </div>

                    <div style="display: flex; gap: 20px;">
                        <div class="form-group" style="flex: 1; margin-bottom: 15px;">
                            <label>Ngày sinh:</label>
                            <input type="date" name="date_of_birth" value="<?php echo $user['date_of_birth']; ?>" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                        </div>
                        <div class="form-group" style="flex: 1; margin-bottom: 15px;">
                            <label>Giới tính:</label>
                            <select name="gender" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                                <option value="Nam" <?php echo ($user['gender'] == 'Nam') ? 'selected' : ''; ?>>Nam</option>
                                <option value="Nữ" <?php echo ($user['gender'] == 'Nữ') ? 'selected' : ''; ?>>Nữ</option>
                                <option value="Khác" <?php echo ($user['gender'] == 'Khác') ? 'selected' : ''; ?>>Khác</option>
                            </select>
                        </div>
                    </div>

                    <h3 style="border-bottom: 2px solid #3498db; padding-bottom: 10px; margin: 20px 0; color: #2c3e50;">Thông tin liên hệ & Bảo mật</h3>

                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Email:</label>
                        <input type="email" name="email" value="<?php echo $user['email']; ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                    </div>

                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Số điện thoại:</label>
                        <input type="text" name="phone" value="<?php echo $user['phone']; ?>" placeholder="Chưa cập nhật" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                    </div>

                    <div class="form-group" style="margin-bottom: 15px;">
                        <label>Mật khẩu mới (Để trống nếu không muốn đổi):</label>
                        <input type="password" name="password" placeholder="********" style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
                    </div>

                    <div style="text-align: right; margin-top: 20px;">
                        <button type="submit" style="background: #27ae60; color: white; padding: 12px 30px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;">
                            <i class="fa fa-save"></i> Lưu Thay Đổi
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </main>
</div>

<script>
    // Hàm xem trước ảnh khi chọn file
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('avatar-preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

<?php require_once './app/views/layouts/footer.php'; ?>