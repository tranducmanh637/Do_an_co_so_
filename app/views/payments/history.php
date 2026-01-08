<?php require_once './app/views/layouts/header.php'; ?>

<div class="main-layout">
    <?php require_once './app/views/layouts/sidebar.php'; ?>
    
    <main class="content">
        <h2>Lịch sử giao dịch thanh toán</h2>
        
        <div style="background: white; padding: 20px; margin-top: 20px; border-radius: 8px;">
            <table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse: collapse;">
                <thead style="background: #2c3e50; color: white;">
                    <tr>
                        <th>Mã GD</th>
                        <th>Số tiền</th>
                        <th>Nội dung</th>
                        <th>Phương thức</th>
                        <th>Ngày thanh toán</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(empty($payments)): ?>
                        <tr><td colspan="5" style="text-align: center;">Chưa có lịch sử thanh toán nào.</td></tr>
                    <?php else: ?>
                        <?php foreach($payments as $p): ?>
                        <tr>
                            <td>#<?php echo $p['payment_id']; ?></td>
                            <td style="font-weight: bold; color: green;"><?php echo number_format($p['amount'], 0, ',', '.'); ?> đ</td>
                            <td><?php echo $p['description']; ?></td>
                            <td><?php echo $p['payment_method']; ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($p['payment_date'])); ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>

<?php require_once './app/views/layouts/footer.php'; ?>