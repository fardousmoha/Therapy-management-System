USE therapy_management;

ALTER TABLE patients
    ADD COLUMN IF NOT EXISTS therapy_focus TEXT NULL AFTER medical_history,
    ADD COLUMN IF NOT EXISTS therapy_goals TEXT NULL AFTER therapy_focus;

ALTER TABLE patients
    MODIFY status ENUM('Active','Pending','Inactive','Discharged') DEFAULT 'Active';
