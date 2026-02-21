<?php
require_once __DIR__ . '/../config.php';

class PatientFunctions {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getPatientProfile($user_id) {
        $query = "SELECT p.*, u.email, u.username 
                 FROM patients p 
                 LEFT JOIN users u ON p.user_id = u.id 
                 WHERE p.user_id = :user_id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function searchDoctors($specialization = null, $city_id = null) {
        $query = "SELECT d.*, c.name as city_name, u.email 
                 FROM doctors d 
                 LEFT JOIN cities c ON d.city_id = c.id 
                 LEFT JOIN users u ON d.user_id = u.id 
                 WHERE 1=1";
        
        $params = [];
        
        if($specialization) {
            $query .= " AND d.specialization LIKE :specialization";
            $params[':specialization'] = "%$specialization%";
        }
        
        if($city_id) {
            $query .= " AND d.city_id = :city_id";
            $params[':city_id'] = $city_id;
        }
        
        $query .= " ORDER BY d.name";
        
        $stmt = $this->conn->prepare($query);
        foreach($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function bookAppointment($patient_id, $doctor_id, $date, $time, $symptoms, $type = 'consultation', $notes = '') {
        try {
            // Check if slot is available
            $query = "SELECT * FROM appointments 
                     WHERE doctor_id = :doctor_id 
                     AND appointment_date = :appointment_date 
                     AND appointment_time = :appointment_time 
                     AND status IN ('Pending', 'Confirmed')";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":doctor_id", $doctor_id);
            $stmt->bindParam(":appointment_date", $date);
            $stmt->bindParam(":appointment_time", $time);
            $stmt->execute();

            if($stmt->rowCount() > 0) {
                return "This time slot is already booked! Please choose another time.";
            }

            // Insert appointment with Pending status
            $query = "INSERT INTO appointments 
                     (patient_id, doctor_id, appointment_date, appointment_time, symptoms, appointment_type, additional_notes, status) 
                     VALUES (:patient_id, :doctor_id, :appointment_date, :appointment_time, :symptoms, :appointment_type, :additional_notes, 'Pending')";
            
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":patient_id", $patient_id);
            $stmt->bindParam(":doctor_id", $doctor_id);
            $stmt->bindParam(":appointment_date", $date);
            $stmt->bindParam(":appointment_time", $time);
            $stmt->bindParam(":symptoms", $symptoms);
            $stmt->bindParam(":appointment_type", $type);
            $stmt->bindParam(":additional_notes", $notes);
            
            if($stmt->execute()) {
                return "Appointment booked successfully! Waiting for doctor's approval.";
            } else {
                return "Error booking appointment!";
            }
        } catch(PDOException $e) {
            return "Database error: " . $e->getMessage();
        }
    }

    public function getPatientAppointments($patient_id) {
        $query = "SELECT a.*, d.name as doctor_name, d.specialization, d.phone as doctor_phone,
                         c.name as city_name
                 FROM appointments a 
                 LEFT JOIN doctors d ON a.doctor_id = d.id 
                 LEFT JOIN cities c ON d.city_id = c.id
                 WHERE a.patient_id = :patient_id 
                 ORDER BY a.appointment_date DESC, a.appointment_time DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":patient_id", $patient_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function cancelAppointment($appointment_id, $patient_id) {
        $query = "UPDATE appointments SET status = 'Cancelled' 
                 WHERE id = :id AND patient_id = :patient_id AND status = 'Pending'";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $appointment_id);
        $stmt->bindParam(":patient_id", $patient_id);
        
        return $stmt->execute();
    }
}
?>