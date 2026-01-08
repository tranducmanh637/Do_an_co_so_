<?php require_once './app/views/layouts/header.php'; ?>

<div class="main-layout">
    <?php require_once './app/views/layouts/sidebar.php'; ?>
    
    <main class="content">
        <h2>Thanh toán phạt quá hạn</h2>
        
        <div class="payment-container" style="display: flex; gap: 30px; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-top: 20px;">
            
            <div class="qr-section" style="flex: 1; text-align: center; border-right: 1px solid #eee; padding-right: 30px;">
                <h3 style="margin-bottom: 20px; color: #2c3e50;">Quét mã để thanh toán</h3>
                <img src="public/images/other/payment QR.jpg" alt="Mã QR Thanh Toán" style="width: 100%; max-width: 300px; border: 1px solid #ddd; padding: 10px; border-radius: 8px;">
                <p style="margin-top: 10px; color: #7f8c8d; font-style: italic;">Tài khoản Zalo Pay<br>STK: 0905xxx778</p>
            </div>

            <div class="info-section" style="flex: 2;">
                <h3 style="margin-bottom: 20px; color: #e74c3c;">Chi tiết khoản phạt</h3>
                
                <table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse: collapse; text-align: center;">
                    <thead style="background: #ecf0f1;">
                        <tr>
                            <th>Tên sách</th>
                            <th>Quá hạn (ngày)</th>
                            <th>Tiền phạt</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($listFines)): ?>
                            <tr><td colspan="3">Bạn không có khoản phạt nào. Tuyệt vời!</td></tr>
                        <?php else: ?>
                            <?php foreach($listFines as $fine): ?>
                            <tr>
                                <td style="text-align: left;"><?php echo $fine['title']; ?></td>
                                <td style="color: red;"><?php echo $fine['days_overdue']; ?></td>
                                <td style="font-weight: bold;"><?php echo number_format($fine['fine_amount'], 0, ',', '.'); ?> đ</td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                    <tfoot style="background: #fdf2e9;">
                        <tr>
                            <td colspan="2" style="text-align: right; font-weight: bold;">TỔNG CỘNG:</td>
                            <td style="color: #e74c3c; font-weight: bold; font-size: 1.2em;">
                                <?php echo number_format($totalFine, 0, ',', '.'); ?> VNĐ
                            </td>
                        </tr>
                    </tfoot>
                </table>

                <div class="note-box" style="margin-top: 30px; background: #fff8e1; padding: 15px; border-left: 5px solid #f1c40f; border-radius: 4px;">
                    <h4 style="margin-bottom: 10px; color: #d35400;"><i class="fa fa-exclamation-triangle"></i> Lưu ý quan trọng:</h4>
                    <ul style="list-style-type: disc; margin-left: 20px; line-height: 1.6;">
                        <li>Sinh viên kiểm tra khối lượng sách và tiền nộp trước khi quét mã QR để thanh toán tiền phạt.</li>
                        <li>Liên hệ với Nhân viên thư viện để được xử lý kịp thời trong trường hợp cần thiết (<strong>0905 xxx 778</strong>).</li>
                    </ul>
                </div>
            </div>

        </div>
    </main>
</div>

<?php require_once './app/views/layouts/footer.php'; ?>