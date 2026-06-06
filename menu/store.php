<?php
session_start();
require_once '../includes/auth_check.php';
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $nama_menu = trim($_POST['nama_menu']);
    $kategori_menu = $_POST['kategori_menu'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];
    $status_menu = $_POST['status_menu'];
    $tanggal_input = $_POST['tanggal_input'];
    $deskripsi = trim($_POST['deskripsi']);
    
    // Validasi input
    if (empty($nama_menu) || empty($kategori_menu) || empty($harga) || empty($stok) || empty($status_menu) || empty($tanggal_input)) {
        header('Location: create.php?error=empty');
        exit;
    }
    
    // Simpan ke database
    $stmt = $pdo->prepare("INSERT INTO menu (user_id, nama_menu, kategori_menu, harga, stok, status_menu, deskripsi, tanggal_input) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    
    if ($stmt->execute([$user_id, $nama_menu, $kategori_menu, $harga, $stok, $status_menu, $deskripsi, $tanggal_input])) {
        header('Location: index.php?success=created');
    } else {
        header('Location: create.php?error=failed');
    }
    exit;
} else {
    header('Location: create.php');
    exit;
}
?>
