<?php
// session_start();
require_once 'config.php';

class Auth {
    private $conn;
    
    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    // User Registration
    public function register($username, $password, $email, $role, $user_data) {
        try {
            // Check if username exists
            $check_query = "SELECT id FROM users WHERE username = :username OR email = :email";
            $stmt = $this->conn->prepare($check_query);
            $stmt->bindParam(":username", $username);
            $stmt->bindParam(":email", $email);
            $stmt->execute();

            if($stmt->rowCount() > 0) {
                return "Username or Email already exists!";
            }

            // Insert into users table
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $user_query = "INSERT INTO users (username, password, email, role) 
                          VALUES (:username, :password, :email, :role)";
            
            $stmt = $this->conn->prepare($user_query);
            $stmt->bindParam(":username", $username);
            $stmt->bindParam(":password", $hashed_password);
            $stmt->bindParam(":email", $email);
            $stmt->bindParam(":role", $role);
            
            if($stmt->execute()) {
                $user_id = $this->conn->lastInsertId();
                
                // Insert into specific role table
                if($role == 'doctor') {
                    $this->registerDoctor($user_id, $user_data);
                } else if($role == 'patient') {
                    $this->registerPatient($user_id, $user_data);
                }
                
                return "Registration successful!";
            }
        } catch(PDOException $e) {
            return "Error: " . $e->getMessage();
        }
    }

    private function registerDoctor($user_id, $data) {
        $query = "INSERT INTO doctors (user_id, name, specialization, phone, address, city_id, experience_years, qualifications, fees) 
                 VALUES (:user_id, :name, :specialization, :phone, :address, :city_id, :experience, :qualifications, :fees)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":name", $data['name']);
        $stmt->bindParam(":specialization", $data['specialization']);
        $stmt->bindParam(":phone", $data['phone']);
        $stmt->bindParam(":address", $data['address']);
        $stmt->bindParam(":city_id", $data['city_id']);
        $stmt->bindParam(":experience", $data['experience']);
        $stmt->bindParam(":qualifications", $data['qualifications']);
        $stmt->bindParam(":fees", $data['fees']);
        
        return $stmt->execute();
    }

    private function registerPatient($user_id, $data) {
        $query = "INSERT INTO patients (user_id, name, phone, address, date_of_birth, gender) 
                 VALUES (:user_id, :name, :phone, :address, :dob, :gender)";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":user_id", $user_id);
        $stmt->bindParam(":name", $data['name']);
        $stmt->bindParam(":phone", $data['phone']);
        $stmt->bindParam(":address", $data['address']);
        $stmt->bindParam(":dob", $data['dob']);
        $stmt->bindParam(":gender", $data['gender']);
        
        return $stmt->execute();
    }

    // User Login
    public function login($username, $password) {
        $query = "SELECT id, username, password, role FROM users WHERE username = :username";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(":username", $username);
        $stmt->execute();

        if($stmt->rowCount() == 1) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if(password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                return true;
            }
        }
        return false;
    }

    // Check if user is logged in
    public function isLoggedIn() {
        return isset($_SESSION['user_id']);
    }

    // Logout
    public function logout() {
        session_destroy();
        header("Location: login.php");
        exit;
    }
}
?>