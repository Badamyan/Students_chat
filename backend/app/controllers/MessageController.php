<?php
require_once __DIR__ . "/../models/Message.php";

class MessageController {
    private $messageModel;

    public function __construct() {
        $this->messageModel = new Message();
    }

    // Ստանալ երկկողմանի հաղորդագրությունները
    public function getMessages() {
        $sender = $_GET['sender'] ?? null;
        $receiver = $_GET['receiver'] ?? null;

        if (!$sender || !$receiver) {
            echo json_encode(["success" => false, "message" => "Invalid data"]);
            return;
        }

        $messages = $this->messageModel->getMessages($sender, $receiver);
        echo json_encode(["success" => true, "messages" => $messages]);
    }

    // Ուղարկել հաղորդագրություն
    public function sendMessage() {
        $data = json_decode(file_get_contents("php://input"), true);

        $sender = $data['sender'] ?? null;
        $receiver = $data['receiver'] ?? null;
        $message = trim($data['message'] ?? '');

        if (!$sender || !$receiver || !$message) {
            echo json_encode(["success" => false, "message" => "Invalid data"]);
            return;
        }

        $result = $this->messageModel->sendMessage($sender, $receiver, $message);
        echo json_encode(["success" => $result]);
    }
}