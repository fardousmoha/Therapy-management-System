const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

document.getElementById('sidebarToggle')?.addEventListener('click', () => {
    const sidebar = document.getElementById('sidebar');
    if (window.innerWidth < 760) sidebar.classList.toggle('open');
    else sidebar.classList.toggle('collapsed');
});

document.getElementById('themeToggle')?.addEventListener('click', () => {
    const html = document.documentElement;
    const next = html.dataset.theme === 'dark' ? 'light' : 'dark';
    html.dataset.theme = next;
    document.cookie = `theme=${next};path=/;max-age=31536000;samesite=lax`;
});

function toast(message, type = 'success') {
    const host = document.getElementById('toastHost');
    if (!host) return alert(message);
    const node = document.createElement('div');
    node.className = `toast align-items-center text-bg-${type} border-0`;
    node.role = 'alert';
    node.innerHTML = `<div class="d-flex"><div class="toast-body">${message}</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>`;
    host.appendChild(node);
    bootstrap.Toast.getOrCreateInstance(node, { delay: 2600 }).show();
}

document.querySelectorAll('[data-module-form]').forEach(form => {
    form.addEventListener('submit', async event => {
        event.preventDefault();
        const button = form.querySelector('[type="submit"]');
        button.disabled = true;
        const payload = new FormData(form);
        payload.append('csrf_token', csrf);
        try {
            const response = await fetch(`${APP_URL}/api/crud.php`, { method: 'POST', body: payload, headers: { 'X-CSRF-Token': csrf } });
            const data = await response.json();
            if (!data.ok) throw new Error(data.message || 'Unable to save record');
            toast(data.message);
            setTimeout(() => location.reload(), 650);
        } catch (error) {
            toast(error.message, 'danger');
        } finally {
            button.disabled = false;
        }
    });
});

document.querySelectorAll('[data-delete]').forEach(button => {
    button.addEventListener('click', async () => {
        if (!confirm('Delete this record?')) return;
        const payload = new FormData();
        payload.append('csrf_token', csrf);
        payload.append('module', button.dataset.module);
        payload.append('action', 'delete');
        payload.append('id', button.dataset.delete);
        const response = await fetch(`${APP_URL}/api/crud.php`, { method: 'POST', body: payload, headers: { 'X-CSRF-Token': csrf } });
        const data = await response.json();
        toast(data.message, data.ok ? 'success' : 'danger');
        if (data.ok) setTimeout(() => location.reload(), 650);
    });
});

document.querySelectorAll('[data-table-search]').forEach(input => {
    input.addEventListener('input', () => {
        const query = input.value.toLowerCase();
        document.querySelectorAll(input.dataset.tableSearch + ' tbody tr').forEach(row => {
            row.style.display = row.innerText.toLowerCase().includes(query) ? '' : 'none';
        });
    });
});

document.addEventListener('DOMContentLoaded', () => {
    if (window.DataTable) {
        document.querySelectorAll('table.table').forEach(table => {
            if (!table.dataset.noDatatable && table.querySelectorAll('tbody tr').length > 8) {
                new DataTable(table, { responsive: true, pageLength: 10, order: [] });
            }
        });
    }
});
