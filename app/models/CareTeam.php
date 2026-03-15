<?php
class CareTeam
{
    private $pdo;
    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function create($data)
    {
        $stmt = $this->pdo->prepare("INSERT INTO care_teams (team_name, description) VALUES (:team_name, :description)");
        $stmt->execute([
            ':team_name' => $data['team_name'],
            ':description' => $data['description'] ?? null
        ]);
        return $this->pdo->lastInsertId();
    }

    public function update($id, $data)
    {
        $stmt = $this->pdo->prepare("UPDATE care_teams SET team_name = :team_name, description = :description WHERE id = :id");
        return $stmt->execute([
            ':id' => $id,
            ':team_name' => $data['team_name'],
            ':description' => $data['description'] ?? null
        ]);
    }

    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM care_teams WHERE id = ?");
        return $stmt->execute([$id]);
    }

    public function all()
    {
        $stmt = $this->pdo->query("
        SELECT 
            ct.id AS care_team_id,
            ct.team_name,
            ct.description,
            COUNT(DISTINCT ctp.patient_id) AS total_patients,
            COUNT(DISTINCT cts.staff_id) AS total_staff
        FROM care_teams ct
        LEFT JOIN care_team_patients ctp ON ct.id = ctp.care_team_id
        LEFT JOIN care_team_staff cts ON ct.id = cts.care_team_id
        GROUP BY ct.id, ct.team_name, ct.description
        ORDER BY ct.team_name ASC
    ");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM care_teams WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getByStaff($staffId)
    {
        $stmt = $this->pdo->prepare("
        SELECT 
            ct.id AS care_team_id,
            ct.team_name,
            ct.description,
            COUNT(DISTINCT ctp.patient_id) AS total_patients,
            COUNT(DISTINCT cts.staff_id) AS total_staff
        FROM care_teams ct
        LEFT JOIN care_team_patients ctp ON ct.id = ctp.care_team_id
        LEFT JOIN care_team_staff cts ON ct.id = cts.care_team_id
        WHERE ct.id IN (
            SELECT care_team_id FROM care_team_staff WHERE staff_id = :staffId
        )
        GROUP BY ct.id, ct.team_name, ct.description
        ORDER BY ct.team_name ASC
    ");
        $stmt->execute([':staffId' => $staffId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Paginated Care Teams **/
    public function getPaginated($limit, $offset)
    {
        $stmt = $this->pdo->prepare("
        SELECT 
            ct.id AS care_team_id,
            ct.team_name,
            ct.description,
            COUNT(DISTINCT ctp.patient_id) AS total_patients,
            COUNT(DISTINCT cts.staff_id) AS total_staff
        FROM care_teams ct
        LEFT JOIN care_team_patients ctp ON ct.id = ctp.care_team_id
        LEFT JOIN care_team_staff cts ON ct.id = cts.care_team_id
        GROUP BY ct.id, ct.team_name, ct.description
        ORDER BY ct.team_name ASC
        LIMIT :limit OFFSET :offset
    ");
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Count total teams
        $countStmt = $this->pdo->query("SELECT COUNT(*) FROM care_teams");
        $total = $countStmt->fetchColumn();

        return ['data' => $data, 'total' => $total];
    }
}
