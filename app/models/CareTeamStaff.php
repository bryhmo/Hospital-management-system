<?php
class CareTeamStaff
{
    private $pdo;
    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function addStaff($team_id, $staff_ids, $roles = [])
    {
        $stmt = $this->pdo->prepare("
        INSERT IGNORE INTO care_team_staff (care_team_id, staff_id, role_in_team)
        VALUES (:team_id, :staff_id, :role)
    ");
        foreach ($staff_ids as $sid) {
            $stmt->execute([
                ':team_id' => $team_id,
                ':staff_id' => $sid,
                ':role' => $roles[$sid] ?? null
            ]);
        }
    }

    public function getStaffByTeam($team_id)
    {
        $stmt = $this->pdo->prepare("
            SELECT s.*, cts.role_in_team, cts.joined_on
            FROM care_team_staff cts
            JOIN staff s ON cts.staff_id = s.id
            WHERE cts.care_team_id = ?
        ");
        $stmt->execute([$team_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteByTeam($team_id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM care_team_staff WHERE care_team_id = ?");
        $stmt->execute([$team_id]);
    }
}
