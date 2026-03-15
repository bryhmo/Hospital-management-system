<?php
class CareTeamPatients {
    private $pdo;
    public function __construct($pdo) { $this->pdo = $pdo; }

    public function addPatients($team_id, $patient_ids) {
        $stmt = $this->pdo->prepare("INSERT IGNORE INTO care_team_patients (care_team_id, patient_id) VALUES (:team_id, :patient_id)");
        foreach ($patient_ids as $pid) {
            $stmt->execute([':team_id' => $team_id, ':patient_id' => $pid]);
        }
    }

    public function getPatientsByTeam($team_id) {
        $stmt = $this->pdo->prepare("
            SELECT p.* FROM care_team_patients ctp
            JOIN patients p ON ctp.patient_id = p.id
            WHERE ctp.care_team_id = ?
        ");
        $stmt->execute([$team_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deleteByTeam($team_id) {
        $stmt = $this->pdo->prepare("DELETE FROM care_team_patients WHERE care_team_id = ?");
        $stmt->execute([$team_id]);
    }
}
