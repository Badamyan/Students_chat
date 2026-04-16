<?php
require_once __DIR__ . "/../models/FriendRequest.php";

class FriendRequestController {
    private $model;

    public function __construct() {
        $this->model = new FriendRequest();
    }

    public function send() {
        $data = json_decode(file_get_contents("php://input"), true);

        $ok = $this->model->sendRequest($data['sender'], $data['receiver']);

        echo json_encode(["success" => $ok]);
    }

    public function get() {
        $userId = $_GET['user_id'];

        $data = $this->model->getRequests($userId);

        echo json_encode(["success" => true, "data" => $data]);
    }

    public function accept() {
        $data = json_decode(file_get_contents("php://input"), true);

        $ok = $this->model->accept($data['id'], $data['sender'], $data['receiver']);

        echo json_encode(["success" => $ok]);
    }

    public function reject() {
        $data = json_decode(file_get_contents("php://input"), true);

        $ok = $this->model->reject($data['id']);

        echo json_encode(["success" => $ok]);
    }
}