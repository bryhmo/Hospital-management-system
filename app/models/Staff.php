<?php
// app/models/Staff.php

class Staff
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Create staff profile for an existing user
    public function create($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO staff (
                user_id, full_name, department, specialization, 
                qualification, contact, linkedin_url, twitter_url, 
                facebook_url, instagram_url
            ) VALUES (
                :user_id, :full_name, :department, :specialization, 
                :qualification, :contact, :linkedin_url, :twitter_url, 
                :facebook_url, :instagram_url
            )
        ");

        return $stmt->execute([
            ':user_id' => $data['user_id'],
            ':full_name' => $data['full_name'],
            ':department' => $data['department'],
            ':specialization' => $data['specialization'],
            ':qualification' => $data['qualification'],
            ':contact' => $data['contact'],
            ':linkedin_url' => $data['linkedin_url'] ?? null,
            ':twitter_url' => $data['twitter_url'] ?? null,
            ':facebook_url' => $data['facebook_url'] ?? null,
            ':instagram_url' => $data['instagram_url'] ?? null
        ]);
    }

    // Update staff record
    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("
            UPDATE staff SET 
                full_name = :full_name,
                department = :department,
                specialization = :specialization,
                qualification = :qualification,
                contact = :contact,
                linkedin_url = :linkedin_url,
                twitter_url = :twitter_url,
                facebook_url = :facebook_url,
                instagram_url = :instagram_url
            WHERE id = :id
        ");

        return $stmt->execute([
            ':full_name' => $data['full_name'],
            ':department' => $data['department'],
            ':specialization' => $data['specialization'],
            ':qualification' => $data['qualification'],
            ':contact' => $data['contact'],
            ':linkedin_url' => $data['linkedin_url'] ?? null,
            ':twitter_url' => $data['twitter_url'] ?? null,
            ':facebook_url' => $data['facebook_url'] ?? null,
            ':instagram_url' => $data['instagram_url'] ?? null,
            ':id' => $id
        ]);
    }

    // Retrieve all staff with user info
    public function all()
    {
        $stmt = $this->pdo->prepare("
            SELECT s.id, s.full_name, s.department, s.specialization, s.qualification, s.contact,
                   s.linkedin_url, s.twitter_url, s.facebook_url, s.instagram_url,
                   u.username, u.email, u.phone, u.role, u.status
            FROM staff s
            LEFT JOIN users u ON s.user_id = u.id
            ORDER BY s.full_name ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    // Retrieve a single staff record
    public function find($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT s.*, u.username, u.email, u.phone, u.role, u.status
            FROM staff s
            LEFT JOIN users u ON s.user_id = u.id
            WHERE s.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    // Get random staff for homepage display
    public function getRandomStaff($limit = 4)
    {
        $stmt = $this->pdo->prepare("
            SELECT s.full_name, s.department, s.specialization, s.qualification, s.contact,
                   s.linkedin_url, s.twitter_url, s.facebook_url, s.instagram_url
            FROM staff s
            INNER JOIN users u ON s.user_id = u.id
            WHERE u.status = 'active'
            ORDER BY RAND()
            LIMIT :limit
        ");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Delete staff (and optionally their user)
    public function delete($id)
    {
        $staff = $this->find($id);

        if ($staff && !empty($staff['user_id'])) {
            $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = :user_id");
            $stmt->execute([':user_id' => $staff['user_id']]);
        }

        $stmt = $this->pdo->prepare("DELETE FROM staff WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // Get all users (non-patients) who do not yet have a staff profile
    public function getUnassignedStaffUsers()
    {
        $stmt = $this->pdo->prepare("
            SELECT u.id, u.username, u.email, u.role
            FROM users u
            LEFT JOIN staff s ON u.id = s.user_id
            WHERE u.role != 'patient' AND s.id IS NULL
            ORDER BY u.username ASC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC) ?: [];
    }

    public function forUser($userId)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM staff WHERE user_id = :user_id LIMIT 1");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function paginate($page = 1, $perPage = 10)
    {
        $offset = ($page - 1) * $perPage;

        // Fetch paginated staff
        $stmt = $this->pdo->prepare("
            SELECT s.id, s.full_name, s.department, s.specialization, s.qualification, s.contact,
                   s.linkedin_url, s.twitter_url, s.facebook_url, s.instagram_url,
                   u.username, u.email, u.phone, u.role, u.status
            FROM staff s
            LEFT JOIN users u ON s.user_id = u.id
            ORDER BY s.full_name ASC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Get total count
        $countStmt = $this->pdo->prepare("SELECT COUNT(*) FROM staff");
        $countStmt->execute();
        $total = (int)$countStmt->fetchColumn();

        return [
            'data' => $data,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'lastPage' => ceil($total / $perPage)
        ];
    }

    /** Get all appointments for this staff */
    public function getAppointments($staffId)
    {
        $stmt = $this->pdo->prepare("
            SELECT a.*, p.full_name AS patient_name
            FROM appointments a
            LEFT JOIN patients p ON a.patient_id = p.id
            WHERE a.staff_id = :id
            ORDER BY a.appointment_date DESC
        ");
        $stmt->execute([':id' => $staffId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Get treatment plans assigned by this staff */
    public function getTreatmentPlans($staffId)
    {
        $stmt = $this->pdo->prepare("
            SELECT t.*, p.full_name AS patient_name
            FROM treatment_plans t
            LEFT JOIN patients p ON t.patient_id = p.id
            WHERE t.assigned_by = :id
            ORDER BY t.created_at DESC
        ");
        $stmt->execute([':id' => $staffId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Get rehabilitation sessions handled by this staff (as therapist) */
    public function getRehabSessions($staffId)
    {
        $stmt = $this->pdo->prepare("
            SELECT r.*, p.full_name AS patient_name
            FROM rehabilitation_sessions r
            LEFT JOIN patients p ON r.patient_id = p.id
            WHERE r.therapist_id = :id
            ORDER BY r.session_date DESC
        ");
        $stmt->execute([':id' => $staffId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Get assessments done by this staff */
    public function getAssessments($staffId)
    {
        $stmt = $this->pdo->prepare("
            SELECT a.*, p.full_name AS patient_name
            FROM assessments a
            LEFT JOIN patients p ON a.patient_id = p.id
            WHERE a.staff_id = :id
            ORDER BY a.assessed_on DESC
        ");
        $stmt->execute([':id' => $staffId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Get prescriptions created by this staff */
    public function getPrescriptions($staffId)
    {
        $stmt = $this->pdo->prepare("
            SELECT pr.*, p.full_name AS patient_name
            FROM prescriptions pr
            LEFT JOIN patients p ON pr.patient_id = p.id
            WHERE pr.staff_id = :id
            ORDER BY pr.created_at DESC
        ");
        $stmt->execute([':id' => $staffId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Get lab tests requested by this staff */
    public function getLabTests($staffId)
    {
        $stmt = $this->pdo->prepare("
            SELECT l.*, p.full_name AS patient_name
            FROM lab_tests l
            LEFT JOIN patients p ON l.patient_id = p.id
            WHERE l.requested_by = :id
            ORDER BY l.created_at DESC
        ");
        $stmt->execute([':id' => $staffId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** Get care teams the staff is part of */
    public function getCareTeams($staffId)
    {
        $stmt = $this->pdo->prepare("
            SELECT cts.role_in_team, ct.team_name, ct.description
            FROM care_team_staff cts
            LEFT JOIN care_teams ct ON ct.id = cts.care_team_id
            WHERE cts.staff_id = :id
            ORDER BY ct.created_at DESC
        ");
        $stmt->execute([':id' => $staffId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get user by staff ID
    public function getUserByStaffId($staffId)
    {
        $stmt = $this->pdo->prepare("
            SELECT u.id as user_id, u.email, u.role 
            FROM staff s 
            JOIN users u ON s.user_id = u.id 
            WHERE s.id = :staff_id
        ");
        $stmt->execute([':staff_id' => $staffId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
