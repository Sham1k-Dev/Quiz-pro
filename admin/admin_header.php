<?php
/**
 * Admin Panel - Header
 */
require_once __DIR__ . '/../config.php';

// Admin tekshiruvi
if (!isset($_SESSION['admin_id'])) {
    header('Location: ' . BASE_URL . '/admin/');
    exit;
}

if (!isset($page_title)) {
    $page_title = 'Admin Panel';
}
?>
<!DOCTYPE html>
<html lang="uz">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($page_title); ?> - Quiz Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?php echo BASE_URL; ?>/assets/css/style.css" rel="stylesheet">
</head>
<body>

<div class="bg-animated">
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
    <div class="shape"></div>
</div>

<!-- Admin Navbar -->
<nav class="navbar navbar-expand-lg navbar-glass fixed-top">
    <div class="container-fluid px-3">
        <a class="navbar-brand" href="<?php echo BASE_URL; ?>/admin/dashboard.php">
            <i class="bi bi-shield-fill-check"></i> Admin Panel
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
            <i class="bi bi-list text-white fs-4"></i>
        </button>
        <div class="collapse navbar-collapse" id="adminNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'dashboard.php') ? 'active' : ''; ?>"
                       href="<?php echo BASE_URL; ?>/admin/dashboard.php">
                        <i class="bi bi-speedometer2 me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'subjects.php') ? 'active' : ''; ?>"
                       href="<?php echo BASE_URL; ?>/admin/subjects.php">
                        <i class="bi bi-book me-1"></i>Fanlar
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'questions.php') ? 'active' : ''; ?>"
                       href="<?php echo BASE_URL; ?>/admin/questions.php">
                        <i class="bi bi-question-circle me-1"></i>Savollar
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'import.php') ? 'active' : ''; ?>"
                       href="<?php echo BASE_URL; ?>/admin/import.php">
                        <i class="bi bi-cloud-upload me-1"></i>Import
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link <?php echo (basename($_SERVER['PHP_SELF']) == 'statistics.php') ? 'active' : ''; ?>"
                       href="<?php echo BASE_URL; ?>/admin/statistics.php">
                        <i class="bi bi-bar-chart me-1"></i>Statistika
                    </a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>/" target="_blank">
                        <i class="bi bi-eye me-1"></i>Saytni ko'rish
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo BASE_URL; ?>/admin/logout.php">
                        <i class="bi bi-box-arrow-right me-1"></i>Chiqish
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<div style="height: 70px;"></div>
<div class="container-fluid px-3 py-4">
