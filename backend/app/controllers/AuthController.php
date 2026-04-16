<?php
session_start();

require_once __DIR__ . "/../models/User.php";

class AuthController
{
    private $user;

    public function __construct()
    {
        $this->user = new User();
    }

    public function login()
    {
        $data = json_decode(file_get_contents("php://input"), true);
        $username = $data['username'] ?? '';
        $password = $data['password'] ?? '';

        $user = $this->user->login($username);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            echo json_encode(["success" => true, "user" => $user]);
        } else {
            echo json_encode(["success" => false, "message" => "Invalid login"]);
        }
    }

    // ================= REGISTER =================
    public function register()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        $fullName = trim($data['fullName'] ?? '');
        $email = trim($data['email'] ?? '');
        $username = trim($data['username'] ?? '');
        $password = $data['password'] ?? '';
        $confirmPassword = $data['confirmPassword'] ?? '';

        if (!$fullName || !$email || !$username || !$password) {
            echo json_encode(["success" => false, "message" => "Fill all fields"]);
            return;
        }

        if ($password !== $confirmPassword) {
            echo json_encode(["success" => false, "message" => "Passwords do not match"]);
            return;
        }

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        $result = $this->user->register($fullName, $email, $username, $hashedPassword);

        if ($result) {
            echo json_encode(["success" => true, "message" => "Registration successful"]);
        } else {
            echo json_encode(["success" => false, "message" => "Username or Email already exists"]);
        }
    }
    public function updateProfile()
    {
        $data = json_decode(file_get_contents("php://input"), true);

        $id = $data['id'] ?? null;
        $fullName = $data['full_name'] ?? '';
        $email = $data['email'] ?? '';
        $username = $data['username'] ?? '';

        if (!$id) {
            echo json_encode(["success" => false, "message" => "Missing user id"]);
            return;
        }

        $stmt = $this->user->updateProfile($id, $fullName, $email, $username);

        if ($stmt) {
            echo json_encode(["success" => true]);
        } else {
            echo json_encode(["success" => false, "message" => "Update failed"]);
        }
    }
}
