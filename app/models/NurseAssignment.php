<?php
// /app/models/NurseAssignment.php

class NurseAssignment
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // ✅ Create new nurse assignment
    public function create($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO patient_nurse_assignments (
                patient_id, nurse_id, assigned_by, assignment_date, 
                shift, notes, status
            ) VALUES (
                :patient_id, :nurse_id, :assigned_by, :assignment_date,
                :shift, :notes, :status
            )
        ");

        return $stmt->execute([
            ':patient_id' => $data['patient_id'],
            ':nurse_id' => $data['nurse_id'],
            ':assigned_by' => $data['assigned_by'],
            ':assignment_date' => $data['assignment_date'],
            ':shift' => $data['shift'],
            ':notes' => $data['notes'],
            ':status' => $data['status'] ?? 'active'
        ]);
    }

    // In /app/models/NurseAssignment.php - Update the getByPatient method

    // ✅ Get all assignments for a patient (active first in chronological order, then others)
    public function getByPatient($patientId)
    {
        $stmt = $this->pdo->prepare("
        SELECT pna.*, 
               s.full_name as nurse_name,
               s.department,
               u.username as assigned_by_name,
               p.full_name as patient_name
        FROM patient_nurse_assignments pna
        LEFT JOIN staff s ON pna.nurse_id = s.id
        LEFT JOIN users u ON pna.assigned_by = u.id
        LEFT JOIN patients p ON pna.patient_id = p.id
        WHERE pna.patient_id = :patient_id
        ORDER BY 
            CASE 
                WHEN pna.status = 'active' AND pna.assignment_date >= CURDATE() THEN 1
                WHEN pna.status = 'active' THEN 2
                WHEN pna.status = 'completed' THEN 3
                ELSE 4
            END,
            pna.assignment_date ASC,
            CASE pna.shift
                WHEN 'morning' THEN 1
                WHEN 'evening' THEN 2
                WHEN 'night' THEN 3
            END ASC,
            pna.created_at DESC
    ");
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Get all assignments for a nurse
    public function getByNurse($nurseId)
    {
        $stmt = $this->pdo->prepare("
            SELECT pna.*, 
                   p.full_name as patient_name,
                   p.diagnosis,
                   p.patient_status
            FROM patient_nurse_assignments pna
            LEFT JOIN patients p ON pna.patient_id = p.id
            WHERE pna.nurse_id = :nurse_id AND pna.status = 'active'
            ORDER BY pna.assignment_date DESC
        ");
        $stmt->execute([':nurse_id' => $nurseId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Find assignment by ID
    public function find($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT pna.*, 
                   s.full_name as nurse_name,
                   s.department,
                   u.username as assigned_by_name,
                   p.full_name as patient_name
            FROM patient_nurse_assignments pna
            LEFT JOIN staff s ON pna.nurse_id = s.id
            LEFT JOIN users u ON pna.assigned_by = u.id
            LEFT JOIN patients p ON pna.patient_id = p.id
            WHERE pna.id = :id
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ✅ Update assignment
    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("
            UPDATE patient_nurse_assignments SET 
                nurse_id = :nurse_id,
                assignment_date = :assignment_date,
                shift = :shift,
                notes = :notes,
                status = :status
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id' => $id,
            ':nurse_id' => $data['nurse_id'],
            ':assignment_date' => $data['assignment_date'],
            ':shift' => $data['shift'],
            ':notes' => $data['notes'],
            ':status' => $data['status']
        ]);
    }

    // ✅ Delete assignment
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM patient_nurse_assignments WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // In /app/models/NurseAssignment.php - Update the getAllNurses method

    // ✅ Get all nurses (staff with nursing role/department) - More flexible approach
    public function getAllNurses()
    {
        $stmt = $this->pdo->prepare("
        SELECT s.*, u.username, u.email, u.phone 
        FROM staff s
        INNER JOIN users u ON s.user_id = u.id
        WHERE u.role = 'nurse' AND u.status = 'active'
        ORDER BY s.full_name ASC
    ");
        $stmt->execute();
        $nurses = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $nurses;
    }

    // ✅ Check if nurse is already assigned to patient for same shift and date
    public function isAlreadyAssigned($patientId, $nurseId, $assignmentDate, $shift, $excludeId = null)
    {
        $sql = "
            SELECT COUNT(*) as count
            FROM patient_nurse_assignments
            WHERE patient_id = :patient_id 
            AND nurse_id = :nurse_id 
            AND assignment_date = :assignment_date 
            AND shift = :shift
            AND status = 'active'
        ";

        $params = [
            ':patient_id' => $patientId,
            ':nurse_id' => $nurseId,
            ':assignment_date' => $assignmentDate,
            ':shift' => $shift
        ];

        if ($excludeId) {
            $sql .= " AND id != :exclude_id";
            $params[':exclude_id'] = $excludeId;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);

        return $result['count'] > 0;
    }
}
