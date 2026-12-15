<?php
session_start();
require_once "config.php";

if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$page = $_GET['page'] ?? 'article';
$usernameLogin = $_SESSION['username'] ?? 'admin';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Journal | Admin</title>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <style>
        body {
            background-color: #f0f9ff;
            color: #334155;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .navbar-custom {
            background-color: #e0f2fe;
            border-bottom: 1px solid #bae6fd;
        }
        #content {
            min-height: 460px;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-md navbar-custom shadow-sm sticky-top mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="admin.php?page=article">
                <i class="bi bi-journal-bookmark-fill me-2"></i>My Journal
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav ms-auto fw-semibold align-items-md-center gap-md-2">
                    <li class="nav-item">
                        <a class="nav-link <?= $page === 'dashboard' ? 'active text-primary' : '' ?>" href="admin.php?page=dashboard">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $page === 'article' ? 'active text-primary' : '' ?>" href="admin.php?page=article">Article</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?= $page === 'gallery' ? 'active text-primary' : '' ?>" href="admin.php?page=gallery">Gallery</a>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle text-primary" href="#" role="button" data-bs-toggle="dropdown">
                            <?= htmlspecialchars($usernameLogin, ENT_QUOTES, 'UTF-8') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="index.php">Lihat Landing Page</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main id="content" class="container pb-5">
        <?php
        if ($page === 'article') {
            include "article.php";
        } elseif ($page === 'gallery') {
            include "gallery.php";
        } else {
            $jumlahArtikel = 0;
            $jumlahGaleri = 0;
            $resCount = $conn->query("SELECT COUNT(*) AS total FROM article");
            if ($resCount && $rCount = $resCount->fetch_assoc()) {
                $jumlahArtikel = (int) $rCount['total'];
            }
            $resGal = $conn->query("SELECT COUNT(*) AS total FROM gallery");
            if ($resGal && $rGal = $resGal->fetch_assoc()) {
                $jumlahGaleri = (int) $rGal['total'];
            }
            ?>
            <h2 class="fw-bold mb-4">Dashboard</h2>
            <div class="row g-4">
                <div class="col-12 col-md-4">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted small">Total Article</div>
                                <div class="fs-2 fw-bold text-primary"><?= $jumlahArtikel ?></div>
                            </div>
                            <span class="badge rounded-pill text-bg-primary fs-5 p-3">
                                <i class="bi bi-file-earmark-text"></i>
                            </span>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4 d-flex justify-content-between align-items-center">
                            <div>
                                <div class="text-muted small">Total Gallery</div>
                                <div class="fs-2 fw-bold text-info"><?= $jumlahGaleri ?></div>
                            </div>
                            <span class="badge rounded-pill text-bg-info fs-5 p-3">
                                <i class="bi bi-images"></i>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            <?php
        }
        ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
