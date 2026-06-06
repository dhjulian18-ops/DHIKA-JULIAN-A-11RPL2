<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title : 'Sistem Manajemen Menu Kantin' ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <link href="/Kantin/assets/css/neubrutalism.css" rel="stylesheet">
</head>
<body>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleSidebar()"></div>

<!-- Sidebar -->
<nav class="sidebar-neu" id="sidebar">
    <div class="sidebar-brand">
        <div style="font-size:2rem;"><i class="bi bi-shop-window"></i></div>
        <h4>Menu Kantin</h4>
        <small><i class="bi bi-person-fill"></i> <?= htmlspecialchars($_SESSION['user_name']) ?></small>
    </div>

    <ul class="sidebar-nav">
        <li>
            <a href="/Kantin/dashboard.php" 
               class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : '' ?>">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>
        </li>
        <li>
            <a href="/Kantin/menu/index.php"
               class="<?= strpos($_SERVER['PHP_SELF'], '/menu/') !== false ? 'active' : '' ?>">
                <i class="bi bi-list-ul"></i> Kelola Menu
            </a>
        </li>
        <li>
            <a href="/Kantin/laporan/menu_print.php"
               class="<?= strpos($_SERVER['PHP_SELF'], '/laporan/') !== false ? 'active' : '' ?>">
                <i class="bi bi-printer"></i> Laporan
            </a>
        </li>
        <li class="nav-logout" style="margin-top:auto; border-top: 2px solid #333; padding-top:8px;">
            <a href="/Kantin/auth/logout.php">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
        </li>
    </ul>
</nav>

<!-- Main Content -->
<div class="main-content">

    <!-- Mobile Topbar -->
    <div class="mobile-topbar">
        <button class="hamburger" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>
        <span style="font-weight:800;"><i class="bi bi-shop-window"></i> Menu Kantin</span>
    </div>
