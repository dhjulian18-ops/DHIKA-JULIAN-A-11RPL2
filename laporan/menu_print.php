<?php
session_start();
require_once '../includes/auth_check.php';
require_once '../config/database.php';

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

$stmt = $pdo->prepare("SELECT * FROM menu WHERE user_id = ? ORDER BY kategori_menu, nama_menu");
$stmt->execute([$user_id]);
$menus = $stmt->fetchAll();

$total_menu     = count($menus);
$total_tersedia = count(array_filter($menus, fn($m) => $m['status_menu'] == 'Tersedia'));
$total_habis    = count(array_filter($menus, fn($m) => $m['status_menu'] == 'Habis'));

$page_title = 'Laporan Menu — Kantin';
include '../includes/header.php';
?>

<div class="page-header no-print">
    <h1><i class="bi bi-printer"></i> Laporan Menu</h1>
    <div style="display:flex; gap:10px;">
        <a href="export_excel.php" class="btn-neu btn-neu-success">
            <i class="bi bi-file-earmark-spreadsheet"></i> Export Excel
        </a>
        <button onclick="window.print()" class="btn-neu btn-neu-primary">
            <i class="bi bi-printer-fill"></i> Cetak PDF
        </button>
    </div>
</div>

<!-- Laporan Card -->
<div class="card-neu" id="printArea">

    <!-- Header Laporan -->
    <div style="text-align:center; border-bottom:3px solid #14142B; padding-bottom:20px; margin-bottom:24px;">
        <div style="font-size:2.5rem;"><i class="bi bi-shop-window"></i></div>
        <h2 style="font-size:1.5rem; margin:8px 0 4px;">LAPORAN DAFTAR MENU KANTIN</h2>
        <p style="font-weight:600; color:#666; margin:0;">Sistem Manajemen Menu Kantin Sekolah</p>
    </div>

    <div style="display:flex; justify-content:space-between; margin-bottom:20px; font-weight:700;">
        <div>
            <span style="color:#666; text-transform:uppercase; font-size:0.8rem;">Penjual</span><br>
            <span style="font-size:1.1rem;"><?= htmlspecialchars($user_name) ?></span>
        </div>
        <div style="text-align:right;">
            <span style="color:#666; text-transform:uppercase; font-size:0.8rem;">Tanggal Cetak</span><br>
            <span style="font-size:1.1rem;"><?= date('d F Y') ?></span>
        </div>
    </div>

    <!-- Ringkasan -->
    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:12px; margin-bottom:24px;">
        <div style="border:3px solid #14142B; padding:14px; text-align:center; background:#FBDD00;">
            <div style="font-size:1.8rem; font-weight:800;"><?= $total_menu ?></div>
            <div style="font-size:0.8rem; font-weight:700; text-transform:uppercase;">Total Menu</div>
        </div>
        <div style="border:3px solid #14142B; padding:14px; text-align:center; background:#E5E2FF;">
            <div style="font-size:1.8rem; font-weight:800;"><?= $total_tersedia ?></div>
            <div style="font-size:0.8rem; font-weight:700; text-transform:uppercase;">Tersedia</div>
        </div>
        <div style="border:3px solid #14142B; padding:14px; text-align:center; background:#FFE0E5;">
            <div style="font-size:1.8rem; font-weight:800;"><?= $total_habis ?></div>
            <div style="font-size:0.8rem; font-weight:700; text-transform:uppercase;">Habis</div>
        </div>
    </div>

    <!-- Tabel -->
    <?php if ($total_menu > 0): ?>
        <div style="overflow-x:auto;">
            <table class="table-neu">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Deskripsi</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($menus as $i => $menu): ?>
                    <tr>
                        <td style="text-align:center;"><?= $i + 1 ?></td>
                        <td><strong><?= htmlspecialchars($menu['nama_menu']) ?></strong></td>
                        <td><?= htmlspecialchars($menu['kategori_menu']) ?></td>
                        <td><strong>Rp <?= number_format($menu['harga'], 0, ',', '.') ?></strong></td>
                        <td style="text-align:center;"><?= $menu['stok'] ?></td>
                        <td><?= htmlspecialchars($menu['status_menu']) ?></td>
                        <td style="font-size:0.85rem; color:#555;">
                            <?= $menu['deskripsi'] ? htmlspecialchars(substr($menu['deskripsi'], 0, 40)) . '...' : '-' ?>
                        </td>
                        <td><?= date('d/m/Y', strtotime($menu['tanggal_input'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- Tanda Tangan -->
        <div style="display:flex; justify-content:flex-end; margin-top:48px;">
            <div style="text-align:center; width:220px;">
                <p style="font-weight:600; margin-bottom:64px;">Penjual Kantin,</p>
                <div style="border-top:3px solid #14142B; padding-top:8px;">
                    <strong><?= htmlspecialchars($user_name) ?></strong>
                </div>
            </div>
        </div>

    <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-inbox" style="display:block; margin-bottom:12px;"></i>
            <p style="font-weight:700;">Belum ada menu untuk dicetak.</p>
        </div>
    <?php endif; ?>

</div>

<style>
@media print {
    .no-print, .sidebar-neu, .mobile-topbar { display: none !important; }
    .main-content { margin-left: 0 !important; padding: 0 !important; }
    .card-neu { box-shadow: none !important; border: 2px solid #14142B !important; }
    body { background: white !important; }
}
</style>

<?php include '../includes/footer.php'; ?>
