<?php
class ProfileModel
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Retrieve all relevant profile data for a user (by role)
     */
    public function getProfileData($userId, $role)
    {
        if (!$userId) return [];

        $data = [];

        // -------------------------------
        // 1. Base user info
        // -------------------------------
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->execute([':id' => $userId]);
        $data['user'] = $stmt->fetch(PDO::FETCH_ASSOC);

        // -------------------------------
        // 2. Role-specific profile (patient or staff)
        // -------------------------------
        if ($role === 'patient') {
            $stmt = $this->pdo->prepare("SELECT * FROM patients WHERE user_id = :uid LIMIT 1");
            $stmt->execute([':uid' => $userId]);
            $data['patient'] = $stmt->fetch(PDO::FETCH_ASSOC);
        } else {
            $stmt = $this->pdo->prepare("SELECT * FROM staff WHERE user_id = :uid LIMIT 1");
            $stmt->execute([':uid' => $userId]);
            $data['staff'] = $stmt->fetch(PDO::FETCH_ASSOC);
        }

        // -------------------------------
        // 3. Load related data based on role
        // -------------------------------
        switch ($role) {
            // --------------------------------
            // PATIENT DASHBOARD
            // --------------------------------
            case 'patient':
                $pid = $data['patient']['id'] ?? 0;

                $data['appointments'] = $this->fetchSafe("
                    SELECT a.*, s.full_name AS staff_name 
                    FROM appointments a 
                    LEFT JOIN staff s ON a.staff_id = s.id
                    WHERE a.patient_id = ?
                    ORDER BY a.appointment_date DESC
                ", [$pid]);

                $data['treatment_plans'] = $this->fetchSafe("
                    SELECT * FROM treatment_plans WHERE patient_id = ?
                ", [$pid]);

                $data['rehab_sessions'] = $this->fetchSafe("
                    SELECT * FROM rehabilitation_sessions WHERE patient_id = ?
                ", [$pid]);

                $data['bills'] = $this->fetchSafe("
                    SELECT * FROM bills WHERE patient_id = ?
                ", [$pid]);

                $data['notifications'] = $this->fetchSafe("
                    SELECT * FROM notifications WHERE user_id = ?
                    ORDER BY created_at DESC LIMIT 10
                ", [$userId]);

                $data['audit_logs'] = $this->fetchSafe("
                    SELECT * FROM audit_logs WHERE user_id = ?
                    ORDER BY timestamp DESC LIMIT 20
                ", [$userId]);
                break;

            // --------------------------------
            // STAFF DASHBOARD (default)
            // --------------------------------
            default:
                $sid = $data['staff']['id'] ?? 0;

                // Appointments handled by staff
                $data['appointments'] = $this->fetchSafe("
                    SELECT a.*, p.full_name AS patient_name 
                    FROM appointments a 
                    LEFT JOIN patients p ON a.patient_id = p.id
                    WHERE a.staff_id = ?
                    ORDER BY a.appointment_date DESC
                ", [$sid]);

                // Treatment plans assigned by this staff
                $data['treatment_plans'] = $this->fetchSafe("
                    SELECT tp.*, p.full_name AS patient_name 
                    FROM treatment_plans tp
                    LEFT JOIN patients p ON tp.patient_id = p.id
                    WHERE tp.assigned_by = ?
                ", [$sid]);

                // Care teams involved
                $data['care_teams'] = $this->fetchSafe("
                    SELECT ct.team_name, cts.role_in_team, ct.description, cts.joined_on
                    FROM care_team_staff cts
                    JOIN care_teams ct ON cts.care_team_id = ct.id
                    WHERE cts.staff_id = ?
                ", [$sid]);

                // Assessments done by staff
                $data['assessments'] = $this->fetchSafe("
                    SELECT a.*, p.full_name AS patient_name 
                    FROM assessments a 
                    LEFT JOIN patients p ON a.patient_id = p.id
                    WHERE a.staff_id = ?
                ", [$sid]);

                // Pharmacist view
                if ($role === 'pharmacist') {
                    $data['inventory'] = $this->fetchSafe("
                        SELECT * FROM pharmacy_inventory ORDER BY expiry_date ASC
                    ");
                }

                // Lab technician view
                if ($role === 'lab_technician') {
                    $data['lab_tests'] = $this->fetchSafe("
                        SELECT lt.*, p.full_name AS patient_name
                        FROM lab_tests lt
                        LEFT JOIN patients p ON lt.patient_id = p.id
                        WHERE lt.requested_by = ?
                    ", [$sid]);
                }

                // Accountant view
                if ($role === 'accountant') {
                    $data['bills'] = $this->fetchSafe("
                        SELECT b.*, p.full_name AS patient_name 
                        FROM bills b 
                        JOIN patients p ON b.patient_id = p.id
                    ");
                }

                // Common: notifications & logs
                $data['notifications'] = $this->fetchSafe("
                    SELECT * FROM notifications WHERE user_id = ?
                    ORDER BY created_at DESC LIMIT 10
                ", [$userId]);

                $data['audit_logs'] = $this->fetchSafe("
                    SELECT * FROM audit_logs WHERE user_id = ?
                    ORDER BY timestamp DESC LIMIT 20
                ", [$userId]);

                break;
        }

        return $data;
    }

    /**
     * Safe fetch helper (prepared statements)
     */
    private function fetchSafe($sql, $params = [])
    {
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
