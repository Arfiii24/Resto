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
    
    if (isset($_POST['action']) && $_POST['action'] === 'verify_payment') {
        $verification_status = $_POST['verification_status'];
        $admin_id = $_SESSION['user_id'];
        $notes = ($verification_status === 'approved') ? 'Pembayaran dikonfirmasi oleh admin.' : 'Pembayaran ditolak oleh admin.';
        $new_order_status = ($verification_status === 'approved') ? 'processing' : 'cancelled';
        $new_payment_status = ($verification_status === 'approved') ? 'paid' : 'failed';

        try {
            $pdo->beginTransaction();
            $sql_verify = "INSERT INTO verifications (verification_id, order_id, admin_id, status, notes) VALUES (?, ?, ?, ?, ?)";
            $stmt_verify = $pdo->prepare($sql_verify);
            $verify_id = 'verif_' . bin2hex(random_bytes(8));
            $stmt_verify->execute([$verify_id, $order_id, $admin_id, $verification_status, $notes]);
            $sql_update_order = "UPDATE orders SET status = ?, payment_status = ? WHERE order_id = ?";
            $stmt_update_order = $pdo->prepare($sql_update_order);
            $stmt_update_order->execute([$new_order_status, $new_payment_status, $order_id]);
            $pdo->commit();
            header("Location: detail.php?id=" . $order_id . "&verify=success");
            exit();
        } catch (Exception $e) {
            $pdo->rollBack();
            die("Gagal memverifikasi pesanan: " . $e->getMessage());
        }
    }

    if (isset($_POST['action']) && $_POST['action'] === 'complete_order') {
        try {
            $stmt_complete = $pdo->prepare("UPDATE orders SET status = 'completed' WHERE order_id = ?");
            $stmt_complete->execute([$order_id]);
            header("Location: detail.php?id=" . $order_id . "&update=completed");
            exit();
        } catch (PDOException $e) {
            die("Gagal menyelesaikan pesanan: " . $e->getMessage());
        }
    }
}

try {
    $stmt_order = $pdo->prepare("SELECT o.*, u.nama as customer_name, u.email, u.no_telfon, u.address FROM orders o JOIN users u ON o.user_id = u.user_id WHERE o.order_id = ?");
    $stmt_order->execute([$order_id]);
    $order = $stmt_order->fetch();
    if (!$order) {
        die("Pesanan tidak ditemukan.");
    }
    $stmt_items = $pdo->prepare("SELECT oi.*, mi.item_name FROM order_items oi JOIN menu_items mi ON oi.item_id = mi.item_id WHERE oi.order_id = ?");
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
        .proof-thumbnail { max-height: 200px; width: 100%; object-fit: cover; cursor: pointer; border-radius: .5rem; }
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

        <?php if (isset($_GET['verify']) && $_GET['verify'] == 'success'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">Verifikasi pesanan berhasil disimpan.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
        <?php elseif (isset($_GET['update']) && $_GET['update'] == 'completed'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">Pesanan telah ditandai sebagai Selesai.<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>
        <?php endif; ?>

        <div class="row g-4">
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><h5 class="mb-0">Ringkasan Pesanan</h5></div>
                    <div class="card-body">
                        <p><strong>Tanggal Pesan:</strong><br><?= htmlspecialchars(date('d F Y, H:i', strtotime($order['order_date']))) ?></p>
                        <p><strong>Total Pembayaran:</strong><br>Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></p>
                        <p><strong>Status Pesanan:</strong><br><span class="badge fs-6 bg-<?= ['pending' => 'warning text-dark', 'processing' => 'primary', 'completed' => 'success', 'cancelled' => 'danger'][$order['status']] ?? 'secondary' ?>"><?= ucfirst($order['status']) ?></span></p>
                         <p class="mb-0"><strong>Status Pembayaran:</strong><br><span class="badge fs-6 bg-<?= ['pending' => 'warning text-dark', 'paid' => 'success', 'failed' => 'danger'][$order['payment_status']] ?? 'secondary' ?>"><?= ucfirst($order['payment_status']) ?></span></p>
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
                            <a href="#" data-bs-toggle="modal" data-bs-target="#proofModal"><img src="/resto/assets/images/bukti/<?= htmlspecialchars($order['foto']) ?>" class="proof-thumbnail" alt="Bukti Pembayaran"></a>
                        <?php else: ?>
                            <p class="text-muted mb-0">Tidak ada bukti pembayaran yang diunggah.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card h-100">
                    <div class="card-header"><h5 class="mb-0">Aksi Pesanan</h5></div>
                    <div class="card-body d-flex flex-column justify-content-center">
                        <?php if ($order['status'] == 'pending'): ?>
                            <p class="text-muted text-center">Pesanan ini menunggu verifikasi pembayaran.</p>
                            <form action="detail.php?id=<?= htmlspecialchars($order['order_id']) ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin dengan tindakan ini?');">
                                <input type="hidden" name="action" value="verify_payment">
                                <div class="d-grid gap-2">
                                    <button type="submit" name="verification_status" value="approved" class="btn btn-success"><i class="bi bi-check-circle-fill"></i> Setujui Pembayaran</button>
                                    <button type="submit" name="verification_status" value="rejected" class="btn btn-danger"><i class="bi bi-x-circle-fill"></i> Tolak Pembayaran</button>
                                </div>
                            </form>
                        <?php elseif ($order['status'] == 'processing'): ?>
                            <p class="text-muted text-center">Pesanan sedang diproses/dibuat. Tandai selesai jika sudah diserahkan ke pelanggan.</p>
                            <form action="detail.php?id=<?= htmlspecialchars($order['order_id']) ?>" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menyelesaikan pesanan ini?');">
                                <input type="hidden" name="action" value="complete_order">
                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary"><i class="bi bi-check2-all"></i> Tandai sebagai Selesai</button>
                                </div>
                            </form>
                        <?php else: ?>
                            <p class="text-center">Tidak ada aksi lebih lanjut untuk pesanan ini.</p>
                            <p class="text-center mb-0">Status Final: <span class="badge fs-6 bg-<?= ['completed' => 'success', 'cancelled' => 'danger'][$order['status']] ?? 'secondary' ?>"><?= ucfirst($order['status']) ?></span></p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header"><h5>Item Dipesan</h5></div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table">
                                <thead><tr><th>Produk</th><th class="text-end">Harga Satuan</th><th class="text-center">Jumlah</th><th class="text-end">Subtotal</th></tr></thead>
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
                                <tfoot><tr class="fw-bold"><td colspan="3" class="text-end">Total Keseluruhan</td><td class="text-end fs-5">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></td></tr></tfoot>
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
      <div class="modal-header"><h5 class="modal-title" id="proofModalLabel">Bukti Pembayaran Penuh</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
      <div class="modal-body text-center"><img src="/resto/assets/images/bukti/<?= htmlspecialchars($order['foto']) ?>" class="img-fluid" alt="Bukti Pembayaran Penuh"></div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>