<?php
require_once '../../api/koneksi/config.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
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

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die('ID Pesanan tidak valid.');
}
$order_id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['status'])) {
        $new_status = $_POST['status'];
        try {
            $stmt_update = $pdo->prepare("UPDATE orders SET status = ? WHERE order_id = ?");
            $stmt_update->execute([$new_status, $order_id]);
            header("Location: detail.php?id=" . $order_id . "&update=success");
            exit();
        } catch (PDOException $e) {
            die("Gagal memperbarui status: " . $e->getMessage());
        }
    }
}

try {
    $stmt_order = $pdo->prepare(
       "SELECT o.*, u.nama as customer_name, u.email, u.no_telfon, u.address 
        FROM orders o 
        JOIN users u ON o.user_id = u.user_id 
        WHERE o.order_id = ?"
    );
    $stmt_order->execute([$order_id]);
    $order = $stmt_order->fetch();

    if (!$order) {
        die("Pesanan tidak ditemukan.");
    }

    $stmt_items = $pdo->prepare(
       "SELECT oi.*, mi.item_name 
        FROM order_items oi 
        JOIN menu_items mi ON oi.item_id = mi.item_id 
        WHERE oi.order_id = ?"
    );
    $stmt_items->execute([$order_id]);
    $order_items = $stmt_items->fetchAll();

} catch (PDOException $e) {
    die("Gagal mengambil data pesanan: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Pesanan #<?= htmlspecialchars($order['order_id']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { background-color: #f8f9fa; }
        .main-header { background-color: #fff; border-bottom: 1px solid #dee2e6; }
        .proof-thumbnail {
    max-height: 200px; 
    width: 100%;       
    object-fit: cover; 
    cursor: pointer;
    border-radius: .5rem;
}
    </style>
</head>
<body>

<div class="w-100">
    <?php require_once '../navbar/index.php'; ?>

    <main class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1 class="h2">Detail Pesanan #<?= htmlspecialchars($order['order_id']) ?></h1>
            <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Manajemen Pesanan</a>
        </div>

        <?php if (isset($_GET['update']) && $_GET['update'] == 'success'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                Status pesanan berhasil diperbarui.
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><h5 class="mb-0">Ringkasan Pesanan</h5></div>
                    <div class="card-body">
                        <p><strong>ID Pesanan:</strong><br><?= htmlspecialchars($order['order_id']) ?></p>
                        <p><strong>Tanggal Pesan:</strong><br><?= htmlspecialchars(date('d F Y, H:i', strtotime($order['order_date']))) ?></p>
                        <p><strong>Total Pembayaran:</strong><br>Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></p>
                        <p class="mb-0"><strong>Status Saat Ini:</strong><br>
                            <span class="badge fs-6 bg-<?= ['pending' => 'warning text-dark', 'processing' => 'primary', 'completed' => 'success', 'cancelled' => 'danger'][$order['status']] ?? 'secondary' ?>">
                                <?= ucfirst($order['status']) ?>
                            </span>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><h5 class="mb-0">Informasi Pelanggan</h5></div>
                    <div class="card-body">
                        <p><strong>Nama:</strong><br><?= htmlspecialchars($order['customer_name']) ?></p>
                        <p><strong>Email:</strong><br><?= htmlspecialchars($order['email']) ?></p>
                        <p><strong>No. Telepon:</strong><br><?= htmlspecialchars($order['no_telfon']) ?></p>
                        <p class="mb-0"><strong>Alamat:</strong><br><?= nl2br(htmlspecialchars($order['address'])) ?></p>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><h5 class="mb-0">Bukti Pembayaran</h5></div>
                    <div class="card-body">
                        <?php if (!empty($order['foto'])): ?>
                            <a href="#" data-bs-toggle="modal" data-bs-target="#proofModal">
                                <img src="/resto/assets/images/bukti/<?= htmlspecialchars($order['foto']) ?>" class="proof-thumbnail" alt="Bukti Pembayaran">
                            </a>
                        <?php else: ?>
                            <p class="text-muted mb-0">Tidak ada bukti pembayaran yang diunggah.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                 <div class="card h-100">
                    <div class="card-header"><h5 class="mb-0">Aksi / Verifikasi</h5></div>
                    <div class="card-body d-flex flex-column justify-content-center">
                        <form action="detail.php?id=<?= htmlspecialchars($order['order_id']) ?>" method="POST">
                            <div class="mb-3">
                                <label for="status" class="form-label">Ubah Status Pesanan</label>
                                <select name="status" id="status" class="form-select">
                                    <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="processing" <?= $order['status'] == 'processing' ? 'selected' : '' ?>>Processing</option>
                                    <option value="completed" <?= $order['status'] == 'completed' ? 'selected' : '' ?>>Completed</option>
                                    <option value="cancelled" <?= $order['status'] == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                            </div>
                            <div class="d-grid"><button type="submit" class="btn btn-primary">Update Status</button></div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header"><h5>Item Dipesan</h5></div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Produk</th>
                                        <th class="text-end">Harga Satuan</th>
                                        <th class="text-center">Jumlah</th>
                                        <th class="text-end">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($order_items as $item): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($item['item_name']) ?></td>
                                        <td class="text-end">Rp <?= number_format($item['unit_price'], 0, ',', '.') ?></td>
                                        <td class="text-center"><?= htmlspecialchars($item['quantity']) ?></td>
                                        <td class="text-end">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="fw-bold">
                                        <td colspan="3" class="text-end">Total Keseluruhan</td>
                                        <td class="text-end fs-5">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<div class="modal fade" id="proofModal" tabindex="-1" aria-labelledby="proofModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="proofModalLabel">Bukti Pembayaran Penuh</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body text-center">
        <img src="/resto/assets/images/bukti/<?= htmlspecialchars($order['foto']) ?>" class="img-fluid" alt="Bukti Pembayaran Penuh">
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>