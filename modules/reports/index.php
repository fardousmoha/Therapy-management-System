<?php
require_once __DIR__ . '/../../includes/functions.php';
$user = require_login();
$pageTitle = 'Reports & Analytics';
$daily = db()->query('SELECT appointment_date, COUNT(*) total FROM appointments GROUP BY appointment_date ORDER BY appointment_date DESC LIMIT 14')->fetchAll();
$revenue = db()->query('SELECT DATE_FORMAT(transaction_date, "%Y-%m") month, SUM(amount + tax) total FROM invoices GROUP BY month ORDER BY month LIMIT 12')->fetchAll();
require __DIR__ . '/../../templates/header.php';
?>
<div class="row g-4">
    <div class="col-lg-8"><div class="panel"><div class="panel-title"><h2>Appointment Statistics</h2><button class="btn btn-sm btn-outline-primary" onclick="window.print()"><i class="fa-solid fa-file-pdf me-2"></i>Export PDF</button></div><canvas id="appointmentsReport"></canvas></div></div>
    <div class="col-lg-4"><div class="panel"><div class="panel-title"><h2>Report Center</h2><i class="fa-solid fa-chart-pie text-primary"></i></div><a class="btn btn-primary w-100 mb-2" href="<?= APP_URL ?>/api/export.php?type=patients">Export Patients CSV</a><a class="btn btn-success w-100 mb-2" href="<?= APP_URL ?>/api/export.php?type=invoices">Export Billing CSV</a><button class="btn btn-outline-secondary w-100" onclick="window.print()">Print Monthly Report</button></div></div>
    <div class="col-lg-12"><div class="panel"><div class="panel-title"><h2>Revenue Trend</h2><span class="badge-soft">Paid invoices</span></div><canvas id="revenueReport" height="90"></canvas></div></div>
</div>
<script>
document.addEventListener('DOMContentLoaded', () => {
    new Chart(document.getElementById('appointmentsReport'), { type: 'bar', data: { labels: <?= json_encode(array_reverse(array_column($daily, 'appointment_date'))) ?>, datasets: [{ label: 'Appointments', data: <?= json_encode(array_reverse(array_column($daily, 'total'))) ?>, backgroundColor: '#2563EB' }] } });
    new Chart(document.getElementById('revenueReport'), { type: 'line', data: { labels: <?= json_encode(array_column($revenue, 'month')) ?>, datasets: [{ label: 'Revenue', data: <?= json_encode(array_column($revenue, 'total')) ?>, borderColor: '#14B8A6', backgroundColor: 'rgba(20,184,166,.15)', fill: true, tension: .35 }] } });
});
</script>
<?php require __DIR__ . '/../../templates/footer.php'; ?>

