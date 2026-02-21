<?php
require_once __DIR__ . '/../config.php';

class DoctorFunctions {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getDoctorProfile($user_id) {
        $query = "SELECT d.*, c.name as city_name, u.email 
                 FROM doctors d 
                 LEFT JOIN cities c ON d.city_id = c.id 
                 LEFT JOIN users u ON d.user_id = u.id 
                 WHERE d.user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function getDoctorAppointments($doctor_id) {
        $query = "SELECT a.*, p.name as patient_name, p.phone as patient_phone, p.gender,
                         TIMESTAMP(a.appointment_date, a.appointment_time) as appointment_datetime
                 FROM appointments a 
                 LEFT JOIN patients p ON a.patient_id = p.id 
                 WHERE a.doctor_id = :doctor_id 
                 ORDER BY a.appointment_date, a.appointment_time";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":doctor_id", $doctor_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getTodaysAppointments($doctor_id) {
        $today = date('Y-m-d');
        $query = "SELECT a.*, p.name as patient_name, p.phone as patient_phone, p.gender
                 FROM appointments a 
                 LEFT JOIN patients p ON a.patient_id = p.id 
                 WHERE a.doctor_id = :doctor_id 
                 AND a.appointment_date = :today
                 ORDER BY a.appointment_time";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":doctor_id", $doctor_id);
        $stmt->bindParam(":today", $today);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAppointmentStats($doctor_id) {
        $today = date('Y-m-d');
        $month_start = date('Y-m-01');
        $month_end = date('Y-m-t');
        
        $stats = [
            'today_appointments' => 0,
            'pending_appointments' => 0,
            'total_patients' => 0,
            'month_appointments' => 0
        ];

        try {
            // Today's appointments count
            $query = "SELECT COUNT(*) as count FROM appointments 
                     WHERE doctor_id = :doctor_id AND appointment_date = :today";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":doctor_id", $doctor_id);
            $stmt->bindParam(":today", $today);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats['today_appointments'] = $result['count'] ?? 0;

            // Pending appointments (today's scheduled)
            $query = "SELECT COUNT(*) as count FROM appointments 
                     WHERE doctor_id = :doctor_id AND appointment_date = :today AND status = 'Pending'";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":doctor_id", $doctor_id);
            $stmt->bindParam(":today", $today);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats['pending_appointments'] = $result['count'] ?? 0;

            // Total unique patients
            $query = "SELECT COUNT(DISTINCT patient_id) as count FROM appointments 
                     WHERE doctor_id = :doctor_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":doctor_id", $doctor_id);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats['total_patients'] = $result['count'] ?? 0;

            // This month appointments
            $query = "SELECT COUNT(*) as count FROM appointments 
                     WHERE doctor_id = :doctor_id 
                     AND appointment_date BETWEEN :month_start AND :month_end";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":doctor_id", $doctor_id);
            $stmt->bindParam(":month_start", $month_start);
            $stmt->bindParam(":month_end", $month_end);
            $stmt->execute();
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $stats['month_appointments'] = $result['count'] ?? 0;

        } catch(PDOException $e) {
            // If any error, return default values
            error_log("Doctor Stats Error: " . $e->getMessage());
        }

        return $stats;
    }

    public function updateAppointmentStatus($appointment_id, $status) {
        $query = "UPDATE appointments SET status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":status", $status);
        $stmt->bindParam(":id", $appointment_id);
        return $stmt->execute();
    }

    public function setAvailability($doctor_id, $day, $start_time, $end_time) {
        // Check if availability already exists
        $check_query = "SELECT id FROM doctor_availability 
                       WHERE doctor_id = :doctor_id AND day_of_week = :day";
        $stmt = $this->conn->prepare($check_query);
        $stmt->bindParam(":doctor_id", $doctor_id);
        $stmt->bindParam(":day", $day);
        $stmt->execute();

        if($stmt->rowCount() > 0) {
            // Update existing
            $query = "UPDATE doctor_availability SET start_time = :start_time, end_time = :end_time 
                     WHERE doctor_id = :doctor_id AND day_of_week = :day";
        } else {
            // Insert new
            $query = "INSERT INTO doctor_availability (doctor_id, day_of_week, start_time, end_time) 
                     VALUES (:doctor_id, :day, :start_time, :end_time)";
        }
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":doctor_id", $doctor_id);
        $stmt->bindParam(":day", $day);
        $stmt->bindParam(":start_time", $start_time);
        $stmt->bindParam(":end_time", $end_time);
        
        return $stmt->execute();
    }
}
?>