<?php require_once './app/views/layouts/header.php'; ?>

<div class="main-layout">
    <?php require_once './app/views/layouts/sidebar.php'; ?>
    
    <main class="content">
        <a href="index.php?url=notification/list" style="display:inline-block; margin-bottom: 15px; text-decoration: none; color: #34495e;">
            <i class="fa fa-arrow-left"></i> Quay lại danh sách
        </a>

        <div style="background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
            <h1 style="color: #2c3e50; margin-bottom: 10px;"><?php echo $notif['title']; ?></h1>
            
            <div style="color: #7f8c8d; font-size: 0.9em; padding-bottom: 20px; border-bottom: 1px solid #eee; margin-bottom: 20px;">
                <span style="margin-right: 20px;">
                    <i class="fa fa-user-tie"></i> Người gửi: <strong>@<?php echo $notif['full_name']; ?></strong>
                </span>
                <span>
                    <i class="fa fa-calendar-alt"></i> Ngày gửi: <?php echo date('d/m/Y - H:i', strtotime($notif['created_at'])); ?>
                </span>
            </div>

            <div style="line-height: 1.6; color: #333; font-size: 1.05em; white-space: pre-wrap; margin-bottom: 30px;">
                <?php echo $notif['content']; ?>
            </div>

                <?php if(!empty($notif['image_path'])): ?>
                <div style="margin-bottom: 20px;">
                    <p style="font-weight: bold; margin-bottom: 10px;">Ảnh đính kèm:</p>
                    
                    <?php 
                        $imgName = $notif['image_path'];
                        $pathNotif = 'public/images/notifications/' . $imgName;
                        $pathBook  = 'public/images/book_covers/' . $imgName;
                        if (file_exists($pathNotif)) {
                            $finalSrc = $pathNotif;
                        } 
                        elseif (file_exists($pathBook)) {
                            $finalSrc = $pathBook;
                        } 
                        else {
                            $finalSrc = 'https://via.placeholder.com/400?text=Image+Not+Found';
                        }
                    ?>

                    <img src="<?php echo $finalSrc; ?>" 
                         alt="Ảnh đính kèm"
                         style="max-width: 100%; border-radius: 8px; border: 1px solid #ddd; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
                         
                </div>
            <?php endif; ?>

            <?php if(!empty($notif['file_path'])): ?>
                <div style="background: #f8f9fa; padding: 15px; border-radius: 6px; border-left: 4px solid #3498db;">
                    <p style="margin: 0;">
                        <i class="fa fa-file-download" style="color: #3498db; margin-right: 10px;"></i>
                        Tệp đính kèm: 
                        <a href="public/uploads/notifications/files/<?php echo $notif['file_path']; ?>" download style="color: #2980b9; font-weight: bold;">
                            Tải xuống ngay
                        </a>
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<?php require_once './app/views/layouts/footer.php'; ?>