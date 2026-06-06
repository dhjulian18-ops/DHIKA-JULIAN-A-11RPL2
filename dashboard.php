<?php
session_start();
require_once 'includes/auth_check.php';
require_once 'config/database.php';

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM menu WHERE user_id = ?");
$stmt->execute([$user_id]);
$total_menu = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM menu WHERE user_id = ? AND status_menu = 'Tersedia'");
$stmt->execute([$user_id]);
$menu_tersedia = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT COUNT(*) as total FROM menu WHERE user_id = ? AND status_menu = 'Habis'");
$stmt->execute([$user_id]);
$menu_habis = $stmt->fetch()['total'];

$stmt = $pdo->prepare("SELECT * FROM menu WHERE user_id = ? ORDER BY created_at DESC LIMIT 5");
$stmt->execute([$user_id]);
$menu_terbaru = $stmt->fetchAll();

$page_title = 'Dashboard — Kantin';
include 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <h1><i class="bi bi-speedometer2"></i> Dashboard</h1>
    <span style="font-weight:700; font-size:0.875rem; background:#14142B; color:#FBDD00; padding:6px 14px; border:3px solid #14142B;">
        <i class="bi bi-calendar3"></i> <?= date('d F Y') ?>
    </span>
</div>

<!-- Stat Cards -->
<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:16px; margin-bottom:28px;">

    <div class="stat-card" style="background:#FBDD00;">
        <div>
            <div class="stat-value"><?= $total_menu ?></div>
            <div class="stat-label">Total Menu</div>
        </div>
        <div class="stat-icon"><i class="bi bi-list-ul"></i></div>
    </div>

    <div class="stat-card" style="background:#E5E2FF;">
        <div>
            <div class="stat-value"><?= $menu_tersedia ?></div>
            <div class="stat-label">Tersedia</div>
        </div>
        <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
    </div>

    <div class="stat-card" style="background:#FFE0E5;">
        <div>
            <div class="stat-value"><?= $menu_habis ?></div>
            <div class="stat-label">Habis</div>
        </div>
        <div class="stat-icon"><i class="bi bi-x-circle"></i></div>
    </div>

</div>

<!-- Menu Terbaru -->
<div class="card-neu" style="padding:0; overflow:hidden;">
    <div style="display:flex; justify-content:space-between; align-items:center; padding:16px 20px; border-bottom:3px solid #14142B; background:#14142B;">
        <h5 style="color:#FBDD00; margin:0; font-weight:800;">
            <i class="bi bi-clock-history"></i> 5 Menu Terbaru
        </h5>
        <a href="menu/create.php" class="btn-neu btn-neu-primary btn-neu-sm">
            <i class="bi bi-plus-lg"></i> Tambah Menu
        </a>
    </div>

    <?php if (count($menu_terbaru) > 0): ?>
        <div style="overflow-x:auto;">
            <table class="table-neu">
                <thead>
                    <tr>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($menu_terbaru as $menu): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($menu['nama_menu']) ?></strong></td>
                        <td>
                            <span class="badge-neu badge-neu-info">
                                <?= htmlspecialchars($menu['kategori_menu']) ?>
                            </span>
                        </td>
                        <td><strong>Rp <?= number_format($menu['harga'], 0, ',', '.') ?></strong></td>
                        <td><?= $menu['stok'] ?></td>
                        <td>
                            <?php if ($menu['status_menu'] == 'Tersedia'): ?>
                                <span class="badge-neu badge-neu-success">Tersedia</span>
                            <?php else: ?>
                                <span class="badge-neu badge-neu-danger">Habis</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d/m/Y', strtotime($menu['tanggal_input'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state" style="margin:20px;">
            <i class="bi bi-inbox" style="display:block; margin-bottom:12px;"></i>
            <p style="font-weight:700;">Belum ada menu.</p>
            <a href="menu/create.php" class="btn-neu btn-neu-primary" style="margin-top:12px;">
                <i class="bi bi-plus-lg"></i> Tambah Menu Pertama
            </a>
        </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>
