<?php
session_start();
require_once '../includes/auth_check.php';

$page_title = 'Tambah Menu — Kantin';
include '../includes/header.php';
?>

<div class="page-header">
    <h1><i class="bi bi-plus-circle"></i> Tambah Menu Baru</h1>
    <a href="index.php" class="btn-neu btn-neu-secondary">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div style="display:grid; grid-template-columns: 2fr 1fr; gap:20px;">

    <!-- Form -->
    <div class="card-neu">
        <form method="POST" action="store.php">

            <div class="form-group-neu">
                <label class="label-neu" for="nama_menu">Nama Menu <span style="color:red;">*</span></label>
                <input class="input-neu" type="text" id="nama_menu" name="nama_menu"
                       placeholder="Contoh: Nasi Goreng Spesial" required>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="form-group-neu">
                    <label class="label-neu" for="kategori_menu">Kategori <span style="color:red;">*</span></label>
                    <select class="input-neu" id="kategori_menu" name="kategori_menu" required>
                        <option value="">Pilih Kategori</option>
                        <option value="Makanan">Makanan</option>
                        <option value="Minuman">Minuman</option>
                        <option value="Snack">Snack</option>
                    </select>
                </div>

                <div class="form-group-neu">
                    <label class="label-neu" for="harga">Harga (Rp) <span style="color:red;">*</span></label>
                    <input class="input-neu" type="number" id="harga" name="harga"
                           placeholder="5000" min="0" required>
                </div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div class="form-group-neu">
                    <label class="label-neu" for="stok">Stok <span style="color:red;">*</span></label>
                    <input class="input-neu" type="number" id="stok" name="stok"
                           placeholder="10" min="0" required>
                </div>

                <div class="form-group-neu">
                    <label class="label-neu" for="status_menu">Status <span style="color:red;">*</span></label>
                    <select class="input-neu" id="status_menu" name="status_menu" required>
                        <option value="">Pilih Status</option>
                        <option value="Tersedia">Tersedia</option>
                        <option value="Habis">Habis</option>
                    </select>
                </div>
            </div>

            <div class="form-group-neu">
                <label class="label-neu" for="tanggal_input">Tanggal Input <span style="color:red;">*</span></label>
                <input class="input-neu" type="date" id="tanggal_input" name="tanggal_input"
                       value="<?= date('Y-m-d') ?>" required>
            </div>

            <div class="form-group-neu">
                <label class="label-neu" for="deskripsi">Deskripsi <span style="color:#999; font-weight:500;">(Opsional)</span></label>
                <textarea class="input-neu" id="deskripsi" name="deskripsi" rows="3"
                          placeholder="Deskripsi singkat tentang menu..."></textarea>
            </div>

            <hr class="divider-neu">

            <div style="display:flex; justify-content:space-between; align-items:center;">
                <button type="reset" class="btn-neu btn-neu-secondary">
                    <i class="bi bi-arrow-counterclockwise"></i> Reset
                </button>
                <button type="submit" class="btn-neu btn-neu-primary">
                    <i class="bi bi-save"></i> Simpan Menu
                </button>
            </div>
        </form>
    </div>

    <!-- Sidebar Info -->
    <div>
        <div class="card-neu" style="background:#FBDD00;">
            <h5 style="font-weight:800; margin-bottom:12px;">
                <i class="bi bi-lightbulb"></i> Petunjuk
            </h5>
            <ul style="font-size:0.875rem; font-weight:600; padding-left:18px; line-height:1.8;">
                <li>Field bertanda <span style="color:red;">*</span> wajib diisi</li>
                <li>Nama menu harus jelas</li>
                <li>Pilih kategori yang sesuai</li>
                <li>Harga dalam Rupiah (tanpa titik)</li>
                <li>Status <strong>Habis</strong> jika stok = 0</li>
            </ul>
        </div>

        <div class="card-neu" style="background:#14142B; color:white; margin-top:16px;">
            <h6 style="color:#FBDD00; font-weight:800; margin-bottom:8px;">
                <i class="bi bi-shield-check"></i> Keamanan Data
            </h6>
            <p style="font-size:0.8rem; color:#ccc; font-weight:500; margin:0;">
                Menu yang Anda tambahkan hanya akan terlihat oleh akun Anda sendiri.
            </p>
        </div>
    </div>

</div>

<?php include '../includes/footer.php'; ?>
