<?php
session_start();
require_once '../includes/auth_check.php';
require_once '../config/database.php';

$user_id   = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];

// Ambil semua menu milik user login
$stmt = $pdo->prepare("SELECT * FROM menu WHERE user_id = ? ORDER BY kategori_menu, nama_menu");
$stmt->execute([$user_id]);
$menus = $stmt->fetchAll();

// Set header untuk download file Excel (.xls via HTML table)
$filename = 'laporan_menu_' . strtolower(str_replace(' ', '_', $user_name)) . '_' . date('Ymd') . '.xls';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=\"$filename\"");
header("Pragma: no-cache");
header("Expires: 0");
?>
<html>
<head>
    <meta charset="UTF-8">
    <!--[if gte mso 9]>
    <xml>
        <x:ExcelWorkbook>
            <x:ExcelWorksheets>
                <x:ExcelWorksheet>
                    <x:Name>Laporan Menu</x:Name>
                </x:ExcelWorksheet>
            </x:ExcelWorksheets>
        </x:ExcelWorkbook>
    </xml>
    <![endif]-->
</head>
<body>

<table border="0" cellpadding="4" cellspacing="0">
    <tr>
        <td colspan="8"><strong>LAPORAN DAFTAR MENU KANTIN SEKOLAH</strong></td>
    </tr>
    <tr>
        <td colspan="8">Penjual: <?= htmlspecialchars($user_name) ?></td>
    </tr>
    <tr>
        <td colspan="8">Tanggal Cetak: <?= date('d F Y') ?></td>
    </tr>
    <tr><td colspan="8"></td></tr>
</table>

<table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse;">
    <thead>
        <tr style="background-color:#14142B; color:#FBDD00;">
            <th>No</th>
            <th>Nama Menu</th>
            <th>Kategori</th>
            <th>Harga (Rp)</th>
            <th>Stok</th>
            <th>Status</th>
            <th>Deskripsi</th>
            <th>Tanggal Input</th>
        </tr>
    </thead>
    <tbody>
        <?php if (count($menus) > 0): ?>
            <?php foreach ($menus as $i => $menu): ?>
            <tr>
                <td align="center"><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($menu['nama_menu']) ?></td>
                <td><?= htmlspecialchars($menu['kategori_menu']) ?></td>
                <td align="right"><?= number_format($menu['harga'], 0, ',', '.') ?></td>
                <td align="center"><?= $menu['stok'] ?></td>
                <td><?= htmlspecialchars($menu['status_menu']) ?></td>
                <td><?= htmlspecialchars($menu['deskripsi'] ?? '-') ?></td>
                <td align="center"><?= date('d/m/Y', strtotime($menu['tanggal_input'])) ?></td>
            </tr>
            <?php endforeach; ?>

            <!-- Baris Total -->
            <tr style="background-color:#F0EDE8;">
                <td colspan="3" align="right"><strong>Total Menu</strong></td>
                <td colspan="5"><strong><?= count($menus) ?> item</strong></td>
            </tr>
            <tr>
                <td colspan="3" align="right"><strong>Menu Tersedia</strong></td>
                <td colspan="5">
                    <?php echo count(array_filter($menus, fn($m) => $m['status_menu'] == 'Tersedia')); ?> item
                </td>
            </tr>
            <tr>
                <td colspan="3" align="right"><strong>Menu Habis</strong></td>
                <td colspan="5">
                    <?php echo count(array_filter($menus, fn($m) => $m['status_menu'] == 'Habis')); ?> item
                </td>
            </tr>
        <?php else: ?>
            <tr>
                <td colspan="8" align="center">Tidak ada data menu</td>
            </tr>
        <?php endif; ?>
    </tbody>
</table>

</body>
</html>
