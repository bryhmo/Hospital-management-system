<?php
class PharmacyInventory
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /** ✅ Check if drug exists by name (optionally exclude an ID) **/
    public function exists($drug_name, $exclude_id = null)
    {
        $sql = "SELECT COUNT(*) FROM pharmacy_inventory WHERE drug_name = ?";
        $params = [$drug_name];

        if ($exclude_id) {
            $sql .= " AND id != ?";
            $params[] = $exclude_id;
        }

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchColumn() > 0;
    }

    /** ✅ Add new drug **/
    public function create($data)
    {
        if ($this->exists($data[':drug_name'])) {
            throw new Exception("Drug '{$data[':drug_name']}' already exists.");
        }

        $stmt = $this->pdo->prepare("
            INSERT INTO pharmacy_inventory 
                (drug_name, category, manufacturer, batch_number, storage_condition, reorder_level, description, quantity, unit_price, supplier, expiry_date)
            VALUES
                (:drug_name, :category, :manufacturer, :batch_number, :storage_condition, :reorder_level, :description, :quantity, :unit_price, :supplier, :expiry_date)
        ");
        $stmt->execute($data);
        return $this->pdo->lastInsertId();
    }

    /** ✅ Get all drugs **/
    public function all()
    {
        $stmt = $this->pdo->query("SELECT * FROM pharmacy_inventory ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Get single drug **/
    public function find($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM pharmacy_inventory WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** ✅ Update drug **/
    public function update($data)
    {
        if ($this->exists($data[':drug_name'], $data[':id'])) {
            throw new Exception("Drug name '{$data[':drug_name']}' is already in use.");
        }

        $stmt = $this->pdo->prepare("
            UPDATE pharmacy_inventory SET
                drug_name = :drug_name,
                category = :category,
                manufacturer = :manufacturer,
                batch_number = :batch_number,
                storage_condition = :storage_condition,
                reorder_level = :reorder_level,
                description = :description,
                quantity = :quantity,
                unit_price = :unit_price,
                supplier = :supplier,
                expiry_date = :expiry_date,
                updated_at = CURRENT_TIMESTAMP
            WHERE id = :id
        ");
        return $stmt->execute($data);
    }

    /** ✅ Delete drug **/
    public function delete($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM pharmacy_inventory WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /** ✅ Get drugs with pagination **/
    public function getPaginated($page = 1, $perPage = 10)
    {
        $offset = ($page - 1) * $perPage;

        $totalStmt = $this->pdo->query("SELECT COUNT(*) FROM pharmacy_inventory");
        $total = $totalStmt->fetchColumn();

        $stmt = $this->pdo->prepare("
        SELECT * FROM pharmacy_inventory
        ORDER BY created_at DESC
        LIMIT :limit OFFSET :offset
    ");
        $stmt->bindValue(':limit', (int)$perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $drugs = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'data' => $drugs,
            'total' => $total,
            'page' => $page,
            'perPage' => $perPage,
            'offset' => $offset,
            'limit' => $perPage, // ✅ add this line
            'totalPages' => ceil($total / $perPage)
        ];
    }
}
