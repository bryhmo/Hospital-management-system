<?php
// /app/controllers/ReportController.php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/auth.php';
requireLogin();

class ReportController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Generate comprehensive report
    public function generateReport($reportType, $startDate = null, $endDate = null, $filters = [])
    {
        switch ($reportType) {
            case 'patient_demographics':
                return $this->generatePatientDemographicsReport($startDate, $endDate, $filters);
            case 'financial_summary':
                return $this->generateFinancialReport($startDate, $endDate, $filters);
            case 'treatment_effectiveness':
                return $this->generateTreatmentEffectivenessReport($startDate, $endDate, $filters);
            case 'staff_performance':
                return $this->generateStaffPerformanceReport($startDate, $endDate, $filters);
            case 'inventory_management':
                return $this->generateInventoryReport($startDate, $endDate, $filters);
            case 'appointment_analysis':
                return $this->generateAppointmentAnalysisReport($startDate, $endDate, $filters);
            default:
                throw new Exception("Invalid report type");
        }
    }

    // ✅ Patient Demographics Report
    private function generatePatientDemographicsReport($startDate, $endDate, $filters)
    {
        $dateFilter = $this->buildDateFilter($startDate, $endDate, 'p.created_at');
        $statusFilter = !empty($filters['status']) ? "AND p.patient_status = :status" : "";

        $sql = "
            SELECT 
                p.id, p.full_name, p.gender, p.dob,
                TIMESTAMPDIFF(YEAR, p.dob, CURDATE()) AS age,
                p.patient_status, p.admission_date, p.discharge_date, p.diagnosis,
                COUNT(DISTINCT a.id) AS total_appointments,
                COUNT(DISTINCT tp.id) AS total_treatments,
                COALESCE(SUM(b.total_amount), 0) AS total_billed,
                COALESCE(SUM(pm.amount_paid), 0) AS total_paid
            FROM patients p
            LEFT JOIN appointments a ON p.id = a.patient_id
            LEFT JOIN treatment_plans tp ON p.id = tp.patient_id
            LEFT JOIN bills b ON p.id = b.patient_id
            LEFT JOIN payments pm ON b.id = pm.bill_id
            WHERE 1=1 $dateFilter $statusFilter
            GROUP BY p.id
            ORDER BY p.created_at DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        if (!empty($filters['status'])) {
            $stmt->bindValue(':status', $filters['status']);
        }
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // ✅ Financial Report
    private function generateFinancialReport($startDate, $endDate, $filters)
    {
        $dateFilter = $this->buildDateFilter($startDate, $endDate, 'b.created_at');
        $statusFilter = !empty($filters['payment_status']) ? "AND b.status = :payment_status" : "";

        $sql = "
            SELECT 
                b.id AS bill_id,
                p.full_name AS patient_name,
                b.total_amount,
                b.status AS bill_status,
                b.created_at AS bill_date,
                COALESCE(SUM(pm.amount_paid), 0) AS amount_paid,
                (b.total_amount - COALESCE(SUM(pm.amount_paid), 0)) AS balance_due,
                GROUP_CONCAT(DISTINCT bi.description SEPARATOR '; ') AS services,
                COUNT(pm.id) AS payment_count
            FROM bills b
            INNER JOIN patients p ON b.patient_id = p.id
            LEFT JOIN bill_items bi ON b.id = bi.bill_id
            LEFT JOIN payments pm ON b.id = pm.bill_id
            WHERE 1=1 $dateFilter $statusFilter
            GROUP BY b.id
            ORDER BY b.created_at DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        if (!empty($filters['payment_status'])) {
            $stmt->bindValue(':payment_status', $filters['payment_status']);
        }
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // ✅ Treatment Effectiveness Report
    private function generateTreatmentEffectivenessReport($startDate, $endDate, $filters)
    {
        $dateFilter = $this->buildDateFilter($startDate, $endDate, 'tp.created_at');
        $therapyFilter = !empty($filters['therapy_type']) ? "AND rs.therapy_type = :therapy_type" : "";

        $sql = "
            SELECT 
                tp.id AS treatment_id,
                p.full_name AS patient_name,
                tp.plan_name, tp.start_date, tp.end_date, tp.status,
                COUNT(rs.id) AS total_sessions,
                AVG(rs.progress_score) AS avg_progress_score,
                COUNT(CASE WHEN rs.attendance = 'present' THEN 1 END) AS attended_sessions,
                (COUNT(CASE WHEN rs.attendance = 'present' THEN 1 END) / COUNT(rs.id)) * 100 AS attendance_rate,
                MAX(rs.progress_score) AS max_progress,
                MIN(rs.progress_score) AS min_progress
            FROM treatment_plans tp
            INNER JOIN patients p ON tp.patient_id = p.id
            LEFT JOIN rehabilitation_sessions rs ON tp.id = rs.treatment_plan_id
            WHERE 1=1 $dateFilter $therapyFilter
            GROUP BY tp.id
            HAVING total_sessions > 0
            ORDER BY avg_progress_score DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        if (!empty($filters['therapy_type'])) {
            $stmt->bindValue(':therapy_type', $filters['therapy_type']);
        }
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // ✅ Staff Performance Report
    private function generateStaffPerformanceReport($startDate, $endDate, $filters)
    {
        $dateFilter = $this->buildDateFilter($startDate, $endDate, 'a.appointment_date');
        $departmentFilter = !empty($filters['department']) ? "AND s.department = :department" : "";

        $sql = "
            SELECT 
                s.id AS staff_id,
                s.full_name,
                s.department,
                s.specialization,
                COUNT(DISTINCT a.id) AS total_appointments,
                COUNT(DISTINCT tp.id) AS total_treatments,
                COUNT(DISTINCT pr.id) AS total_prescriptions,
                AVG(rs.progress_score) AS avg_treatment_progress,
                COUNT(CASE WHEN a.status = 'completed' THEN 1 END) AS completed_appointments,
                (COUNT(CASE WHEN a.status = 'completed' THEN 1 END) / COUNT(DISTINCT a.id)) * 100 AS completion_rate
            FROM staff s
            LEFT JOIN appointments a ON s.id = a.staff_id
            LEFT JOIN treatment_plans tp ON s.id = tp.assigned_by
            LEFT JOIN prescriptions pr ON s.id = pr.staff_id
            LEFT JOIN rehabilitation_sessions rs ON s.id = rs.therapist_id
            WHERE 1=1 $dateFilter $departmentFilter
            GROUP BY s.id
            ORDER BY total_appointments DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        if (!empty($filters['department'])) {
            $stmt->bindValue(':department', $filters['department']);
        }
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // ✅ Inventory Management Report
    private function generateInventoryReport($startDate, $endDate, $filters)
    {
        $dateFilter = $this->buildDateFilter($startDate, $endDate, 'pi.created_at');

        $stockFilter = '';
        if (!empty($filters['stock_level'])) {
            if ($filters['stock_level'] == 'low') {
                $stockFilter = "AND pi.quantity < 10";
            } elseif ($filters['stock_level'] == 'out') {
                $stockFilter = "AND pi.quantity = 0";
            }
        }

        $sql = "
            SELECT 
                pi.id, pi.drug_name, pi.description,
                pi.quantity, pi.unit_price,
                (pi.quantity * pi.unit_price) AS total_value,
                pi.supplier, pi.expiry_date,
                DATEDIFF(pi.expiry_date, CURDATE()) AS days_until_expiry,
                COUNT(pri.id) AS times_prescribed,
                pi.created_at
            FROM pharmacy_inventory pi
            LEFT JOIN prescription_items pri ON pi.id = pri.drug_id
            LEFT JOIN prescriptions pr ON pri.prescription_id = pr.id
            WHERE 1=1 $dateFilter $stockFilter
            GROUP BY pi.id
            ORDER BY pi.quantity ASC, days_until_expiry ASC
        ";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // ✅ Appointment Analysis Report
    private function generateAppointmentAnalysisReport($startDate, $endDate, $filters)
    {
        $dateFilter = $this->buildDateFilter($startDate, $endDate, 'appointment_date');
        $statusFilter = !empty($filters['status']) ? "AND status = :status" : "";

        $sql = "
            SELECT 
                a.id,
                p.full_name AS patient_name,
                s.full_name AS staff_name,
                s.department,
                a.appointment_date,
                a.status,
                a.purpose,
                TIMESTAMPDIFF(MINUTE, a.created_at, a.appointment_date) AS booking_lead_time_minutes,
                CASE 
                    WHEN HOUR(a.appointment_date) BETWEEN 6 AND 12 THEN 'Morning'
                    WHEN HOUR(a.appointment_date) BETWEEN 12 AND 17 THEN 'Afternoon'
                    ELSE 'Evening'
                END AS time_of_day,
                DAYNAME(a.appointment_date) AS day_of_week
            FROM appointments a
            INNER JOIN patients p ON a.patient_id = p.id
            LEFT JOIN staff s ON a.staff_id = s.id
            WHERE 1=1 $dateFilter $statusFilter
            ORDER BY a.appointment_date DESC
        ";

        $stmt = $this->pdo->prepare($sql);
        if (!empty($filters['status'])) {
            $stmt->bindValue(':status', $filters['status']);
        }
        $stmt->execute();

        return $stmt->fetchAll();
    }

    // ✅ Helper for building date filters
    private function buildDateFilter($startDate, $endDate, $field)
    {
        if ($startDate && $endDate) {
            return "AND $field BETWEEN '$startDate' AND '$endDate 23:59:59'";
        } elseif ($startDate) {
            return "AND $field >= '$startDate'";
        } elseif ($endDate) {
            return "AND $field <= '$endDate 23:59:59'";
        }
        return "";
    }

    // ✅ Export Functions
    public function exportReport($data, $format = 'csv', $filename = 'report')
    {
        switch ($format) {
            case 'csv':
                return $this->exportToCSV($data, $filename);
            case 'json':
                return $this->exportToJSON($data, $filename);
            default:
                throw new Exception("Unsupported export format");
        }
    }

    private function exportToCSV($data, $filename)
    {
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '.csv"');

        $output = fopen('php://output', 'w');
        if (!empty($data)) {
            fputcsv($output, array_keys($data[0]));
            foreach ($data as $row) {
                fputcsv($output, $row);
            }
        }
        fclose($output);
        exit;
    }

    private function exportToJSON($data, $filename)
    {
        header('Content-Type: application/json');
        header('Content-Disposition: attachment; filename="' . $filename . '.json"');
        echo json_encode($data, JSON_PRETTY_PRINT);
        exit;
    }
}
