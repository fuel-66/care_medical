<?php
require_once __DIR__ . '/../config.php';

class AdminFunctions {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // City Management
    public function addCity($name) {
        $query = "INSERT INTO cities (name) VALUES (:name)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":name", $name);
        return $stmt->execute();
    }

    public function deleteCity($id) {
        $query = "DELETE FROM cities WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        return $stmt->execute();
    }

    public function getAllCities() {
        $query = "SELECT * FROM cities ORDER BY name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Doctor Management
    public function addDoctor($data) {
        // First create user account
        require_once __DIR__ . '/../auth.php';
        $auth = new Auth();
        
        $user_data = [
            'name' => $data['name'],
            'specialization' => $data['specialization'],
            'phone' => $data['phone'],
            'address' => $data['address'],
            'city_id' => $data['city_id'],
            'experience' => $data['experience'],
            'qualifications' => $data['qualifications'],
            'fees' => $data['fees']
        ];
        
        return $auth->register($data['username'], $data['password'], $data['email'], 'doctor', $user_data);
    }

    public function deleteDoctor($id) {
        // Get user_id first
        $query = "SELECT user_id FROM doctors WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        $doctor = $stmt->fetch(PDO::FETCH_ASSOC);

        if($doctor) {
            // Delete from doctors table
            $query = "DELETE FROM doctors WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $id);
            $stmt->execute();

            // Delete from users table
            $query = "DELETE FROM users WHERE id = :user_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":user_id", $doctor['user_id']);
            return $stmt->execute();
        }
        return false;
    }

    public function getAllDoctors() {
        $query = "SELECT d.*, c.name as city_name, u.email 
                 FROM doctors d 
                 LEFT JOIN cities c ON d.city_id = c.id 
                 LEFT JOIN users u ON d.user_id = u.id 
                 ORDER BY d.name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Patient Management
    public function getAllPatients() {
        $query = "SELECT p.*, u.email, u.username 
                 FROM patients p 
                 LEFT JOIN users u ON p.user_id = u.id 
                 ORDER BY p.name";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function deletePatient($id) {
        // Similar to deleteDoctor
        $query = "SELECT user_id FROM patients WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();
        $patient = $stmt->fetch(PDO::FETCH_ASSOC);

        if($patient) {
            $query = "DELETE FROM patients WHERE id = :id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":id", $id);
            $stmt->execute();

            $query = "DELETE FROM users WHERE id = :user_id";
            $stmt = $this->conn->prepare($query);
            $stmt->bindParam(":user_id", $patient['user_id']);
            return $stmt->execute();
        }
        return false;
    }
}
?>