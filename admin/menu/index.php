<?php
require_once '../../api/koneksi/config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$stmt_role = $pdo->prepare("SELECT nama, role, foto FROM users WHERE user_id = ?");
$stmt_role->execute([$user_id]);
$admin_data = $stmt_role->fetch();

if (!$admin_data || $admin_data['role'] !== 'admin') {
    die('Akses ditolak.');
}

try {
    $sql = "SELECT mi.item_id, mi.item_name, mi.price, mi.image_url, mi.is_available, c.category_name 
            FROM menu_items mi
            LEFT JOIN categories c ON mi.category_id = c.category_id
            ORDER BY mi.created_at DESC";
    $stmt = $pdo->query($sql);
    $menu_items = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Gagal mengambil data menu: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Menu - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .main-header { background-color: #fff; border-bottom: 1px solid #dee2e6; }
        .menu-img { width: 80px; height: 80px; object-fit: cover; }
    </style>
</head>
<body>
<div class="w-100">
    <?php require_once '../navbar/index.php'; ?>
    <main class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2">Manajemen Menu</h1>
            <a href="tambah.php" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Menu Baru
            </a>
        </div>

        <?php if (isset($_GET['status'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php
            if ($_GET['status'] == 'success') {
                echo 'Menu baru berhasil ditambahkan.';
            } elseif ($_GET['status'] == 'edited') {
                echo 'Menu berhasil diperbarui.';
            } elseif ($_GET['status'] == 'deleted') {
                // Kita ganti pesannya
                echo 'Menu berhasil dihapus dari daftar.';
            } elseif ($_GET['status'] == 'archived') {
                echo 'Menu berhasil dinonaktifkan dan disembunyikan dari pelanggan.';
            }
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Gambar</th>
                                <th>Nama Menu</th>
                                <th>Kategori</th>
                                <th class="text-end">Harga</th>
                                <th class="text-center">Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($menu_items)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada menu yang ditambahkan.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($menu_items as $item): ?>
                                <tr>
                                    <td>
                                        <img src="../../assets/images/menu/<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['item_name']) ?>" class="img-thumbnail menu-img">
                                    </td>
                                    <td><?= htmlspecialchars($item['item_name']) ?></td>
                                    <td><?= htmlspecialchars($item['category_name'] ?? 'Tidak ada kategori') ?></td>
                                    <td class="text-end">Rp <?= number_format($item['price'], 0, ',', '.') ?></td>
                                    <td class="text-center">
                                        <?php if ($item['is_available']): ?>
                                            <span class="badge bg-success">Tersedia</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Habis</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-center">
                                        <a href="edit.php?id=<?= $item['item_id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-fill"></i></a>
                                        <a href="hapus.php?id=<?= $item['item_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus menu ini?')"><i class="bi bi-trash-fill"></i></a>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>