<?php require_once './app/views/layouts/header.php'; ?>

<div class="main-layout">
    <?php require_once './app/views/layouts/sidebar.php'; ?>
    
    <main class="content">
        <a href="index.php?url=notification/list" style="display:inline-block; margin-bottom: 15px; text-decoration: none; color: #34495e;">
            <i class="fa fa-arrow-left"></i> Quay lại danh sách
        </a>

        <div style="background: white; padding: 30px; border-radius: 8px; width: 80%; margin: 0 auto;">
            <h2 style="color: #2c3e50; border-bottom: 1px solid #eee; padding-bottom: 15px;">Chỉnh Sửa Thông Báo</h2>
            
            <form action="index.php?url=notification/edit" method="POST" enctype="multipart/form-data">
                <input type="hidden" name="notification_id" value="<?php echo $notif['notification_id']; ?>">
                
                <input type="hidden" name="current_image" value="<?php echo $notif['image_path']; ?>">
                <input type="hidden" name="current_file" value="<?php echo $notif['file_path']; ?>">

                <div style="margin-bottom: 15px;">
                    <label>Tiêu đề:</label>
                    <input type="text" name="title" value="<?php echo $notif['title']; ?>" required style="width: 100%; padding: 10px; border: 1px solid #ddd; margin-top: 5px;">
                </div>
                
                <div style="margin-bottom: 15px;">
                    <label>Nội dung:</label>
                    <textarea name="content" rows="8" required style="width: 100%; padding: 10px; border: 1px solid #ddd; margin-top: 5px;"><?php echo $notif['content']; ?></textarea>
                </div>

                <div style="display: flex; gap: 30px; margin-bottom: 20px;">
                    <div style="flex: 1;">
                        <label>Ảnh đính kèm (Chọn để thay đổi):</label>
                        <input type="file" name="image" accept="image/*" style="margin-top: 5px;">
                        <?php if(!empty($notif['image_path'])): ?>
                            <div style="margin-top: 10px;">
                                <p style="font-size: 0.8em; color: #777;">Ảnh hiện tại:</p>
                                <img src="public/images/notifications/<?php echo $notif['image_path']; ?>" style="height: 80px; border: 1px solid #ddd;">
                            </div>
                        <?php endif; ?>
                    </div>

                    <div style="flex: 1;">
                        <label>File đính kèm (Chọn để thay đổi):</label>
                        <input type="file" name="file" style="margin-top: 5px;">
                        <?php if(!empty($notif['file_path'])): ?>
                            <p style="margin-top: 10px; font-size: 0.9em; color: #2980b9;">
                                <i class="fa fa-file"></i> File hiện tại: <?php echo $notif['file_path']; ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>

                <button type="submit" style="width: 100%; background: #e67e22; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px;">
                    <i class="fa fa-save"></i> Lưu Cập Nhật
                </button>
            </form>
        </div>
    </main>
</div>

<?php require_once './app/views/layouts/footer.php'; ?>