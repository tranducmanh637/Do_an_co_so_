<?php require_once './app/views/layouts/header.php'; ?>

<style>
    .notif-item { display: flex; justify-content: space-between; align-items: center; background: white; padding: 15px; margin-bottom: 10px; border-radius: 8px; border-left: 5px solid #3498db; box-shadow: 0 2px 4px rgba(0,0,0,0.05); transition: 0.2s; }
    .notif-item:hover { transform: translateX(5px); }
    .notif-content { flex: 1; cursor: pointer; }
    .notif-date { font-size: 0.85em; color: #7f8c8d; margin-bottom: 5px; }
    .notif-title { font-weight: bold; color: #2c3e50; font-size: 1.1em; }
    .notif-preview { color: #555; font-size: 0.9em; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 600px; }
    
    /* Modal styles */
    .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); }
    .modal-content { background-color: #fefefe; margin: 5% auto; padding: 20px; border-radius: 8px; width: 50%; box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
    .close { float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
</style>

<div class="main-layout">
    <?php require_once './app/views/layouts/sidebar.php'; ?>
    
    <main class="content">
        <h2>Thông Báo Hệ Thống</h2>
        
        <div class="notif-list" style="margin-top: 20px;">
            <?php if(empty($notifications)): ?>
                <p style="text-align:center; color:#7f8c8d;">Chưa có thông báo nào.</p>
            <?php else: ?>
                <?php foreach($notifications as $n): ?>
                <div class="notif-item">
                    <div class="notif-content" onclick="location.href='index.php?url=notification/detail&id=<?php echo $n['notification_id']; ?>'">
                        <div class="notif-date"><i class="fa fa-clock"></i> <?php echo date('d/m/Y H:i', strtotime($n['created_at'])); ?></div>
                        <div class="notif-title">
                            <?php if($n['image_path'] || $n['file_path']): ?><i class="fa fa-paperclip" style="color:#e67e22;"></i> <?php endif; ?>
                            <?php echo $n['title']; ?>
                        </div>
                        <div class="notif-preview">
                            - <?php echo substr(strip_tags($n['content']), 0, 100) . '...'; ?>
                        </div>
                    </div>
                    <?php if($_SESSION['user']['role'] != 'Student'): ?>
    
                    <div style="display: flex; flex-direction: column; gap: 5px;">
                    <a href="index.php?url=notification/edit&id=<?php echo $n['notification_id']; ?>" 
                        style="color: #3498db; padding: 5px 10px;" title="Sửa">
                        <i class="fa fa-edit"></i>
                    </a>

                    <a href="index.php?url=notification/delete&id=<?php echo $n['notification_id']; ?>" 
                        onclick="return confirm('Xóa thông báo này? Hành động này không thể hoàn tác.');"
                        style="color: #e74c3c; padding: 5px 10px;" title="Xóa">
                        <i class="fa fa-trash"></i>
                    </a>
    </div>

<?php endif; ?>

                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if($_SESSION['user']['role'] != 'Student'): ?>
            <div style="margin-top: 30px; text-align: right;">
                <button onclick="document.getElementById('sendModal').style.display='block'" 
                        style="background: #27ae60; color: white; padding: 12px 25px; border: none; border-radius: 50px; cursor: pointer; font-size: 16px; box-shadow: 0 4px 6px rgba(0,0,0,0.2);">
                    <i class="fa fa-pen"></i> Gửi thông báo mới
                </button>
            </div>

            <div id="sendModal" class="modal">
                <div class="modal-content">
                    <span class="close" onclick="document.getElementById('sendModal').style.display='none'">&times;</span>
                    <h3 style="margin-bottom: 20px; color: #2c3e50;">Soạn Thông Báo Mới</h3>
                    
                    <form action="index.php?url=notification/send" method="POST" enctype="multipart/form-data">
                        <div style="margin-bottom: 15px;">
                            <label>Tiêu đề:</label>
                            <input type="text" name="title" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; margin-top: 5px;">
                        </div>
                        
                        <div style="margin-bottom: 15px;">
                            <label>Nội dung:</label>
                            <textarea name="content" rows="5" required style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; margin-top: 5px;"></textarea>
                        </div>

                        <div style="display: flex; gap: 20px; margin-bottom: 20px;">
                            <div style="flex: 1;">
                                <label>Ảnh đính kèm:</label>
                                <input type="file" name="image" accept="image/*" style="margin-top: 5px;">
                            </div>
                            <div style="flex: 1;">
                                <label>File đính kèm (PDF, Doc...):</label>
                                <input type="file" name="file" style="margin-top: 5px;">
                            </div>
                        </div>

                        <button type="submit" style="width: 100%; background: #2980b9; color: white; padding: 12px; border: none; border-radius: 4px; cursor: pointer;">
                            <i class="fa fa-paper-plane"></i> Gửi cho tất cả
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

    </main>
</div>

<script>
    var modal = document.getElementById('sendModal');
    window.onclick = function(event) { if (event.target == modal) { modal.style.display = "none"; } }
</script>

<?php require_once './app/views/layouts/footer.php'; ?>