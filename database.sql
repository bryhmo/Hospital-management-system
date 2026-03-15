-- ============================================================
-- DATABASE INITIALIZATION
-- ============================================================

CREATE DATABASE IF NOT EXISTS hospital_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE hospital_db;

-- ============================================================
-- 1. USERS (BASE AUTHENTICATION) 
-- ============================================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','doctor','nurse','therapist','pharmacist','lab_technician','accountant','patient') NOT NULL,
    email VARCHAR(150),
    phone VARCHAR(20),
    status ENUM('active','inactive') DEFAULT 'active',
    reset_token VARCHAR(255) NULL,
    reset_token_expiry DATETIME NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_reset_token (reset_token),
    INDEX idx_email (email),
    INDEX idx_role_status (role, status)
) ENGINE=InnoDB;

-- ============================================================
-- 2. PATIENTS 
-- ============================================================
CREATE TABLE patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    full_name VARCHAR(150) NOT NULL,
    gender ENUM('male','female','other'),
    dob DATE,
    address TEXT,
    emergency_contact VARCHAR(100),
    diagnosis TEXT,
    admission_date DATE,
    discharge_date DATE,
    patient_status ENUM('active','under_observation','discharged','relapse') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_patient_status (patient_status),
    INDEX idx_admission_date (admission_date),
    INDEX idx_discharge_date (discharge_date)
) ENGINE=InnoDB;

-- ============================================================
-- 3. STAFF (GENERALIZED FOR ALL HOSPITAL STAFF) 
-- ============================================================
CREATE TABLE staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    full_name VARCHAR(150),
    department VARCHAR(100),
    specialization VARCHAR(100),
    qualification VARCHAR(100),
    contact VARCHAR(100),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_department (department),
    INDEX idx_specialization (specialization)
) ENGINE=InnoDB;

ALTER TABLE staff 
ADD COLUMN linkedin_url VARCHAR(255) NULL AFTER contact,
ADD COLUMN twitter_url VARCHAR(255) NULL AFTER linkedin_url,
ADD COLUMN facebook_url VARCHAR(255) NULL AFTER twitter_url,
ADD COLUMN instagram_url VARCHAR(255) NULL AFTER facebook_url;

-- ============================================================
-- 4. PATIENT NURSE ASSIGNMENTS
-- ============================================================
CREATE TABLE patient_nurse_assignments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    nurse_id INT NOT NULL,
    assigned_by INT NOT NULL,
    assignment_date DATE NOT NULL,
    shift ENUM('morning', 'evening', 'night') DEFAULT 'morning',
    notes TEXT,
    status ENUM('active', 'completed', 'cancelled') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (nurse_id) REFERENCES staff(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_by) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_patient_nurse_status (patient_id, nurse_id, status),
    INDEX idx_assignment_date (assignment_date),
    INDEX idx_shift (shift)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 5. CARE TEAMS (MULTIDISCIPLINARY COLLABORATION) 
-- ============================================================
CREATE TABLE care_teams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    team_name VARCHAR(150) NOT NULL,
    description TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_team_name (team_name)
) ENGINE=InnoDB;

CREATE TABLE care_team_patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    care_team_id INT NOT NULL,
    patient_id INT NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (care_team_id) REFERENCES care_teams(id) ON DELETE CASCADE,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    UNIQUE KEY (care_team_id, patient_id),
    INDEX idx_patient_id (patient_id)
) ENGINE=InnoDB;

CREATE TABLE care_team_staff (
    id INT AUTO_INCREMENT PRIMARY KEY,
    care_team_id INT NOT NULL,
    staff_id INT NOT NULL,
    role_in_team VARCHAR(100),
    joined_on DATE DEFAULT (CURRENT_DATE),
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (care_team_id) REFERENCES care_teams(id) ON DELETE CASCADE,
    FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE CASCADE,
    UNIQUE KEY (care_team_id, staff_id),
    INDEX idx_staff_id (staff_id)
) ENGINE=InnoDB;

-- ============================================================
-- 6. APPOINTMENTS 
-- ============================================================
CREATE TABLE appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    staff_id INT,
    appointment_date DATETIME NOT NULL,
    purpose VARCHAR(255),
    status ENUM('scheduled','completed','cancelled') DEFAULT 'scheduled',
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE SET NULL,
    INDEX idx_appointment_date (appointment_date),
    INDEX idx_status (status),
    INDEX idx_patient_staff (patient_id, staff_id)
) ENGINE=InnoDB;

-- ============================================================
-- 7. TREATMENT PLANS 
-- ============================================================
CREATE TABLE treatment_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    assigned_by INT,
    plan_name VARCHAR(150),
    goals TEXT,
    start_date DATE,
    end_date DATE,
    status ENUM('active','completed','discontinued') DEFAULT 'active',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (assigned_by) REFERENCES staff(id) ON DELETE SET NULL,
    INDEX idx_patient_status (patient_id, status),
    INDEX idx_dates (start_date, end_date)
) ENGINE=InnoDB;

-- ============================================================
-- 8. REHABILITATION SESSIONS 
-- ============================================================
CREATE TABLE rehabilitation_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    treatment_plan_id INT,
    patient_id INT NOT NULL,
    therapist_id INT,
    assistant_therapist_id INT,
    session_type ENUM('individual','group'),
    therapy_type VARCHAR(100),
    session_date DATE,
    duration INT COMMENT 'in minutes',
    notes TEXT,
    progress_score INT CHECK (progress_score BETWEEN 0 AND 10),
    attendance ENUM('present','absent') DEFAULT 'present',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (treatment_plan_id) REFERENCES treatment_plans(id) ON DELETE SET NULL,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (therapist_id) REFERENCES staff(id) ON DELETE SET NULL,
    FOREIGN KEY (assistant_therapist_id) REFERENCES staff(id) ON DELETE SET NULL,
    INDEX idx_session_date (session_date),
    INDEX idx_therapy_type (therapy_type),
    INDEX idx_attendance (attendance)
) ENGINE=InnoDB;

-- ============================================================
-- 9. PSYCHOLOGICAL ASSESSMENTS 
-- ============================================================
CREATE TABLE assessments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    staff_id INT,
    assessment_type VARCHAR(100),
    score INT,
    remarks TEXT,
    assessed_on DATE DEFAULT (CURRENT_DATE),
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE SET NULL,
    INDEX idx_assessed_on (assessed_on),
    INDEX idx_assessment_type (assessment_type),
    INDEX idx_patient_assessment (patient_id, assessment_type)
) ENGINE=InnoDB;

-- ============================================================
-- 10. PRESCRIPTIONS 
-- ============================================================
CREATE TABLE prescriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    appointment_id INT,
    patient_id INT NOT NULL,
    staff_id INT,
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (staff_id) REFERENCES staff(id) ON DELETE SET NULL,
    INDEX idx_patient_id (patient_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB;

-- ============================================================
-- 11. PHARMACY INVENTORY 
-- ============================================================
CREATE TABLE pharmacy_inventory (
    id INT AUTO_INCREMENT PRIMARY KEY,
    drug_name VARCHAR(100) NOT NULL,
    category VARCHAR(100) DEFAULT 'General',
    manufacturer VARCHAR(150) DEFAULT 'Not specified',
    batch_number VARCHAR(100),
    storage_condition VARCHAR(150) DEFAULT 'Room Temperature',
    reorder_level INT DEFAULT 10,
    description TEXT,
    quantity INT DEFAULT 0,
    unit_price DECIMAL(10,2) DEFAULT 0.00,
    supplier VARCHAR(100),
    expiry_date DATE,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_drug_name (drug_name),
    INDEX idx_category (category),
    INDEX idx_expiry_date (expiry_date),
    INDEX idx_quantity (quantity),
    UNIQUE KEY unique_drug_batch (drug_name, batch_number)
) ENGINE=InnoDB;

-- ============================================================
-- 12. PRESCRIPTION ITEMS (LINKS DRUGS TO PRESCRIPTIONS) 
-- ============================================================
CREATE TABLE prescription_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prescription_id INT NOT NULL,
    drug_id INT,
    dosage VARCHAR(50),
    duration VARCHAR(50),
    frequency VARCHAR(50),
    quantity INT DEFAULT 1,
    instructions TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (prescription_id) REFERENCES prescriptions(id) ON DELETE CASCADE,
    FOREIGN KEY (drug_id) REFERENCES pharmacy_inventory(id) ON DELETE SET NULL,
    INDEX idx_prescription_id (prescription_id),
    INDEX idx_drug_id (drug_id)
) ENGINE=InnoDB;

-- ============================================================
-- 13. LAB TESTS 
-- ============================================================
CREATE TABLE lab_tests (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    requested_by INT,
    test_name VARCHAR(100),
    result TEXT,
    normal_range VARCHAR(100),
    test_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    status ENUM('pending','completed','cancelled') DEFAULT 'pending',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    FOREIGN KEY (requested_by) REFERENCES staff(id) ON DELETE SET NULL,
    INDEX idx_test_name (test_name),
    INDEX idx_status (status),
    INDEX idx_test_date (test_date)
) ENGINE=InnoDB;

-- ============================================================
-- 14. BILLING & PAYMENTS 
-- ============================================================
CREATE TABLE bills (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    bill_date DATE DEFAULT (CURRENT_DATE),
    due_date DATE,
    total_amount DECIMAL(10,2) DEFAULT 0.00,
    amount_paid DECIMAL(10,2) DEFAULT 0.00,
    balance DECIMAL(10,2) DEFAULT 0.00,
    status ENUM('unpaid','paid','partial','overdue') DEFAULT 'unpaid',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    INDEX idx_bill_date (bill_date),
    INDEX idx_status (status),
    INDEX idx_due_date (due_date)
) ENGINE=InnoDB;

CREATE TABLE bill_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bill_id INT NOT NULL,
    description VARCHAR(255),
    quantity INT DEFAULT 1,
    unit_price DECIMAL(10,2),
    amount DECIMAL(10,2),
    item_type ENUM('service','medication','test','room','other') DEFAULT 'service',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (bill_id) REFERENCES bills(id) ON DELETE CASCADE,
    INDEX idx_bill_id (bill_id),
    INDEX idx_item_type (item_type)
) ENGINE=InnoDB;

CREATE TABLE payments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    bill_id INT NOT NULL,
    payment_method ENUM('cash','card','transfer','insurance') DEFAULT 'cash',
    reference_number VARCHAR(100) NULL,
    amount_paid DECIMAL(10,2),
    payment_date DATETIME DEFAULT CURRENT_TIMESTAMP,
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (bill_id) REFERENCES bills(id) ON DELETE CASCADE,
    INDEX idx_payment_date (payment_date),
    INDEX idx_payment_method (payment_method),
    INDEX idx_reference (reference_number)
) ENGINE=InnoDB;

-- ============================================================
-- 15. SUPPORT CONTACTS (FAMILY, SOCIAL WORKERS) 
-- ============================================================
CREATE TABLE support_contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    name VARCHAR(150),
    relation VARCHAR(100),
    contact VARCHAR(50),
    email VARCHAR(150),
    involvement_level ENUM('primary','secondary') DEFAULT 'secondary',
    notes TEXT,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
    INDEX idx_patient_id (patient_id),
    INDEX idx_relation (relation)
) ENGINE=InnoDB;

-- ============================================================
-- 16. NOTIFICATIONS 
-- ============================================================
CREATE TABLE notifications (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    message TEXT NOT NULL,
    type ENUM('info','success','warning','error') DEFAULT 'info',
    related_type VARCHAR(50) NULL,
    related_id INT NULL,
    status ENUM('unread','read') DEFAULT 'unread',
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_user_status (user_id, status),
    INDEX idx_related (related_type, related_id),
    INDEX idx_created_at (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- 17. AUDIT LOGS 
-- ============================================================
CREATE TABLE audit_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    action VARCHAR(255),
    entity VARCHAR(100),
    entity_id INT,
    old_values JSON,
    new_values JSON,
    ip_address VARCHAR(45),
    user_agent TEXT,
    timestamp DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_entity (entity, entity_id),
    INDEX idx_timestamp (timestamp)
) ENGINE=InnoDB;

-- ============================================================
-- 18. CONSULTATIONS
-- ============================================================
CREATE TABLE consultations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20),
    service VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('pending', 'contacted', 'scheduled', 'completed', 'cancelled') DEFAULT 'pending',
    assigned_to INT NULL,
    appointment_date DATETIME NULL,
    instructions TEXT NULL,
    admin_notes TEXT NULL,
    submitted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_to) REFERENCES users(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_email (email),
    INDEX idx_submitted_at (submitted_at)
) ENGINE=InnoDB;

-- ============================================================
-- SAMPLE DATA INSERTION
-- ============================================================

-- Insert Users
INSERT INTO users (username, password, role, email, phone, status) VALUES
('admin', '@Maff2.0T*18', 'admin', 'admin@newlife.com', '+254700000000', 'active'),
('dr.james', '@Maff2.0T*18', 'doctor', 'james@newlife.com', '+254700000001', 'active'),
('nurse.linda', '@Maff2.0T*18', 'nurse', 'linda@newlife.com', '+254700000002', 'active'),
('therapist.mary', '@Maff2.0T*18', 'therapist', 'mary@newlife.com', '+254700000003', 'active'),
('pharm.brian', '@Maff2.0T*18', 'pharmacist', 'brian@newlife.com', '+254700000004', 'active'),
('lab.tony', '@Maff2.0T*18', 'lab_technician', 'tony@newlife.com', '+254700000005', 'active'),
('account.joy', '@Maff2.0T*18', 'accountant', 'joy@newlife.com', '+254700000006', 'active'),
('patient.john', '@Maff2.0T*18', 'patient', 'john.doe@mail.com', '+254700000007', 'active'),
('patient.sarah', '@Maff2.0T*18', 'patient', 'sarah.johnson@mail.com', '+254700000008', 'active'),
('dr.wang', '@Maff2.0T*18', 'doctor', 'wang@newlife.com', '+254700000009', 'active');

-- Insert Staff
INSERT INTO staff (user_id, full_name, department, specialization, qualification, contact) VALUES
(2, 'Dr. James Wilson', 'Psychiatry', 'Clinical Psychology', 'MD Psychiatry', '+254700000001'),
(3, 'Nurse Linda Smith', 'Nursing', 'Psychiatric Nursing', 'BSN, RN', '+254700000002'),
(4, 'Mary Johnson', 'Therapy', 'Physical Therapy', 'DPT', '+254700000003'),
(5, 'Brian Davis', 'Pharmacy', 'Clinical Pharmacy', 'PharmD', '+254700000004'),
(6, 'Tony Stark', 'Laboratory', 'Pathology', 'MLS', '+254700000005'),
(7, 'Joy Williams', 'Finance', 'Accounting', 'CPA', '+254700000006'),
(10, 'Dr. Wang Li', 'Psychiatry', 'Addiction Medicine', 'MD, MPH', '+254700000009');

-- Insert Patients
INSERT INTO patients (user_id, full_name, gender, dob, address, emergency_contact, diagnosis, admission_date, patient_status) VALUES
(8, 'John Doe', 'male', '1985-03-15', '123 Main Street, Nairobi', '+254711111111', 'Anxiety Disorder with Depression', '2024-01-10', 'active'),
(9, 'Sarah Johnson', 'female', '1990-07-22', '456 Oak Avenue, Mombasa', '+254722222222', 'PTSD and Substance Abuse', '2024-01-12', 'under_observation'),
(NULL, 'Michael Brown', 'male', '1978-11-30', '789 Pine Road, Kisumu', '+254733333333', 'Bipolar Disorder', '2024-01-15', 'active'),
(NULL, 'Emily Davis', 'female', '1982-05-18', '321 Elm Street, Nakuru', '+254744444444', 'Major Depressive Disorder', '2024-01-08', 'discharged');

-- Insert Care Teams
INSERT INTO care_teams (team_name, description) VALUES
('Mental Health Team A', 'Primary care team for psychiatric patients'),
('Rehabilitation Team', 'Team focused on substance abuse rehabilitation'),
('Therapy Team', 'Physical and occupational therapy specialists');

-- Insert Care Team Patients
INSERT INTO care_team_patients (care_team_id, patient_id) VALUES
(1, 1), (1, 2), (2, 2), (3, 1), (3, 3);

-- Insert Care Team Staff
INSERT INTO care_team_staff (care_team_id, staff_id, role_in_team) VALUES
(1, 1, 'Lead Psychiatrist'),
(1, 2, 'Primary Nurse'),
(1, 4, 'Medication Manager'),
(2, 1, 'Clinical Supervisor'),
(2, 3, 'Therapy Lead'),
(3, 3, 'Head Therapist');

-- Insert Appointments
INSERT INTO appointments (patient_id, staff_id, appointment_date, purpose, status) VALUES
(1, 1, '2024-02-01 09:00:00', 'Initial psychiatric evaluation', 'completed'),
(2, 1, '2024-02-01 10:30:00', 'Follow-up therapy session', 'scheduled'),
(1, 3, '2024-02-02 14:00:00', 'Physical therapy assessment', 'scheduled'),
(3, 1, '2024-02-03 11:00:00', 'Medication review', 'scheduled');

-- Insert Treatment Plans
INSERT INTO treatment_plans (patient_id, assigned_by, plan_name, goals, start_date, end_date) VALUES
(1, 1, 'Anxiety Management Plan', 'Reduce anxiety symptoms, improve coping mechanisms', '2024-01-15', '2024-04-15'),
(2, 1, 'Substance Recovery Plan', 'Achieve sobriety, develop relapse prevention skills', '2024-01-20', '2024-07-20'),
(3, 1, 'Mood Stabilization Plan', 'Stabilize mood swings, improve daily functioning', '2024-01-25', '2024-04-25');

-- Insert Rehabilitation Sessions
INSERT INTO rehabilitation_sessions (treatment_plan_id, patient_id, therapist_id, session_type, therapy_type, session_date, duration, progress_score) VALUES
(1, 1, 3, 'individual', 'Cognitive Behavioral Therapy', '2024-01-20', 60, 7),
(2, 2, 3, 'individual', 'Group Therapy', '2024-01-21', 90, 6),
(1, 1, 3, 'individual', 'Exposure Therapy', '2024-01-25', 60, 8);

-- Insert Assessments
INSERT INTO assessments (patient_id, staff_id, assessment_type, score, remarks) VALUES
(1, 1, 'PHQ-9', 15, 'Moderate depression symptoms noted'),
(1, 1, 'GAD-7', 12, 'Moderate anxiety levels'),
(2, 1, 'AUDIT', 18, 'Moderate alcohol use disorder'),
(2, 1, 'PCL-5', 45, 'Significant PTSD symptoms');

-- Insert Pharmacy Inventory
INSERT INTO pharmacy_inventory (drug_name, category, manufacturer, batch_number, quantity, unit_price, expiry_date) VALUES
('Sertraline', 'Antidepressants', 'Pfizer', 'SERT202401A', 100, 5.50, '2025-12-31'),
('Lorazepam', 'Anxiolytics', 'Roche', 'LORA202401B', 50, 3.25, '2025-10-31'),
('Risperidone', 'Antipsychotics', 'Janssen', 'RISP202402A', 75, 7.80, '2026-03-31'),
('Metformin', 'Diabetes', 'Merck', 'MET202401C', 200, 2.10, '2025-08-31');

-- Insert Prescriptions
INSERT INTO prescriptions (appointment_id, patient_id, staff_id, notes) VALUES
(1, 1, 1, 'Initial medication for anxiety and depression'),
(2, 2, 1, 'Medication adjustment based on progress');

-- Insert Prescription Items
INSERT INTO prescription_items (prescription_id, drug_id, dosage, duration, frequency, instructions) VALUES
(1, 1, '50mg', '30 days', 'once daily', 'Take in the morning with food'),
(1, 2, '1mg', '14 days', 'as needed', 'Take only when experiencing severe anxiety'),
(2, 3, '2mg', '30 days', 'twice daily', 'Take with meals');

-- Insert Lab Tests
INSERT INTO lab_tests (patient_id, requested_by, test_name, status, result) VALUES
(1, 1, 'Complete Blood Count', 'completed', 'Within normal limits'),
(1, 1, 'Liver Function Test', 'completed', 'Normal'),
(2, 1, 'Drug Screening', 'pending', NULL),
(3, 1, 'Thyroid Panel', 'completed', 'TSH: 2.1 mIU/L (Normal)');

-- Insert Bills
INSERT INTO bills (patient_id, total_amount, amount_paid, balance, status) VALUES
(1, 15000.00, 5000.00, 10000.00, 'partial'),
(2, 25000.00, 0.00, 25000.00, 'unpaid'),
(3, 8000.00, 8000.00, 0.00, 'paid');

-- Insert Bill Items
INSERT INTO bill_items (bill_id, description, quantity, unit_price, amount, item_type) VALUES
(1, 'Initial Consultation', 1, 3000.00, 3000.00, 'service'),
(1, 'Therapy Session', 4, 2000.00, 8000.00, 'service'),
(1, 'Laboratory Tests', 1, 4000.00, 4000.00, 'test'),
(2, 'Inpatient Care (1 week)', 1, 25000.00, 25000.00, 'service');

-- Insert Payments
INSERT INTO payments (bill_id, payment_method, amount_paid, reference_number) VALUES
(1, 'cash', 5000.00, 'PMT001'),
(3, 'transfer', 8000.00, 'BANK-TRF-2024-001');

-- Insert Support Contacts
INSERT INTO support_contacts (patient_id, name, relation, contact, email, involvement_level) VALUES
(1, 'Jane Doe', 'Spouse', '+254755555555', 'jane.doe@mail.com', 'primary'),
(2, 'Robert Johnson', 'Father', '+254766666666', 'robert.j@mail.com', 'primary'),
(1, 'David Doe', 'Brother', '+254777777777', 'david.doe@mail.com', 'secondary');

-- Insert Notifications
INSERT INTO notifications (user_id, message, type, related_type, related_id) VALUES
(1, 'New patient registration requires approval', 'info', 'patient', 3),
(2, 'Appointment with John Doe completed', 'success', 'appointment', 1),
(3, 'Therapy session scheduled for tomorrow', 'warning', 'appointment', 3);

-- Insert Consultations
INSERT INTO consultations (first_name, last_name, email, phone, service, message, status) VALUES
('Alice', 'Cooper', 'alice.cooper@mail.com', '+254788888888', 'psychiatric_evaluation', 'Interested in anxiety treatment options', 'pending'),
('Bob', 'Miller', 'bob.miller@mail.com', '+254799999999', 'substance_abuse', 'Need help with alcohol addiction recovery', 'contacted');

-- Insert Patient Nurse Assignments
INSERT INTO patient_nurse_assignments (patient_id, nurse_id, assigned_by, assignment_date, shift, notes) VALUES
(1, 2, 1, '2024-01-20', 'morning', 'Monitor medication adherence and mood changes'),
(2, 2, 1, '2024-01-20', 'evening', 'Close observation for withdrawal symptoms'),
(3, 2, 1, '2024-01-21', 'night', 'Routine checks every 4 hours');

-- Insert Audit Logs
INSERT INTO audit_logs (user_id, action, entity, entity_id, ip_address) VALUES
(1, 'CREATE', 'patient', 1, '192.168.1.100'),
(2, 'UPDATE', 'appointment', 1, '192.168.1.101'),
(1, 'CREATE', 'prescription', 1, '192.168.1.100');