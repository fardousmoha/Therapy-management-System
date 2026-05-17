<?php
declare(strict_types=1);

require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/module_config.php';

$user = require_login();
$moduleKey = $moduleKey ?? '';
$config = $MODULES[$moduleKey] ?? null;
if (!$config) {
    http_response_code(404);
    exit('Module not found.');
}

$pageTitle = $config['title'];
$rows = db()->query('SELECT * FROM ' . $config['table'] . ' ORDER BY id DESC LIMIT 200')->fetchAll();
$patients = option_rows('patients', 'full_name');
$doctors = option_rows('doctors', 'name');
$therapists = option_rows('therapists', 'name');

function render_input(string $name, array $field, array $patients, array $doctors, array $therapists, array $current = []): void
{
    $label = $field['label'];
    $required = !empty($field['required']) ? 'required' : '';
    $type = $field['type'];
    $value = (string) ($current[$name] ?? '');
    echo '<div class="col-md-6"><label class="form-label">' . e($label) . '</label>';

    if ($type === 'textarea') {
        echo '<textarea class="form-control" name="' . e($name) . '" rows="3" ' . $required . '>' . e($value) . '</textarea>';
    } elseif ($type === 'select') {
        echo '<select class="form-select" name="' . e($name) . '" ' . $required . '>';
        foreach (($field['options'] ?? []) as $option) {
            $selected = $value === (string) $option ? 'selected' : '';
            echo '<option value="' . e($option) . '" ' . $selected . '>' . e($option) . '</option>';
        }
        echo '</select>';
    } elseif (in_array($type, ['patient', 'doctor', 'therapist'], true)) {
        $source = $type === 'patient' ? $patients : ($type === 'doctor' ? $doctors : $therapists);
        echo '<select class="form-select" name="' . e($name) . '" ' . $required . '><option value="">Select ' . e($label) . '</option>';
        foreach ($source as $option) {
            $selected = (int) $value === (int) $option['id'] ? 'selected' : '';
            echo '<option value="' . (int) $option['id'] . '" ' . $selected . '>' . e($option['label']) . '</option>';
        }
        echo '</select>';
    } else {
        echo '<input class="form-control" type="' . e($type) . '" name="' . e($name) . '" value="' . e($value) . '" ' . $required . '>';
    }

    echo '</div>';
}

function display_value(string $column, mixed $value, array $patients, array $doctors, array $therapists): string
{
    $maps = [
        'patient_id' => $patients,
        'doctor_id' => $doctors,
        'therapist_id' => $therapists,
        'assigned_therapist_id' => $therapists,
    ];
    if (isset($maps[$column])) {
        foreach ($maps[$column] as $row) {
            if ((int) $row['id'] === (int) $value) {
                return e($row['label']);
            }
        }
    }
    return e((string) $value);
}

require __DIR__ . '/../templates/header.php';
?>
<div class="panel mb-4">
    <div class="panel-title">
        <div>
            <h2><i class="fa-solid <?= e($config['icon']) ?> text-primary me-2"></i><?= e($config['title']) ?></h2>
            <p class="text-secondary mb-0">Search, filter, create, update, delete, and audit records.</p>
        </div>
        <?php if (can_manage($config['table'], $user) || $user['role_name'] === 'Admin'): ?>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#recordModal"><i class="fa-solid fa-plus me-2"></i>Add Record</button>
        <?php endif; ?>
    </div>
    <div class="row g-3">
        <div class="col-md-8"><input class="form-control" data-table-search="#moduleTable" placeholder="Real-time search"></div>
        <div class="col-md-4"><select class="form-select" onchange="document.querySelector('[data-table-search]').value=this.value;document.querySelector('[data-table-search]').dispatchEvent(new Event('input'))"><option value="">All statuses</option><option>Active</option><option>Booked</option><option>Paid</option><option>Pending</option></select></div>
    </div>
</div>

<div class="panel">
    <div class="table-responsive">
        <table class="table align-middle" id="moduleTable">
            <thead>
                <tr>
                    <?php foreach ($config['columns'] as $column): ?><th><?= e($config['fields'][$column]['label'] ?? ucwords(str_replace('_', ' ', $column))) ?></th><?php endforeach; ?>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <?php foreach ($config['columns'] as $column): ?>
                            <td><?= display_value($column, $row[$column] ?? '', $patients, $doctors, $therapists) ?></td>
                        <?php endforeach; ?>
                        <td class="text-end">
                            <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#view<?= (int) $row['id'] ?>"><i class="fa-regular fa-eye"></i></button>
                            <?php if (can_manage($config['table'], $user) || $user['role_name'] === 'Admin'): ?>
                                <button class="btn btn-sm btn-outline-success" data-bs-toggle="modal" data-bs-target="#edit<?= (int) $row['id'] ?>"><i class="fa-regular fa-pen-to-square"></i></button>
                                <button class="btn btn-sm btn-outline-danger" data-module="<?= e($moduleKey) ?>" data-delete="<?= (int) $row['id'] ?>"><i class="fa-regular fa-trash-can"></i></button>
                            <?php endif; ?>
                        </td>
                    </tr>
                    <div class="modal fade" id="view<?= (int) $row['id'] ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-scrollable"><div class="modal-content">
                            <div class="modal-header"><h5 class="modal-title"><?= e($row[$config['primary']] ?? 'Record') ?></h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
                            <div class="modal-body row g-3">
                                <?php foreach ($config['fields'] as $field => $meta): ?>
                                    <div class="col-md-6"><small class="text-secondary"><?= e($meta['label']) ?></small><div class="fw-semibold"><?= display_value($field, $row[$field] ?? '', $patients, $doctors, $therapists) ?></div></div>
                                <?php endforeach; ?>
                            </div>
                        </div></div>
                    </div>
                    <div class="modal fade" id="edit<?= (int) $row['id'] ?>" tabindex="-1">
                        <div class="modal-dialog modal-lg modal-dialog-scrollable">
                            <form class="modal-content" data-module-form>
                                <input type="hidden" name="module" value="<?= e($moduleKey) ?>">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="id" value="<?= (int) $row['id'] ?>">
                                <div class="modal-header"><h5 class="modal-title">Edit <?= e($row[$config['primary']] ?? 'Record') ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                <div class="modal-body row g-3">
                                    <?php foreach ($config['fields'] as $name => $field) render_input($name, $field, $patients, $doctors, $therapists, $row); ?>
                                </div>
                                <div class="modal-footer"><button class="btn btn-light" type="button" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" type="submit">Update Record</button></div>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<button class="fab" data-bs-toggle="modal" data-bs-target="#recordModal" title="Create"><i class="fa-solid fa-plus"></i></button>
<div class="modal fade" id="recordModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <form class="modal-content" data-module-form>
            <input type="hidden" name="module" value="<?= e($moduleKey) ?>">
            <input type="hidden" name="action" value="create">
            <div class="modal-header"><h5 class="modal-title">Add <?= e($config['title']) ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body row g-3">
                <?php foreach ($config['fields'] as $name => $field) render_input($name, $field, $patients, $doctors, $therapists); ?>
            </div>
            <div class="modal-footer"><button class="btn btn-light" type="button" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary" type="submit">Save Record</button></div>
        </form>
    </div>
</div>
<script>window.APP_URL = '<?= APP_URL ?>';</script>
<?php require __DIR__ . '/../templates/footer.php'; ?>
