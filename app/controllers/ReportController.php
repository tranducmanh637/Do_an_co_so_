<?php
require_once './app/models/Report.php';

class ReportController {

    public function statistics() {
        $this->checkStaff();

        $reportModel = new Report();
        $generalStats = $reportModel->getGeneralStats();
        $statusStats = $reportModel->getBorrowStatusStats();
        $topBooks = $reportModel->getTopBooks();

        $dataChart = [
            'Wait' => $statusStats['Wait'] ?? 0,
            'Borrowed' => $statusStats['Borrowed'] ?? 0,
            'Returned' => $statusStats['Returned'] ?? 0,
            'Overdue' => $statusStats['Overdue'] ?? 0,
            'Reserved' => $statusStats['Reserved'] ?? 0
        ];

        require_once './app/views/reports/statistics.php';
    }

    private function checkStaff() {
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] == 'Student') {
            header("Location: index.php"); exit;
        }
    }
}
?>