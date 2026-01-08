<?php require_once './app/views/layouts/header.php'; ?>

<div class="main-layout">
    <?php require_once './app/views/layouts/sidebar.php'; ?>
    
    <main class="content">
        <h2>Quản Lý Mượn Trả Sách</h2>
        
        <div style="background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.1);">
            <table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse: collapse; font-size: 14px;">
                <thead style="background: #2c3e50; color: white;">
                    <tr>
                        <th>Mã Phiếu</th>
                        <th>Sinh viên</th>
                        <th>Mã SV</th>
                        <th>Sách mượn</th>
                        <th>Ngày mượn</th>
                        <th>Hạn trả</th>
                        <th>Trạng thái</th>
                        <th>Quá hạn</th>
                        <th>Phạt tạm tính</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($borrows)): ?>
                        <tr><td colspan="10" style="text-align:center; padding: 20px;">Chưa có dữ liệu mượn trả nào.</td></tr>
                    <?php else: ?>
                        <?php foreach($borrows as $item): ?>
                        <tr style="border-bottom: 1px solid #eee;">
                            <td>#<?php echo $item['borrow_id']; ?></td>
                            <td><strong><?php echo $item['full_name']; ?></strong></td>
                            <td><?php echo $item['student_id']; ?></td>
                            <td style="max-width: 200px;"><?php echo $item['title']; ?></td>
                            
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
                                        echo '<span class="badge" style="background:orange; color:white; padding:4px 8px; border-radius:4px;">Chờ duyệt</span>';
                                    } 
                                    elseif($item['status'] == 'Reserved') {
                                        echo '<span class="badge" style="background:#8e44ad; color:white; padding:4px 8px; border-radius:4px;">Đặt trước</span>';
                                    }
                                    elseif($item['status'] == 'Borrowed') {
                                        echo '<span class="badge" style="background:blue; color:white; padding:4px 8px; border-radius:4px;">Đang mượn</span>';
                                    }
                                    elseif($item['status'] == 'Returned') {
                                        echo '<span class="badge" style="background:green; color:white; padding:4px 8px; border-radius:4px;">Đã trả</span>';
                                    }
                                    else { // Overdue
                                        echo '<span class="badge" style="background:red; color:white; padding:4px 8px; border-radius:4px;">Quá hạn</span>';
                                    }
                                ?>
                            </td>

                            <td style="color:red; text-align:center;">
                                <?php 
                                    if ($item['status'] == 'Wait' || $item['status'] == 'Reserved') {
                                        echo '<span style="color:#bdc3c7;">---</span>';
                                    } else {
                                        echo ($item['days_overdue'] > 0) ? $item['days_overdue'] . ' ngày' : '-'; 
                                    }
                                ?>
                            </td>

                            <td style="color:red; font-weight:bold; text-align:right;">
                                <?php 
                                    if ($item['status'] == 'Wait' || $item['status'] == 'Reserved') {
                                        echo '<span style="color:#bdc3c7;">---</span>';
                                    } else {
                                        echo ($item['estimated_fine'] > 0) ? number_format($item['estimated_fine'], 0, ',', '.') . ' đ' : '-'; 
                                    }
                                ?>
                            </td>

                            <td style="text-align: center;">
    
                                <?php if($item['status'] == 'Wait'): ?>
                                <a href="index.php?url=borrow/confirm&id=<?php echo $item['borrow_id']; ?>" 
                                    onclick="return confirm('Xác nhận duyệt cho mượn sách?');"
                                    style="display:inline-block; padding: 5px 10px; background: #27ae60; color: white; text-decoration: none; border-radius: 4px; font-size: 12px;">
                                <i class="fa fa-check"></i> Duyệt
                            </a>
    
                            <?php elseif($item['status'] == 'Reserved'): ?>
                            <span style="color: #bdc3c7; font-size: 12px;">---</span>

                                <?php elseif($item['status'] == 'Borrowed' || $item['days_overdue'] > 0): ?>
                            <a href="index.php?url=borrow/returnBook&id=<?php echo $item['borrow_id']; ?>" 
                                onclick="return confirm('Xác nhận sinh viên đã trả sách? \n<?php echo ($item['estimated_fine'] > 0) ? 'LƯU Ý: Thu tiền phạt: '.number_format($item['estimated_fine']).'đ' : ''; ?>');"
                                style="display:inline-block; padding: 5px 10px; background: #3498db; color: white; text-decoration: none; border-radius: 4px; font-size: 12px;">
                            <i class="fa fa-undo"></i> Nhận trả
                            </a>
    
                                <?php elseif($item['status'] == 'Returned'): ?>
                            <span style="color: grey; font-size: 12px;"><i class="fa fa-check-circle"></i> Hoàn tất</span>

                                <?php endif; ?>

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