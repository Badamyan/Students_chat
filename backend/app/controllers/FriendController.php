<?php
require_once __DIR__ . "/../models/Friend.php";

class FriendController {
    private $friendModel;

    public function __construct() {
        $this->friendModel = new Friend();
    }

    // 📌 Ստանալ ընկերների ցուցակը
    public function getFriends() {
        $userId = $_GET['user_id'] ?? null;

        if (!$userId) {
            echo json_encode(["success" => false, "message" => "User ID required"]);
            return;
        }

        $friends = $this->friendModel->getFriends($userId);
        echo json_encode(["success" => true, "friends" => $friends]);
    }

    // 📌 Ստանալ բոլոր օգտատերերին (բացի արդեն ընկերներից)
    public function getUsers() {
        $userId = $_GET['user_id'] ?? null;

        if (!$userId) {
            echo json_encode(["success" => false, "message" => "User ID required"]);
            return;
        }

        $users = $this->friendModel->getUsers($userId);
        echo json_encode(["success" => true, "users" => $users]);
    }

    // 📌 Ընկեր ավելացնել
    public function addFriend() {
        $data = json_decode(file_get_contents("php://input"), true);

        $studentId = $data['student_id'] ?? null;
        $friendId  = $data['friend_id'] ?? null;

        if (!$studentId || !$friendId) {
            echo json_encode(["success" => false, "message" => "Invalid data"]);
            return;
        }

        $result = $this->friendModel->addFriend($studentId, $friendId);
        echo json_encode(["success" => $result]);
    }

    // 📌 Ընկեր հեռացնել
    public function removeFriend() {
        $data = json_decode(file_get_contents("php://input"), true);

        $studentId = $data['student_id'] ?? null;
        $friendId  = $data['friend_id'] ?? null;

        if (!$studentId || !$friendId) {
            echo json_encode(["success" => false, "message" => "Invalid data"]);
            return;
        }

        $result = $this->friendModel->removeFriend($studentId, $friendId);
        echo json_encode(["success" => $result]);
    }
}