<?php
require_once './config/database.php';

class User {
    private $conn;
    private $table_name = "users";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function login($username, $password) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE username = :username LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && $user['password'] == $password) {
            return $user;
        }
        return false;
    }
    public function register($username, $password, $full_name, $email, $student_id) {
        $checkQuery = "SELECT user_id FROM " . $this->table_name . " WHERE username = :username";
        $stmt = $this->conn->prepare($checkQuery);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        
        if($stmt->rowCount() > 0){
            return false; 
        }

        $query = "INSERT INTO " . $this->table_name . " 
                  (username, password, full_name, email, student_id, role, is_active) 
                  VALUES (:username, :password, :full_name, :email, :student_id, 'Student', 1)";
        
        $stmt = $this->conn->prepare($query);
        $username = htmlspecialchars(strip_tags($username));
        $full_name = htmlspecialchars(strip_tags($full_name));
        $email = htmlspecialchars(strip_tags($email));
        $student_id = htmlspecialchars(strip_tags($student_id));
        $password = htmlspecialchars(strip_tags($password)); 

        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':student_id', $student_id);

        if($stmt->execute()) {
            return true;
        }
        return false;
    }

    public function getUserById($id) {
        $query = "SELECT * FROM " . $this->table_name . " WHERE user_id = :id LIMIT 0,1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    public function updateProfile($id, $full_name, $dob, $gender, $phone, $email, $avatar_path, $new_password = null) {
        $query = "UPDATE " . $this->table_name . " 
                  SET full_name = :full_name, 
                      date_of_birth = :dob, 
                      gender = :gender, 
                      phone = :phone, 
                      email = :email";
        
        if ($avatar_path) {
            $query .= ", avatar = :avatar";
        }

        if (!empty($new_password)) {
            $query .= ", password = :password";
        }

        $query .= " WHERE user_id = :id";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':full_name', $full_name);
        $stmt->bindParam(':dob', $dob);
        $stmt->bindParam(':gender', $gender);
        $stmt->bindParam(':phone', $phone);
        $stmt->bindParam(':email', $email);

        if ($avatar_path) {
            $stmt->bindParam(':avatar', $avatar_path);
        }

        if (!empty($new_password)) {
            $stmt->bindParam(':password', $new_password);
        }

        return $stmt->execute();
    }

    public function getAllStudents() {
        $query = "SELECT * FROM " . $this->table_name . " WHERE role = 'Student' ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>