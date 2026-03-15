<?php
// /app/models/Patient.php

class Patient
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // ✅ Fetch patient by user_id (for logged-in patient)
    public function forUser($userId)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM patients WHERE user_id = :user_id LIMIT 1");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ✅ Create new patient record (linked to a user)
    public function create($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO patients (
                user_id, full_name, gender, dob, address, emergency_contact,
                diagnosis, admission_date, discharge_date
            ) VALUES (
                :user_id, :full_name, :gender, :dob, :address, :emergency_contact,
                :diagnosis, :admission_date, :discharge_date
            )
        ");

        return $stmt->execute([
            ':user_id' => $data['user_id'],
            ':full_name' => $data['full_name'],
            ':gender' => $data['gender'],
            ':dob' => $data['dob'],
            ':address' => $data['address'],
            ':emergency_contact' => $data['emergency_contact'],
            ':diagnosis' => $data['diagnosis'],
            ':admission_date' => $data['admission_date'],
            ':discharge_date' => $data['discharge_date'] ?? null
        ]);
    }

    // ✅ Retrieve all patients with linked user info
    public function all()
    {
        $stmt = $this->pdo->prepare("
            SELECT 
                p.id, p.full_name, p.gender, p.dob, p.address, 
                p.emergency_contact, p.diagnosis, p.admission_date, p.discharge_date,
                u.username, u.email, u.phone, u.status
            FROM patients p
            LEFT JOIN users u ON p.user_id = u.id
            ORDER BY p.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    // ✅ Retrieve a single patient record (with user data)
    public function find($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT 
                p.*, 
                u.username, u.email, u.phone, u.status
            FROM patients p
            LEFT JOIN users u ON p.user_id = u.id
            WHERE p.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // ✅ Update a patient record
    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("
            UPDATE patients SET 
                full_name = :full_name,
                gender = :gender,
                dob = :dob,
                address = :address,
                emergency_contact = :emergency_contact,
                diagnosis = :diagnosis,
                admission_date = :admission_date,
                discharge_date = :discharge_date
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id' => $id,
            ':full_name' => $data['full_name'],
            ':gender' => $data['gender'],
            ':dob' => $data['dob'],
            ':address' => $data['address'],
            ':emergency_contact' => $data['emergency_contact'],
            ':diagnosis' => $data['diagnosis'],
            ':admission_date' => $data['admission_date'],
            ':discharge_date' => $data['discharge_date'] ?? null
        ]);
    }

    // ✅ Delete a patient (and optionally delete the linked user)
    public function delete($id)
    {
        $patient = $this->find($id);

        // Delete linked user if exists
        if ($patient && !empty($patient['user_id'])) {
            $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = :user_id");
            $stmt->execute([':user_id' => $patient['user_id']]);
        }

        // Delete the patient record
        $stmt = $this->pdo->prepare("DELETE FROM patients WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // ✅ Get all users with role 'patient' who don’t have a patient record yet
    public function getUnassignedPatientUsers()
    {
        $stmt = $this->pdo->prepare("
            SELECT u.id, u.username, u.email
            FROM users u
            LEFT JOIN patients p ON u.id = p.user_id
            WHERE u.role = 'patient' AND p.id IS NULL
            ORDER BY u.username ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }


    // ✅ Paginated patient list with linked user info
    public function paginate($limit, $offset)
    {
        $stmt = $this->pdo->prepare("
            SELECT 
                p.id, p.full_name, p.gender, p.dob, p.address, 
                p.emergency_contact, p.diagnosis, p.admission_date, p.discharge_date,
                u.username, u.email, u.phone, u.status
            FROM patients p
            LEFT JOIN users u ON p.user_id = u.id
            ORDER BY p.created_at DESC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Count total number of patients
    public function countAll()
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) AS total FROM patients");
        return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }

    // ======================
    // ✅ ANALYTICS SECTION
    // ======================

    // Get all financial details (total spent, paid, balance)
    public function getFinancialSummary($patientId)
    {
        $stmt = $this->pdo->prepare("
        SELECT 
            IFNULL(SUM(b.total_amount), 0) AS total_billed,
            IFNULL(SUM(p.amount_paid), 0) AS total_paid
        FROM bills b
        LEFT JOIN payments p ON b.id = p.bill_id
        WHERE b.patient_id = :id
    ");
        $stmt->execute([':id' => $patientId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        $totalBilled = (float)$row['total_billed'];
        $totalPaid = (float)$row['total_paid'];
        $balance = max(0, $totalBilled - $totalPaid);

        return compact('totalBilled', 'totalPaid', 'balance');
    }

    // Count related records (appointments, prescriptions, lab tests, etc.)
    public function getActivitySummary($patientId)
    {
        $queries = [
            'appointments' => "SELECT COUNT(*) FROM appointments WHERE patient_id = :id",
            'prescriptions' => "SELECT COUNT(*) FROM prescriptions WHERE patient_id = :id",
            'lab_tests' => "SELECT COUNT(*) FROM lab_tests WHERE patient_id = :id",
            'treatment_plans' => "SELECT COUNT(*) FROM treatment_plans WHERE patient_id = :id",
            'rehab_sessions' => "SELECT COUNT(*) FROM rehabilitation_sessions WHERE patient_id = :id",
            'assessments' => "SELECT COUNT(*) FROM assessments WHERE patient_id = :id"
        ];

        $data = [];
        foreach ($queries as $key => $sql) {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $patientId]);
            $data[$key] = (int)$stmt->fetchColumn();
        }

        return $data;
    }

    // Get average psychological assessment score
    public function getAverageAssessmentScore($patientId)
    {
        $stmt = $this->pdo->prepare("
        SELECT ROUND(AVG(score), 2) AS avg_score 
        FROM assessments 
        WHERE patient_id = :id
    ");
        $stmt->execute([':id' => $patientId]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['avg_score'] ?? 0;
    }

    // Get attendance stats (present vs absent)
    public function getSessionAttendance($patientId)
    {
        $stmt = $this->pdo->prepare("
        SELECT 
            SUM(attendance = 'present') AS present_count,
            SUM(attendance = 'absent') AS absent_count
        FROM rehabilitation_sessions
        WHERE patient_id = :id
    ");
        $stmt->execute([':id' => $patientId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        return [
            'present' => (int)$row['present_count'],
            'absent' => (int)$row['absent_count']
        ];
    }
    // Get all appointments for a patient
    public function getAppointments($patientId)
    {
        $stmt = $this->pdo->prepare("
            SELECT a.*, s.full_name AS staff_name, s.department
            FROM appointments a
            LEFT JOIN staff s ON a.staff_id = s.id
            WHERE a.patient_id = :patient_id
            ORDER BY a.appointment_date DESC
        ");
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get total spent (assuming a billing table exists)
    public function getTotalSpent($patientId)
    {
        $stmt = $this->pdo->prepare("
            SELECT SUM(total_amount)
            FROM bills
            WHERE patient_id = :patient_id
        ");
        $stmt->execute([':patient_id' => $patientId]);
        return (float)($stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0);
    }

    // Update the getPrescriptions method to be more robust
    public function getPrescriptions($patientId)
    {
        $stmt = $this->pdo->prepare("
        SELECT 
            p.id AS prescription_id,
            p.notes AS prescription_notes,
            s.full_name AS staff_name,
            a.appointment_date,
            pi.id AS item_id,
            pi.dosage,
            pi.duration AS frequency,
            COALESCE(d.drug_name, 'Unknown Medication') AS medication_name
        FROM prescriptions p
        LEFT JOIN staff s ON p.staff_id = s.id
        LEFT JOIN appointments a ON p.appointment_id = a.id
        LEFT JOIN prescription_items pi ON pi.prescription_id = p.id
        LEFT JOIN pharmacy_inventory d ON pi.drug_id = d.id
        WHERE p.patient_id = :patient_id
        ORDER BY a.appointment_date DESC, p.created_at DESC
    ");
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get care teams
    public function getCareTeams($patientId)
    {
        $stmt = $this->pdo->prepare("
            SELECT ct.team_name, ct.description
            FROM care_team_patients ctp
            JOIN care_teams ct ON ctp.care_team_id = ct.id
            WHERE ctp.patient_id = :patient_id
        ");
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get treatment plans
    public function getTreatmentPlans($patientId)
    {
        $stmt = $this->pdo->prepare("
        SELECT 
            tp.id AS plan_id,
            tp.plan_name,
            tp.goals AS description,
            tp.start_date,
            tp.end_date,
            tp.status,
            s.full_name AS assigned_by
        FROM treatment_plans tp
        LEFT JOIN staff s ON tp.assigned_by = s.id
        WHERE tp.patient_id = :patient_id
        ORDER BY tp.start_date DESC
    ");
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get rehab sessions
    public function getRehabSessions($patientId)
    {
        $stmt = $this->pdo->prepare("
        SELECT 
            rs.id AS session_id,
            rs.session_date,
            rs.attendance,
            rs.notes,
            s.full_name AS therapist_name
        FROM rehabilitation_sessions rs
        LEFT JOIN staff s ON rs.therapist_id = s.id
        WHERE rs.patient_id = :patient_id
        ORDER BY rs.session_date DESC
    ");
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get psychological assessments
    public function getAssessments($patientId)
    {
        $stmt = $this->pdo->prepare("
            SELECT a.*, s.full_name AS assessed_by
            FROM assessments a
            LEFT JOIN staff s ON a.staff_id = s.id
            WHERE a.patient_id = :patient_id
            ORDER BY a.assessed_on DESC
        ");
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Get nurse assignments for patient
    public function getNurseAssignments($patientId)
    {
        $stmt = $this->pdo->prepare("
        SELECT pna.*, 
               s.full_name as nurse_name,
               s.department,
               u.username as assigned_by_name
        FROM patient_nurse_assignments pna
        LEFT JOIN staff s ON pna.nurse_id = s.id
        LEFT JOIN users u ON pna.assigned_by = u.id
        WHERE pna.patient_id = :patient_id
        ORDER BY pna.assignment_date DESC, pna.created_at DESC
    ");
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // In /app/models/Patient.php - Alternative method that includes today

    // ✅ Get upcoming and current active nurse assignments (chronological order)
    public function getUpcomingNurseAssignments($patientId, $limit = 3)
    {
        $stmt = $this->pdo->prepare("
        SELECT pna.*, 
               s.full_name as nurse_name,
               s.department,
               u.username as assigned_by_name
        FROM patient_nurse_assignments pna
        LEFT JOIN staff s ON pna.nurse_id = s.id
        LEFT JOIN users u ON pna.assigned_by = u.id
        WHERE pna.patient_id = :patient_id 
        AND pna.status = 'active'
        AND pna.assignment_date >= CURDATE()
        ORDER BY pna.assignment_date ASC, 
                 CASE pna.shift
                     WHEN 'morning' THEN 1
                     WHEN 'evening' THEN 2
                     WHEN 'night' THEN 3
                 END ASC
        LIMIT :limit
    ");
        $stmt->bindValue(':patient_id', $patientId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // In /app/models/Patient.php - Add these methods

    // ✅ Get staff ID from user ID
    public function getStaffIdByUserId($userId)
    {
        $stmt = $this->pdo->prepare("SELECT id FROM staff WHERE user_id = :user_id LIMIT 1");
        $stmt->execute([':user_id' => $userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['id'] : null;
    }

    // ✅ Get patients assigned to a specific nurse
    public function getPatientsByNurse($nurseId)
    {
        $stmt = $this->pdo->prepare("
        SELECT DISTINCT p.*, u.username, u.email, u.phone, u.status
        FROM patients p
        LEFT JOIN users u ON p.user_id = u.id
        INNER JOIN patient_nurse_assignments pna ON p.id = pna.patient_id
        WHERE pna.nurse_id = :nurse_id 
        AND pna.status = 'active'
        ORDER BY p.created_at DESC
    ");
        $stmt->execute([':nurse_id' => $nurseId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Get patients assigned to a specific therapist
    public function getPatientsByTherapist($therapistId)
    {
        $stmt = $this->pdo->prepare("
        SELECT DISTINCT p.*, u.username, u.email, u.phone, u.status
        FROM patients p
        LEFT JOIN users u ON p.user_id = u.id
        INNER JOIN rehabilitation_sessions rs ON p.id = rs.patient_id
        WHERE (rs.therapist_id = :therapist_id OR rs.assistant_therapist_id = :therapist_id)
        AND rs.session_date >= CURDATE() - INTERVAL 30 DAY
        ORDER BY p.created_at DESC
    ");
        $stmt->execute([':therapist_id' => $therapistId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // ✅ Role-based paginated patient list
    public function paginateByRole($limit, $offset, $userRole, $staffId = null)
    {
        if ($userRole === 'nurse' && $staffId) {
            $stmt = $this->pdo->prepare("
            SELECT DISTINCT p.*, u.username, u.email, u.phone, u.status
            FROM patients p
            LEFT JOIN users u ON p.user_id = u.id
            INNER JOIN patient_nurse_assignments pna ON p.id = pna.patient_id
            WHERE pna.nurse_id = :staff_id 
            AND pna.status = 'active'
            ORDER BY p.created_at DESC
            LIMIT :limit OFFSET :offset
        ");
            $stmt->bindValue(':staff_id', $staffId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } elseif ($userRole === 'therapist' && $staffId) {
            // FIXED: Use different parameter names for therapist_id and assistant_therapist_id
            $stmt = $this->pdo->prepare("
            SELECT DISTINCT p.*, u.username, u.email, u.phone, u.status
            FROM patients p
            LEFT JOIN users u ON p.user_id = u.id
            INNER JOIN rehabilitation_sessions rs ON p.id = rs.patient_id
            WHERE (rs.therapist_id = :therapist_id OR rs.assistant_therapist_id = :assistant_therapist_id)
            AND rs.session_date >= CURDATE() - INTERVAL 30 DAY
            ORDER BY p.created_at DESC
            LIMIT :limit OFFSET :offset
        ");
            $stmt->bindValue(':therapist_id', $staffId, PDO::PARAM_INT);
            $stmt->bindValue(':assistant_therapist_id', $staffId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } else {
            // Admin, doctor, etc. - see all patients
            $stmt = $this->pdo->prepare("
            SELECT 
                p.id, p.full_name, p.gender, p.dob, p.address, 
                p.emergency_contact, p.diagnosis, p.admission_date, p.discharge_date,
                u.username, u.email, u.phone, u.status
            FROM patients p
            LEFT JOIN users u ON p.user_id = u.id
            ORDER BY p.created_at DESC
            LIMIT :limit OFFSET :offset
        ");
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }
    }

    // ✅ Role-based patient count
    public function countByRole($userRole, $staffId = null)
    {
        if ($userRole === 'nurse' && $staffId) {
            $stmt = $this->pdo->prepare("
            SELECT COUNT(DISTINCT p.id) as total
            FROM patients p
            INNER JOIN patient_nurse_assignments pna ON p.id = pna.patient_id
            WHERE pna.nurse_id = :staff_id 
            AND pna.status = 'active'
        ");
            $stmt->execute([':staff_id' => $staffId]);
        } elseif ($userRole === 'therapist' && $staffId) {
            // FIXED: Use different parameter names
            $stmt = $this->pdo->prepare("
            SELECT COUNT(DISTINCT p.id) as total
            FROM patients p
            INNER JOIN rehabilitation_sessions rs ON p.id = rs.patient_id
            WHERE (rs.therapist_id = :therapist_id OR rs.assistant_therapist_id = :assistant_therapist_id)
            AND rs.session_date >= CURDATE() - INTERVAL 30 DAY
        ");
            $stmt->execute([
                ':therapist_id' => $staffId,
                ':assistant_therapist_id' => $staffId
            ]);
        } else {
            // Admin, doctor, etc. - count all patients
            $stmt = $this->pdo->query("SELECT COUNT(*) AS total FROM patients");
            return (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];
        }

        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return (int)$result['total'];
    }

    // Add these methods to your Patient.php model

    // Fix the getLabTests method in your Patient model
    public function getLabTests($patientId)
    {
        $stmt = $this->pdo->prepare("
        SELECT lt.*, s.full_name as ordered_by
        FROM lab_tests lt
        LEFT JOIN staff s ON lt.requested_by = s.id
        WHERE lt.patient_id = :patient_id
        ORDER BY lt.created_at DESC
    ");
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get all nurse assignments (not just upcoming)
    public function getAllNurseAssignments($patientId)
    {
        $stmt = $this->pdo->prepare("
        SELECT pna.*, 
               s.full_name as nurse_name,
               s.department,
               u.username as assigned_by_name
        FROM patient_nurse_assignments pna
        LEFT JOIN staff s ON pna.nurse_id = s.id
        LEFT JOIN users u ON pna.assigned_by = u.id
        WHERE pna.patient_id = :patient_id
        ORDER BY pna.assignment_date DESC, pna.created_at DESC
    ");
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Add this to your Patient model
    public function getUserByPatientId($patientId)
    {
        $stmt = $this->pdo->prepare("
        SELECT u.id as user_id, u.email, u.role 
        FROM patients p 
        JOIN users u ON p.user_id = u.id 
        WHERE p.id = :patient_id
    ");
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
