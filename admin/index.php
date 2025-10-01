<?php
// Path disesuaikan dengan struktur folder di atas
require_once '../api/koneksi/config.php';

// Keamanan: Pastikan pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php'); // Arahkan ke login jika belum login
    exit();
}

$user_id = $_SESSION['user_id'];
$admin_data = null;
$statistics = [
    'pending_orders' => 0,
    'revenue_today' => 0,
    'active_menus' => 0,
    'total_customers' => 0
];
$recent_orders = [];

try { 
    $user_id = $_SESSION['user_id'];
    $stmt_role = $pdo->prepare("SELECT nama, role, foto FROM users WHERE user_id = ?");
    $stmt_role->execute([$user_id]);
    $admin_data = $stmt_role->fetch();
    // Jika pengguna tidak ditemukan atau bukan admin, hentikan eksekusi
    if (!$admin_data || $admin_data['role'] !== 'admin') {
        // Alihkan ke halaman login atau halaman error
        header('Location: ../login.php?error=access_denied');
        exit();
    }

    // Ambil data untuk kartu statistik
    $statistics['pending_orders'] = $pdo->query("SELECT COUNT(order_id) FROM orders WHERE status = 'pending'")->fetchColumn();

    $stmt_revenue = $pdo->prepare("SELECT SUM(total_amount) FROM orders WHERE status = 'completed' AND DATE(order_date) = CURDATE()");
    $stmt_revenue->execute();
    $revenue = $stmt_revenue->fetchColumn();
    $statistics['revenue_today'] = $revenue ?: 0; // Jika null, jadikan 0

    $statistics['active_menus'] = $pdo->query("SELECT COUNT(item_id) FROM menu_items WHERE is_available = 1")->fetchColumn();
    
    $statistics['total_customers'] = $pdo->query("SELECT COUNT(user_id) FROM users WHERE role = 'customer'")->fetchColumn();

    // Ambil data untuk tabel pesanan terbaru
    $stmt_orders = $pdo->prepare(
       "SELECT o.order_id, u.nama as customer_name, o.order_date, o.total_amount, o.status 
        FROM orders o 
        JOIN users u ON o.user_id = u.user_id 
        WHERE o.status IN ('pending', 'processing') 
        ORDER BY o.order_date DESC 
        LIMIT 5"
    );
    $stmt_orders->execute();
    $recent_orders = $stmt_orders->fetchAll();

} catch (PDOException $e) {
    error_log("Query Gagal di Dasbor Admin: " . $e->getMessage());
    die("Terjadi kesalahan pada sistem. Silakan hubungi administrator.");
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Admin - Restoran Kita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .main-header {
            background-color: #fff;
            border-bottom: 1px solid #dee2e6;
        }
        .sidebar-body-custom {
            display: flex;
            flex-direction: column;
            justify-content: flex-start !important; /* Memaksa semua item rapat ke atas */
        }
    </style>
</head>
<body>

<div class="w-100">

    <?php
    require_once 'navbar/index.php';
    ?>

    <main class="container-fluid">
        <h1 class="h2 mb-4">Dasbor Admin</h1>

        <div class="row g-4 mb-4">
            <div class="col-md-6 col-lg-3">
                <div class="card bg-warning text-dark h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Pesanan Baru</h5>
                            <p class="fs-2 fw-bold"><?= $statistics['pending_orders'] ?></p>
                        </div>
                        <i class="bi bi-inbox-fill fs-1 text-dark opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card bg-success text-white h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Pendapatan Hari Ini</h5>
                            <p class="fs-4 fw-bold">Rp <?= number_format($statistics['revenue_today'], 0, ',', '.') ?></p>
                        </div>
                        <i class="bi bi-cash-coin fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card bg-info text-white h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Menu Aktif</h5>
                            <p class="fs-2 fw-bold"><?= $statistics['active_menus'] ?></p>
                        </div>
                        <i class="bi bi-book-half fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card bg-secondary text-white h-100">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="card-title">Pelanggan</h5>
                            <p class="fs-2 fw-bold"><?= $statistics['total_customers'] ?></p>
                        </div>
                        <i class="bi bi-people-fill fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
             <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i> Pesanan Perlu Tindakan</h5>
                <a href="pesanan/" class="btn btn-outline-primary btn-sm">Lihat Semua Pesanan</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>ID Pesanan</th>
                                <th>Pelanggan</th>
                                <th>Tanggal</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($recent_orders)): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Tidak ada pesanan yang perlu tindakan saat ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recent_orders as $order): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($order['order_id']) ?></td>
                                        <td><?= htmlspecialchars($order['customer_name']) ?></td>
                                        <td><?= htmlspecialchars(date('d M Y, H:i', strtotime($order['order_date']))) ?></td>
                                        <td>Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></td>
                                        <td>
                                            <?php
                                            $status = $order['status'];
                                            $badge_class = '';
                                            switch ($status) {
                                                case 'completed': $badge_class = 'bg-success'; break;
                                                case 'processing': $badge_class = 'bg-primary'; break;
                                                case 'cancelled': $badge_class = 'bg-danger'; break;
                                                default: $badge_class = 'bg-warning text-dark'; break;
                                            }
                                            ?>
                                            <span class="badge <?= $badge_class ?>"><?= ucfirst($status) ?></span>
                                        </td>
                                        <td class="text-center">
                                            <a href="pesanan/detail.php?id=<?= htmlspecialchars($order['order_id']) ?>" class="btn btn-primary btn-sm">Detail</a>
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