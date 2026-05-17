<?php
require_once __DIR__ . '/../../includes/functions.php';
$user = require_role(['Admin']);
$pageTitle = 'User Management';
$roles = db()->query('SELECT * FROM roles ORDER BY name')->fetchAll();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();
    $stmt = db()->prepare('INSERT INTO users (role_id, name, email, phone, password_hash, status) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([(int) $_POST['role_id'], $_POST['name'], $_POST['email'], $_POST['phone'], password_hash((string) $_POST['password'], PASSWORD_DEFAULT), $_POST['status']]);
    log_activity('Created user', 'users', (int) db()->lastInsertId());
    redirect(APP_URL . '/modules/users/index.php');
}
$users = db()->query('SELECT u.*, r.name role_name FROM users u JOIN roles r ON r.id = u.role_id ORDER BY u.id DESC')->fetchAll();
require __DIR__ . '/../../templates/header.php';
?>
<div class="row g-4">
    <div class="col-lg-4"><form class="panel" method="post"><input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>"><div class="panel-title"><h2>Add User</h2></div><input class="form-control mb-3" name="name" placeholder="Full name" required><input class="form-control mb-3" type="email" name="email" placeholder="Email" required><input class="form-control mb-3" name="phone" placeholder="Phone"><select class="form-select mb-3" name="role_id"><?php foreach ($roles as $role): ?><option value="<?= (int) $role['id'] ?>"><?= e($role['name']) ?></option><?php endforeach; ?></select><select class="form-select mb-3" name="status"><option>Active</option><option>Inactive</option></select><input class="form-control mb-3" type="password" name="password" placeholder="Temporary password" required><button class="btn btn-primary w-100">Create User</button></form></div>
    <div class="col-lg-8"><div class="panel"><div class="panel-title"><h2>System Users</h2><input class="form-control w-auto" data-table-search="#usersTable" placeholder="Search users"></div><table class="table" id="usersTable"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Status</th></tr></thead><tbody><?php foreach ($users as $row): ?><tr><td><?= e($row['name']) ?></td><td><?= e($row['email']) ?></td><td><?= e($row['role_name']) ?></td><td><span class="badge-soft"><?= e($row['status']) ?></span></td></tr><?php endforeach; ?></tbody></table></div></div>
</div>
<?php require __DIR__ . '/../../templates/footer.php'; ?>

