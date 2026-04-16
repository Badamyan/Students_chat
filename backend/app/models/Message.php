<?php
require_once __DIR__ . "/../../config/Database.php";

class Message {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    // Ստանալ հաղորդագրությունները
    public function getMessages($sender, $receiver) {
        $stmt = $this->conn->prepare("
            SELECT id, sender, receiver, message, created_at
            FROM messages
            WHERE (sender = ? AND receiver = ?)
               OR (sender = ? AND receiver = ?)
            ORDER BY created_at ASC
        ");
        $stmt->execute([$sender, $receiver, $receiver, $sender]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ուղարկել հաղորդագրություն
    public function sendMessage($sender, $receiver, $message) {
        $stmt = $this->conn->prepare("
            INSERT INTO messages (sender, receiver, message, created_at)
            VALUES (?, ?, ?, NOW())
        ");
        return $stmt->execute([$sender, $receiver, $message]);
    }
}