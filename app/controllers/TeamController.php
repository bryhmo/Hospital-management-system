<?php

class TeamController {
    private PDO $db;

    public function __construct(PDO $database) {
        $this->db = $database;
    }

    public function getRandomStaff() {
        try {
            $query = "
                SELECT s.full_name, s.department, s.specialization, s.qualification, s.contact,
                       s.linkedin_url, s.twitter_url, s.facebook_url, s.instagram_url
                FROM staff s
                INNER JOIN users u ON s.user_id = u.id
                WHERE u.status = 'active'
                ORDER BY RAND()
                LIMIT 4
            ";

            $stmt = $this->db->prepare($query);
            $stmt->execute();

            $staffMembers = $stmt->fetchAll(PDO::FETCH_ASSOC);

            header('Content-Type: application/json');
            echo json_encode($staffMembers);
            exit;

        } catch (PDOException $e) {
            error_log("TeamController DB Error: " . $e->getMessage());

            header('Content-Type: application/json');
            echo json_encode([]);
            exit;
        }
    }
}

// Handle request
if (isset($_GET['action']) && $_GET['action'] === 'getRandomStaff') {

    require_once __DIR__ . '/../config/database.php'; // loads $pdo

    if (!isset($pdo)) {
        die("Database connection not found.");
    }

    $teamController = new TeamController($pdo);
    $teamController->getRandomStaff();
}
?>