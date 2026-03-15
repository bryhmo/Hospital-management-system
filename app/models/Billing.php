<?php
class Billing
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    /** ✅ Create a new bill */
    public function createBill($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO bills (patient_id, total_amount, status)
            VALUES (:patient_id, :total_amount, :status)
        ");
        $stmt->execute($data);
        return $this->pdo->lastInsertId();
    }

    /** ✅ Add a bill item */
    public function addBillItem($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO bill_items (bill_id, description, amount)
            VALUES (:bill_id, :description, :amount)
        ");
        return $stmt->execute($data);
    }

    /** ✅ Fetch all bills (admin/staff) or patient-specific bills */
    public function allBills($patient_id = null)
    {
        $sql = "
            SELECT b.*, p.full_name AS patient_name
            FROM bills b
            LEFT JOIN patients p ON b.patient_id = p.id
        ";
        
        if ($patient_id) {
            $sql .= " WHERE b.patient_id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$patient_id]);
        } else {
            $sql .= " ORDER BY b.created_at DESC";
            $stmt = $this->pdo->query($sql);
        }
        
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Find single bill with items & payments (with patient access control) */
    public function findBill($id, $patient_id = null)
    {
        // Bill info with access control
        $sql = "
            SELECT b.*, p.full_name AS patient_name
            FROM bills b
            LEFT JOIN patients p ON b.patient_id = p.id
            WHERE b.id = ?
        ";
        
        if ($patient_id) {
            $sql .= " AND b.patient_id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id, $patient_id]);
        } else {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$id]);
        }
        
        $bill = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$bill) {
            return null;
        }

        // Bill items
        $stmt = $this->pdo->prepare("SELECT * FROM bill_items WHERE bill_id = ?");
        $stmt->execute([$id]);
        $bill['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Payments
        $stmt = $this->pdo->prepare("SELECT * FROM payments WHERE bill_id = ? ORDER BY payment_date DESC");
        $stmt->execute([$id]);
        $bill['payments'] = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $bill;
    }

    /** ✅ Update bill status and total */
    public function updateBill($data)
    {
        $stmt = $this->pdo->prepare("
            UPDATE bills
            SET total_amount = :total_amount, status = :status
            WHERE id = :id
        ");
        return $stmt->execute($data);
    }

    /** ✅ Delete a bill (admin only) */
    public function deleteBill($id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM bills WHERE id = ?");
        return $stmt->execute([$id]);
    }

    /** ✅ Record a payment WITH reference_number */
    public function addPayment($data)
    {
        $stmt = $this->pdo->prepare("
            INSERT INTO payments (bill_id, payment_method, reference_number, amount_paid)
            VALUES (:bill_id, :payment_method, :reference_number, :amount_paid)
        ");
        return $stmt->execute($data);
    }

    /** ✅ Delete a payment */
    public function deletePayment($payment_id)
    {
        $stmt = $this->pdo->prepare("DELETE FROM payments WHERE id = ?");
        return $stmt->execute([$payment_id]);
    }

    /** ✅ Get payment details */
    public function getPayment($payment_id)
    {
        $stmt = $this->pdo->prepare("
            SELECT p.*, b.patient_id, pt.full_name as patient_name
            FROM payments p
            JOIN bills b ON p.bill_id = b.id
            JOIN patients pt ON b.patient_id = pt.id
            WHERE p.id = ?
        ");
        $stmt->execute([$payment_id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** ✅ Get patients for dropdown */
    public function getPatients()
    {
        $stmt = $this->pdo->query("SELECT id, full_name FROM patients ORDER BY full_name ASC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    /** ✅ Automatically recalculate total and status */
    public function recalculateBill($bill_id)
    {
        // Get total of bill items
        $stmt = $this->pdo->prepare("SELECT SUM(amount) AS total FROM bill_items WHERE bill_id = ?");
        $stmt->execute([$bill_id]);
        $total = $stmt->fetchColumn() ?: 0;

        // Get total payments
        $stmt = $this->pdo->prepare("SELECT SUM(amount_paid) AS paid FROM payments WHERE bill_id = ?");
        $stmt->execute([$bill_id]);
        $paid = $stmt->fetchColumn() ?: 0;

        // Determine status
        if ($paid == 0) $status = 'unpaid';
        elseif ($paid >= $total) $status = 'paid';
        else $status = 'partial';

        // Update bill
        $stmt = $this->pdo->prepare("UPDATE bills SET total_amount = ?, status = ? WHERE id = ?");
        return $stmt->execute([$total, $status, $bill_id]);
    }

    /** ✅ Paginated bills with role-based filtering */
    public function getPaginatedBills($limit, $offset, $patient_id = null)
    {
        // Base query
        $sql = "
            SELECT 
                b.*, 
                p.full_name AS patient_name
            FROM bills b
            LEFT JOIN patients p ON b.patient_id = p.id
        ";
        
        $countSql = "SELECT COUNT(*) FROM bills b";
        
        // Add patient filter if provided
        if ($patient_id) {
            $sql .= " WHERE b.patient_id = :patient_id";
            $countSql .= " WHERE b.patient_id = :patient_id";
        }
        
        $sql .= " ORDER BY b.created_at DESC LIMIT :limit OFFSET :offset";

        // Fetch current page's bills
        $stmt = $this->pdo->prepare($sql);
        if ($patient_id) {
            $stmt->bindValue(':patient_id', $patient_id, PDO::PARAM_INT);
        }
        $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        $stmt->execute();
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

        // Total count for pagination
        $countStmt = $this->pdo->prepare($countSql);
        if ($patient_id) {
            $countStmt->bindValue(':patient_id', $patient_id, PDO::PARAM_INT);
        }
        $countStmt->execute();
        $total = $countStmt->fetchColumn();

        return ['data' => $data, 'total' => $total];
    }

    /** ✅ Get payment statistics for dashboard */
    public function getPaymentStats($patient_id = null)
    {
        $sql = "
            SELECT 
                COUNT(*) as total_bills,
                SUM(total_amount) as total_amount,
                SUM(CASE WHEN status = 'paid' THEN total_amount ELSE 0 END) as paid_amount,
                SUM(CASE WHEN status = 'partial' THEN total_amount ELSE 0 END) as partial_amount,
                SUM(CASE WHEN status = 'unpaid' THEN total_amount ELSE 0 END) as unpaid_amount
            FROM bills
        ";
        
        if ($patient_id) {
            $sql .= " WHERE patient_id = ?";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute([$patient_id]);
        } else {
            $stmt = $this->pdo->query($sql);
        }
        
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    /** ✅ Get patient ID from user ID */
    public function getPatientIdFromUserId($user_id)
    {
        $stmt = $this->pdo->prepare("
            SELECT id FROM patients WHERE user_id = ?
        ");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        return $result ? $result['id'] : null;
    }
}