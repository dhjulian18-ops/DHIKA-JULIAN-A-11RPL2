<?php
session_start();
require_once '../includes/auth_check.php';
require_once '../config/database.php';

$user_id = $_SESSION['user_id'];
$menu_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Hapus data dengan kondisi user_id untuk keamanan
$stmt = $pdo->prepare("DELETE FROM menu WHERE id = ? AND user_id = ?");

if ($stmt->execute([$menu_id, $user_id])) {
    // Cek apakah ada data yang dihapus
    if ($stmt->rowCount() > 0) {
        header('Location: index.php?success=deleted');
    } else {
        header('Location: index.php?error=access_denied');
    }
} else {
    header('Location: index.php?error=failed');
}
exit;
?>
