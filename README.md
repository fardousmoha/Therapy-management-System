# Serena Therapy Management

A complete PHP/MySQL therapy clinic dashboard for XAMPP with role-based login, secure CRUD modules, analytics, billing, records, notifications, dark mode, and responsive hospital-style UI.

## Install on XAMPP

1. Copy this folder to `C:\xampp\htdocs\therapy management sys`.
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin and import `database/schema.sql`.
4. Visit `http://localhost/therapy%20management%20sys`.
5. Sign in with `admin@theracare.test` and password `Admin@123`.

## Database

The schema creates these tables: `roles`, `users`, `patients`, `doctors`, `therapists`, `appointments`, `therapy_sessions`, `invoices`, `payments`, `notifications`, `medical_records`, `activity_logs`, `schedules`, and `messages`.

## Security

The app uses PDO prepared statements, password hashing, session authentication, CSRF checks, output escaping, role authorization, file upload validation, and activity logs.

## Main Pages

- Dashboard: `dashboard.php`
- Patients: `modules/patients/index.php`
- Doctors: `modules/doctors/index.php`
- Therapists: `modules/therapists/index.php`
- Appointments: `modules/appointments/index.php`
- Sessions: `modules/sessions/index.php`
- Billing: `modules/billing/index.php`
- Reports: `modules/reports/index.php`
- Files: `modules/files/index.php`
- Users: `modules/users/index.php`
"# Therapy-management-System" 
