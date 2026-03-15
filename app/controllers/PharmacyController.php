<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../models/PharmacyInventory.php';
require_once '../helpers/auth.php';
require_once '../helpers/logger.php';
require_once '../helpers/notification_helper.php';

requireLogin();

$pharmacy = new PharmacyInventory($pdo);
$action = $_GET['action'] ?? '';

switch ($action) {
    /** ✅ Create new drug */
    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                ':drug_name'         => $_POST['drug_name'],
                ':category'          => $_POST['category'] ?? 'General',
                ':manufacturer'      => $_POST['manufacturer'] ?? 'Not specified',
                ':batch_number'      => $_POST['batch_number'] ?? null,
                ':storage_condition' => $_POST['storage_condition'] ?? 'Room Temperature',
                ':reorder_level'     => $_POST['reorder_level'] ?? 10,
                ':description'       => $_POST['description'] ?? null,
                ':quantity'          => $_POST['quantity'] ?? 0,
                ':unit_price'        => $_POST['unit_price'] ?? 0.00,
                ':supplier'          => $_POST['supplier'] ?? null,
                ':expiry_date'       => $_POST['expiry_date'] ?? null
            ];

            try {
                $id = $pharmacy->create($data);
                logAction($pdo, $_SESSION['user']['id'], 'Added new drug to pharmacy', 'pharmacy_inventory', $id);
                
                // Send pharmacy notification
                sendPharmacyNotification($pdo, $id, 'created', $_SESSION['user']['id']);
                
                header("Location: " . BASE_URL . "pharmacy/list.php?success=1");
                exit;
            } catch (PDOException $e) {
                $error = $e->getCode() == 23000
                    ? "Drug '{$data[':drug_name']}' already exists."
                    : "An unexpected error occurred: " . $e->getMessage();

                header("Location: " . BASE_URL . "pharmacy/add.php?error=" . urlencode($error));
                exit;
            } catch (Exception $e) {
                header("Location: " . BASE_URL . "pharmacy/add.php?error=" . urlencode($e->getMessage()));
                exit;
            }
        }
        break;

    /** ✅ Update existing drug */
    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                ':id'                => $_POST['id'],
                ':drug_name'         => $_POST['drug_name'],
                ':category'          => $_POST['category'] ?? 'General',
                ':manufacturer'      => $_POST['manufacturer'] ?? 'Not specified',
                ':batch_number'      => $_POST['batch_number'] ?? null,
                ':storage_condition' => $_POST['storage_condition'] ?? 'Room Temperature',
                ':reorder_level'     => $_POST['reorder_level'] ?? 10,
                ':description'       => $_POST['description'] ?? null,
                ':quantity'          => $_POST['quantity'] ?? 0,
                ':unit_price'        => $_POST['unit_price'] ?? 0.00,
                ':supplier'          => $_POST['supplier'] ?? null,
                ':expiry_date'       => $_POST['expiry_date'] ?? null
            ];

            try {
                $pharmacy->update($data);
                logAction($pdo, $_SESSION['user']['id'], 'Updated drug in pharmacy', 'pharmacy_inventory', $_POST['id']);
                
                // Send pharmacy update notification
                sendPharmacyNotification($pdo, $_POST['id'], 'updated', $_SESSION['user']['id']);
                
                header("Location: " . BASE_URL . "pharmacy/list.php?updated=1");
                exit;
            } catch (PDOException $e) {
                $error = $e->getCode() == 23000
                    ? "Drug name '{$data[':drug_name']}' is already in use."
                    : "An unexpected error occurred: " . $e->getMessage();

                header("Location: " . BASE_URL . "pharmacy/edit.php?id=" . $_POST['id'] . "&error=" . urlencode($error));
                exit;
            } catch (Exception $e) {
                header("Location: " . BASE_URL . "pharmacy/edit.php?id=" . $_POST['id'] . "&error=" . urlencode($e->getMessage()));
                exit;
            }
        }
        break;

    /** ✅ Delete drug */
    case 'delete':
        $id = $_GET['id'] ?? null;
        if ($id) {
            try {
                // Get drug details before deletion for notification
                $drug = $pharmacy->find($id);
                
                $pharmacy->delete($id);
                logAction($pdo, $_SESSION['user']['id'], 'Deleted drug from pharmacy', 'pharmacy_inventory', $id);
                
                // Send pharmacy deletion notification
                sendPharmacyNotification($pdo, $id, 'deleted', $_SESSION['user']['id']);
                
                header("Location: " . BASE_URL . "pharmacy/list.php?deleted=1");
                exit;
            } catch (PDOException $e) {
                $error = "Failed to delete drug: " . $e->getMessage();
                header("Location: " . BASE_URL . "pharmacy/list.php?error=" . urlencode($error));
                exit;
            }
        }
        break;

    default:
        header("Location: " . BASE_URL . "pharmacy/list.php");
        exit;
}
?>