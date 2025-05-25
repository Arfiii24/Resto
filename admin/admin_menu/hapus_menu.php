<?php
include '../../connection/koneksi.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Hapus data menu
    $stmt = $conn->prepare("DELETE FROM menu WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: ./");
exit;
?>
