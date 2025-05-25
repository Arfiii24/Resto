<?php
include '../../connection/koneksi.php';

// Proses tambah menu
if (isset($_POST['tambah'])) {
    $nama = $_POST['nama'];
    $kategori = $_POST['kategori'];
    $harga = $_POST['harga'];
    $gambar = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    if ($gambar) {
        move_uploaded_file($tmp, "images/" . $gambar);
    }

    $stmt = $conn->prepare("INSERT INTO menu (nama, kategori, harga, gambar) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $nama, $kategori, $harga, $gambar);
    $stmt->execute();
    $stmt->close();

    header("Location: index.php");
    exit;
}

// Ambil data menu
$result = $conn->query("SELECT * FROM menu ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="bg-light">
    <div class="container py-5">
        <h2 class="text-center mb-4 text-primary">Admin - Kelola Menu</h2>
        <!-- Form Tambah Menu -->
        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">Tambah Menu</div>
            <div class="card-body">
                <form method="post" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label">Nama Menu</label>
                        <input type="text" name="nama" class="form-control" required />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select" required>
                            <option value="">--Pilih Kategori--</option>
                            <option value="Makanan">Makanan</option>
                            <option value="Minuman">Minuman</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Harga (Rp)</label>
                        <input type="number" name="harga" class="form-control" required min="0" />
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar</label>
                        <input type="file" name="gambar" class="form-control" accept="image/*" />
                    </div>
                    <button type="submit" name="tambah" class="btn btn-primary">Tambah Menu</button>
                    <a href="../" class="btn btn-secondary">Home</a>
                </form>
            </div>
        </div>

        <!-- Tabel Data Menu -->
        <div class="card shadow-sm">
            <div class="card-header bg-success text-white">Daftar Menu</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Kategori</th>
                                <th>Harga (Rp)</th>
                                <th>Gambar</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            while ($row = $result->fetch_assoc()) {
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['nama']) ?></td>
                                    <td><?= htmlspecialchars($row['kategori']) ?></td>
                                    <td><?= number_format($row['harga'], 0, ',', '.') ?></td>
                                    <td>
                                        <?php if ($row['gambar']) : ?>
                                            <img src="../../images/<?= $row['gambar'] ?>" alt="" class="img-fluid" width="100">
                                        <?php else: ?>
                                            <p>Tidak ada gambar</p>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="edit_menu.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                                        <a href="hapus_menu.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin hapus menu ini?')">Hapus</a>
                                    </td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>