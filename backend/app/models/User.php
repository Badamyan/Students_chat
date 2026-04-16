<?php
class User
{
    private $conn;

    public function __construct()
    {
        // Կցում ենք DB connection
        require_once __DIR__ . "/../../config/Database.php";
        $this->conn = Database::getConnection();
    }

    public function register($fullName, $email, $username, $password)
    {
        // Ստուգում, արդյոք username կամ email արդեն կա
        $stmt = $this->conn->prepare("SELECT id FROM students WHERE username = ? OR email = ?");
        $stmt->execute([$username, $email]);
        if ($stmt->rowCount() > 0) {
            return false; // արդեն կա
        }

        // Ստուգում ենք՝ սա առաջին օգտատե՞րն է
        $countStmt = $this->conn->query("SELECT COUNT(*) as total FROM students");
        $count = $countStmt->fetch(PDO::FETCH_ASSOC)['total'];

        $isAdmin = ($count == 0) ? 1 : 0;

        // Insert նոր օգտատեր
        $stmt = $this->conn->prepare("INSERT INTO students (full_name,email,username,password,created_at) VALUES (?,?,?,?,NOW())");
        return $stmt->execute([$fullName, $email, $username, $password]);
    }
    public function login($username)
    {
        $stmt = $this->conn->prepare("SELECT * FROM students WHERE username=?");
        $stmt->execute([$username]);

        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
    public function updateProfile($id, $fullName, $email, $username)
    {
        $stmt = $this->conn->prepare("
        UPDATE students 
        SET full_name=?, email=?, username=? 
        WHERE id=?
    ");

        return $stmt->execute([$fullName, $email, $username, $id]);
    }
}
