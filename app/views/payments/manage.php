<?php require_once './app/views/layouts/header.php'; ?>

<style>
    /* CSS cho Modal */
    .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; overflow: auto; background-color: rgba(0,0,0,0.5); }
    .modal-content { background-color: #fefefe; margin: 15% auto; padding: 20px; border: 1px solid #888; width: 400px; border-radius: 8px; box-shadow: 0 4px 8px rgba(0,0,0,0.2); }
    .close { color: #aaa; float: right; font-size: 28px; font-weight: bold; cursor: pointer; }
    .close:hover { color: black; }
    .modal-input { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 4px; }
    .modal-btn { width: 100%; padding: 10px; background: #27ae60; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
</style>

<div class="main-layout">
    <?php require_once './app/views/layouts/sidebar.php'; ?>
    
    <main class="content">
        <h2>Quản Lý Thanh Toán Tiền Mặt</h2>
        
        <div style="background: white; padding: 20px; border-radius: 8px; margin-top: 20px;">
            <table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse: collapse;">
                <thead style="background: #2c3e50; color: white;">
                    <tr>
                        <th>Biên lai</th>
                        <th>Sinh viên</th>
                        <th>Mã SV</th>
                        <th>Tiền phạt</th>
                        <th>Ngày tạo</th>
                        <th>Trạng thái</th>
                        <th>Ghi chú</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($payments)): ?>
                        <tr><td colspan="8" style="text-align:center;">Không có giao dịch nào.</td></tr>
                    <?php else: ?>
                        <?php foreach($payments as $p): ?>
                        <tr>
                            <td>#<?php echo $p['payment_id']; ?></td>
                            <td><strong><?php echo $p['full_name']; ?></strong></td>
                            <td><?php echo $p['student_id']; ?></td>
                            <td style="color: red; font-weight: bold;"><?php echo number_format($p['amount'], 0, ',', '.'); ?> đ</td>
                            <td><?php echo date('d/m/Y H:i', strtotime($p['payment_date'])); ?></td>
                            
                            <td>
                                <?php if($p['status'] == 'Pending'): ?>
                                    <span class="badge" style="background: orange; color: white; padding: 5px 10px; border-radius: 4px;">Chờ thanh toán</span>
                                <?php else: ?>
                                    <span class="badge" style="background: green; color: white; padding: 5px 10px; border-radius: 4px;">Đã trả</span>
                                <?php endif; ?>
                            </td>

                            <td><?php echo $p['description']; ?></td>

                            <td style="text-align: center;">
                                <?php if($p['status'] == 'Pending'): ?>
                                    <button onclick="openModal(<?php echo $p['payment_id']; ?>)" 
                                            style="background: #3498db; color: white; border: none; padding: 5px 10px; border-radius: 4px; cursor: pointer;">
                                        <i class="fa fa-check-square"></i> Xác nhận
                                    </button>
                                <?php else: ?>
                                    <span style="color: grey;"><i class="fa fa-check"></i> Hoàn tất</span>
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

<div id="confirmModal" class="modal">
    <div class="modal-content">
        <span class="close" onclick="closeModal()">&times;</span>
        <h3>Xác nhận thanh toán</h3>
        <p>Nhập ghi chú (ví dụ: Đã nhận tiền mặt, Chuyển khoản...)</p>
        
        <form action="index.php?url=payment/confirm" method="POST">
            <input type="hidden" name="payment_id" id="modal_payment_id">
            <textarea name="note" class="modal-input" rows="3" placeholder="Ghi chú thêm..."></textarea>
            <button type="submit" class="modal-btn">Xác nhận Đã Trả</button>
        </form>
    </div>
</div>

<script>
    var modal = document.getElementById("confirmModal");
    var paymentIdInput = document.getElementById("modal_payment_id");

    function openModal(id) {
        paymentIdInput.value = id; 
        modal.style.display = "block"; 
    }

    function closeModal() {
        modal.style.display = "none";
    }

    window.onclick = function(event) {
        if (event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>

<?php require_once './app/views/layouts/footer.php'; ?>