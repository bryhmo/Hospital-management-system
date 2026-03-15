<?php
class User
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // ✅ Find user by ID
    public function find($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT * FROM users 
            WHERE id = :id 
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ✅ Get all users
    public function all()
    {
        $stmt = $this->pdo->prepare("
            SELECT u.*, 
                   p.full_name as patient_name,
                   s.full_name as staff_name,
                   s.department as staff_department
            FROM users u
            LEFT JOIN patients p ON u.id = p.user_id
            LEFT JOIN staff s ON u.id = s.user_id
            ORDER BY u.created_at DESC
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Create new user
    public function create($username, $email, $phone, $password, $role)
    {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        $stmt = $this->pdo->prepare("
            INSERT INTO users (username, email, phone, password, role, status) 
            VALUES (:username, :email, :phone, :password, :role, 'active')
        ");
        
        return $stmt->execute([
            ':username' => $username,
            ':email' => $email,
            ':phone' => $phone,
            ':password' => $hashedPassword,
            ':role' => $role
        ]);
    }

    // ✅ Update user
    public function update($id, $username, $email, $phone, $role, $status)
    {
        $stmt = $this->pdo->prepare("
            UPDATE users 
            SET username = :username, 
                email = :email, 
                phone = :phone, 
                role = :role, 
                status = :status,
                updated_at = NOW()
            WHERE id = :id
        ");
        
        return $stmt->execute([
            ':id' => $id,
            ':username' => $username,
            ':email' => $email,
            ':phone' => $phone,
            ':role' => $role,
            ':status' => $status
        ]);
    }

    // ✅ Update user status
    public function updateStatus($id, $status)
    {
        $stmt = $this->pdo->prepare("
            UPDATE users 
            SET status = :status, 
                updated_at = NOW() 
            WHERE id = :id
        ");
        return $stmt->execute([
            ':id' => $id,
            ':status' => $status
        ]);
    }

    // ✅ Delete user
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // ✅ Update staff profile
    public function updateStaffProfile($user_id, $data)
    {
        // Check if staff profile exists
        $checkStmt = $this->pdo->prepare("SELECT id FROM staff WHERE user_id = :user_id");
        $checkStmt->execute([':user_id' => $user_id]);
        $exists = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if ($exists) {
            // Update existing staff profile
            $stmt = $this->pdo->prepare("
                UPDATE staff 
                SET full_name = :full_name,
                    department = :department,
                    specialization = :specialization,
                    qualification = :qualification,
                    contact = :contact
                WHERE user_id = :user_id
            ");
        } else {
            // Create new staff profile
            $stmt = $this->pdo->prepare("
                INSERT INTO staff (user_id, full_name, department, specialization, qualification, contact)
                VALUES (:user_id, :full_name, :department, :specialization, :qualification, :contact)
            ");
        }

        return $stmt->execute([
            ':user_id' => $user_id,
            ':full_name' => $data['full_name'] ?? '',
            ':department' => $data['department'] ?? '',
            ':specialization' => $data['specialization'] ?? '',
            ':qualification' => $data['qualification'] ?? '',
            ':contact' => $data['contact'] ?? ''
        ]);
    }

    // ✅ Update patient profile
    public function updatePatientProfile($user_id, $data)
    {
        // Check if patient profile exists
        $checkStmt = $this->pdo->prepare("SELECT id FROM patients WHERE user_id = :user_id");
        $checkStmt->execute([':user_id' => $user_id]);
        $exists = $checkStmt->fetch(PDO::FETCH_ASSOC);

        if ($exists) {
            // Update existing patient profile
            $stmt = $this->pdo->prepare("
                UPDATE patients 
                SET full_name = :full_name,
                    gender = :gender,
                    dob = :dob,
                    address = :address,
                    emergency_contact = :emergency_contact,
                    diagnosis = :diagnosis,
                    admission_date = :admission_date,
                    discharge_date = :discharge_date,
                    patient_status = :patient_status
                WHERE user_id = :user_id
            ");
        } else {
            // Create new patient profile
            $stmt = $this->pdo->prepare("
                INSERT INTO patients (user_id, full_name, gender, dob, address, emergency_contact, 
                                    diagnosis, admission_date, discharge_date, patient_status)
                VALUES (:user_id, :full_name, :gender, :dob, :address, :emergency_contact, 
                        :diagnosis, :admission_date, :discharge_date, :patient_status)
            ");
        }

        return $stmt->execute([
            ':user_id' => $user_id,
            ':full_name' => $data['full_name'] ?? '',
            ':gender' => $data['gender'] ?? '',
            ':dob' => $data['dob'] ?? null,
            ':address' => $data['address'] ?? '',
            ':emergency_contact' => $data['emergency_contact'] ?? '',
            ':diagnosis' => $data['diagnosis'] ?? '',
            ':admission_date' => $data['admission_date'] ?? null,
            ':discharge_date' => $data['discharge_date'] ?? null,
            ':patient_status' => $data['patient_status'] ?? 'active'
        ]);
    }

    // ✅ Find user by email
    public function findByEmail($email)
    {
        $stmt = $this->pdo->prepare("
            SELECT * FROM users 
            WHERE email = :email 
            LIMIT 1
        ");
        $stmt->execute([':email' => $email]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ✅ Find user by username
    public function findByUsername($username)
    {
        $stmt = $this->pdo->prepare("
            SELECT * FROM users 
            WHERE username = :username 
            LIMIT 1
        ");
        $stmt->execute([':username' => $username]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ✅ Get users by role
    public function getByRole($role)
    {
        $stmt = $this->pdo->prepare("
            SELECT * FROM users 
            WHERE role = :role 
            ORDER BY username
        ");
        $stmt->execute([':role' => $role]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Get active users
    public function getActiveUsers()
    {
        $stmt = $this->pdo->prepare("
            SELECT * FROM users 
            WHERE status = 'active' 
            ORDER BY username
        ");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Get user count by role
    public function getCountByRole($role)
    {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) as count 
            FROM users 
            WHERE role = :role
        ");
        $stmt->execute([':role' => $role]);
        return $stmt->fetch(PDO::FETCH_ASSOC)['count'];
    }

    // ✅ Verify user password
    public function verifyPassword($password, $hashedPassword)
    {
        return password_verify($password, $hashedPassword);
    }

    // ✅ Update user password
    public function updatePassword($id, $newPassword)
    {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        
        $stmt = $this->pdo->prepare("
            UPDATE users 
            SET password = :password, 
                updated_at = NOW() 
            WHERE id = :id
        ");
        return $stmt->execute([
            ':id' => $id,
            ':password' => $hashedPassword
        ]);
    }

    // ✅ Get user with profile data
    public function getUserWithProfile($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT u.*, 
                   p.full_name as patient_name,
                   p.gender as patient_gender,
                   p.dob as patient_dob,
                   p.address as patient_address,
                   p.emergency_contact,
                   p.diagnosis,
                   p.admission_date,
                   p.discharge_date,
                   p.patient_status,
                   s.full_name as staff_name,
                   s.department as staff_department,
                   s.specialization as staff_specialization,
                   s.qualification as staff_qualification,
                   s.contact as staff_contact
            FROM users u
            LEFT JOIN patients p ON u.id = p.user_id
            LEFT JOIN staff s ON u.id = s.user_id
            WHERE u.id = :id
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ✅ Search users
    public function search($query)
    {
        $searchTerm = "%$query%";
        $stmt = $this->pdo->prepare("
            SELECT u.*, 
                   COALESCE(p.full_name, s.full_name) as display_name
            FROM users u
            LEFT JOIN patients p ON u.id = p.user_id
            LEFT JOIN staff s ON u.id = s.user_id
            WHERE u.username LIKE :query 
               OR u.email LIKE :query 
               OR p.full_name LIKE :query 
               OR s.full_name LIKE :query
            ORDER BY u.username
        ");
        $stmt->execute([':query' => $searchTerm]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Get user statistics
    public function getStatistics()
    {
        $stmt = $this->pdo->prepare("
            SELECT 
                COUNT(*) as total_users,
                COUNT(CASE WHEN status = 'active' THEN 1 END) as active_users,
                COUNT(CASE WHEN status = 'inactive' THEN 1 END) as inactive_users,
                COUNT(CASE WHEN role = 'admin' THEN 1 END) as admin_count,
                COUNT(CASE WHEN role = 'doctor' THEN 1 END) as doctor_count,
                COUNT(CASE WHEN role = 'nurse' THEN 1 END) as nurse_count,
                COUNT(CASE WHEN role = 'patient' THEN 1 END) as patient_count,
                COUNT(CASE WHEN role = 'therapist' THEN 1 END) as therapist_count,
                COUNT(CASE WHEN role = 'pharmacist' THEN 1 END) as pharmacist_count
            FROM users
        ");
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Add these methods to your existing User class

// ✅ Save reset token
public function saveResetToken($user_id, $token, $expiry)
{
    $stmt = $this->pdo->prepare("
        UPDATE users 
        SET reset_token = :token, 
            reset_token_expiry = :expiry 
        WHERE id = :user_id
    ");
    return $stmt->execute([
        ':user_id' => $user_id,
        ':token' => $token,
        ':expiry' => $expiry
    ]);
}

// ✅ Find user by reset token
public function findByResetToken($token)
{
    $stmt = $this->pdo->prepare("
        SELECT * FROM users 
        WHERE reset_token = :token 
        LIMIT 1
    ");
    $stmt->execute([':token' => $token]);
    return $stmt->fetch(PDO::FETCH_ASSOC);
}

// ✅ Clear reset token
public function clearResetToken($user_id)
{
    $stmt = $this->pdo->prepare("
        UPDATE users 
        SET reset_token = NULL, 
            reset_token_expiry = NULL 
        WHERE id = :user_id
    ");
    return $stmt->execute([':user_id' => $user_id]);
}

// ✅ Clean expired tokens (can be run via cron job)
public function cleanExpiredTokens()
{
    $stmt = $this->pdo->prepare("
        UPDATE users 
        SET reset_token = NULL, 
            reset_token_expiry = NULL 
        WHERE reset_token_expiry < NOW()
    ");
    return $stmt->execute();
}
}
