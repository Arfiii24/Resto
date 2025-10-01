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

$categories = [];
try {
    $stmt_cat = $pdo->query("SELECT category_id, category_name FROM categories ORDER BY category_name ASC");
    $categories = $stmt_cat->fetchAll();
} catch (PDOException $e) {
    die("Gagal mengambil data kategori: " . $e->getMessage());
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_name = trim($_POST['item_name']);
    $category_id = $_POST['category_id'];
    $price = $_POST['price'];
    $description = trim($_POST['description']);
    $is_available = $_POST['is_available'];
    $image_filename = '';

    if (empty($item_name) || empty($category_id) || empty($price)) {
        $errors[] = "Nama Menu, Kategori, dan Harga wajib diisi.";
    }

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $image = $_FILES['image'];
        $target_dir = "../../assets/images/menu/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $image_extension = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($image_extension, $allowed_extensions)) {
            if ($image['size'] <= 2000000) { // Max 2MB
                $image_filename = uniqid('menu_', true) . '.' . $image_extension;
                $target_file = $target_dir . $image_filename;
                if (!move_uploaded_file($image['tmp_name'], $target_file)) {
                    $errors[] = "Gagal mengunggah gambar.";
                }
            } else {
                $errors[] = "Ukuran gambar terlalu besar. Maksimal 2MB.";
            }
        } else {
            $errors[] = "Format gambar tidak valid. Hanya JPG, JPEG, PNG, GIF yang diizinkan.";
        }
    } else {
        $errors[] = "Gambar wajib diunggah.";
    }

    if (empty($errors)) {
        try {
            $sql = "INSERT INTO menu_items (item_id, item_name, category_id, description, price, image_url, is_available) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $pdo->prepare($sql);
            $item_id = 'item_' . bin2hex(random_bytes(10));
            $stmt->execute([$item_id, $item_name, $category_id, $description, $price, $image_filename, $is_available]);
            header("Location: index.php?status=success");
            exit();
        } catch (PDOException $e) {
            $errors[] = "Gagal menyimpan data ke database: " . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Menu Baru - Admin</title>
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
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2">Tambah Menu Baru</h1>
            <a href="index.php" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left"></i> Kembali ke Daftar Menu
            </a>
        </div>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error): ?>
                    <p class="mb-0"><?= htmlspecialchars($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <div class="card">
            <div class="card-body">
                <form action="tambah.php" method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="item_name" class="form-label">Nama Menu</label>
                                <input type="text" class="form-control" id="item_name" name="item_name" required>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="description" name="description" rows="5"></textarea>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="category_id" class="form-label">Kategori</label>
                                <select class="form-select" id="category_id" name="category_id" required>
                                    <option value="">Pilih Kategori</option>
                                    <?php foreach ($categories as $category): ?>
                                        <option value="<?= htmlspecialchars($category['category_id']) ?>"><?= htmlspecialchars($category['category_name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="price" class="form-label">Harga</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="price" name="price" required>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="is_available" class="form-label">Status</label>
                                <select class="form-select" id="is_available" name="is_available">
                                    <option value="1">Tersedia</option>
                                    <option value="0">Habis</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="image" class="form-label">Gambar Menu</label>
                                <input class="form-control" type="file" id="image" name="image" required>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary">Simpan Menu</button>
                    </div>
                </form>
            </div>
        </div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>