<?php
require_once __DIR__ . '/../../config/database.php';

class Paper {
    private $conn;
    private $table = "papers";

    public function __construct() {
        $db = new Database();
        $this->conn = $db->getConnection();
    }

    public function addPaper($title, $authors, $year, $url, $user_id) {
        $sql = "INSERT INTO {$this->table} (title, authors, year, url, user_id) 
                VALUES (:title, :authors, :year, :url, :user_id)";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':title', $title);
        $stmt->bindParam(':authors', $authors);
        $stmt->bindParam(':year', $year);
        $stmt->bindParam(':url', $url);
        $stmt->bindParam(':user_id', $user_id);
        return $stmt->execute();
    }

    public function getPapersByUser($user_id) {
        $sql = "SELECT * FROM {$this->table} WHERE user_id=:user_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':user_id', $user_id);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function updateStatus($paper_id, $status) {
        $sql = "UPDATE {$this->table} SET status=:status WHERE id=:paper_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':paper_id', $paper_id);
        return $stmt->execute();
    }

    public function deletePaper($paper_id) {
        $sql = "DELETE FROM {$this->table} WHERE id=:paper_id";
        $stmt = $this->conn->prepare($sql);
        $stmt->bindParam(':paper_id', $paper_id);
        return $stmt->execute();
    }
}
?>
