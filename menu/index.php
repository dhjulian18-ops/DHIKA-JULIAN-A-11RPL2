<?php
session_start();
require_once '../includes/auth_check.php';
require_once '../config/database.php';

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("SELECT * FROM menu WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$user_id]);
$menus = $stmt->fetchAll();

$page_title = 'Kelola Menu — Kantin';
include '../includes/header.php';
?>

<div class="page-header">
    <h1><i class="bi bi-list-ul"></i> Kelola Menu</h1>
    <a href="create.php" class="btn-neu btn-neu-primary">
        <i class="bi bi-plus-lg"></i> Tambah Menu Baru
    </a>
</div>

<?php if (isset($_GET['success'])): ?>
    <div class="alert-neu alert-neu-success">
        <i class="bi bi-check-circle-fill"></i>
        <?php
            if ($_GET['success'] == 'created') echo 'Menu berhasil ditambahkan!';
            elseif ($_GET['success'] == 'updated') echo 'Menu berhasil diperbarui!';
            elseif ($_GET['success'] == 'deleted') echo 'Menu berhasil dihapus!';
        ?>
    </div>
<?php endif; ?>

<?php if (isset($_GET['error'])): ?>
    <div class="alert-neu alert-neu-danger">
        <i class="bi bi-shield-x"></i>
        <?php
            if ($_GET['error'] == 'access_denied') echo 'Akses ditolak — data bukan milik Anda!';
        ?>
    </div>
<?php endif; ?>

<div class="card-neu" style="padding:0; overflow:hidden;">
    <?php if (count($menus) > 0): ?>
        <div style="overflow-x:auto;">
            <table class="table-neu">
                <thead>
                    <tr>
                        <th style="width:40px;">No</th>
                        <th>Nama Menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th style="width:100px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($menus as $i => $menu): ?>
                    <tr>
                        <td style="text-align:center; font-weight:700;"><?= $i + 1 ?></td>
                        <td>
                            <strong><?= htmlspecialchars($menu['nama_menu']) ?></strong>
                            <?php if ($menu['deskripsi']): ?>
                                <br><small style="color:#666; font-weight:500;">
                                    <?= htmlspecialchars(substr($menu['deskripsi'], 0, 45)) ?>...
                                </small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <span class="badge-neu badge-neu-info">
                                <?= htmlspecialchars($menu['kategori_menu']) ?>
                            </span>
                        </td>
                        <td><strong>Rp <?= number_format($menu['harga'], 0, ',', '.') ?></strong></td>
                        <td style="text-align:center;"><?= $menu['stok'] ?></td>
                        <td>
                            <?php if ($menu['status_menu'] == 'Tersedia'): ?>
                                <span class="badge-neu badge-neu-success">Tersedia</span>
                            <?php else: ?>
                                <span class="badge-neu badge-neu-danger">Habis</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d/m/Y', strtotime($menu['tanggal_input'])) ?></td>
                        <td>
                            <div style="display:flex; gap:6px;">
                                <a href="edit.php?id=<?= $menu['id'] ?>" 
                                   class="btn-neu btn-neu-sm" style="background:#FFD600;" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <button onclick="confirmDelete(<?= $menu['id'] ?>)" 
                                        class="btn-neu btn-neu-danger btn-neu-sm" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <i class="bi bi-inbox" style="display:block; margin-bottom:12px;"></i>
            <p style="font-weight:700; font-size:1.1rem;">Belum ada menu.</p>
            <a href="create.php" class="btn-neu btn-neu-primary" style="margin-top:16px;">
                <i class="bi bi-plus-lg"></i> Tambah Menu Pertama
            </a>
        </div>
    <?php endif; ?>
</div>

<?php include '../includes/footer.php'; ?>
