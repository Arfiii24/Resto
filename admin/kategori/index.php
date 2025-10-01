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

$category_to_edit = null;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? 'add';
    $category_name = trim($_POST['category_name']);
    $description = trim($_POST['description']);
    $category_id = $_POST['category_id'] ?? null;

    if (empty($category_name)) {
        $errors[] = "Nama kategori tidak boleh kosong.";
    }

    if (empty($errors)) {
        try {
            if ($action === 'add') {
                $new_id = 'cat_' . bin2hex(random_bytes(8));
                $sql = "INSERT INTO categories (category_id, category_name, description) VALUES (?, ?, ?)";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$new_id, $category_name, $description]);
                header("Location: index.php?status=added");
            } elseif ($action === 'edit' && $category_id) {
                $sql = "UPDATE categories SET category_name = ?, description = ? WHERE category_id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$category_name, $description, $category_id]);
                header("Location: index.php?status=edited");
            }
            exit();
        } catch (PDOException $e) {
            $errors[] = "Operasi database gagal: " . $e->getMessage();
        }
    }
}

if (isset($_GET['action'])) {
    $action = $_GET['action'];
    $id = $_GET['id'] ?? null;

    if ($action === 'edit' && $id) {
        $stmt = $pdo->prepare("SELECT * FROM categories WHERE category_id = ?");
        $stmt->execute([$id]);
        $category_to_edit = $stmt->fetch();
    } elseif ($action === 'delete' && $id) {
        try {
            $stmt = $pdo->prepare("DELETE FROM categories WHERE category_id = ?");
            $stmt->execute([$id]);
            header("Location: index.php?status=deleted");
            exit();
        } catch (PDOException $e) {
            die("Gagal menghapus kategori: " . $e->getMessage());
        }
    }
}

try {
    $stmt_categories = $pdo->query("SELECT * FROM categories ORDER BY created_at DESC");
    $categories = $stmt_categories->fetchAll();
} catch (PDOException $e) {
    die("Gagal mengambil data kategori: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Kategori - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .main-header { background-color: #fff; border-bottom: 1px solid #dee2e6; }
    </style>
</head>
<body>
<div class="w-100">
    <?php require_once '../navbar/index.php'; ?>
    <main class="container-fluid">
        <h1 class="h2 mb-4">Manajemen Kategori</h1>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5><?= $category_to_edit ? 'Edit Kategori' : 'Tambah Kategori Baru' ?></h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger">
                                <?php foreach ($errors as $error): ?>
                                    <p class="mb-0"><?= htmlspecialchars($error) ?></p>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <form action="index.php" method="POST">
                            <input type="hidden" name="action" value="<?= $category_to_edit ? 'edit' : 'add' ?>">
                            <?php if ($category_to_edit): ?>
                                <input type="hidden" name="category_id" value="<?= htmlspecialchars($category_to_edit['category_id']) ?>">
                            <?php endif; ?>

                            <div class="mb-3">
                                <label for="category_name" class="form-label">Nama Kategori</label>
                                <input type="text" class="form-control" id="category_name" name="category_name" value="<?= htmlspecialchars($category_to_edit['category_name'] ?? '') ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="description" name="description" rows="4"><?= htmlspecialchars($category_to_edit['description'] ?? '') ?></textarea>
                            </div>
                            <div class="d-flex justify-content-end">
                                <?php if ($category_to_edit): ?>
                                    <a href="index.php" class="btn btn-secondary me-2">Batal</a>
                                <?php endif; ?>
                                <button type="submit" class="btn btn-primary"><?= $category_to_edit ? 'Update Kategori' : 'Simpan Kategori' ?></button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Nama Kategori</th>
                                        <th>Deskripsi</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (empty($categories)): ?>
                                        <tr>
                                            <td colspan="3" class="text-center text-muted">Belum ada kategori.</td>
                                        </tr>
                                    <?php else: ?>
                                        <?php foreach ($categories as $category): ?>
                                        <tr>
                                            <td><?= htmlspecialchars($category['category_name']) ?></td>
                                            <td><?= htmlspecialchars($category['description']) ?></td>
                                            <td class="text-center">
                                                <a href="index.php?action=edit&id=<?= $category['category_id'] ?>" class="btn btn-warning btn-sm"><i class="bi bi-pencil-fill"></i></a>
                                                <a href="index.php?action=delete&id=<?= $category['category_id'] ?>" class="btn btn-danger btn-sm" onclick="return confirm('Menghapus kategori akan mempengaruhi menu terkait. Anda yakin?')"><i class="bi bi-trash-fill"></i></a>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>