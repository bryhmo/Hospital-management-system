<?php
class Notification
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // ✅ Create a new notification with related entity support
    public function create($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO notifications (user_id, message, type, related_type, related_id, status)
            VALUES (:user_id, :message, :type, :related_type, :related_id, :status)
        ");
        
        return $stmt->execute([
            ':user_id' => $data['user_id'],
            ':message' => $data['message'],
            ':type' => $data['type'] ?? 'info',
            ':related_type' => $data['related_type'] ?? null,
            ':related_id' => $data['related_id'] ?? null,
            ':status' => $data['status'] ?? 'unread'
        ]);
    }

    // ✅ Create notifications for multiple users
    public function createForUsers($userIds, $data)
    {
        foreach ($userIds as $userId) {
            $this->create(array_merge($data, ['user_id' => $userId]));
        }
        return true;
    }

    // ✅ Get notifications for a user with related entity data
    public function forUser($userId, $limit = 10, $offset = 0)
    {
        $stmt = $this->pdo->prepare("
            SELECT 
                id,
                user_id,
                message,
                type,
                related_type,
                related_id,
                status,
                DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:%s') as created_at,
                DATE_FORMAT(updated_at, '%Y-%m-%d %H:%i:%s') as updated_at
            FROM notifications 
            WHERE user_id = :user_id 
            ORDER BY created_at DESC 
            LIMIT :limit OFFSET :offset
        ");
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        
        $notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Ensure consistent data structure
        foreach ($notifications as &$notification) {
            $notification['status'] = $notification['status'] ?? 'unread';
            $notification['type'] = $notification['type'] ?? 'info';
        }
        
        return $notifications;
    }

    // ✅ Find notification by ID with full details
    public function find($id)
    {
        $stmt = $this->pdo->prepare("
            SELECT 
                id,
                user_id,
                message,
                type,
                related_type,
                related_id,
                status,
                DATE_FORMAT(created_at, '%Y-%m-%d %H:%i:%s') as created_at,
                DATE_FORMAT(updated_at, '%Y-%m-%d %H:%i:%s') as updated_at
            FROM notifications 
            WHERE id = :id 
            LIMIT 1
        ");
        $stmt->execute([':id' => $id]);
        $notification = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($notification) {
            // Ensure consistent values
            $notification['status'] = $notification['status'] ?? 'unread';
            $notification['type'] = $notification['type'] ?? 'info';
        }
        
        return $notification;
    }

    // ✅ Get total count of notifications for a user
    public function getTotalCount($userId)
    {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM notifications 
            WHERE user_id = :user_id
        ");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchColumn();
    }

    // ✅ Mark notification as read
    public function markAsRead($id)
    {
        $stmt = $this->pdo->prepare("
            UPDATE notifications 
            SET status = 'read', updated_at = NOW() 
            WHERE id = :id
        ");
        return $stmt->execute([':id' => $id]);
    }

    // ✅ Mark all notifications as read for a user
    public function markAllAsRead($userId)
    {
        $stmt = $this->pdo->prepare("
            UPDATE notifications 
            SET status = 'read', updated_at = NOW() 
            WHERE user_id = :user_id AND status = 'unread'
        ");
        return $stmt->execute([':user_id' => $userId]);
    }

    // ✅ Get unread notification count for a user
    public function getUnreadCount($userId)
    {
        $stmt = $this->pdo->prepare("
            SELECT COUNT(*) FROM notifications 
            WHERE user_id = :user_id AND status = 'unread'
        ");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetchColumn();
    }

    // ✅ Get notifications by related entity
    public function getByRelatedEntity($userId, $relatedType, $relatedId, $limit = 10)
    {
        $stmt = $this->pdo->prepare("
            SELECT * FROM notifications 
            WHERE user_id = :user_id 
            AND related_type = :related_type 
            AND related_id = :related_id 
            ORDER BY created_at DESC 
            LIMIT :limit
        ");
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':related_type', $relatedType, PDO::PARAM_STR);
        $stmt->bindValue(':related_id', $relatedId, PDO::PARAM_INT);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Get notification statistics for a user
    public function getStatistics($userId)
    {
        $stmt = $this->pdo->prepare("
            SELECT 
                COUNT(*) as total,
                COUNT(CASE WHEN status = 'unread' THEN 1 END) as unread,
                COUNT(CASE WHEN type = 'info' THEN 1 END) as info_count,
                COUNT(CASE WHEN type = 'success' THEN 1 END) as success_count,
                COUNT(CASE WHEN type = 'warning' THEN 1 END) as warning_count,
                COUNT(CASE WHEN type = 'error' THEN 1 END) as error_count,
                COUNT(CASE WHEN related_type IS NOT NULL THEN 1 END) as with_related_entity
            FROM notifications 
            WHERE user_id = :user_id
        ");
        $stmt->execute([':user_id' => $userId]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ✅ Delete notification
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM notifications WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // ✅ Clean up old notifications
    public function cleanupOldNotifications($userId, $keepCount = 1000)
    {
        $stmt = $this->pdo->prepare("
            DELETE FROM notifications 
            WHERE user_id = :user_id AND id NOT IN (
                SELECT id FROM (
                    SELECT id FROM notifications 
                    WHERE user_id = :user_id 
                    ORDER BY created_at DESC 
                    LIMIT :keep_count
                ) AS recent_notifications
            )
        ");
        return $stmt->execute([
            ':user_id' => $userId,
            ':keep_count' => $keepCount
        ]);
    }

    // ✅ Get notifications with pagination
    public function getPaginated($userId, $page = 1, $perPage = 10)
    {
        $offset = ($page - 1) * $perPage;
        
        $notifications = $this->forUser($userId, $perPage, $offset);
        $total = $this->getTotalCount($userId);
        
        return [
            'data' => $notifications,
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'total_pages' => ceil($total / $perPage)
        ];
    }
}
?>