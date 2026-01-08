<?php require_once './app/views/layouts/header.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px; margin-bottom: 30px; }
    .stat-card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); text-align: center; border-bottom: 4px solid #ddd; }
    .stat-number { font-size: 2em; font-weight: bold; color: #2c3e50; margin: 10px 0; }
    .stat-label { color: #7f8c8d; font-size: 0.9em; text-transform: uppercase; letter-spacing: 1px; }

    .card-blue { border-color: #3498db; } .card-blue .stat-number { color: #3498db; }
    .card-green { border-color: #27ae60; } .card-green .stat-number { color: #27ae60; }
    .card-orange { border-color: #e67e22; } .card-orange .stat-number { color: #e67e22; }
    .card-red { border-color: #e74c3c; } .card-red .stat-number { color: #e74c3c; }

    .report-container { display: flex; gap: 30px; }
    .chart-section { flex: 1; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
    .list-section { flex: 1; background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
</style>

<div class="main-layout">
    <?php require_once './app/views/layouts/sidebar.php'; ?>
    
    <main class="content">
        <h2>Báo Cáo & Thống Kê</h2>
        
        <div class="stats-grid">
            <div class="stat-card card-blue">
                <div class="stat-number"><?php echo $generalStats['total_books']; ?></div>
                <div class="stat-label">Đầu sách</div>
            </div>
            <div class="stat-card card-green">
                <div class="stat-number"><?php echo $generalStats['total_students']; ?></div>
                <div class="stat-label">Thành viên</div>
            </div>
            <div class="stat-card card-orange">
                <div class="stat-number"><?php echo $generalStats['total_borrows']; ?></div>
                <div class="stat-label">Lượt mượn</div>
            </div>
            <div class="stat-card card-red">
                <div class="stat-number"><?php echo number_format($generalStats['total_revenue']); ?> đ</div>
                <div class="stat-label">Doanh thu phạt</div>
            </div>
        </div>

        <div class="report-container">
            <div class="chart-section">
                <h3 style="margin-bottom: 20px; color: #34495e;">Tỷ lệ trạng thái mượn trả</h3>
                <div style="width: 80%; margin: 0 auto;">
                    <canvas id="borrowStatusChart"></canvas>
                </div>
            </div>

            <div class="list-section">
                <h3 style="margin-bottom: 20px; color: #34495e;">Top 5 Sách Hot Nhất</h3>
                <table border="1" cellpadding="10" cellspacing="0" style="width:100%; border-collapse: collapse;">
                    <thead style="background: #ecf0f1;">
                        <tr>
                            <th>Tên sách</th>
                            <th style="width: 100px;">Lượt mượn</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($topBooks)): ?>
                            <tr><td colspan="2" style="text-align: center;">Chưa có dữ liệu</td></tr>
                        <?php else: ?>
                            <?php foreach($topBooks as $index => $book): ?>
                            <tr>
                                <td>
                                    <?php if($index == 0) echo '🥇'; elseif($index == 1) echo '🥈'; elseif($index == 2) echo '🥉'; ?> 
                                    <?php echo $book['title']; ?>
                                </td>
                                <td style="text-align: center; font-weight: bold;"><?php echo $book['borrow_count']; ?></td>
                            </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </main>
</div>

<script>
    const ctx = document.getElementById('borrowStatusChart').getContext('2d');
    const myChart = new Chart(ctx, {
        type: 'doughnut', 
        data: {
            labels: ['Chờ duyệt', 'Đang mượn', 'Đã trả', 'Quá hạn', 'Đặt trước'],
            datasets: [{
                data: [
                    <?php echo $dataChart['Wait']; ?>, 
                    <?php echo $dataChart['Borrowed']; ?>, 
                    <?php echo $dataChart['Returned']; ?>, 
                    <?php echo $dataChart['Overdue']; ?>,
                    <?php echo $dataChart['Reserved']; ?>
                ],
                backgroundColor: [
                    '#f39c12', 
                    '#3498db', 
                    '#2ecc71', 
                    '#e74c3c', 
                    '#8e44ad'  
                ],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                }
            }
        }
    });
</script>

<?php require_once './app/views/layouts/footer.php'; ?>