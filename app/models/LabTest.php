<?php
class LabTest {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /** ✅ Create new lab test request */
    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO lab_tests (patient_id, requested_by, test_name, result, status)
            VALUES (:patient_id, :requested_by, :test_name, :result, :status)
        ");
        return $stmt->execute($data);
    }

    /** ✅ Get all lab tests (with patient age & gender) */
    public function all($patient_id = null) {
        $sql = "
            SELECT 
                l.*, 
                p.full_name AS patient_name, 
                p.gender AS patient_gender,
                TIMESTAMPDIFF(YEAR, p.dob, CURDATE()) AS patient_age,
                s.full_name AS staff_name
            FROM lab_tests l
            LEFT JOIN patients p ON l.patient_id = p.id
            LEFT JOIN staff s ON l.requested_by = s.id
        ";
        
        if ($patient_id) {
            $sql .= " WHERE l.patient_id = :patient_id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':patient_id' => $patient_id]);
        } else {
            $sql .= " ORDER BY l.created_at DESC";
            $stmt = $this->pdo->query($sql);
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Get single test (with patient age & gender) */
    public function find($id, $patient_id = null) {
        $sql = "
            SELECT 
                l.*, 
                p.full_name AS patient_name, 
                p.gender AS patient_gender,
                TIMESTAMPDIFF(YEAR, p.dob, CURDATE()) AS patient_age,
                s.full_name AS staff_name
            FROM lab_tests l
            LEFT JOIN patients p ON l.patient_id = p.id
            LEFT JOIN staff s ON l.requested_by = s.id
            WHERE l.id = ?
        ";
        
        if ($patient_id) {
            $sql .= " AND l.patient_id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id, $patient_id]);
        } else {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
        }
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** ✅ Update test result and status */
    public function update($data) {
        $stmt = $this->pdo->prepare("
            UPDATE lab_tests 
            SET test_name = :test_name, result = :result, status = :status
            WHERE id = :id
        ");
        return $stmt->execute($data);
    }

    /** ✅ Delete test */
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM lab_tests WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /** ✅ Get patients for dropdown */
    public function getPatients() {
        $stmt = $this->pdo->query("SELECT id, full_name FROM patients ORDER BY full_name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Get staff for dropdown */
    public function getStaff() {
        $stmt = $this->pdo->query("SELECT id, full_name FROM staff ORDER BY full_name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Get patient ID from user ID */
    public function getPatientIdFromUserId($user_id) {
        $stmt = $this->pdo->prepare("
            SELECT id FROM patients WHERE user_id = ?
        ");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['id'] : null;
    }

    /** ✅ Paginated lab tests with role-based filtering */
    public function getPaginated($limit, $offset, $patient_id = null) {
        $sql = "
            SELECT 
                l.*, 
                p.full_name AS patient_name, 
                p.gender AS patient_gender,
                TIMESTAMPDIFF(YEAR, p.dob, CURDATE()) AS patient_age,
                s.full_name AS staff_name
            FROM lab_tests l
            LEFT JOIN patients p ON l.patient_id = p.id
            LEFT JOIN staff s ON l.requested_by = s.id
        ";
        
        $countSql = "SELECT COUNT(*) FROM lab_tests l";
        
        if ($patient_id) {
            $sql .= " WHERE l.patient_id = :patient_id";
            $countSql .= " WHERE l.patient_id = :patient_id";
        }
        
        $sql .= " ORDER BY l.created_at DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        if ($patient_id) {
            $stmt->bindValue(':patient_id', $patient_id, PDO::PARAM_INT);
        }
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Count total
        $countStmt = $this->pdo->prepare($countSql);
        if ($patient_id) {
            $countStmt->bindValue(':patient_id', $patient_id, PDO::PARAM_INT);
        }
        $countStmt->execute();
        $total = $countStmt->fetchColumn();

        return ['data' => $data, 'total' => $total];
    }

    /** ✅ Get lab test statistics for dashboard */
    public function getLabStats($patient_id = null) {
        $sql = "
            SELECT 
                COUNT(*) as total_tests,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_tests,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_tests,
                SUM(CASE WHEN status = 'in-progress' THEN 1 ELSE 0 END) as in_progress_tests,
                SUM(CASE WHEN status = 'cancelled' THEN 1 ELSE 0 END) as cancelled_tests
            FROM lab_tests
        ";
        
        if ($patient_id) {
            $sql .= " WHERE patient_id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$patient_id]);
        } else {
            $stmt = $this->pdo->query($sql);
        }
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
?>