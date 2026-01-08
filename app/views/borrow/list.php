<?php require_once './app/views/layouts/header.php'; ?>

<div class="main-layout">
    <?php require_once './app/views/layouts/sidebar.php'; ?>
    
    <main class="content">
        <h2>Lịch sử mượn sách</h2>
        
        <div style="background: white; padding: 20px; border-radius: 8px; margin-top: 20px;">
            <table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse: collapse; font-size: 14px;">
                <thead style="background: #ecf0f1;">
                    <tr>
                        <th>Ảnh</th>
                        <th>Tên sách</th>
                        <th>Ngày mượn</th>
                        <th>Hạn trả</th>
                        <th>Trạng thái</th>
                        <th>Quá hạn</th>
                        <th>Tiền phạt tạm tính</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($borrows)): ?>
                        <tr><td colspan="7" style="text-align:center;">Bạn chưa mượn cuốn sách nào.</td></tr>
                    <?php else: ?>
                        <?php foreach($borrows as $item): ?>
                        <tr>
                            <td>
                                 <img src="<?php echo !empty($item['book_cover_path']) ? 'public/images/book_covers/'.$item['book_cover_path'] : 'https://via.placeholder.com/50'; ?>" width="50">
                            </td>
                            
                            <td><?php echo $item['title']; ?></td>
                            
                            <td>
                                <?php 
                                    if ($item['status'] == 'Wait' || $item['status'] == 'Reserved') {
                                        echo '<span style="color:#bdc3c7;">---</span>';
                                    } else {
                                        echo date('d/m/Y', strtotime($item['borrow_date']));
                                    }
                                ?>
                            </td>
                            
                            <td style="<?php echo ($item['days_overdue'] > 0) ? 'color:red; font-weight:bold;' : ''; ?>">
                               <?php 
                                    if ($item['status'] == 'Wait' || $item['status'] == 'Reserved') {
                                        echo '<span style="color:#bdc3c7;">---</span>';
                                    } else {
                                        echo date('d/m/Y', strtotime($item['due_date']));
                                    }
                               ?>
                            </td>

                            <td>
                                <?php 
                                    if($item['status'] == 'Wait') {
                                        echo '<span class="badge" style="background:orange; color:white; padding:3px 8px;">Đang chờ duyệt</span>';
                                        echo '<a href="index.php?url=borrow/cancel&id='.$item['borrow_id'].'" onclick="return confirm(\'Hủy yêu cầu này?\');" style="color:red; font-size:0.8em; margin-left:5px;"><i class="fa fa-times"></i> Hủy</a>';
                                    } 
                                    elseif($item['status'] == 'Reserved') {
                                        echo '<span class="badge" style="background:#8e44ad; color:white; padding:3px 8px;">Đang đặt trước</span>';
                                        echo '<a href="index.php?url=borrow/cancel&id='.$item['borrow_id'].'" onclick="return confirm(\'Hủy đặt trước?\');" style="color:red; font-size:0.8em; margin-left:5px;"><i class="fa fa-times"></i> Hủy</a>';
                                    }
                                    elseif($item['status'] == 'Returned') {
                                        echo '<span class="badge" style="background:green; color:white; padding:3px 8px;">Đã trả</span>';
                                    } 
                                    else {
                                        echo '<span class="badge" style="background:blue; color:white; padding:3px 8px;">Đang mượn</span>';
                                    }
                                ?>
                            </td>

                            <td style="text-align: center; color: red;">
                                <?php 
                                    if ($item['status'] == 'Wait' || $item['status'] == 'Reserved') {
                                        echo '<span style="color:#bdc3c7;">---</span>';
                                    } else {
                                        echo ($item['days_overdue'] > 0) ? $item['days_overdue'] . ' ngày' : '-'; 
                                    }
                                ?>
                            </td>

                            <td style="text-align: right; color: red; font-weight: bold;">
                                <?php 
                                    if ($item['status'] == 'Wait' || $item['status'] == 'Reserved') {
                                        echo '<span style="color:#bdc3c7;">---</span>';
                                    } else {
                                        echo ($item['estimated_fine'] > 0) ? number_format($item['estimated_fine'], 0, ',', '.') . ' đ' : '-'; 
                                    }
                                ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php require_once './app/views/layouts/footer.php'; ?>