<?php
require_once '../../api/koneksi/config.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt_role = $pdo->prepare("SELECT role FROM users WHERE user_id = ?");
$stmt_role->execute([$user_id]);
$admin_role = $stmt_role->fetchColumn();

if ($admin_role !== 'admin') {
    die('Akses ditolak.');
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: index.php');
    exit();
}
$item_id = $_GET['id'];

try {
    $sql = "UPDATE menu_items SET is_available = 0 WHERE item_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$item_id]);
    
    if ($stmt->rowCount() > 0) {
        header("Location: index.php?status=archived");
    } else {
        header("Location: index.php?status=error");
    }
    exit();

} catch (PDOException $e) {
    die("Gagal menonaktifkan menu: " . $e->getMessage());
}