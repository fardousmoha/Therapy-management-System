CREATE DATABASE IF NOT EXISTS therapy_management CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE therapy_management;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS messages, schedules, activity_logs, medical_records, notifications, payments, invoices, therapy_sessions, appointments, therapists, doctors, patients, users, roles;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(60) NOT NULL UNIQUE,
    description VARCHAR(180) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    role_id INT NOT NULL,
    name VARCHAR(140) NOT NULL,
    email VARCHAR(160) NOT NULL UNIQUE,
    phone VARCHAR(40) NULL,
    password_hash VARCHAR(255) NOT NULL,
    avatar VARCHAR(255) NULL,
    locale VARCHAR(10) DEFAULT 'en',
    reset_token VARCHAR(128) NULL,
    reset_expires_at DATETIME NULL,
    status VARCHAR(40) DEFAULT 'Available',
    last_login_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_users_role FOREIGN KEY (role_id) REFERENCES roles(id)
) ENGINE=InnoDB;

CREATE TABLE therapists (
    id INT AUTO_INCREMENT PRIMARY KEY,
    therapist_code VARCHAR(40) NOT NULL UNIQUE,
    name VARCHAR(140) NOT NULL,
    specialty VARCHAR(120) NULL,
    experience_years INT DEFAULT 0,
    certifications TEXT NULL,
    email VARCHAR(160) NULL,
    phone VARCHAR(40) NULL,
    working_hours VARCHAR(120) NULL,
    status ENUM('Active','Inactive') DEFAULT 'Active',
    profile_image VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_therapists_name (name)
) ENGINE=InnoDB;

CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_code VARCHAR(40) NOT NULL UNIQUE,
    full_name VARCHAR(160) NOT NULL,
    gender ENUM('Male','Female','Other') NULL,
    date_of_birth DATE NULL,
    phone VARCHAR(40) NULL,
    email VARCHAR(160) NULL,
    address TEXT NULL,
    emergency_contact VARCHAR(160) NULL,
    blood_group VARCHAR(8) NULL,
    medical_history TEXT NULL,
    therapy_focus TEXT NULL,
    therapy_goals TEXT NULL,
    therapy_notes TEXT NULL,
    assigned_therapist_id INT NULL,
    status ENUM('Active','Pending','Inactive','Discharged') DEFAULT 'Active',
    profile_photo VARCHAR(255) NULL,
    qr_code VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_patients_therapist FOREIGN KEY (assigned_therapist_id) REFERENCES therapists(id) ON DELETE SET NULL,
    INDEX idx_patients_name (full_name),
    INDEX idx_patients_phone (phone)
) ENGINE=InnoDB;

CREATE TABLE doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    doctor_code VARCHAR(40) NOT NULL UNIQUE,
    name VARCHAR(140) NOT NULL,
    specialization VARCHAR(140) NULL,
    email VARCHAR(160) NULL,
    phone VARCHAR(40) NULL,
    qualification VARCHAR(180) NULL,
    experience_years INT DEFAULT 0,
    schedule TEXT NULL,
    availability VARCHAR(120) DEFAULT 'Available',
    profile_image VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_doctors_name (name)
) ENGINE=InnoDB;

CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_code VARCHAR(40) NOT NULL UNIQUE,
    patient_id INT NOT NULL,
    doctor_id INT NULL,
    therapist_id INT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    status ENUM('Booked','Confirmed','Pending','Checked In','Completed','Cancelled','No Show') DEFAULT 'Booked',
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_appointments_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    CONSTRAINT fk_appointments_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE SET NULL,
    CONSTRAINT fk_appointments_therapist FOREIGN KEY (therapist_id) REFERENCES therapists(id) ON DELETE SET NULL,
    INDEX idx_appointments_date (appointment_date, appointment_time),
    INDEX idx_appointments_status (status)
) ENGINE=InnoDB;

CREATE TABLE therapy_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    session_code VARCHAR(40) NOT NULL UNIQUE,
    patient_id INT NOT NULL,
    therapist_id INT NOT NULL,
    therapy_type VARCHAR(120) NULL,
    duration_minutes INT DEFAULT 50,
    mood_score INT DEFAULT 5,
    progress_level INT DEFAULT 0,
    goals TEXT NULL,
    notes TEXT NULL,
    next_session_date DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_sessions_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    CONSTRAINT fk_sessions_therapist FOREIGN KEY (therapist_id) REFERENCES therapists(id) ON DELETE CASCADE,
    INDEX idx_sessions_next (next_session_date)
) ENGINE=InnoDB;

CREATE TABLE invoices (
    id INT AUTO_INCREMENT PRIMARY KEY,
    invoice_code VARCHAR(40) NOT NULL UNIQUE,
    patient_id INT NOT NULL,
    amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    tax DECIMAL(12,2) NOT NULL DEFAULT 0,
    payment_method ENUM('Cash','Card','Insurance','Mobile Money','Bank Transfer','EVC Plus','Sahal') DEFAULT 'Cash',
    status ENUM('Paid','Pending','Overdue','Cancelled') DEFAULT 'Pending',
    transaction_date DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_invoices_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    INDEX idx_invoices_status (status),
    INDEX idx_invoices_date (transaction_date)
) ENGINE=InnoDB;

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    invoice_id INT NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    method VARCHAR(60) NOT NULL,
    reference VARCHAR(120) NULL,
    paid_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_payments_invoice FOREIGN KEY (invoice_id) REFERENCES invoices(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    title VARCHAR(160) NOT NULL,
    message TEXT NOT NULL,
    channel ENUM('System','Email','SMS') DEFAULT 'System',
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_notifications_read (is_read)
) ENGINE=InnoDB;

CREATE TABLE medical_records (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    title VARCHAR(180) NOT NULL,
    file_path VARCHAR(255) NOT NULL,
    file_type VARCHAR(40) NULL,
    uploaded_by INT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_records_patient FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    CONSTRAINT fk_records_user FOREIGN KEY (uploaded_by) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE activity_logs (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    action VARCHAR(140) NOT NULL,
    module VARCHAR(80) NOT NULL,
    record_id INT NULL,
    ip_address VARCHAR(64) NULL,
    user_agent VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_logs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_logs_module (module),
    INDEX idx_logs_created (created_at)
) ENGINE=InnoDB;

CREATE TABLE schedules (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    doctor_id INT NULL,
    therapist_id INT NULL,
    day_of_week VARCHAR(20) NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    room VARCHAR(60) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_schedules_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_schedules_doctor FOREIGN KEY (doctor_id) REFERENCES doctors(id) ON DELETE CASCADE,
    CONSTRAINT fk_schedules_therapist FOREIGN KEY (therapist_id) REFERENCES therapists(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sender_id INT NOT NULL,
    receiver_id INT NOT NULL,
    subject VARCHAR(160) NULL,
    body TEXT NOT NULL,
    read_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_messages_sender FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_messages_receiver FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO roles (id, name, description) VALUES
(1, 'Admin', 'Full system control'),
(2, 'Doctor', 'Medical consultations and prescriptions'),
(3, 'Therapist', 'Therapy sessions and progress notes'),
(4, 'Receptionist', 'Appointments, queue, billing intake'),
(5, 'Patient', 'Patient portal access');

INSERT INTO users (role_id, name, email, phone, password_hash, status) VALUES
(1, 'System Administrator', 'admin@theracare.test', '+254700000001', '$2y$10$r7mL7MFNJUytd31F6Df1UOf36SrsFaoeXRpWJloSdGquDNXrQ6jKO', 'Active'),
(2, 'Dr. Amina Yusuf', 'doctor@theracare.test', '+254700000002', '$2y$10$r7mL7MFNJUytd31F6Df1UOf36SrsFaoeXRpWJloSdGquDNXrQ6jKO', 'Active'),
(3, 'Grace Mwangi', 'therapist@theracare.test', '+254700000003', '$2y$10$r7mL7MFNJUytd31F6Df1UOf36SrsFaoeXRpWJloSdGquDNXrQ6jKO', 'Active'),
(4, 'Reception Desk', 'reception@theracare.test', '+254700000004', '$2y$10$r7mL7MFNJUytd31F6Df1UOf36SrsFaoeXRpWJloSdGquDNXrQ6jKO', 'Active');

INSERT INTO therapists (therapist_code, name, specialty, experience_years, certifications, email, phone, working_hours, status) VALUES
('TH-001', 'Grace Mwangi', 'Cognitive Behavioral Therapy', 8, 'CBT, Trauma-informed care', 'grace@theracare.test', '+254711111111', 'Mon-Fri 08:00-16:00', 'Active'),
('TH-002', 'Samuel Otieno', 'Family Therapy', 6, 'Family systems, Child therapy', 'samuel@theracare.test', '+254722222222', 'Tue-Sat 09:00-17:00', 'Active');

INSERT INTO doctors (doctor_code, name, specialization, email, phone, qualification, experience_years, schedule, availability) VALUES
('DR-001', 'Dr. Amina Yusuf', 'Psychiatry', 'amina@theracare.test', '+254733333333', 'MBChB, MMed Psychiatry', 12, 'Mon, Wed, Fri 09:00-15:00', 'Available'),
('DR-002', 'Dr. Peter Kamau', 'Clinical Psychology', 'peter@theracare.test', '+254744444444', 'PhD Clinical Psychology', 10, 'Tue, Thu 10:00-16:00', 'Busy');

INSERT INTO patients (patient_code, full_name, gender, date_of_birth, phone, email, address, emergency_contact, blood_group, medical_history, therapy_focus, therapy_goals, therapy_notes, assigned_therapist_id, status, qr_code) VALUES
('PT-001', 'Mary Wanjiku', 'Female', '1991-04-12', '+254755555555', 'mary@example.com', 'Westlands, Nairobi', 'John Wanjiku +254766666666', 'O+', 'General anxiety history', 'Anxiety management and panic response', 'Reduce panic incidents and improve daily coping routines', 'Responds well to CBT homework', 1, 'Active', 'PT-001'),
('PT-002', 'David Ochieng', 'Male', '1984-11-03', '+254777777777', 'david@example.com', 'Kilimani, Nairobi', 'Anne Ochieng +254788888888', 'A+', 'Sleep disturbance', 'Family communication and sleep hygiene', 'Improve sleep consistency and reduce conflict triggers', 'Track sleep and mood daily', 2, 'Active', 'PT-002'),
('PT-003', 'Sara Njeri', 'Female', '2000-01-24', '+254799999999', 'sara@example.com', 'Karen, Nairobi', 'Paul Njeri +254700123123', 'B-', 'Post-trauma stress symptoms', 'Trauma recovery and grounding skills', 'Build safety routines and reduce flashback intensity', 'Grounding exercises assigned', 1, 'Active', 'PT-003');

INSERT INTO appointments (appointment_code, patient_id, doctor_id, therapist_id, appointment_date, appointment_time, status, notes) VALUES
('AP-001', 1, 1, 1, CURDATE(), '09:30:00', 'Booked', 'Initial review and therapy plan'),
('AP-002', 2, NULL, 2, DATE_ADD(CURDATE(), INTERVAL 1 DAY), '11:00:00', 'Booked', 'Family therapy follow-up'),
('AP-003', 3, 2, 1, DATE_ADD(CURDATE(), INTERVAL 2 DAY), '14:00:00', 'Checked In', 'Assessment session');

INSERT INTO therapy_sessions (session_code, patient_id, therapist_id, therapy_type, duration_minutes, mood_score, progress_level, goals, notes, next_session_date) VALUES
('SS-001', 1, 1, 'CBT', 50, 7, 62, 'Reduce panic incidents', 'Practiced cognitive reframing.', DATE_ADD(CURDATE(), INTERVAL 7 DAY)),
('SS-002', 2, 2, 'Family Therapy', 60, 6, 48, 'Improve communication routines', 'Mapped household stressors.', DATE_ADD(CURDATE(), INTERVAL 5 DAY));

INSERT INTO invoices (invoice_code, patient_id, amount, tax, payment_method, status, transaction_date) VALUES
('INV-001', 1, 120.00, 12.00, 'Card', 'Paid', CURDATE()),
('INV-002', 2, 180.00, 18.00, 'Insurance', 'Pending', CURDATE()),
('INV-003', 3, 140.00, 14.00, 'Cash', 'Paid', DATE_SUB(CURDATE(), INTERVAL 8 DAY));

INSERT INTO payments (invoice_id, amount, method, reference) VALUES
(1, 132.00, 'Card', 'CARD-10021'),
(3, 154.00, 'Cash', 'CASH-10022');

INSERT INTO notifications (user_id, title, message, channel) VALUES
(1, 'Today appointments ready', 'Three appointments are scheduled for review today.', 'System'),
(3, 'Session reminder', 'Mary Wanjiku has a CBT follow-up next week.', 'System'),
(4, 'Pending invoice', 'One invoice is still pending payment confirmation.', 'System');

INSERT INTO activity_logs (user_id, action, module, record_id, ip_address, user_agent) VALUES
(1, 'Seeded demo database', 'system', NULL, '127.0.0.1', 'installer');
