<?php
include '../../connection/koneksi.php';

if (!isset($_GET['id'])) {
    header("Location: ./admin/admin_menu/");
    exit;
}

$id = intval($_GET['id']);

// Ambil data menu
$stmt = $conn->prepare("SELECT * FROM menu WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$menu = $result->fetch_assoc();
$stmt->close();

if (!$menu) {
    echo "Menu tidak ditemukan.";
    exit;
}

if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $gambar = $menu['gambar'];

    if (!empty($_FILES['gambar']['name'])) {
        $gambar = $_FILES['gambar']['name'];
        $tmp = $_FILES['gambar']['tmp_name'];
        move_uploaded_file($tmp, "../../images/" . $gambar);
    }

    $stmt = $conn->prepare("UPDATE menu SET nama = ?, kategori = ?, harga = ?, gambar = ? WHERE id = ?");
    $stmt->bind_param("ssisi", $nama, $kategori, $harga, $gambar, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <title>Edit Menu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="bg-light">

    <div class="container py-5">
        <h2 class="text-center mb-4 text-primary">Edit Menu</h2>

        <div class="card shadow-sm mx-auto" style="max-width: 500px;">
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Nama Menu:</label>
                        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($menu['nama']) ?>" required />
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kategori:</label>
                        <select name="kategori" class="form-select" required>
                            <option value="Makanan" <?= $menu['kategori'] == 'Makanan' ? 'selected' : '' ?>>Makanan</option>
                            <option value="Minuman" <?= $menu['kategori'] == 'Minuman' ? 'selected' : '' ?>>Minuman</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Harga (Rp):</label>
                        <input type="number" name="harga" class="form-control" value="<?= $menu['harga'] ?>" required min="0" />
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gambar Saat Ini:</label><br />
                        <?php if ($menu['gambar']): ?>
                            <img src="../../images/<?= htmlspecialchars($menu['gambar']) ?>" alt="<?= htmlspecialchars($menu['nama']) ?>" class="img-thumbnail mt-2" style="max-width: 150px;" />
                        <?php else: ?>
                            <p class="text-muted">Tidak ada gambar</p>
                        <?php endif; ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Ganti Gambar:</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*" />
                    </div>

                    <div class="d-grid">
                        <button type="submit" name="update" class="btn btn-success">Update Menu</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="text-center mt-4">
            <a href="./" class="btn btn-secondary">Kembali ke Daftar Menu</a>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>