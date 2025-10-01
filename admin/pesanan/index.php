<?php
require '../../api/koneksi/config.php';

// Keamanan: Pastikan pengguna sudah login DAN adalah admin
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
$user_id = $_SESSION['user_id'];
$stmt_role = $pdo->prepare("SELECT nama, role, foto FROM users WHERE user_id = ?");
$stmt_role->execute([$user_id]);
$admin_data = $stmt_role->fetch();
if (!$admin_data || $admin_data['role'] !== 'admin') {
    die('Akses ditolak. Anda bukan admin.');
}

// Logika untuk Filter, Pencarian, dan Paginasi
$filter_status = $_GET['status'] ?? ''; // Ambil status dari URL, defaultnya string kosong
$search_query = $_GET['search'] ?? ''; // Ambil query pencarian

// Paginasi
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$results_per_page = 15;
$start_from = ($page - 1) * $results_per_page;

// Membangun Query SQL secara dinamis
$sql_base = "FROM orders o JOIN users u ON o.user_id = u.user_id";
$where_clauses = ["1=1"];
$params = [];

if (!empty($filter_status)) {
    $where_clauses[] = "o.status = ?";
    $params[] = $filter_status;
}
if (!empty($search_query)) {
    $where_clauses[] = "(o.order_id LIKE ? OR u.nama LIKE ?)";
    $params[] = "%$search_query%";
    $params[] = "%$search_query%";
}

$sql_where = " WHERE " . implode(" AND ", $where_clauses);

// Dapatkan total hasil untuk paginasi
$sql_total = "SELECT COUNT(o.order_id) " . $sql_base . $sql_where;
$stmt_total = $pdo->prepare($sql_total);
$stmt_total->execute($params);
$total_results = $stmt_total->fetchColumn();
$total_pages = ceil($total_results / $results_per_page);

// Dapatkan data pesanan untuk halaman saat ini
$sql_data = "SELECT o.order_id, u.nama as customer_name, o.order_date, o.total_amount, o.status " . $sql_base . $sql_where . " ORDER BY o.order_date DESC LIMIT ?, ?";
$params_data = array_merge($params, [$start_from, $results_per_page]);

// PDO tidak bisa langsung bind integer di LIMIT, jadi kita set tipe datanya
$stmt_data = $pdo->prepare($sql_data);
foreach ($params_data as $key => $value) {
    if (is_int($value)) {
        $stmt_data->bindValue($key + 1, $value, PDO::PARAM_INT);
    } else {
        $stmt_data->bindValue($key + 1, $value, PDO::PARAM_STR);
    }
}
$stmt_data->execute();
$orders = $stmt_data->fetchAll();

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pesanan - Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body { display: flex; min-height: 100vh; background-color: #f8f9fa; }
        .sidebar { width: 280px; min-height: 100vh; }
        .content { flex-grow: 1; padding: 2rem; }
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
    require_once '../navbar/index.php';
    ?>
<main class="content">
    <h1 class="h2 mb-4">Manajemen Pesanan</h1>

    <div class="card mb-4">
        <div class="card-body">
            <form action="index.php" method="GET" class="row g-3 align-items-center">
                <div class="col-md-5">
                    <input type="text" name="search" class="form-control" placeholder="Cari ID Pesanan atau Nama Pelanggan..." value="<?= htmlspecialchars($search_query) ?>">
                </div>
                <div class="col-md-5">
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="pending" <?= $filter_status == 'pending' ? 'selected' : '' ?>>Pending</option>
                        <option value="processing" <?= $filter_status == 'processing' ? 'selected' : '' ?>>Processing</option>
                        <option value="completed" <?= $filter_status == 'completed' ? 'selected' : '' ?>>Completed</option>
                        <option value="cancelled" <?= $filter_status == 'cancelled' ? 'selected' : '' ?>>Cancelled</option>
                    </select>
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            Daftar Semua Pesanan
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
                        <?php if (empty($orders)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">Tidak ada pesanan yang cocok dengan kriteria Anda.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($orders as $order): ?>
                                <tr>
                                    <td><?= htmlspecialchars($order['order_id']) ?></td>
                                    <td><?= htmlspecialchars($order['customer_name']) ?></td>
                                    <td><?= htmlspecialchars(date('d M Y, H:i', strtotime($order['order_date']))) ?></td>
                                    <td>Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></td>
                                    <td>
                                        <?php // Logika badge sama seperti di dasbor ?>
                                        <span class="badge bg-<?= [
                                            'pending' => 'warning text-dark', 
                                            'processing' => 'primary', 
                                            'completed' => 'success', 
                                            'cancelled' => 'danger'
                                        ][$order['status']] ?? 'secondary' ?>">
                                            <?= ucfirst($order['status']) ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <a href="detail.php?id=<?= htmlspecialchars($order['order_id']) ?>" class="btn btn-info btn-sm">Lihat Detail</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if ($total_pages > 1): ?>
                <nav aria-label="Navigasi Halaman">
                    <ul class="pagination justify-content-center">
                        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                            <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                <a class="page-link" href="?page=<?= $i ?>&status=<?= htmlspecialchars($filter_status) ?>&search=<?= htmlspecialchars($search_query) ?>"><?= $i ?></a>
                            </li>
                        <?php endfor; ?>
                    </ul>
                </nav>
            <?php endif; ?>
        </div>
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>