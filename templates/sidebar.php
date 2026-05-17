<aside class="sidebar" id="sidebar">
    <a class="brand" href="<?= APP_URL ?>/dashboard.php">
        <span class="brand-icon"><i class="fa-solid fa-spa"></i></span>
        <span class="brand-text"><strong>Serena</strong><small>Therapy Management</small></span>
    </a>
    <nav class="sidebar-nav">
        <?php
        $items = [
            ['Dashboard', '/dashboard.php', 'fa-chart-line'],
            ['Patients', '/modules/patients/index.php', 'fa-bed-pulse'],
            ['Doctors', '/modules/doctors/index.php', 'fa-user-doctor'],
            ['Therapists', '/modules/therapists/index.php', 'fa-hand-holding-medical'],
            ['Appointments', '/modules/appointments/index.php', 'fa-calendar-check'],
            ['Sessions', '/modules/sessions/index.php', 'fa-brain'],
            ['Billing', '/modules/billing/index.php', 'fa-file-invoice-dollar'],
            ['Reports', '/modules/reports/index.php', 'fa-chart-pie'],
            ['Files', '/modules/files/index.php', 'fa-folder-medical'],
            ['Users', '/modules/users/index.php', 'fa-users-gear'],
        ];
        foreach ($items as [$label, $href, $icon]):
            $url = APP_URL . $href;
        ?>
            <a href="<?= $url ?>" class="nav-link"><i class="fa-solid <?= $icon ?>"></i><span><?= e($label) ?></span></a>
        <?php endforeach; ?>
    </nav>
</aside>
