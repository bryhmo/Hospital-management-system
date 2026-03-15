<?php
class Consultation {
    private $db;

    public function __construct($pdo) {
        $this->db = $pdo;
    }

    public function create($data) {
        $sql = "INSERT INTO consultations (first_name, last_name, email, phone, service, message) 
                VALUES (?, ?, ?, ?, ?, ?)";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['firstName'],
            $data['lastName'],
            $data['email'],
            $data['phone'],
            $data['service'],
            $data['message']
        ]);
    }

    public function getAll() {
        $sql = "SELECT c.*, u.username as assigned_staff_name 
                FROM consultations c 
                LEFT JOIN users u ON c.assigned_to = u.id 
                ORDER BY c.submitted_at DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function paginate($page = 1, $limit = 20) {
        $offset = ($page - 1) * $limit;
        
        // Get total count
        $countSql = "SELECT COUNT(*) as total FROM consultations";
        $countStmt = $this->db->prepare($countSql);
        $countStmt->execute();
        $total = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];
        
        // Get paginated data
        $sql = "SELECT c.*, u.username as assigned_staff_name, 
                       s.full_name as staff_full_name, s.department, s.specialization
                FROM consultations c 
                LEFT JOIN users u ON c.assigned_to = u.id 
                LEFT JOIN staff s ON u.id = s.user_id
                ORDER BY c.submitted_at DESC LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->bindValue(':limit', (int) $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int) $offset, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        $lastPage = ceil($total / $limit);
        
        return [
            'data' => $data,
            'total' => $total,
            'lastPage' => $lastPage,
            'currentPage' => $page,
            'perPage' => $limit
        ];
    }

    public function getById($id) {
        $sql = "SELECT c.*, u.username as assigned_staff_name, 
                       s.full_name as staff_full_name, s.department, s.specialization
                FROM consultations c 
                LEFT JOIN users u ON c.assigned_to = u.id 
                LEFT JOIN staff s ON u.id = s.user_id
                WHERE c.id = ?";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateStatus($id, $status, $notes = null) {
        $sql = "UPDATE consultations SET status = ?, admin_notes = COALESCE(?, admin_notes), updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$status, $notes, $id]);
    }

    public function assignToStaff($id, $staffId, $appointmentDate = null, $instructions = null) {
        $sql = "UPDATE consultations SET assigned_to = ?, appointment_date = ?, instructions = ?, updated_at = CURRENT_TIMESTAMP WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$staffId, $appointmentDate, $instructions, $id]);
    }

    public function updateConsultation($id, $data) {
        $sql = "UPDATE consultations SET 
                status = ?, 
                assigned_to = ?, 
                appointment_date = ?, 
                instructions = ?, 
                admin_notes = ?,
                updated_at = CURRENT_TIMESTAMP 
                WHERE id = ?";
        
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            $data['status'],
            $data['assigned_to'],
            $data['appointment_date'],
            $data['instructions'],
            $data['admin_notes'],
            $id
        ]);
    }

    public function delete($id) {
        $sql = "DELETE FROM consultations WHERE id = ?";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function getStaffMembers() {
        $sql = "SELECT u.id, u.username, u.role, s.full_name, s.department, s.specialization 
                FROM users u 
                LEFT JOIN staff s ON u.id = s.user_id 
                WHERE u.role IN ('doctor', 'nurse', 'therapist', 'pharmacist', 'lab_technician')
                AND u.status = 'active' 
                ORDER BY s.full_name";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getStats() {
        $sql = "SELECT 
                COUNT(*) as total,
                SUM(CASE WHEN DATE(submitted_at) = CURDATE() THEN 1 ELSE 0 END) as today,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending,
                SUM(CASE WHEN status = 'contacted' THEN 1 ELSE 0 END) as contacted,
                SUM(CASE WHEN status = 'scheduled' THEN 1 ELSE 0 END) as scheduled,
                SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
                SUM(CASE WHEN assigned_to IS NOT NULL THEN 1 ELSE 0 END) as assigned
                FROM consultations";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
