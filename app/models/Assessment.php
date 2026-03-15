<?php
class Assessment
{
    private $pdo;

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

    // ✅ Role-based assessments query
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

    // ✅ Get assessments for therapist (through rehab sessions)
    public function getByTherapist($therapistId)
    {
        $stmt = $this->pdo->prepare("
        SELECT DISTINCT a.*, p.full_name AS patient_name, s.full_name AS staff_name
        FROM assessments a
        LEFT JOIN patients p ON a.patient_id = p.id
        LEFT JOIN staff s ON a.staff_id = s.id
        INNER JOIN rehabilitation_sessions rs ON a.patient_id = rs.patient_id
        WHERE (rs.therapist_id = :therapist_id OR rs.assistant_therapist_id = :assistant_therapist_id)
        AND rs.session_date >= CURDATE() - INTERVAL 90 DAY
        ORDER BY a.assessed_on DESC
    ");
        $stmt->execute([
            ':therapist_id' => $therapistId,
            ':assistant_therapist_id' => $therapistId
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Get assessments for nurse (through nurse assignments)
    public function getByNurse($nurseId)
    {
        $stmt = $this->pdo->prepare("
            SELECT DISTINCT a.*, p.full_name AS patient_name, s.full_name AS staff_name
            FROM assessments a
            LEFT JOIN patients p ON a.patient_id = p.id
            LEFT JOIN staff s ON a.staff_id = s.id
            INNER JOIN patient_nurse_assignments pna ON a.patient_id = pna.patient_id
            WHERE pna.nurse_id = :nurse_id 
            AND pna.status = 'active'
            AND pna.assignment_date >= CURDATE() - INTERVAL 30 DAY
            ORDER BY a.assessed_on DESC
        ");
        $stmt->execute([':nurse_id' => $nurseId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Get assessments for patient
    public function getByPatient($patientId)
    {
        $stmt = $this->pdo->prepare("
            SELECT a.*, p.full_name AS patient_name, s.full_name AS staff_name
            FROM assessments a
            LEFT JOIN patients p ON a.patient_id = p.id
            LEFT JOIN staff s ON a.staff_id = s.id
            WHERE a.patient_id = :patient_id
            ORDER BY a.assessed_on DESC
        ");
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Get assessments by staff (doctor)
    public function getByStaff($staffId)
    {
        $stmt = $this->pdo->prepare("
            SELECT a.*, p.full_name AS patient_name, s.full_name AS staff_name
            FROM assessments a
            LEFT JOIN patients p ON a.patient_id = p.id
            LEFT JOIN staff s ON a.staff_id = s.id
            WHERE a.staff_id = :staff_id
            ORDER BY a.assessed_on DESC
        ");
        $stmt->execute([':staff_id' => $staffId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Create assessment **/
    public function create($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO assessments (patient_id, staff_id, assessment_type, score, remarks, assessed_on)
            VALUES (:patient_id, :staff_id, :assessment_type, :score, :remarks, :assessed_on)
        ");
        return $stmt->execute([
            ':patient_id' => $data['patient_id'],
            ':staff_id' => !empty($data['staff_id']) ? $data['staff_id'] : null,
            ':assessment_type' => $data['assessment_type'],
            ':score' => $data['score'],
            ':remarks' => $data['remarks'],
            ':assessed_on' => $data['assessed_on']
        ]);
    }

    /** ✅ Update assessment **/
    public function update($data)
    {
        $stmt = $this->pdo->prepare("
            UPDATE assessments SET
                patient_id = :patient_id,
                staff_id = :staff_id,
                assessment_type = :assessment_type,
                score = :score,
                remarks = :remarks,
                assessed_on = :assessed_on
            WHERE id = :id
        ");
        return $stmt->execute([
            ':id' => $data['id'],
            ':patient_id' => $data['patient_id'],
            ':staff_id' => !empty($data['staff_id']) ? $data['staff_id'] : null,
            ':assessment_type' => $data['assessment_type'],
            ':score' => $data['score'],
            ':remarks' => $data['remarks'],
            ':assessed_on' => $data['assessed_on']
        ]);
    }

    /** ✅ Delete assessment **/
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM assessments WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /** ✅ Find single assessment **/
    public function find($id)
    {
        $stmt = $this->pdo->prepare("
        SELECT 
            a.*, 
            p.full_name AS patient_name, 
            p.gender AS patient_gender,
            TIMESTAMPDIFF(YEAR, p.dob, CURDATE()) AS patient_age,
            s.full_name AS staff_name
        FROM assessments a
        LEFT JOIN patients p ON a.patient_id = p.id
        LEFT JOIN staff s ON a.staff_id = s.id
        WHERE a.id = :id
    ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** ✅ Get all assessments **/
    public function all()
    {
        $stmt = $this->pdo->query("
        SELECT 
            a.*, 
            p.full_name AS patient_name,
            p.gender AS patient_gender,
            TIMESTAMPDIFF(YEAR, p.dob, CURDATE()) AS patient_age,
            s.full_name AS staff_name
        FROM assessments a
        LEFT JOIN patients p ON a.patient_id = p.id
        LEFT JOIN staff s ON a.staff_id = s.id
        ORDER BY a.assessed_on DESC
    ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Helper: Get patients **/
    public function getPatients()
    {
        $stmt = $this->pdo->query("SELECT id, full_name FROM patients ORDER BY full_name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Helper: Get staff **/
    public function getStaff()
    {
        $stmt = $this->pdo->query("SELECT id, full_name FROM staff ORDER BY full_name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Role-based count
    public function countByRole($userRole, $staffId = null, $patientId = null)
    {
        if ($userRole === 'doctor' && $staffId) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM assessments WHERE staff_id = ?");
            $stmt->execute([$staffId]);
        } elseif ($userRole === 'therapist' && $staffId) {
            // FIXED: Use different parameter names
            $stmt = $this->pdo->prepare("
            SELECT COUNT(DISTINCT a.id)
            FROM assessments a
            INNER JOIN rehabilitation_sessions rs ON a.patient_id = rs.patient_id
            WHERE (rs.therapist_id = :therapist_id OR rs.assistant_therapist_id = :assistant_therapist_id)
            AND rs.session_date >= CURDATE() - INTERVAL 90 DAY
        ");
            $stmt->execute([
                ':therapist_id' => $staffId,
                ':assistant_therapist_id' => $staffId
            ]);
        } elseif ($userRole === 'nurse' && $staffId) {
            $stmt = $this->pdo->prepare("
            SELECT COUNT(DISTINCT a.id)
            FROM assessments a
            INNER JOIN patient_nurse_assignments pna ON a.patient_id = pna.patient_id
            WHERE pna.nurse_id = :nurse_id 
            AND pna.status = 'active'
            AND pna.assignment_date >= CURDATE() - INTERVAL 30 DAY
        ");
            $stmt->execute([':nurse_id' => $staffId]);
        } elseif ($userRole === 'patient' && $patientId) {
            $stmt = $this->pdo->prepare("SELECT COUNT(*) FROM assessments WHERE patient_id = ?");
            $stmt->execute([$patientId]);
        } else {
            $stmt = $this->pdo->query("SELECT COUNT(*) FROM assessments");
        }
        return (int)$stmt->fetchColumn();
    }

    // ✅ Role-based paginated assessments
    public function getPaginatedByRole($limit, $offset, $userRole, $staffId = null, $patientId = null)
    {
        if ($userRole === 'doctor' && $staffId) {
            $stmt = $this->pdo->prepare("
                SELECT a.*, p.full_name AS patient_name, s.full_name AS staff_name
                FROM assessments a
                LEFT JOIN patients p ON a.patient_id = p.id
                LEFT JOIN staff s ON a.staff_id = s.id
                WHERE a.staff_id = ?
                ORDER BY a.assessed_on DESC
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$staffId, $limit, $offset]);
        } elseif ($userRole === 'therapist' && $staffId) {
            // FIXED: Use different parameter names
            $stmt = $this->pdo->prepare("
        SELECT DISTINCT a.*, p.full_name AS patient_name, s.full_name AS staff_name
        FROM assessments a
        LEFT JOIN patients p ON a.patient_id = p.id
        LEFT JOIN staff s ON a.staff_id = s.id
        INNER JOIN rehabilitation_sessions rs ON a.patient_id = rs.patient_id
        WHERE (rs.therapist_id = :therapist_id OR rs.assistant_therapist_id = :assistant_therapist_id)
        AND rs.session_date >= CURDATE() - INTERVAL 90 DAY
        ORDER BY a.assessed_on DESC
        LIMIT :limit OFFSET :offset
    ");
            $stmt->bindValue(':therapist_id', $staffId, PDO::PARAM_INT);
            $stmt->bindValue(':assistant_therapist_id', $staffId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
        } elseif ($userRole === 'nurse' && $staffId) {
            $stmt = $this->pdo->prepare("
                SELECT DISTINCT a.*, p.full_name AS patient_name, s.full_name AS staff_name
                FROM assessments a
                LEFT JOIN patients p ON a.patient_id = p.id
                LEFT JOIN staff s ON a.staff_id = s.id
                INNER JOIN patient_nurse_assignments pna ON a.patient_id = pna.patient_id
                WHERE pna.nurse_id = :nurse_id 
                AND pna.status = 'active'
                AND pna.assignment_date >= CURDATE() - INTERVAL 30 DAY
                ORDER BY a.assessed_on DESC
                LIMIT :limit OFFSET :offset
            ");
            $stmt->bindValue(':nurse_id', $staffId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
        } elseif ($userRole === 'patient' && $patientId) {
            $stmt = $this->pdo->prepare("
                SELECT a.*, p.full_name AS patient_name, s.full_name AS staff_name
                FROM assessments a
                LEFT JOIN patients p ON a.patient_id = p.id
                LEFT JOIN staff s ON a.staff_id = s.id
                WHERE a.patient_id = ?
                ORDER BY a.assessed_on DESC
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$patientId, $limit, $offset]);
        } else {
            $stmt = $this->pdo->prepare("
                SELECT a.*, p.full_name AS patient_name, s.full_name AS staff_name
                FROM assessments a
                LEFT JOIN patients p ON a.patient_id = p.id
                LEFT JOIN staff s ON a.staff_id = s.id
                ORDER BY a.assessed_on DESC
                LIMIT ? OFFSET ?
            ");
            $stmt->execute([$limit, $offset]);
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Original paginated method for backward compatibility **/
    public function getPaginated($limit, $offset)
    {
        // Fetch paginated records
        $stmt = $this->pdo->prepare("
        SELECT 
            a.*, 
            p.full_name AS patient_name, 
            s.full_name AS staff_name
        FROM assessments a
        LEFT JOIN patients p ON a.patient_id = p.id
        LEFT JOIN staff s ON a.staff_id = s.id
        ORDER BY a.assessed_on DESC
        LIMIT :limit OFFSET :offset
    ");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Count total
        $countStmt = $this->pdo->query("SELECT COUNT(*) FROM assessments");
        $total = $countStmt->fetchColumn();

        return ['data' => $data, 'total' => $total];
    }
}
