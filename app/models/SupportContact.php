<?php
class SupportContact {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // ✅ Get staff ID from user ID
    public function getStaffIdByUserId($userId) {
        $stmt = $this->pdo->prepare("SELECT id FROM staff WHERE user_id = :user_id LIMIT 1");
        $stmt->execute([':user_id' => $userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['id'] : null;
    }

    // ✅ Get patient ID from user ID
    public function getPatientIdByUserId($userId) {
        $stmt = $this->pdo->prepare("SELECT id FROM patients WHERE user_id = :user_id LIMIT 1");
        $stmt->execute([':user_id' => $userId]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['id'] : null;
    }

    /** ✅ Create new support contact */
    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO support_contacts (patient_id, name, relation, contact, involvement_level, notes)
            VALUES (:patient_id, :name, :relation, :contact, :involvement_level, :notes)
        ");
        return $stmt->execute([
            ':patient_id' => $data['patient_id'],
            ':name' => $data['name'],
            ':relation' => $data['relation'],
            ':contact' => $data['contact'],
            ':involvement_level' => $data['involvement_level'],
            ':notes' => $data['notes']
        ]);
    }

    /** ✅ Get all contacts (with patient names) */
    public function getAll() {
        $stmt = $this->pdo->query("
            SELECT s.*, p.full_name AS patient_name
            FROM support_contacts s
            JOIN patients p ON s.patient_id = p.id
            ORDER BY s.id DESC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Find one contact */
    public function find($id) {
        $stmt = $this->pdo->prepare("
            SELECT s.*, p.full_name AS patient_name
            FROM support_contacts s
            JOIN patients p ON s.patient_id = p.id
            WHERE s.id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** ✅ Update support contact */
    public function update($data) {
        $stmt = $this->pdo->prepare("
            UPDATE support_contacts 
            SET patient_id = :patient_id, name = :name, relation = :relation, contact = :contact,
                involvement_level = :involvement_level, notes = :notes
            WHERE id = :id
        ");
        return $stmt->execute([
            ':id' => $data['id'],
            ':patient_id' => $data['patient_id'],
            ':name' => $data['name'],
            ':relation' => $data['relation'],
            ':contact' => $data['contact'],
            ':involvement_level' => $data['involvement_level'],
            ':notes' => $data['notes']
        ]);
    }

    /** ✅ Delete support contact */
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM support_contacts WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /** ✅ Get all patients for dropdowns */
    public function getPatients() {
        $stmt = $this->pdo->query("SELECT id, full_name FROM patients ORDER BY full_name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Role-based contact retrieval */
    public function getByRole($userRole, $staffId = null, $patientId = null) {
        if ($userRole === 'doctor' && $staffId) {
            return $this->getByDoctor($staffId);
        } elseif ($userRole === 'therapist' && $staffId) {
            return $this->getByTherapist($staffId);
        } elseif ($userRole === 'nurse' && $staffId) {
            return $this->getByNurse($staffId);
        } elseif ($userRole === 'patient' && $patientId) {
            return $this->getByPatient($patientId);
        } else {
            return $this->getAll();
        }
    }

    /** ✅ Get contacts for doctor (patients they treat) */
    public function getByDoctor($doctorId) {
        $stmt = $this->pdo->prepare("
            SELECT DISTINCT sc.*, p.full_name AS patient_name
            FROM support_contacts sc
            JOIN patients p ON sc.patient_id = p.id
            JOIN treatment_plans tp ON p.id = tp.patient_id
            WHERE tp.assigned_by = :doctor_id
            ORDER BY sc.id DESC
        ");
        $stmt->execute([':doctor_id' => $doctorId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Get contacts for therapist (through rehab sessions) */
    public function getByTherapist($therapistId) {
        $stmt = $this->pdo->prepare("
            SELECT DISTINCT sc.*, p.full_name AS patient_name
            FROM support_contacts sc
            JOIN patients p ON sc.patient_id = p.id
            JOIN rehabilitation_sessions rs ON p.id = rs.patient_id
            WHERE (rs.therapist_id = :therapist_id OR rs.assistant_therapist_id = :assistant_therapist_id)
            AND rs.session_date >= CURDATE() - INTERVAL 90 DAY
            ORDER BY sc.id DESC
        ");
        $stmt->execute([
            ':therapist_id' => $therapistId,
            ':assistant_therapist_id' => $therapistId
        ]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Get contacts for nurse (through nurse assignments) */
    public function getByNurse($nurseId) {
        $stmt = $this->pdo->prepare("
            SELECT DISTINCT sc.*, p.full_name AS patient_name
            FROM support_contacts sc
            JOIN patients p ON sc.patient_id = p.id
            JOIN patient_nurse_assignments pna ON p.id = pna.patient_id
            WHERE pna.nurse_id = :nurse_id 
            AND pna.status = 'active'
            AND pna.assignment_date >= CURDATE() - INTERVAL 30 DAY
            ORDER BY sc.id DESC
        ");
        $stmt->execute([':nurse_id' => $nurseId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Get contacts for patient */
    public function getByPatient($patientId) {
        $stmt = $this->pdo->prepare("
            SELECT sc.*, p.full_name AS patient_name
            FROM support_contacts sc
            JOIN patients p ON sc.patient_id = p.id
            WHERE sc.patient_id = :patient_id
            ORDER BY sc.id DESC
        ");
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Role-based paginated contacts */
    public function getPaginatedByRole($limit, $offset, $userRole, $staffId = null, $patientId = null) {
        if ($userRole === 'doctor' && $staffId) {
            $stmt = $this->pdo->prepare("
                SELECT DISTINCT sc.*, p.full_name AS patient_name
                FROM support_contacts sc
                JOIN patients p ON sc.patient_id = p.id
                JOIN treatment_plans tp ON p.id = tp.patient_id
                WHERE tp.assigned_by = :doctor_id
                ORDER BY sc.id DESC
                LIMIT :limit OFFSET :offset
            ");
            $stmt->bindValue(':doctor_id', $staffId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
        } elseif ($userRole === 'therapist' && $staffId) {
            $stmt = $this->pdo->prepare("
                SELECT DISTINCT sc.*, p.full_name AS patient_name
                FROM support_contacts sc
                JOIN patients p ON sc.patient_id = p.id
                JOIN rehabilitation_sessions rs ON p.id = rs.patient_id
                WHERE (rs.therapist_id = :therapist_id OR rs.assistant_therapist_id = :assistant_therapist_id)
                AND rs.session_date >= CURDATE() - INTERVAL 90 DAY
                ORDER BY sc.id DESC
                LIMIT :limit OFFSET :offset
            ");
            $stmt->bindValue(':therapist_id', $staffId, PDO::PARAM_INT);
            $stmt->bindValue(':assistant_therapist_id', $staffId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
        } elseif ($userRole === 'nurse' && $staffId) {
            $stmt = $this->pdo->prepare("
                SELECT DISTINCT sc.*, p.full_name AS patient_name
                FROM support_contacts sc
                JOIN patients p ON sc.patient_id = p.id
                JOIN patient_nurse_assignments pna ON p.id = pna.patient_id
                WHERE pna.nurse_id = :nurse_id 
                AND pna.status = 'active'
                AND pna.assignment_date >= CURDATE() - INTERVAL 30 DAY
                ORDER BY sc.id DESC
                LIMIT :limit OFFSET :offset
            ");
            $stmt->bindValue(':nurse_id', $staffId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
        } elseif ($userRole === 'patient' && $patientId) {
            $stmt = $this->pdo->prepare("
                SELECT sc.*, p.full_name AS patient_name
                FROM support_contacts sc
                JOIN patients p ON sc.patient_id = p.id
                WHERE sc.patient_id = :patient_id
                ORDER BY sc.id DESC
                LIMIT :limit OFFSET :offset
            ");
            $stmt->bindValue(':patient_id', $patientId, PDO::PARAM_INT);
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
            
        } else {
            // Admin and other roles see all
            $stmt = $this->pdo->prepare("
                SELECT sc.*, p.full_name AS patient_name
                FROM support_contacts sc
                JOIN patients p ON sc.patient_id = p.id
                ORDER BY sc.id DESC
                LIMIT :limit OFFSET :offset
            ");
            $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
            $stmt->execute();
        }
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Role-based count */
    public function countByRole($userRole, $staffId = null, $patientId = null) {
        if ($userRole === 'doctor' && $staffId) {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(DISTINCT sc.id)
                FROM support_contacts sc
                JOIN patients p ON sc.patient_id = p.id
                JOIN treatment_plans tp ON p.id = tp.patient_id
                WHERE tp.assigned_by = :doctor_id
            ");
            $stmt->execute([':doctor_id' => $staffId]);
            
        } elseif ($userRole === 'therapist' && $staffId) {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(DISTINCT sc.id)
                FROM support_contacts sc
                JOIN patients p ON sc.patient_id = p.id
                JOIN rehabilitation_sessions rs ON p.id = rs.patient_id
                WHERE (rs.therapist_id = :therapist_id OR rs.assistant_therapist_id = :assistant_therapist_id)
                AND rs.session_date >= CURDATE() - INTERVAL 90 DAY
            ");
            $stmt->execute([
                ':therapist_id' => $staffId,
                ':assistant_therapist_id' => $staffId
            ]);
            
        } elseif ($userRole === 'nurse' && $staffId) {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(DISTINCT sc.id)
                FROM support_contacts sc
                JOIN patients p ON sc.patient_id = p.id
                JOIN patient_nurse_assignments pna ON p.id = pna.patient_id
                WHERE pna.nurse_id = :nurse_id 
                AND pna.status = 'active'
                AND pna.assignment_date >= CURDATE() - INTERVAL 30 DAY
            ");
            $stmt->execute([':nurse_id' => $staffId]);
            
        } elseif ($userRole === 'patient' && $patientId) {
            $stmt = $this->pdo->prepare("
                SELECT COUNT(*) 
                FROM support_contacts 
                WHERE patient_id = :patient_id
            ");
            $stmt->execute([':patient_id' => $patientId]);
            
        } else {
            $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM support_contacts");
        }
        return (int)$stmt->fetchColumn();
    }

    /** ✅ Original paginated method for backward compatibility */
    public function getPaginated($limit, $offset) {
        $stmt = $this->pdo->prepare("
            SELECT s.*, p.full_name AS patient_name
            FROM support_contacts s
            JOIN patients p ON s.patient_id = p.id
            ORDER BY s.id DESC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Count total contacts */
    public function countAll() {
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM support_contacts");
        return $stmt->fetch(PDO::FETCH_ASSOC)['total'];
    }
}
