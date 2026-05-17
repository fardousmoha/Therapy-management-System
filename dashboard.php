<?php
require_once __DIR__ . '/includes/functions.php';
$user = require_login();
$pageTitle = 'Dashboard';

$counts = [
    'Patients' => (int) db()->query('SELECT COUNT(*) FROM patients')->fetchColumn(),
    'Doctors' => (int) db()->query('SELECT COUNT(*) FROM doctors')->fetchColumn(),
    'Therapists' => (int) db()->query('SELECT COUNT(*) FROM therapists')->fetchColumn(),
    'Appointments Today' => (int) db()->query('SELECT COUNT(*) FROM appointments WHERE appointment_date = CURDATE()')->fetchColumn(),
];
$revenue = (float) db()->query("SELECT COALESCE(SUM(amount + tax),0) FROM invoices WHERE status = 'Paid'")->fetchColumn();
$appointments = db()->query('SELECT a.*, p.full_name FROM appointments a JOIN patients p ON p.id = a.patient_id ORDER BY appointment_date, appointment_time LIMIT 7')->fetchAll();
$activities = db()->query('SELECT l.*, u.name FROM activity_logs l LEFT JOIN users u ON u.id = l.user_id ORDER BY l.created_at DESC LIMIT 7')->fetchAll();
$notifications = db()->query('SELECT * FROM notifications ORDER BY created_at DESC LIMIT 5')->fetchAll();

require __DIR__ . '/templates/header.php';
?>
<div class="stat-grid mb-4">
    <?php foreach ($counts as $label => $value): ?>
        <div class="stat-card">
            <i class="fa-solid fa-chart-simple"></i>
            <small><?= e($label) ?></small>
            <strong><?= number_format($value) ?></strong>
        </div>
    <?php endforeach; ?>
    <div class="stat-card">
        <i class="fa-solid fa-sack-dollar"></i>
        <small>Revenue</small>
        <strong>$<?= number_format($revenue, 2) ?></strong>
    </div>
    <div class="stat-card">
        <i class="fa-solid fa-calendar-day"></i>
        <small>Upcoming Sessions</small>
        <strong><?= (int) db()->query('SELECT COUNT(*) FROM therapy_sessions WHERE next_session_date >= CURDATE()')->fetchColumn() ?></strong>
    </div>
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="panel h-100">
            <div class="panel-title"><h2>Analytics Overview</h2><span class="badge-soft">Live</span></div>
            <canvas id="dashboardChart" height="110"></canvas>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="panel h-100">
            <div class="panel-title"><h2>Notifications</h2><i class="fa-regular fa-bell text-primary"></i></div>
            <?php foreach ($notifications as $note): ?>
                <div class="border-bottom py-2">
                    <strong><?= e($note['title']) ?></strong>
                    <p class="mb-0 text-secondary small"><?= e($note['message']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="col-xl-7">
        <div class="panel">
            <div class="panel-title"><h2>Recent Appointments</h2><a class="btn btn-sm btn-primary" href="<?= APP_URL ?>/modules/appointments/index.php">Manage</a></div>
            <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Patient</th><th>Date</th><th>Time</th><th>Status</th></tr></thead>
                    <tbody>
                        <?php foreach ($appointments as $row): ?>
                            <tr><td><?= e($row['full_name']) ?></td><td><?= e($row['appointment_date']) ?></td><td><?= e(substr($row['appointment_time'], 0, 5)) ?></td><td><span class="badge-soft"><?= e($row['status']) ?></span></td></tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-5">
        <div class="panel">
            <div class="panel-title"><h2>Recent Activities</h2><i class="fa-solid fa-clock-rotate-left text-primary"></i></div>
            <?php foreach ($activities as $activity): ?>
                <div class="d-flex gap-3 border-bottom py-2">
                    <i class="fa-solid fa-circle-check text-success mt-1"></i>
                    <div><strong><?= e($activity['action']) ?></strong><p class="mb-0 small text-secondary"><?= e($activity['module']) ?> by <?= e($activity['name'] ?? 'System') ?></p></div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<script>
window.APP_URL = '<?= APP_URL ?>';
document.addEventListener('DOMContentLoaded', () => {
    new Chart(document.getElementById('dashboardChart'), {
        type: 'line',
        data: {
            labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug'],
            datasets: [
                { label: 'Patients', data: [18,24,36,42,48,57,66,74], borderColor: '#2563EB', backgroundColor: 'rgba(37,99,235,.12)', tension: .38, fill: true },
                { label: 'Revenue', data: [12,18,22,27,35,38,44,51], borderColor: '#14B8A6', backgroundColor: 'rgba(20,184,166,.12)', tension: .38, fill: true }
            ]
        },
        options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
    });
});
</script>
<?php require __DIR__ . '/templates/footer.php'; ?>

