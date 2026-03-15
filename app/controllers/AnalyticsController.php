<?php
// /app/controllers/AnalyticsController.php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../helpers/auth.php';
requireLogin();

class AnalyticsController
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    // Get comprehensive dashboard statistics
    public function getDashboardStats($period = 'month')
    {
        return [
            'patients'     => $this->getPatientStats($period),
            'appointments' => $this->getAppointmentStats($period),
            'revenue'      => $this->getRevenueStats($period),
            'treatments'   => $this->getTreatmentStats($period),
            'staff'        => $this->getStaffStats(),
            'inventory'    => $this->getInventoryStats()
        ];
    }

    // ✅ Patient Statistics
    private function getPatientStats($period)
    {
        $dateFilter = $this->getDateFilter($period);
        $sql = "
            SELECT 
                COUNT(*) AS total_patients,
                COUNT(CASE WHEN patient_status = 'active' THEN 1 END) AS active_patients,
                COUNT(CASE WHEN patient_status = 'discharged' THEN 1 END) AS discharged_patients,
                COUNT(CASE WHEN gender = 'male' THEN 1 END) AS male_patients,
                COUNT(CASE WHEN gender = 'female' THEN 1 END) AS female_patients,
                ROUND(AVG(DATEDIFF(CURDATE(), dob)/365), 1) AS avg_age
            FROM patients 
            WHERE 1=1 $dateFilter
        ";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetch() ?: [];
    }

    // ✅ Appointment Statistics
    private function getAppointmentStats($period)
    {
        $dateFilter = $this->getDateFilter($period, 'appointment_date');
        $sql = "
            SELECT 
                COUNT(*) AS total_appointments,
                COUNT(CASE WHEN status = 'scheduled' THEN 1 END) AS scheduled,
                COUNT(CASE WHEN status = 'completed' THEN 1 END) AS completed,
                COUNT(CASE WHEN status = 'cancelled' THEN 1 END) AS cancelled,
                ROUND(AVG(TIMESTAMPDIFF(MINUTE, created_at, appointment_date)), 1) AS avg_booking_lead_time
            FROM appointments 
            WHERE 1=1 $dateFilter
        ";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetch() ?: [];
    }

    // ✅ Revenue Statistics
    private function getRevenueStats($period)
    {
        $dateFilter = $this->getDateFilter($period, 'b.created_at');
        $sql = "
            SELECT 
                COALESCE(SUM(b.total_amount), 0) AS total_revenue,
                COALESCE(SUM(p.amount_paid), 0) AS collected_revenue,
                COUNT(DISTINCT b.id) AS total_bills,
                ROUND(AVG(b.total_amount), 2) AS avg_bill_amount
            FROM bills b
            LEFT JOIN payments p ON b.id = p.bill_id
            WHERE 1=1 $dateFilter
        ";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetch() ?: [];
    }

    // ✅ Treatment Statistics
    private function getTreatmentStats($period)
    {
        $dateFilter = $this->getDateFilter($period, 'created_at');
        $sql = "
            SELECT 
                COUNT(*) AS total_treatments,
                COUNT(CASE WHEN status = 'active' THEN 1 END) AS active_treatments,
                COUNT(CASE WHEN status = 'completed' THEN 1 END) AS completed_treatments,
                ROUND(AVG(DATEDIFF(end_date, start_date)), 1) AS avg_treatment_duration
            FROM treatment_plans 
            WHERE 1=1 $dateFilter
        ";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetch() ?: [];
    }

    // ✅ Staff Statistics
    private function getStaffStats()
    {
        $sql = "
            SELECT 
                COUNT(*) AS total_staff,
                COUNT(DISTINCT department) AS total_departments,
                (SELECT COUNT(*) FROM users WHERE role = 'doctor') AS total_doctors,
                (SELECT COUNT(*) FROM users WHERE role = 'nurse') AS total_nurses
            FROM staff
        ";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetch() ?: [];
    }

    // ✅ Inventory Statistics
    private function getInventoryStats()
    {
        $sql = "
            SELECT 
                COUNT(*) AS total_drugs,
                COALESCE(SUM(quantity), 0) AS total_quantity,
                COALESCE(SUM(quantity * unit_price), 0) AS total_value,
                COUNT(CASE WHEN quantity < 10 THEN 1 END) AS low_stock_items,
                COUNT(CASE WHEN expiry_date < DATE_ADD(CURDATE(), INTERVAL 30 DAY) THEN 1 END) AS expiring_soon
            FROM pharmacy_inventory
        ";
        $stmt = $this->pdo->query($sql);
        return $stmt->fetch() ?: [];
    }

    // ✅ FIXED: Trend Data for Charts with proper date generation
    public function getTrendData($metric, $period = 'month', $limit = 12)
    {
        // Generate date range based on period
        $dateRange = $this->generateDateRange($period, $limit);
        
        // Get actual data from database
        $actualData = $this->getActualTrendData($metric, $period, $limit);
        
        // Merge generated dates with actual data
        return $this->mergeDataWithDates($dateRange, $actualData, $metric);
    }

    // Generate date range for the selected period
    private function generateDateRange($period, $limit)
    {
        $dates = [];
        $format = '';
        
        switch ($period) {
            case 'today':
                $format = 'H:00';
                for ($i = 0; $i < 24; $i++) {
                    $dates[] = date($format, strtotime("-$i hour"));
                }
                $dates = array_reverse($dates);
                break;
                
            case 'week':
                $format = 'D';
                for ($i = 0; $i < 7; $i++) {
                    $dates[] = date($format, strtotime("-$i day"));
                }
                $dates = array_reverse($dates);
                break;
                
            case 'month':
                $format = 'M d';
                for ($i = 0; $i < 30; $i++) {
                    $dates[] = date($format, strtotime("-$i day"));
                }
                $dates = array_reverse($dates);
                break;
                
            case 'year':
                $format = 'M Y';
                for ($i = 0; $i < 12; $i++) {
                    $dates[] = date($format, strtotime("-$i month"));
                }
                $dates = array_reverse($dates);
                break;
        }
        
        return array_slice($dates, -$limit);
    }

    // Get actual data from database
    private function getActualTrendData($metric, $period, $limit)
    {
        $groupBy = $period === 'year' ? 'MONTH' : ($period === 'month' ? 'DAY' : 'DATE');
        $dateFormat = $period === 'year' ? '%b %Y' : ($period === 'month' ? '%b %d' : ($period === 'week' ? '%a' : '%H:00'));
        
        switch ($metric) {
            case 'patient_registrations':
                $sql = "SELECT 
                        DATE_FORMAT(created_at, '$dateFormat') AS date, 
                        COUNT(*) AS count 
                        FROM patients 
                        WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 1 $period)
                        GROUP BY $groupBy(created_at)
                        ORDER BY created_at ASC";
                break;

            case 'revenue':
                $sql = "SELECT 
                        DATE_FORMAT(b.created_at, '$dateFormat') AS date, 
                        COALESCE(SUM(p.amount_paid), 0) AS amount 
                        FROM bills b 
                        LEFT JOIN payments p ON b.id = p.bill_id 
                        WHERE b.created_at >= DATE_SUB(CURDATE(), INTERVAL 1 $period)
                        GROUP BY $groupBy(b.created_at)
                        ORDER BY b.created_at ASC";
                break;

            default:
                return [];
        }

        try {
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute();
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            
            // Format the result properly
            $formatted = [];
            foreach ($result as $row) {
                if ($metric === 'revenue') {
                    $formatted[] = [
                        'date' => $row['date'],
                        'amount' => (float)$row['amount']
                    ];
                } else {
                    $formatted[] = [
                        'date' => $row['date'],
                        'count' => (int)$row['count']
                    ];
                }
            }
            return $formatted;
        } catch (Exception $e) {
            error_log("Error in getActualTrendData: " . $e->getMessage());
            return [];
        }
    }

    // Merge generated dates with actual data
    private function mergeDataWithDates($dateRange, $actualData, $metric)
    {
        $mergedData = [];
        
        // Create a lookup array from actual data
        $dataLookup = [];
        foreach ($actualData as $item) {
            $dataLookup[$item['date']] = $item;
        }
        
        // Merge with date range
        foreach ($dateRange as $date) {
            if (isset($dataLookup[$date])) {
                $mergedData[] = $dataLookup[$date];
            } else {
                // Add zero values for missing dates
                if ($metric === 'revenue') {
                    $mergedData[] = ['date' => $date, 'amount' => 0];
                } else {
                    $mergedData[] = ['date' => $date, 'count' => 0];
                }
            }
        }
        
        return $mergedData;
    }

    // ✅ Department Stats
    public function getDepartmentStats()
    {
        $sql = "
            SELECT 
                s.department,
                COUNT(DISTINCT s.id) AS staff_count,
                COUNT(DISTINCT a.id) AS appointments,
                COUNT(DISTINCT tp.id) AS treatments
            FROM staff s
            LEFT JOIN appointments a ON s.id = a.staff_id AND a.status = 'completed'
            LEFT JOIN treatment_plans tp ON s.id = tp.assigned_by
            GROUP BY s.department
            ORDER BY staff_count DESC
        ";
        
        try {
            $stmt = $this->pdo->query($sql);
            $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
            return $result ?: [];
        } catch (Exception $e) {
            error_log("Error in getDepartmentStats: " . $e->getMessage());
            return [];
        }
    }

    // ✅ Date Filter Helper
    private function getDateFilter($period, $dateField = 'created_at')
    {
        switch ($period) {
            case 'today':
                return " AND $dateField >= CURDATE()";
            case 'week':
                return " AND $dateField >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)";
            case 'month':
                return " AND $dateField >= DATE_SUB(CURDATE(), INTERVAL 30 DAY)";
            case 'year':
                return " AND $dateField >= DATE_SUB(CURDATE(), INTERVAL 1 YEAR)";
            default:
                return "";
        }
    }

    // ✅ Debug method to check data
    public function debugTrendData($metric, $period = 'month')
    {
        $data = $this->getTrendData($metric, $period);
        error_log("Debug $metric ($period): " . json_encode($data));
        return $data;
    }
}