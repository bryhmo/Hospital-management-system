<?php
class PrescriptionItem {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    /** ✅ Create new prescription item */
    public function create($data) {
        $stmt = $this->pdo->prepare("
            INSERT INTO prescription_items (prescription_id, drug_id, dosage, duration)
            VALUES (:prescription_id, :drug_id, :dosage, :duration)
        ");
        return $stmt->execute($data);
    }

    /** ✅ Fetch all items for a given prescription */
    public function getByPrescription($prescription_id) {
        $stmt = $this->pdo->prepare("
            SELECT pi.*, d.drug_name 
            FROM prescription_items pi
            LEFT JOIN pharmacy_inventory d ON pi.drug_id = d.id
            WHERE pi.prescription_id = ?
        ");
        $stmt->execute([$prescription_id]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Fetch a single item */
    public function find($id) {
        $stmt = $this->pdo->prepare("
            SELECT pi.*, d.drug_name 
            FROM prescription_items pi
            LEFT JOIN pharmacy_inventory d ON pi.drug_id = d.id
            WHERE pi.id = ?
        ");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** ✅ Update item */
    public function update($data) {
        $stmt = $this->pdo->prepare("
            UPDATE prescription_items 
            SET drug_id = :drug_id, dosage = :dosage, duration = :duration 
            WHERE id = :id
        ");
        return $stmt->execute($data);
    }

    /** ✅ Delete item */
    public function delete($id) {
        $stmt = $this->pdo->prepare("DELETE FROM prescription_items WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /** ✅ Fetch all drugs (for dropdown) */
    public function getDrugs() {
        $stmt = $this->pdo->query("SELECT id, drug_name FROM pharmacy_inventory ORDER BY drug_name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
