<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . '/../models/Paper.php';

class PaperController {
    private $paperModel;

    public function __construct() {
        $this->paperModel = new Paper();
    }

    public function add($title, $authors, $year, $url) {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /public/login.php");
            exit;
        }
        
        $user_id = $_SESSION['user_id'];
        if($this->paperModel->addPaper($title, $authors, $year, $url, $user_id)) {
            return true;
        } else {
            $_SESSION['error'] = "Failed to add paper.";
            return false;
        }
    }

    public function updateStatus($paper_id, $status) {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /public/login.php");
            exit;
        }
        
        if (!in_array($status, ['read', 'unread'])) {
            $_SESSION['error'] = "Invalid status.";
            return false;
        }
        
        return $this->paperModel->updateStatus($paper_id, $status);
    }

    public function delete($paper_id) {
        if (!isset($_SESSION['user_id'])) {
            header("Location: /public/login.php");
            exit;
        }
        
        return $this->paperModel->deletePaper($paper_id);
    }

    public function listPapers() {
        if (!isset($_SESSION['user_id'])) {
            return [];
        }
        
        $user_id = $_SESSION['user_id'];
        return $this->paperModel->getPapersByUser($user_id);
    }
}
?>