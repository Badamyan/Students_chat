<?php
require_once __DIR__ . "/../../config/Database.php";

class FriendRequest {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    public function sendRequest($sender, $receiver) {
        $stmt = $this->conn->prepare("
            INSERT INTO friend_requests (sender_id, receiver_id)
            VALUES (?, ?)
        ");
        return $stmt->execute([$sender, $receiver]);
    }

    public function getRequests($userId) {
        $stmt = $this->conn->prepare("
            SELECT fr.id, fr.sender_id, s.username
            FROM friend_requests fr
            JOIN students s ON s.id = fr.sender_id
            WHERE fr.receiver_id = ? AND fr.status = 'pending'
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function accept($id, $sender, $receiver) {
        $this->conn->beginTransaction();

        $this->conn->prepare("UPDATE friend_requests SET status='accepted' WHERE id=?")
            ->execute([$id]);

        $this->conn->prepare("INSERT INTO friends (student_id, friend_id) VALUES (?, ?)")
            ->execute([$sender, $receiver]);

        $this->conn->prepare("INSERT INTO friends (student_id, friend_id) VALUES (?, ?)")
            ->execute([$receiver, $sender]);

        $this->conn->commit();

        return true;
    }

    public function reject($id) {
        $stmt = $this->conn->prepare("
            UPDATE friend_requests SET status='rejected' WHERE id=?
        ");
        return $stmt->execute([$id]);
    }
}