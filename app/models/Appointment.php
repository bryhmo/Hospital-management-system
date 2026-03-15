<?php
// app/models/Appointment.php

class Appointment
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // ✅ Create a new appointment
    public function create($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO appointments (patient_id, staff_id, appointment_date, purpose, status, notes)
            VALUES (:patient_id, :staff_id, :appointment_date, :purpose, :status, :notes)
        ");
        return $stmt->execute([
            ':patient_id' => $data['patient_id'],
            ':staff_id' => $data['staff_id'],
            ':appointment_date' => $data['appointment_date'],
            ':purpose' => $data['purpose'] ?? null,
            ':status' => $data['status'] ?? 'scheduled',
            ':notes' => $data['notes'] ?? null
        ]);
    }

    // ✅ Get all appointments with patient & staff info
    public function all()
    {
        $stmt = $this->pdo->prepare("
            SELECT 
                a.*,
                p.full_name AS patient_name,
                p.patient_status,
                s.full_name AS staff_name,
                s.department,
                s.specialization,
                s.qualification
            FROM appointments a
            LEFT JOIN patients p ON a.patient_id = p.id
            LEFT JOIN staff s ON a.staff_id = s.id
            ORDER BY a.appointment_date DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Find one appointment by ID
    public function find($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT 
                a.*,
                p.full_name AS patient_name,
                p.patient_status,
                s.full_name AS staff_name,
                s.department,
                s.specialization,
                s.qualification
            FROM appointments a
            LEFT JOIN patients p ON a.patient_id = p.id
            LEFT JOIN staff s ON a.staff_id = s.id
            WHERE a.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ✅ Update appointment
    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("
            UPDATE appointments SET
                patient_id = :patient_id,
                staff_id = :staff_id,
                appointment_date = :appointment_date,
                purpose = :purpose,
                status = :status,
                notes = :notes
            WHERE id = :id
        ");
        return $stmt->execute([
            ':id' => $id,
            ':patient_id' => $data['patient_id'],
            ':staff_id' => $data['staff_id'],
            ':appointment_date' => $data['appointment_date'],
            ':purpose' => $data['purpose'],
            ':status' => $data['status'],
            ':notes' => $data['notes']
        ]);
    }

    // ✅ Delete appointment
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM appointments WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // ✅ Upcoming appointments only
    public function upcoming()
    {
        $stmt = $this->pdo->prepare("
            SELECT 
                a.*, p.full_name AS patient_name, s.full_name AS staff_name
            FROM appointments a
            LEFT JOIN patients p ON a.patient_id = p.id
            LEFT JOIN staff s ON a.staff_id = s.id
            WHERE a.appointment_date >= CURDATE()
            ORDER BY a.appointment_date ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Appointment with full relational data
    public function findWithRelations($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT 
                a.*, 
                p.full_name AS patient_name, 
                p.gender AS patient_gender,
                TIMESTAMPDIFF(YEAR, p.dob, CURDATE()) AS patient_age,
                u.phone AS patient_phone,
                u.email AS patient_email,
                s.full_name AS staff_name,
                ur.role AS staff_role,
                s.department,
                s.specialization,
                s.qualification
            FROM appointments a
            JOIN patients p ON a.patient_id = p.id
            LEFT JOIN users u ON p.user_id = u.id
            LEFT JOIN staff s ON a.staff_id = s.id
            LEFT JOIN users ur ON s.user_id = ur.id
            WHERE a.id = ?
            LIMIT 1
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function forDoctor($userId)
    {
        $stmt = $this->pdo->prepare("
        SELECT 
            a.*,
            p.full_name AS patient_name,
            s.full_name AS staff_name,
            s.department,
            s.specialization,
            s.qualification
        FROM appointments a
        LEFT JOIN patients p ON a.patient_id = p.id
        LEFT JOIN staff s ON a.staff_id = s.id
        WHERE s.user_id = :user_id
        ORDER BY a.appointment_date DESC
    ");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

 
    // ✅ Get appointments for specific patient (patient role)
    public function getByPatientUserId($userId)
    {
        $stmt = $this->pdo->prepare("
            SELECT 
                a.*,
                p.full_name AS patient_name,
                s.full_name AS staff_name,
                s.department,
                s.specialization,
                s.qualification
            FROM appointments a
            LEFT JOIN patients p ON a.patient_id = p.id
            LEFT JOIN staff s ON a.staff_id = s.id
            WHERE p.user_id = :user_id
            ORDER BY a.appointment_date DESC
        ");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Enhanced paginated appointment list with patient role support
    public function getPaginated($limit, $offset, $userRole = 'admin', $userId = null)
    {
        // Base query (shared)
        $baseQuery = "
            FROM appointments a
            LEFT JOIN patients p ON a.patient_id = p.id
            LEFT JOIN staff s ON a.staff_id = s.id
        ";

        // Role-based filtering
        $where = "";
        $params = [];

        if ($userRole === 'doctor') {
            $where = "WHERE s.user_id = :user_id";
            $params[':user_id'] = $userId;
        } elseif ($userRole === 'patient') {
            $where = "WHERE p.user_id = :user_id";
            $params[':user_id'] = $userId;
        }
        // Admin sees all appointments (no where clause)

        // Get paginated data
        $stmt = $this->pdo->prepare("
            SELECT 
                a.*, 
                p.full_name AS patient_name, 
                s.full_name AS staff_name,
                s.department, 
                s.specialization,
                s.qualification
            $baseQuery
            $where
            ORDER BY a.appointment_date DESC
            LIMIT :limit OFFSET :offset
        ");

        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();

        $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Get total count
        $countQuery = $this->pdo->prepare("
            SELECT COUNT(*) $baseQuery $where
        ");
        $countQuery->execute($params);
        $total = $countQuery->fetchColumn();

        return ['data' => $appointments, 'total' => $total];
    }

    public function getByPatient($patientId)
    {
        $stmt = $this->pdo->prepare("
        SELECT 
            a.*,
            p.full_name AS patient_name,
            s.full_name AS staff_name,
            s.department,
            s.specialization,
            s.qualification
        FROM appointments a
        LEFT JOIN patients p ON a.patient_id = p.id
        LEFT JOIN staff s ON a.staff_id = s.id
        WHERE a.patient_id = :patient_id
        ORDER BY a.appointment_date DESC
    ");
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
}
