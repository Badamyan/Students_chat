<?php
require_once __DIR__ . "/../../config/Database.php";

class Friend {
    private $conn;

    public function __construct() {
        $this->conn = Database::getConnection();
    }

    // Ստանալ ընկերների ցուցակը
    public function getFriends($userId) {
        $stmt = $this->conn->prepare("
            SELECT s.id, s.username, s.full_name, s.profile_picture
            FROM friends f
            JOIN students s ON s.id = f.friend_id
            WHERE f.student_id = ?
            ORDER BY s.username
        ");
        $stmt->execute([$userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ստանալ բոլոր օգտատերերին (բացի արդեն ընկերներից)
    public function getUsers($userId) {
        $stmt = $this->conn->prepare("
            SELECT id, username, full_name
            FROM students
            WHERE id != ?
            AND id NOT IN (
                SELECT friend_id FROM friends WHERE student_id = ?
            )
            ORDER BY username
        ");
        $stmt->execute([$userId, $userId]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Ընկեր ավելացնել (երկկողմանի)
    public function addFriend($studentId, $friendId) {
        try {
            $this->conn->beginTransaction();

            $stmt1 = $this->conn->prepare("
                INSERT INTO friends (student_id, friend_id, created_at)
                VALUES (?, ?, NOW())
            ");
            $stmt1->execute([$studentId, $friendId]);

            $stmt2 = $this->conn->prepare("
                INSERT INTO friends (student_id, friend_id, created_at)
                VALUES (?, ?, NOW())
            ");
            $stmt2->execute([$friendId, $studentId]);

            $this->conn->commit();
            return true;
        } catch (Exception $e) {
            $this->conn->rollBack();
            return false;
        }
    }

    // Ընկեր հեռացնել
    public function removeFriend($studentId, $friendId) {
        $stmt = $this->conn->prepare("
            DELETE FROM friends
            WHERE (student_id = ? AND friend_id = ?)
               OR (student_id = ? AND friend_id = ?)
        ");
        return $stmt->execute([$studentId, $friendId, $friendId, $studentId]);
    }
}