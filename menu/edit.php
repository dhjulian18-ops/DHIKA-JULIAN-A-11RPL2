<?php
session_start();
require_once '../includes/auth_check.php';
require_once '../config/database.php';

$user_id  = $_SESSION['user_id'];
$menu_id  = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$stmt = $pdo->prepare("SELECT * FROM menu WHERE id = ? AND user_id = ?");
$stmt->execute([$menu_id, $user_id]);
$menu = $stmt->fetch();

if (!$menu) {
    header('Location: index.php?error=access_denied');
    exit;
}

$page_title = 'Edit Menu — Kantin';
include '../includes/header.php';
?>

<div class="page-header">
    <h1><i class="bi bi-pencil-square"></i> Edit Menu</h1>
    <a href="index.php" class="btn-neu btn-neu-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div style="display:grid; grid-template-columns: 2fr 1fr; gap:20px;">

    <!-- Form Edit -->
    <div class="card-neu">
        <form method="POST" action="update.php">
            <input type="hidden" name="id" value="<?= $menu['id'] ?>">

            <div class="form-group-neu">
                <label class="label-neu" for="nama_menu">Nama Menu <span style="color:red;">*</span></label>
                <input class="input-neu" type="text" id="nama_menu" name="nama_menu"
                       value="<?= htmlspecialchars($menu['nama_menu']) ?>" required>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="form-group-neu">
                    <label class="label-neu" for="kategori_menu">Kategori <span style="color:red;">*</span></label>
                    <select class="input-neu" id="kategori_menu" name="kategori_menu" required>
                        <option value="">Pilih Kategori</option>
                        <option value="Makanan"  <?= $menu['kategori_menu'] == 'Makanan'  ? 'selected' : '' ?>>Makanan</option>
                        <option value="Minuman"  <?= $menu['kategori_menu'] == 'Minuman'  ? 'selected' : '' ?>>Minuman</option>
                        <option value="Snack"    <?= $menu['kategori_menu'] == 'Snack'    ? 'selected' : '' ?>>Snack</option>
                    </select>
                </div>

                <div class="form-group-neu">
                    <label class="label-neu" for="harga">Harga (Rp) <span style="color:red;">*</span></label>
                    <input class="input-neu" type="number" id="harga" name="harga"
                           value="<?= $menu['harga'] ?>" min="0" required>
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="form-group-neu">
                    <label class="label-neu" for="stok">Stok <span style="color:red;">*</span></label>
                    <input class="input-neu" type="number" id="stok" name="stok"
                           value="<?= $menu['stok'] ?>" min="0" required>
                </div>

                <div class="form-group-neu">
                    <label class="label-neu" for="status_menu">Status <span style="color:red;">*</span></label>
                    <select class="input-neu" id="status_menu" name="status_menu" required>
                        <option value="">Pilih Status</option>
                        <option value="Tersedia" <?= $menu['status_menu'] == 'Tersedia' ? 'selected' : '' ?>>Tersedia</option>
                        <option value="Habis"    <?= $menu['status_menu'] == 'Habis'    ? 'selected' : '' ?>>Habis</option>
                    </select>
                </div>
            </div>

            <div class="form-group-neu">
                <label class="label-neu" for="tanggal_input">Tanggal Input <span style="color:red;">*</span></label>
                <input class="input-neu" type="date" id="tanggal_input" name="tanggal_input"
                       value="<?= $menu['tanggal_input'] ?>" required>
            </div>

            <div class="form-group-neu">
                <label class="label-neu" for="deskripsi">Deskripsi</label>
                <textarea class="input-neu" id="deskripsi" name="deskripsi" rows="3"><?= htmlspecialchars($menu['deskripsi']) ?></textarea>
            </div>

            <hr class="divider-neu">

            <div style="display:flex; justify-content:space-between; align-items:center;">
                <a href="index.php" class="btn-neu btn-neu-secondary">
                    <i class="bi bi-x-lg"></i> Batal
                </a>
                <button type="submit" class="btn-neu btn-neu-primary">
                    <i class="bi bi-save"></i> Update Menu
                </button>
            </div>
        </form>
    </div>

    <!-- Info Panel -->
    <div>
        <div class="card-neu" style="background:#F5F5F0;">
            <h6 style="font-weight:800; margin-bottom:12px;">
                <i class="bi bi-info-circle"></i> Info Record
            </h6>
            <table style="font-size:0.85rem; font-weight:600; width:100%;">
                <tr>
                    <td style="padding:4px 0; color:#666;">Dibuat</td>
                    <td style="padding:4px 0;">:</td>
                    <td style="padding:4px 0;"><?= date('d/m/Y H:i', strtotime($menu['created_at'])) ?></td>
                </tr>
                <tr>
                    <td style="padding:4px 0; color:#666;">Diupdate</td>
                    <td style="padding:4px 0;">:</td>
                    <td style="padding:4px 0;"><?= date('d/m/Y H:i', strtotime($menu['updated_at'])) ?></td>
                </tr>
                <tr>
                    <td style="padding:4px 0; color:#666;">ID Menu</td>
                    <td style="padding:4px 0;">:</td>
                    <td style="padding:4px 0;">#<?= $menu['id'] ?></td>
                </tr>
            </table>
        </div>

        <div class="card-neu" style="background:#E8334A; color:white; margin-top:16px;">
            <h6 style="font-weight:800; margin-bottom:8px;">
                <i class="bi bi-trash3"></i> Zona Berbahaya
            </h6>
            <p style="font-size:0.8rem; font-weight:500; margin-bottom:12px;">
                Hapus menu ini secara permanen dari sistem.
            </p>
            <button onclick="confirmDelete(<?= $menu['id'] ?>)"
                    class="btn-neu btn-neu-sm" style="background:white; color:#E8334A; border-color:white;">
                <i class="bi bi-trash3-fill"></i> Hapus Menu Ini
            </button>
        </div>
    </div>

</div>

<?php include '../includes/footer.php'; ?>
