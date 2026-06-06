<?php
session_start();
require_once '../includes/auth_check.php';
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $menu_id = (int)$_POST['id'];
    $nama_menu = trim($_POST['nama_menu']);
    $kategori_menu = $_POST['kategori_menu'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $status_menu = $_POST['status_menu'];
    $tanggal_input = $_POST['tanggal_input'];
    $deskripsi = trim($_POST['deskripsi']);
    
    // Validasi input
    if (empty($nama_menu) || empty($kategori_menu) || empty($harga) || empty($stok) || empty($status_menu) || empty($tanggal_input)) {
        header('Location: edit.php?id=' . $menu_id . '&error=empty');
        exit;
    }
    
    // Update data dengan kondisi user_id untuk keamanan
    $stmt = $pdo->prepare("UPDATE menu 
                           SET nama_menu = ?, kategori_menu = ?, harga = ?, stok = ?, 
                               status_menu = ?, deskripsi = ?, tanggal_input = ? 
                           WHERE id = ? AND user_id = ?");
    
    if ($stmt->execute([$nama_menu, $kategori_menu, $harga, $stok, $status_menu, $deskripsi, $tanggal_input, $menu_id, $user_id])) {
        // Cek apakah ada data yang diupdate
        if ($stmt->rowCount() > 0) {
            header('Location: index.php?success=updated');
        } else {
            header('Location: index.php?error=access_denied');
        }
    } else {
        header('Location: edit.php?id=' . $menu_id . '&error=failed');
    }
    exit;
} else {
    header('Location: index.php');
    exit;
}
?>
