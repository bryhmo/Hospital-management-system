<?php
require_once '../config/config.php';
require_once '../config/database.php';
require_once '../models/Billing.php';
require_once '../models/Patient.php';
require_once '../helpers/auth.php';
require_once '../helpers/logger.php';
require_once '../helpers/notification_helper.php';

requireLogin();

$billing = new Billing($pdo);
$patientModel = new Patient($pdo);
$action = $_GET['action'] ?? '';

switch ($action) {

    // ✅ CREATE BILL
    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $billData = [
                    ':patient_id' => $_POST['patient_id'] ?? null,
                    ':total_amount' => 0.00,
                    ':status' => 'unpaid'
                ];
                $bill_id = $billing->createBill($billData);

                if (!$bill_id) {
                    throw new Exception("Failed to create bill");
                }

                if (!empty($_POST['items']) && is_array($_POST['items'])) {
                    foreach ($_POST['items'] as $item) {
                        $billing->addBillItem([
                            ':bill_id' => $bill_id,
                            ':description' => $item['description'] ?? '',
                            ':amount' => $item['amount'] ?? 0.00
                        ]);
                    }
                }

                $billing->recalculateBill($bill_id);
                logAction($pdo, $_SESSION['user']['id'], 'Created bill', 'billing', $bill_id);
                
                // Send billing notification
                sendBillingNotification($pdo, $bill_id, 'created', $_SESSION['user']['id']);
                
                header("Location: " . BASE_URL . "billing/view.php?id=$bill_id&success=Bill created successfully");
                exit;
            } catch (Exception $e) {
                header("Location: " . BASE_URL . "billing/create.php?error=" . urlencode($e->getMessage()));
                exit;
            }
        }
        break;

    // ✅ ADD PAYMENT (UPDATED WITH REFERENCE NUMBER)
    case 'add_payment':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $paymentData = [
                    ':bill_id' => $_POST['bill_id'] ?? null,
                    ':payment_method' => $_POST['payment_method'] ?? '',
                    ':reference_number' => $_POST['reference_number'] ?? null,
                    ':amount_paid' => $_POST['amount_paid'] ?? 0.00
                ];

                // Validate amount
                if ($paymentData[':amount_paid'] <= 0) {
                    throw new Exception("Payment amount must be greater than zero");
                }

                if (!$billing->addPayment($paymentData)) {
                    throw new Exception("Failed to add payment");
                }

                $billing->recalculateBill($paymentData[':bill_id']);
                logAction($pdo, $_SESSION['user']['id'], 'Added payment', 'billing', $paymentData[':bill_id']);
                
                // Send payment notification
                sendBillingNotification($pdo, $paymentData[':bill_id'], 'payment_added', $_SESSION['user']['id']);
                
                header("Location: " . BASE_URL . "billing/view.php?id=" . $paymentData[':bill_id'] . "&success=Payment added successfully");
                exit;
            } catch (Exception $e) {
                header("Location: " . BASE_URL . "billing/view.php?id=" . ($_POST['bill_id'] ?? 0) . "&error=" . urlencode($e->getMessage()));
                exit;
            }
        }
        break;
        
    // ✅ DELETE PAYMENT
    case 'delete_payment':
        $payment_id = $_GET['payment_id'] ?? null;
        $bill_id = $_GET['bill_id'] ?? null;
        
        if ($payment_id && $bill_id) {
            try {
                // Get payment details before deletion for logging
                $payment = $billing->getPayment($payment_id);
                
                if (!$billing->deletePayment($payment_id)) {
                    throw new Exception("Failed to delete payment");
                }

                // Recalculate bill after payment deletion
                $billing->recalculateBill($bill_id);
                
                logAction($pdo, $_SESSION['user']['id'], 'Deleted payment', 'billing', $bill_id);
                
                // Send payment deletion notification
                sendBillingNotification($pdo, $bill_id, 'payment_deleted', $_SESSION['user']['id']);
                
                header("Location: " . BASE_URL . "billing/view.php?id=$bill_id&success=Payment deleted successfully");
                exit;
            } catch (Exception $e) {
                header("Location: " . BASE_URL . "billing/view.php?id=$bill_id&error=" . urlencode($e->getMessage()));
                exit;
            }
        } else {
            header("Location: " . BASE_URL . "billing/list.php?error=Invalid payment or bill ID");
            exit;
        }

    // ✅ DELETE BILL
    case 'delete':
        $id = $_GET['id'] ?? null;
        if ($id) {
            try {
                // Get bill details before deletion for notification
                $bill = $billing->findBill($id);
                
                if (!$billing->deleteBill($id)) {
                    throw new Exception("Failed to delete bill");
                }
                
                logAction($pdo, $_SESSION['user']['id'], 'Deleted bill', 'billing', $id);
                
                // Send bill deletion notification
                sendBillingNotification($pdo, $id, 'deleted', $_SESSION['user']['id']);
                
                header("Location: " . BASE_URL . "billing/list.php?success=Bill deleted successfully");
                exit;
            } catch (Exception $e) {
                header("Location: " . BASE_URL . "billing/list.php?error=" . urlencode($e->getMessage()));
                exit;
            }
        } else {
            header("Location: " . BASE_URL . "billing/list.php?error=Invalid bill ID");
            exit;
        }

    default:
        header("Location: " . BASE_URL . "billing/list.php?error=Invalid action");
        exit;
}
