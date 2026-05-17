<header class="topbar">
    <button class="icon-btn" id="sidebarToggle" title="Toggle sidebar"><i class="fa-solid fa-bars"></i></button>
    <div>
        <h1><?= e($pageTitle) ?></h1>
        <p><?= date('l, M j, Y') ?> · hospital ERP workspace</p>
    </div>
    <div class="topbar-actions">
        <button class="icon-btn" id="themeToggle" title="Toggle dark mode"><i class="fa-solid fa-moon"></i></button>
        <div class="dropdown">
            <button class="profile-chip" data-bs-toggle="dropdown">
                <span><?= e(substr($user['name'], 0, 1)) ?></span>
                <strong><?= e($user['name']) ?></strong>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0">
                <li><a class="dropdown-item" href="<?= APP_URL ?>/profile.php"><i class="fa-regular fa-user me-2"></i>Profile</a></li>
                <li><a class="dropdown-item" href="<?= APP_URL ?>/modules/notifications/index.php"><i class="fa-regular fa-bell me-2"></i>Notifications</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-danger" href="<?= APP_URL ?>/auth/logout.php"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Logout</a></li>
            </ul>
        </div>
    </div>
</header>

