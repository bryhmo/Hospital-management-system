<?php
class Prescription
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /** ✅ Create new prescription **/
    public function create($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO prescriptions (appointment_id, patient_id, staff_id, notes)
            VALUES (:appointment_id, :patient_id, :staff_id, :notes)
        ");
        return $stmt->execute([
            ':appointment_id' => !empty($data['appointment_id']) ? $data['appointment_id'] : null,
            ':patient_id' => $data['patient_id'],
            ':staff_id' => !empty($data['staff_id']) ? $data['staff_id'] : null,
            ':notes' => $data['notes']
        ]);
    }

    /** ✅ Update existing prescription **/
    public function update($data)
    {
        $stmt = $this->pdo->prepare("
            UPDATE prescriptions
            SET appointment_id = :appointment_id,
                patient_id = :patient_id,
                staff_id = :staff_id,
                notes = :notes
            WHERE id = :id
        ");
        return $stmt->execute([
            ':id' => $data['id'],
            ':appointment_id' => !empty($data['appointment_id']) ? $data['appointment_id'] : null,
            ':patient_id' => $data['patient_id'],
            ':staff_id' => !empty($data['staff_id']) ? $data['staff_id'] : null,
            ':notes' => $data['notes']
        ]);
    }

    /** ✅ Delete prescription **/
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM prescriptions WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /** ✅ Fetch single prescription with role-based access **/
    public function find($id, $patient_id = null)
    {
        $sql = "
            SELECT p.*, 
                   pt.full_name AS patient_name,
                   s.full_name AS staff_name,
                   a.appointment_date AS appointment_date
            FROM prescriptions p
            LEFT JOIN patients pt ON p.patient_id = pt.id
            LEFT JOIN staff s ON p.staff_id = s.id
            LEFT JOIN appointments a ON p.appointment_id = a.id
            WHERE p.id = :id
        ";
        
        if ($patient_id) {
            $sql .= " AND p.patient_id = :patient_id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id, ':patient_id' => $patient_id]);
        } else {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':id' => $id]);
        }
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** ✅ Fetch all prescriptions with role-based filtering **/
    public function all($patient_id = null)
    {
        $sql = "
            SELECT p.*, 
                   pt.full_name AS patient_name,
                   s.full_name AS staff_name,
                   a.appointment_date
            FROM prescriptions p
            LEFT JOIN patients pt ON p.patient_id = pt.id
            LEFT JOIN staff s ON p.staff_id = s.id
            LEFT JOIN appointments a ON p.appointment_id = a.id
        ";
        
        if ($patient_id) {
            $sql .= " WHERE p.patient_id = :patient_id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([':patient_id' => $patient_id]);
        } else {
            $sql .= " ORDER BY p.created_at DESC";
            $stmt = $this->pdo->query($sql);
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Helpers **/
    public function getPatients()
    {
        return $this->pdo->query("SELECT id, full_name FROM patients ORDER BY full_name ASC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStaff()
    {
        return $this->pdo->query("SELECT id, full_name FROM staff ORDER BY full_name ASC")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAppointments()
    {
        return $this->pdo->query("
            SELECT a.id, CONCAT('Appt #', a.id, ' — ', DATE_FORMAT(a.appointment_date, '%b %d, %Y %h:%i %p')) AS label
            FROM appointments a
            ORDER BY a.appointment_date DESC
        ")->fetchAll(PDO::FETCH_ASSOC);
    }

    public function allByStaff($staffId)
    {
        $stmt = $this->pdo->prepare("
        SELECT p.*, 
               pt.full_name AS patient_name,
               s.full_name AS staff_name,
               a.appointment_date
        FROM prescriptions p
        LEFT JOIN patients pt ON p.patient_id = pt.id
        LEFT JOIN staff s ON p.staff_id = s.id
        LEFT JOIN appointments a ON p.appointment_id = a.id
        WHERE p.staff_id = :sid
        ORDER BY p.created_at DESC
    ");
        $stmt->execute([':sid' => $staffId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAppointmentsByStaff($staffId)
    {
        $stmt = $this->pdo->prepare("
        SELECT a.id, CONCAT('Appt #', a.id, ' — ', DATE_FORMAT(a.appointment_date, '%b %d, %Y %h:%i %p')) AS label
        FROM appointments a
        WHERE a.staff_id = :sid
        ORDER BY a.appointment_date DESC
    ");
        $stmt->execute([':sid' => $staffId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Get patient ID from user ID **/
    public function getPatientIdFromUserId($user_id)
    {
        $stmt = $this->pdo->prepare("
            SELECT id FROM patients WHERE user_id = ?
        ");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['id'] : null;
    }

    /** ✅ Paginated prescriptions with role-based filtering **/
    public function getPaginated($page = 1, $perPage = 10, $staffId = null, $patientId = null)
    {
        $offset = ($page - 1) * $perPage;

        // Build count query with role-based filtering
        $countSql = "SELECT COUNT(*) FROM prescriptions p";
        $countParams = [];

        if ($staffId) {
            $countSql .= " WHERE p.staff_id = :sid";
            $countParams[':sid'] = $staffId;
        } elseif ($patientId) {
            $countSql .= " WHERE p.patient_id = :pid";
            $countParams[':pid'] = $patientId;
        }

        $stmtTotal = $this->pdo->prepare($countSql);
        $stmtTotal->execute($countParams);
        $total = (int) $stmtTotal->fetchColumn();

        // Fetch paginated data with joins
        $sql = "
            SELECT p.*, 
                   pt.full_name AS patient_name,
                   s.full_name AS staff_name,
                   a.appointment_date
            FROM prescriptions p
            LEFT JOIN patients pt ON p.patient_id = pt.id
            LEFT JOIN staff s ON p.staff_id = s.id
            LEFT JOIN appointments a ON p.appointment_id = a.id
        ";

        $params = [];
        if ($staffId) {
            $sql .= " WHERE p.staff_id = :sid";
            $params[':sid'] = $staffId;
        } elseif ($patientId) {
            $sql .= " WHERE p.patient_id = :pid";
            $params[':pid'] = $patientId;
        }

        $sql .= " ORDER BY p.created_at DESC LIMIT :limit OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        
        // Bind role-based parameters
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value, PDO::PARAM_INT);
        }
        
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);

        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $totalPages = ceil($total / $perPage);

        return [
            'data' => $data,
            'total' => $total,
            'totalPages' => $totalPages,
            'currentPage' => $page,
            'offset' => $offset,
            'limit' => $perPage
        ];
    }

    /** ✅ Get prescription statistics for dashboard **/
    public function getPrescriptionStats($patient_id = null)
    {
        $sql = "
            SELECT 
                COUNT(*) as total_prescriptions,
                COUNT(DISTINCT patient_id) as unique_patients,
                COUNT(DISTINCT staff_id) as unique_doctors
            FROM prescriptions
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