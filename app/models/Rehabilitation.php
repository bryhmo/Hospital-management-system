<?php
// app/models/Rehabilitation.php

class Rehabilitation
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /** ✅ Create new rehabilitation session **/
    public function create($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO rehabilitation_sessions
                (treatment_plan_id, patient_id, therapist_id, assistant_therapist_id, session_date, session_type, therapy_type, duration, notes, progress_score, attendance)
            VALUES
                (:treatment_plan_id, :patient_id, :therapist_id, :assistant_therapist_id, :session_date, :session_type, :therapy_type, :duration, :notes, :progress_score, :attendance)
        ");

        return $stmt->execute([
            ':treatment_plan_id' => !empty($data['treatment_plan_id']) ? $data['treatment_plan_id'] : null,
            ':patient_id'        => $data['patient_id'],
            ':therapist_id'      => !empty($data['therapist_id']) ? $data['therapist_id'] : null,
            ':assistant_therapist_id' => !empty($data['assistant_therapist_id']) ? $data['assistant_therapist_id'] : null,
            ':session_date'      => $data['session_date'],
            ':session_type'      => $data['session_type'] ?: 'individual',
            ':therapy_type'      => $data['therapy_type'] ?: 'general',
            ':duration'          => $data['duration'] ?: 60,
            ':notes'             => $data['notes'] ?: null,
            ':progress_score'    => $data['progress_score'] ?: 0,
            ':attendance'        => $data['attendance'] ?: 'present'
        ]);
    }

    /** ✅ Update rehabilitation session **/
    public function update($data)
    {
        $stmt = $this->pdo->prepare("
            UPDATE rehabilitation_sessions SET
                treatment_plan_id = :treatment_plan_id,
                patient_id        = :patient_id,
                therapist_id      = :therapist_id,
                assistant_therapist_id = :assistant_therapist_id,
                session_date      = :session_date,
                session_type      = :session_type,
                therapy_type      = :therapy_type,
                duration          = :duration,
                notes             = :notes,
                progress_score    = :progress_score,
                attendance        = :attendance
            WHERE id = :id
        ");

        return $stmt->execute([
            ':id'               => $data['id'],
            ':treatment_plan_id' => !empty($data['treatment_plan_id']) ? $data['treatment_plan_id'] : null,
            ':patient_id'       => $data['patient_id'],
            ':therapist_id'     => !empty($data['therapist_id']) ? $data['therapist_id'] : null,
            ':assistant_therapist_id' => !empty($data['assistant_therapist_id']) ? $data['assistant_therapist_id'] : null,
            ':session_date'     => $data['session_date'],
            ':session_type'     => $data['session_type'] ?: 'individual',
            ':therapy_type'     => $data['therapy_type'] ?: 'general',
            ':duration'         => $data['duration'] ?: 60,
            ':notes'            => $data['notes'] ?: null,
            ':progress_score'   => $data['progress_score'] ?: 0,
            ':attendance'       => $data['attendance'] ?: 'present'
        ]);
    }

    /** List all rehabilitation sessions **/
    public function all()
    {
        $stmt = $this->pdo->prepare("
            SELECT rs.*, 
                   p.full_name AS patient_name,
                   s.full_name AS therapist_name,
                   ast.full_name AS assistant_therapist_name
            FROM rehabilitation_sessions rs
            LEFT JOIN patients p ON rs.patient_id = p.id
            LEFT JOIN staff s ON rs.therapist_id = s.id
            LEFT JOIN staff ast ON rs.assistant_therapist_id = ast.id
            ORDER BY rs.session_date DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Get one session **/
    public function find($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT rs.*, 
                   p.full_name AS patient_name,
                   s.full_name AS therapist_name,
                   ast.full_name AS assistant_therapist_name
            FROM rehabilitation_sessions rs
            LEFT JOIN patients p ON rs.patient_id = p.id
            LEFT JOIN staff s ON rs.therapist_id = s.id
            LEFT JOIN staff ast ON rs.assistant_therapist_id = ast.id
            WHERE rs.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** Delete **/
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM rehabilitation_sessions WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    /** Get patients **/
    public function getPatients()
    {
        $stmt = $this->pdo->query("SELECT id, full_name FROM patients ORDER BY full_name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Get therapists linked in `staff` (therapist role users) **/
    public function getTherapists()
    {
        $stmt = $this->pdo->query("
            SELECT s.id, 
                   COALESCE(s.full_name, u.username) AS name
            FROM staff s
            INNER JOIN users u ON s.user_id = u.id
            WHERE u.role = 'therapist' 
              AND u.status = 'active'
            ORDER BY name ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Get nurses for assistant therapist role **/
    public function getNurses()
    {
        $stmt = $this->pdo->query("
            SELECT s.id, 
                   COALESCE(s.full_name, u.username) AS name
            FROM staff s
            INNER JOIN users u ON s.user_id = u.id
            WHERE u.role = 'nurse' 
              AND u.status = 'active'
            ORDER BY name ASC
        ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Treatment plans **/
    public function getTreatmentPlansByPatient($patientId)
    {
        $stmt = $this->pdo->prepare("
            SELECT id, plan_name 
            FROM treatment_plans 
            WHERE patient_id = :patient_id
            ORDER BY created_at DESC
        ");
        $stmt->execute([':patient_id' => $patientId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Get paginated rehabilitation sessions with optional search */
    public function paginate($page = 1, $perPage = 10, $search = '')
    {
        $offset = ($page - 1) * $perPage;

        $where = '';
        $params = [];

        if (!empty($search)) {
            $where = "WHERE p.full_name LIKE :search OR s.full_name LIKE :search OR ast.full_name LIKE :search OR rs.session_type LIKE :search";
            $params[':search'] = "%$search%";
        }

        // Sessions query
        $stmt = $this->pdo->prepare("
            SELECT rs.*, 
                   p.full_name AS patient_name,
                   s.full_name AS therapist_name,
                   ast.full_name AS assistant_therapist_name
            FROM rehabilitation_sessions rs
            LEFT JOIN patients p ON rs.patient_id = p.id
            LEFT JOIN staff s ON rs.therapist_id = s.id
            LEFT JOIN staff ast ON rs.assistant_therapist_id = ast.id
            $where
            ORDER BY rs.session_date DESC
            LIMIT :limit OFFSET :offset
        ");
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val);
        }
        $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Total count query
        $countStmt = $this->pdo->prepare("
            SELECT COUNT(*) 
            FROM rehabilitation_sessions rs
            LEFT JOIN patients p ON rs.patient_id = p.id
            LEFT JOIN staff s ON rs.therapist_id = s.id
            LEFT JOIN staff ast ON rs.assistant_therapist_id = ast.id
            $where
        ");
        $countStmt->execute($params);
        $total = $countStmt->fetchColumn();

        return [
            'data' => $sessions,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'lastPage' => ceil($total / $perPage)
        ];
    }

    // In /app/models/Rehabilitation.php - Add these methods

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

// ✅ Role-based paginated rehabilitation sessions
public function paginateByRole($page = 1, $perPage = 10, $search = '', $userRole = null, $staffId = null, $patientId = null)
{
    $offset = ($page - 1) * $perPage;

    $where = '';
    $params = [];

    // Role-based filtering
    if ($userRole === 'therapist' && $staffId) {
        // FIXED: Use different parameter names for therapist and assistant
        $where = "WHERE (rs.therapist_id = :therapist_id OR rs.assistant_therapist_id = :assistant_therapist_id)";
        $params[':therapist_id'] = $staffId;
        $params[':assistant_therapist_id'] = $staffId;
    } elseif ($userRole === 'nurse' && $staffId) {
        $where = "WHERE rs.assistant_therapist_id = :staff_id";
        $params[':staff_id'] = $staffId;
    } elseif ($userRole === 'patient' && $patientId) {
        $where = "WHERE rs.patient_id = :patient_id";
        $params[':patient_id'] = $patientId;
    } else {
        $where = "WHERE 1=1"; // Admin, doctor, etc. see all
    }

    // Add search filter if provided
    if (!empty($search)) {
        $where .= " AND (p.full_name LIKE :search OR s.full_name LIKE :search OR ast.full_name LIKE :search OR rs.session_type LIKE :search)";
        $params[':search'] = "%$search%";
    }

    // Sessions query
    $stmt = $this->pdo->prepare("
        SELECT rs.*, 
               p.full_name AS patient_name,
               s.full_name AS therapist_name,
               ast.full_name AS assistant_therapist_name
        FROM rehabilitation_sessions rs
        LEFT JOIN patients p ON rs.patient_id = p.id
        LEFT JOIN staff s ON rs.therapist_id = s.id
        LEFT JOIN staff ast ON rs.assistant_therapist_id = ast.id
        $where
        ORDER BY rs.session_date DESC, rs.created_at DESC
        LIMIT :limit OFFSET :offset
    ");
    
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
    $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
    $stmt->execute();
    $sessions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Total count query
    $countStmt = $this->pdo->prepare("
        SELECT COUNT(*) 
        FROM rehabilitation_sessions rs
        LEFT JOIN patients p ON rs.patient_id = p.id
        LEFT JOIN staff s ON rs.therapist_id = s.id
        LEFT JOIN staff ast ON rs.assistant_therapist_id = ast.id
        $where
    ");
    $countStmt->execute($params);
    $total = $countStmt->fetchColumn();

    return [
        'data' => $sessions,
        'total' => $total,
        'page' => $page,
        'perPage' => $perPage,
        'lastPage' => ceil($total / $perPage)
    ];
}

// ✅ Role-based session count for stats
public function countByRole($userRole = null, $staffId = null, $patientId = null)
{
    $where = '';
    $params = [];

    // Role-based filtering
    if ($userRole === 'therapist' && $staffId) {
        // FIXED: Use different parameter names
        $where = "WHERE (rs.therapist_id = :therapist_id OR rs.assistant_therapist_id = :assistant_therapist_id)";
        $params[':therapist_id'] = $staffId;
        $params[':assistant_therapist_id'] = $staffId;
    } elseif ($userRole === 'nurse' && $staffId) {
        $where = "WHERE rs.assistant_therapist_id = :staff_id";
        $params[':staff_id'] = $staffId;
    } elseif ($userRole === 'patient' && $patientId) {
        $where = "WHERE rs.patient_id = :patient_id";
        $params[':patient_id'] = $patientId;
    } else {
        $where = "WHERE 1=1"; // Admin, doctor, etc. see all
    }

    $stmt = $this->pdo->prepare("
        SELECT COUNT(*) 
        FROM rehabilitation_sessions rs
        $where
    ");
    $stmt->execute($params);
    return $stmt->fetchColumn();
}

// ✅ Get upcoming sessions for current user (for dashboard, etc.)
public function getUpcomingSessionsByRole($userRole, $staffId = null, $patientId = null, $limit = 5)
{
    $where = '';
    $params = [];

    // Role-based filtering
    if ($userRole === 'therapist' && $staffId) {
        // FIXED: Use different parameter names
        $where = "WHERE (rs.therapist_id = :therapist_id OR rs.assistant_therapist_id = :assistant_therapist_id)";
        $params[':therapist_id'] = $staffId;
        $params[':assistant_therapist_id'] = $staffId;
    } elseif ($userRole === 'nurse' && $staffId) {
        $where = "WHERE rs.assistant_therapist_id = :staff_id";
        $params[':staff_id'] = $staffId;
    } elseif ($userRole === 'patient' && $patientId) {
        $where = "WHERE rs.patient_id = :patient_id";
        $params[':patient_id'] = $patientId;
    } else {
        $where = "WHERE 1=1"; // Admin, doctor, etc. see all
    }

    $where .= " AND rs.session_date >= CURDATE()";

    $stmt = $this->pdo->prepare("
        SELECT rs.*, 
               p.full_name AS patient_name,
               s.full_name AS therapist_name,
               ast.full_name AS assistant_therapist_name
        FROM rehabilitation_sessions rs
        LEFT JOIN patients p ON rs.patient_id = p.id
        LEFT JOIN staff s ON rs.therapist_id = s.id
        LEFT JOIN staff ast ON rs.assistant_therapist_id = ast.id
        $where
        ORDER BY rs.session_date ASC, 
                 CASE rs.shift
                     WHEN 'morning' THEN 1
                     WHEN 'afternoon' THEN 2
                     WHEN 'evening' THEN 3
                 END ASC
        LIMIT :limit
    ");
    
    foreach ($params as $key => $val) {
        $stmt->bindValue($key, $val);
    }
    $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}
}