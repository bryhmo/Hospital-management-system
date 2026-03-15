<?php
require_once __DIR__ . '/../config/database.php';

class AuditLog {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Record a new log
    public function log($userId, $action, $entity, $entityId = null) {
        $stmt = $this->pdo->prepare("
            INSERT INTO audit_logs (user_id, action, entity, entity_id)
            VALUES (?, ?, ?, ?)
        ");
        $stmt->execute([$userId, $action, $entity, $entityId]);
    }

    // Get paginated logs
    public function paginate($page = 1, $perPage = 50) {
        $offset = ($page - 1) * $perPage;

        // Fetch paginated logs
        $stmt = $this->pdo->prepare("
            SELECT al.*, u.username 
            FROM audit_logs al 
            LEFT JOIN users u ON al.user_id = u.id
            ORDER BY al.timestamp DESC
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Total count
        $countStmt = $this->pdo->prepare("SELECT COUNT(*) FROM audit_logs");
        $countStmt->execute();
        $total = (int)$countStmt->fetchColumn();

        return [
            'data' => $logs,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'lastPage' => ceil($total / $perPage)
        ];
    }
}
