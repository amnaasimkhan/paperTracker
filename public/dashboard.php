<?php
session_start();
require_once __DIR__ . '/../app/controllers/AuthController.php';
require_once __DIR__ . '/../app/controllers/PaperController.php';

$auth = new AuthController();
if (!$auth->isLoggedIn()) {
    header("Location: login.php");
    exit;
}

$controller = new PaperController();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_paper'])) {
    $controller->add($_POST['title'], $_POST['authors'], $_POST['year'], $_POST['url']);
    $_SESSION['success'] = "Paper added successfully!";
    header("Location: dashboard.php");
    exit;
}

if (isset($_GET['action'])) {
    if ($_GET['action'] === 'delete' && isset($_GET['id'])) {
        $controller->delete($_GET['id']);
        $_SESSION['success'] = "Paper deleted successfully!";
        header("Location: dashboard.php");
        exit;
    }
    if ($_GET['action'] === 'status' && isset($_GET['id']) && isset($_GET['status'])) {
        $controller->updateStatus($_GET['id'], $_GET['status']);
        $_SESSION['success'] = "Status updated successfully!";
        header("Location: dashboard.php");
        exit;
    }
    if ($_GET['action'] === 'logout') {
        $auth->logout();
    }
}

$papers = $controller->listPapers();
$total = count($papers);
$read = count(array_filter($papers, fn($p) => $p['status'] === 'read'));
$unread = $total - $read;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Paper Tracker</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4a90e2;
            --secondary-color: #50c878;
            --danger-color: #e74c3c;
            --warning-color: #f39c12;
            --dark-color: #2c3e50;
            --light-bg: #f8f9fa;
        }
        
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 2rem 0;
        }
        
        .main-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .header-section {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid #e9ecef;
        }
        
        .welcome-text {
            color: var(--dark-color);
            font-size: 1.8rem;
            font-weight: 700;
            margin: 0;
        }
        
        .welcome-subtitle {
            color: #6c757d;
            font-size: 0.95rem;
            margin-top: 0.25rem;
        }
        
        .stats-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 30px rgba(102, 126, 234, 0.3);
        }
        
        .stat-item {
            text-align: center;
            padding: 0.5rem;
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: 700;
            display: block;
        }
        
        .stat-label {
            font-size: 0.9rem;
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .add-paper-card {
            background: var(--light-bg);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
            border: 2px solid #e9ecef;
        }
        
        .section-title {
            color: var(--dark-color);
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        
        .btn-custom {
            border-radius: 10px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }
        
        .btn-add {
            background: var(--secondary-color);
            color: white;
        }
        
        .btn-add:hover {
            background: #45b369;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(80, 200, 120, 0.4);
        }
        
        .btn-logout {
            background: var(--danger-color);
            color: white;
        }
        
        .btn-logout:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }
        
        .table-container {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .table thead {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        
        .table thead th {
            border: none;
            padding: 1rem;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }
        
        .table tbody tr {
            transition: all 0.3s ease;
        }
        
        .table tbody tr:hover {
            background: #f8f9fa;
            transform: scale(1.01);
        }
        
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
        }
        
        .status-badge {
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .status-read {
            background: #d4edda;
            color: #155724;
        }
        
        .status-unread {
            background: #fff3cd;
            color: #856404;
        }
        
        .action-btn {
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-size: 0.85rem;
            margin: 0 0.2rem;
            transition: all 0.3s ease;
            border: none;
            color: white;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }
        
        .btn-mark-read {
            background: #28a745;
        }
        
        .btn-mark-unread {
            background: var(--warning-color);
        }
        
        .btn-delete {
            background: var(--danger-color);
        }
        
        .form-control {
            border-radius: 10px;
            border: 2px solid #e9ecef;
            padding: 0.7rem 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(74, 144, 226, 0.25);
        }
        
        .alert {
            border-radius: 10px;
            border: none;
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }
        
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.3;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="main-container">
        <!-- Header -->
        <div class="header-section">
            <div>
                <h1 class="welcome-text">
                    <i class="fas fa-book-reader"></i>
                    Welcome back, <?= htmlspecialchars($_SESSION['username']) ?>!
                </h1>
                <p class="welcome-subtitle">Manage your research papers effectively</p>
            </div>
            <a href="?action=logout" class="btn btn-custom btn-logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>

        <!-- Alert Messages -->
        <?php if (isset($_SESSION['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> <?= $_SESSION['success'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle"></i> <?= $_SESSION['error'] ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Stats Section -->
        <div class="stats-card">
            <div class="row">
                <div class="col-md-4 stat-item">
                    <span class="stat-number"><?= $total ?></span>
                    <span class="stat-label">Total Papers</span>
                </div>
                <div class="col-md-4 stat-item">
                    <span class="stat-number"><?= $read ?></span>
                    <span class="stat-label">Read</span>
                </div>
                <div class="col-md-4 stat-item">
                    <span class="stat-number"><?= $unread ?></span>
                    <span class="stat-label">Unread</span>
                </div>
            </div>
        </div>

        <!-- Add Paper Form -->
        <div class="add-paper-card">
            <h4 class="section-title">
                <i class="fas fa-plus-circle"></i> Add New Paper
            </h4>
            <form method="POST">
                <input type="hidden" name="add_paper" value="1">
                <div class="row g-3">
                    <div class="col-md-3">
                        <input type="text" name="title" placeholder="Paper Title" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <input type="text" name="authors" placeholder="Authors" class="form-control" required>
                    </div>
                    <div class="col-md-2">
                        <input type="number" name="year" placeholder="Year" class="form-control" min="1900" max="2100" required>
                    </div>
                    <div class="col-md-3">
                        <input type="url" name="url" placeholder="Paper URL (optional)" class="form-control">
                    </div>
                    <div class="col-md-1">
                        <button type="submit" class="btn btn-custom btn-add w-100">
                            <i class="fas fa-plus"></i> Add
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Papers Table -->
        <h4 class="section-title">
            <i class="fas fa-list"></i> Your Research Papers
        </h4>
        
        <?php if (empty($papers)): ?>
            <div class="empty-state">
                <i class="fas fa-file-alt"></i>
                <h4>No papers yet</h4>
                <p>Start by adding your first research paper above!</p>
            </div>
        <?php else: ?>
            <div class="table-container">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Authors</th>
                            <th>Year</th>
                            <th>URL</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($papers as $paper): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($paper['title']) ?></strong></td>
                                <td><?= htmlspecialchars($paper['authors']) ?></td>
                                <td><?= htmlspecialchars($paper['year']) ?></td>
                                <td>
                                    <?php if (!empty($paper['url'])): ?>
                                        <a href="<?= htmlspecialchars($paper['url']) ?>" target="_blank" class="text-primary">
                                            <i class="fas fa-external-link-alt"></i> Link
                                        </a>
                                    <?php else: ?>
                                        <span class="text-muted">N/A</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="status-badge status-<?= $paper['status'] ?>">
                                        <?= ucfirst($paper['status']) ?>
                                    </span>
                                </td>
                                <td>
                                    <?php if ($paper['status'] !== 'read'): ?>
                                        <a href="?action=status&id=<?= $paper['id'] ?>&status=read" 
                                           class="btn action-btn btn-mark-read">
                                            <i class="fas fa-check"></i> Read
                                        </a>
                                    <?php else: ?>
                                        <a href="?action=status&id=<?= $paper['id'] ?>&status=unread" 
                                           class="btn action-btn btn-mark-unread">
                                            <i class="fas fa-undo"></i> Unread
                                        </a>
                                    <?php endif; ?>
                                    <a href="?action=delete&id=<?= $paper['id'] ?>" 
                                       class="btn action-btn btn-delete"
                                       onclick="return confirm('Are you sure you want to delete this paper?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>