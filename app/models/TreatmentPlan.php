<?php
class TreatmentPlan
{
    private $pdo;
    private $table = 'treatment_plans';

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // ✅ Get staff ID from user ID
    public function getStaffIdByUserId($userId)
    {
        $stmt = $this->pdo->prepare("SELECT id FROM staff WHERE user_id = :user_id LIMIT 1");
        $stmt->execute([':user_id' => $userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['id'] : null;
    }

    // ✅ Get patient ID from user ID
    public function getPatientIdByUserId($userId)
    {
        $stmt = $this->pdo->prepare("SELECT id FROM patients WHERE user_id = :user_id LIMIT 1");
        $stmt->execute([':user_id' => $userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['id'] : null;
    }

    // ✅ Role-based treatment plans query
    public function getByRole($userRole, $staffId = null, $patientId = null)
    {
        if ($userRole === 'doctor' && $staffId) {
            return $this->getByStaff($staffId);
        } elseif ($userRole === 'therapist' && $staffId) {
            return $this->getByTherapist($staffId);
        } elseif ($userRole === 'nurse' && $staffId) {
            return $this->getByNurse($staffId);
        } elseif ($userRole === 'patient' && $patientId) {
            return $this->getByPatient($patientId);
        } else {
            return $this->all();
        }
    }

// ✅ Get treatment plans for therapist (through rehab sessions)
public function getByTherapist($therapistId)
{
    $stmt = $this->pdo->prepare("
        SELECT DISTINCT tp.*, p.full_name AS patient_name, s.full_name AS assigned_by_name
        FROM treatment_plans tp
        LEFT JOIN patients p ON tp.patient_id = p.id
        LEFT JOIN staff s ON tp.assigned_by = s.id
        INNER JOIN rehabilitation_sessions rs ON tp.patient_id = rs.patient_id
        WHERE (rs.therapist_id = :therapist_id OR rs.assistant_therapist_id = :assistant_therapist_id)
        AND rs.session_date >= CURDATE() - INTERVAL 90 DAY
        ORDER BY tp.created_at DESC
    ");
    $stmt->execute([
        ':therapist_id' => $therapistId,
        ':assistant_therapist_id' => $therapistId
    ]);
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

    // ✅ Get treatment plans for nurse (through nurse assignments)
    public function getByNurse($nurseId)
    {
        $stmt = $this->pdo->prepare("
            SELECT DISTINCT tp.*, p.full_name AS patient_name, s.full_name AS assigned_by_name
            FROM treatment_plans tp
            LEFT JOIN patients p ON tp.patient_id = p.id
            LEFT JOIN staff s ON tp.assigned_by = s.id
            INNER JOIN patient_nurse_assignments pna ON tp.patient_id = pna.patient_id
            WHERE pna.nurse_id = :nurse_id 
            AND pna.status = 'active'
            AND pna.assignment_date >= CURDATE() - INTERVAL 30 DAY
            ORDER BY tp.created_at DESC
        ");
        $stmt->execute([':nurse_id' => $nurseId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Get treatment plans for patient
    public function getByPatient($patientId)
    {
        $stmt = $this->pdo->prepare("
            SELECT tp.*, p.full_name AS patient_name, s.full_name AS assigned_by_name
            FROM treatment_plans tp
            LEFT JOIN patients p ON tp.patient_id = p.id
            LEFT JOIN staff s ON tp.assigned_by = s.id
            WHERE tp.patient_id = :patient_id
            ORDER BY tp.created_at DESC
        ");
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get all treatment plans
    public function all()
    {
        $stmt = $this->pdo->query("
            SELECT tp.*, p.full_name AS patient_name, s.full_name AS assigned_by_name
            FROM treatment_plans tp
            LEFT JOIN patients p ON tp.patient_id = p.id
            LEFT JOIN staff s ON tp.assigned_by = s.id
            ORDER BY tp.created_at DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Find one by ID
    public function find($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT tp.*, p.full_name AS patient_name, s.full_name AS assigned_by_name
            FROM treatment_plans tp
            LEFT JOIN patients p ON tp.patient_id = p.id
            LEFT JOIN staff s ON tp.assigned_by = s.id
            WHERE tp.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Create
    public function create($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO {$this->table} 
            (patient_id, assigned_by, plan_name, goals, start_date, end_date, status)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");
        return $stmt->execute([
            $data['patient_id'],
            $data['assigned_by'] ?: null,
            $data['plan_name'],
            $data['goals'],
            $data['start_date'],
            $data['end_date'],
            $data['status']
        ]);
    }

    // Update
    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("
            UPDATE {$this->table} SET
            patient_id = ?, assigned_by = ?, plan_name = ?, goals = ?, start_date = ?, end_date = ?, status = ?
            WHERE id = ?
        ");
        return $stmt->execute([
            $data['patient_id'],
            $data['assigned_by'] ?: null,
            $data['plan_name'],
            $data['goals'],
            $data['start_date'],
            $data['end_date'],
            $data['status'],
            $id
        ]);
    }

    // Delete
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM {$this->table} WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // Get by staff (doctor)
    public function getByStaff($staffId)
    {
        $stmt = $this->pdo->prepare("
            SELECT tp.*, p.full_name AS patient_name, s.full_name AS assigned_by_name
            FROM treatment_plans tp
            LEFT JOIN patients p ON tp.patient_id = p.id
            LEFT JOIN staff s ON tp.assigned_by = s.id
            WHERE tp.assigned_by = :sid
            ORDER BY tp.created_at DESC
        ");
        $stmt->execute([':sid' => $staffId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

// ✅ Role-based count
public function countByRole($userRole, $staffId = null, $patientId = null)
{
    if ($userRole === 'doctor' && $staffId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM treatment_plans WHERE assigned_by = ?");
        $stmt->execute([$staffId]);
        
    } elseif ($userRole === 'therapist' && $staffId) {
        // FIXED: Use different parameter names and proper binding
        $stmt = $this->pdo->prepare("
            SELECT COUNT(DISTINCT tp.id)
            FROM treatment_plans tp
            INNER JOIN rehabilitation_sessions rs ON tp.patient_id = rs.patient_id
            WHERE (rs.therapist_id = :therapist_id OR rs.assistant_therapist_id = :assistant_therapist_id)
            AND rs.session_date >= CURDATE() - INTERVAL 90 DAY
        ");
        $stmt->execute([
            ':therapist_id' => $staffId,
            ':assistant_therapist_id' => $staffId
        ]);
        
    } elseif ($userRole === 'nurse' && $staffId) {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(DISTINCT tp.id)
            FROM treatment_plans tp
            INNER JOIN patient_nurse_assignments pna ON tp.patient_id = pna.patient_id
            WHERE pna.nurse_id = :nurse_id 
            AND pna.status = 'active'
            AND pna.assignment_date >= CURDATE() - INTERVAL 30 DAY
        ");
        $stmt->execute([':nurse_id' => $staffId]);
        
    } elseif ($userRole === 'patient' && $patientId) {
        $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM treatment_plans WHERE patient_id = ?");
        $stmt->execute([$patientId]);
        
    } else {
        $stmt = $this->pdo->query("SELECT COUNT(*) FROM treatment_plans");
    }
    return (int)$stmt->fetchColumn();
}

    // ✅ Role-based paginated plans
public function getPaginatedByRole($limit, $offset, $userRole, $staffId = null, $patientId = null)
{
    if ($userRole === 'doctor' && $staffId) {
        $stmt = $this->pdo->prepare("
            SELECT tp.*, p.full_name AS patient_name, s.full_name AS assigned_by_name
            FROM treatment_plans tp
            LEFT JOIN patients p ON tp.patient_id = p.id
            LEFT JOIN staff s ON tp.assigned_by = s.id
            WHERE tp.assigned_by = ?
            ORDER BY tp.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$staffId, $limit, $offset]);
        
    } elseif ($userRole === 'therapist' && $staffId) {
        // FIXED: Use different parameter names for therapist and assistant
        $stmt = $this->pdo->prepare("
            SELECT DISTINCT tp.*, p.full_name AS patient_name, s.full_name AS assigned_by_name
            FROM treatment_plans tp
            LEFT JOIN patients p ON tp.patient_id = p.id
            LEFT JOIN staff s ON tp.assigned_by = s.id
            INNER JOIN rehabilitation_sessions rs ON tp.patient_id = rs.patient_id
            WHERE (rs.therapist_id = :therapist_id OR rs.assistant_therapist_id = :assistant_therapist_id)
            AND rs.session_date >= CURDATE() - INTERVAL 90 DAY
            ORDER BY tp.created_at DESC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue(':therapist_id', $staffId, PDO::PARAM_INT);
        $stmt->bindValue(':assistant_therapist_id', $staffId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
    } elseif ($userRole === 'nurse' && $staffId) {
        $stmt = $this->pdo->prepare("
            SELECT DISTINCT tp.*, p.full_name AS patient_name, s.full_name AS assigned_by_name
            FROM treatment_plans tp
            LEFT JOIN patients p ON tp.patient_id = p.id
            LEFT JOIN staff s ON tp.assigned_by = s.id
            INNER JOIN patient_nurse_assignments pna ON tp.patient_id = pna.patient_id
            WHERE pna.nurse_id = :nurse_id 
            AND pna.status = 'active'
            AND pna.assignment_date >= CURDATE() - INTERVAL 30 DAY
            ORDER BY tp.created_at DESC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue(':nurse_id', $staffId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
    } elseif ($userRole === 'patient' && $patientId) {
        $stmt = $this->pdo->prepare("
            SELECT tp.*, p.full_name AS patient_name, s.full_name AS assigned_by_name
            FROM treatment_plans tp
            LEFT JOIN patients p ON tp.patient_id = p.id
            LEFT JOIN staff s ON tp.assigned_by = s.id
            WHERE tp.patient_id = ?
            ORDER BY tp.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$patientId, $limit, $offset]);
        
    } else {
        $stmt = $this->pdo->prepare("
            SELECT tp.*, p.full_name AS patient_name, s.full_name AS assigned_by_name
            FROM treatment_plans tp
            LEFT JOIN patients p ON tp.patient_id = p.id
            LEFT JOIN staff s ON tp.assigned_by = s.id
            ORDER BY tp.created_at DESC
            LIMIT ? OFFSET ?
        ");
        $stmt->execute([$limit, $offset]);
    }
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}
?>