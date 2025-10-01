<?php
require '../api/koneksi/config.php';
include '../alert/alert.php';

if (isset($_SESSION['sukses_login'])) {
  echo $_SESSION['sukses_login'];
  unset($_SESSION['sukses_login']);
}

if(isset($_SESSION['role']) == 'admin' && isset($_SESSION['role']) != 'customer'){
        $_SESSION['showDisruptiveAlert'] = showDisruptiveAlert('success', 'Success!','Login Berhasil');
        header("Location: ../admin/index.php");
        exit(); 
    }

$user_id = $_SESSION['user_id'];

try {
    $stmt_user = $pdo->prepare("SELECT username, nama, foto FROM users WHERE user_id = :user_id");
    $stmt_user->execute(['user_id' => $user_id]);
    $user = $stmt_user->fetch();

    $nama = $user ? htmlspecialchars($user['nama']) : 'Pengguna';
    $username = $user ? htmlspecialchars($user['username']) : 'pengguna';
    $profile_img = ($user && !empty($user['foto']) && $user['foto'] !== 'default.jpeg')
        ? '../assets/images/' . htmlspecialchars($user['foto'])
        : '../assets/images/default.jpeg';

    $stmt_stats = $pdo->prepare("SELECT COUNT(order_id) as total_orders, SUM(total_amount) as total_spending FROM orders WHERE user_id = :user_id");
    $stmt_stats->execute(['user_id' => $user_id]);
    $stats = $stmt_stats->fetch();

    $total_orders = $stats['total_orders'] ?? 0;
    $total_spending = $stats['total_spending'] ?? 0;

    $stmt_recent = $pdo->prepare("SELECT order_id, order_date, total_amount, status FROM orders WHERE user_id = :user_id ORDER BY order_date DESC LIMIT 5");
    $stmt_recent->execute(['user_id' => $user_id]);
    $recent_orders = $stmt_recent->fetchAll();

} catch (PDOException $e) {
    error_log("Dashboard query failed: " . $e->getMessage());
    die("Maaf, terjadi kesalahan saat memuat data. Silakan coba lagi nanti.");
}

function getStatusBadge($status) {
    switch (strtolower($status)) {
        case 'completed': return 'bg-success';
        case 'processing': return 'bg-primary';
        case 'pending': return 'bg-warning';
        case 'cancelled': return 'bg-danger';
        default: return 'bg-secondary';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dasbor Pelanggan - RestaurantApp</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
            --warning-gradient: linear-gradient(135deg, #ffa726 0%, #ffcc02 100%);
            --danger-gradient: linear-gradient(135deg, #ff6b6b 0%, #ee5a24 100%);
            --card-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            --card-shadow-hover: 0 20px 40px rgba(0, 0, 0, 0.15);
        }
        body { 
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
        }
        .navbar {
            background: var(--primary-gradient) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            color: white !important;
        }
        .card {
            border: none;
            border-radius: 20px;
            box-shadow: var(--card-shadow);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            overflow: hidden;
            position: relative;
        }
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--primary-gradient);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }
        .card:hover {
            transform: translateY(-10px);
            box-shadow: var(--card-shadow-hover);
        }
        .card:hover::before {
            transform: scaleX(1);
        }
        .profile-card {
            background: var(--primary-gradient);
            color: white;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .profile-card::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            animation: shimmer 3s infinite;
        }
        @keyframes shimmer {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .profile-img {
            border: 4px solid rgba(255, 255, 255, 0.3);
            transition: all 0.3s ease;
            position: relative;
            z-index: 2;
        }
        .profile-img:hover {
            transform: scale(1.1);
            border-color: rgba(255, 255, 255, 0.8);
        }
        .btn {
            border-radius: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        .btn:hover::before {
            left: 100%;
        }
        .btn-primary {
            background: var(--primary-gradient);
            border: none;
        }
        .btn-outline-info {
            border: 2px solid #17a2b8;
            color: #17a2b8;
            transition: all 0.3s ease;
        }
        .btn-outline-info:hover {
            background: #17a2b8;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(23, 162, 184, 0.4);
        }
        .table {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08);
        }
        .table thead th {
            background: var(--primary-gradient);
            color: white;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            padding: 1rem;
        }
        .table tbody tr {
            transition: all 0.3s ease;
            cursor: pointer;
        }
        .table tbody tr:hover {
            background-color: rgba(102, 126, 234, 0.1);
            transform: scale(1.02);
        }
        .table tbody td {
            padding: 1rem;
            vertical-align: middle;
            border-color: rgba(0, 0, 0, 0.05);
            position: relative;
        }
        .badge {
            font-size: 0.8rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge.bg-success { background: var(--success-gradient) !important; }
        .badge.bg-primary { background: var(--primary-gradient) !important; }
        .badge.bg-warning { background: var(--warning-gradient) !important; }
        .badge.bg-danger { background: var(--danger-gradient) !important; }
        .welcome-message {
            background: var(--primary-gradient);
            color: white;
            padding: 2rem;
            border-radius: 20px;
            margin-bottom: 2rem;
            position: relative;
            overflow: hidden;
        }
        .welcome-message::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="2" fill="rgba(255,255,255,0.1)"/></svg>');
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .stat-card {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--primary-gradient);
        }
        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }
        .stat-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            color: #667eea;
        }
        .loading-spinner {
            display: none;
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 9999;
        }
        @media (max-width: 768px) {
            .card {
                margin-bottom: 1rem;
            }
            .welcome-message {
                padding: 1.5rem;
                text-align: center;
            }
        }
        .empty-state {
            text-align: center;
            padding: 3rem;
            color: #6c757d;
        }
        .empty-state i {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1090;
            min-width: 300px;
        }
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .slide-in-up {
            animation: slideInUp 0.6s ease-out;
        }
        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="../index.php">
            <i class="fas fa-utensils me-2"></i>
            RestaurantApp
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link" href="#"><i class="bi bi-house me-1"></i>Dasbor</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../"><i class="bi bi-house me-1"></i>Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pesanan.php"><i class="bi bi-bag me-1"></i>Pesanan Saya</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="profile/"><i class="bi bi-person me-1"></i>Profil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="../api/logout.php"><i class="bi bi-box-arrow-right me-1"></i>Logout</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
<div class="loading-spinner">
    <div class="spinner-border text-primary" role="status">
        <span class="visually-hidden">Loading...</span>
    </div>
</div>
<main class="container-fluid py-4">
    <div class="row">
        <aside class="col-md-4 col-lg-3 mb-4">
            <div class="card profile-card slide-in-up">
                <div class="card-body">
                    <img src="<?php echo $profile_img; ?>" alt="Foto Profil" class="rounded-circle mb-3 profile-img" width="100" height="100" id="profileImg">
                    <h5 class="card-title mb-2"><?php echo $nama; ?></h5>
                    <p class="card-text opacity-75">@<?php echo $username; ?></p>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-6">
                    <div class="stat-card fade-in">
                        <i class="bi bi-bag-check stat-icon"></i>
                        <h4 class="mb-0"><?php echo $total_orders; ?></h4>
                        <small class="text-muted">Total Pesanan</small>
                    </div>
                </div>
                <div class="col-6">
                    <div class="stat-card fade-in">
                        <i class="bi bi-cash-coin stat-icon"></i>
                        <h4 class="mb-0">Rp <?php echo number_format($total_spending, 0, ',', '.'); ?></h4>
                        <small class="text-muted">Total Pengeluaran</small>
                    </div>
                </div>
            </div>
        </aside>
        <section class="col-md-8 col-lg-9">
            <div class="welcome-message slide-in-up">
                <h2 class="mb-2">
                    <i class="fas fa-hand-wave me-2"></i>
                    Selamat Datang Kembali, <?php echo htmlspecialchars(explode(' ', $nama)[0]); ?>!
                </h2>
                <p class="mb-0 opacity-90">Semoga hari Anda menyenangkan. Apa yang ingin Anda pesan hari ini?</p>
            </div>
            <div class="card slide-in-up">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-clock-history me-2"></i>
                        Riwayat Pesanan Terakhir
                    </h5>
                    <button class="btn btn-sm btn-outline-primary" onclick="refreshOrders()">
                        <i class="bi bi-arrow-clockwise me-1"></i>Refresh
                    </button>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead>
                                <tr>
                                    <th><i class="bi bi-hash me-1"></i>ID Pesanan</th>
                                    <th><i class="bi bi-calendar me-1"></i>Tanggal</th>
                                    <th><i class="bi bi-currency-dollar me-1"></i>Total</th>
                                    <th><i class="bi bi-info-circle me-1"></i>Status</th>
                                    <th><i class="bi bi-gear me-1"></i>Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="ordersTable">
                            <?php if (empty($recent_orders)): ?>
                                <tr>
                                    <td colspan="5" class="empty-state">
                                        <i class="bi bi-box2"></i>
                                        <p>Anda belum memiliki riwayat pesanan.</p>
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($recent_orders as $order): ?>
                                <tr onclick="window.location.href='detail.php?id=<?php echo htmlspecialchars($order['order_id']); ?>'">
                                    <td><strong><?php echo htmlspecialchars(substr($order['order_id'], 0, 12)); ?>...</strong></td>
                                    <td><?php echo date_format(date_create($order['order_date']), 'd M Y, H:i'); ?></td>
                                    <td><strong>Rp <?php echo number_format($order['total_amount'], 0, ',', '.'); ?></strong></td>
                                    <td><span class="badge <?php echo getStatusBadge($order['status']); ?>"><?php echo htmlspecialchars($order['status']); ?></span></td>
                                    <td>
                                        <button class="btn btn-outline-info btn-sm" onclick="event.stopPropagation(); window.location.href='transaksi/detail.php?id=<?php echo htmlspecialchars($order['order_id']); ?>'">
                                            <i class="bi bi-eye me-1"></i>Detail
                                        </button>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="row mt-4">
                <div class="col-md-6 mb-3">
                    <div class="card h-100 fade-in">
                        <div class="card-body text-center">
                            <i class="fas fa-shopping-cart fa-3x text-primary mb-3"></i>
                            <h5>Pesan Sekarang</h5>
                            <p class="text-muted">Lihat menu dan buat pesanan baru</p>
                            <button class="btn btn-primary" onclick="orderNow()">
                                <i class="bi bi-plus-circle me-1"></i>Mulai Pesan
                            </button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="card h-100 fade-in">
                        <div class="card-body text-center">
                            <i class="fas fa-history fa-3x text-success mb-3"></i>
                            <h5>Riwayat Lengkap</h5>
                            <p class="text-muted">Lihat semua pesanan yang pernah dibuat</p>
                            <a href="transaksi/all_transaksi.php" class="btn btn-success">
                                <i class="bi bi-list me-1"></i>Lihat Semua
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>
</main>
<div id="notificationContainer" class="notification"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const animatedElements = document.querySelectorAll('.slide-in-up, .fade-in');
        animatedElements.forEach((el, index) => {
            el.style.animationDelay = `${index * 0.1}s`;
        });
        setTimeout(() => {
            showNotification('Selamat datang kembali!', 'success');
        }, 1000);
    });
    document.getElementById('profileImg').addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.1) rotate(5deg)';
    });
    document.getElementById('profileImg').addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1) rotate(0deg)';
    });
    function editProfile() {
        window.location.href = 'profil.php';
    }
    function refreshOrders() {
        showLoading();
        const refreshBtn = event.target.closest('button');
        const icon = refreshBtn.querySelector('i');
        icon.style.animation = 'spin 1s linear infinite';
        setTimeout(() => {
            window.location.reload();
        }, 1500);
    }
    function orderNow() {
        showLoading();
        setTimeout(() => {
            window.location.href = '../index.php';
        }, 1000);
    }
    function viewFullHistory() {
        showLoading();
        setTimeout(() => {
            window.location.href = 'pesanan.php';
        }, 1000);
    }
    function showLoading() {
        document.querySelector('.loading-spinner').style.display = 'block';
    }
    function hideLoading() {
        document.querySelector('.loading-spinner').style.display = 'none';
    }
    function showNotification(message, type = 'info') {
        const container = document.getElementById('notificationContainer');
        const notification = document.createElement('div');
        const alertClass = {
            'success': 'alert-success',
            'error': 'alert-danger',
            'warning': 'alert-warning',
            'info': 'alert-info',
            'primary': 'alert-primary'
        }[type] || 'alert-info';
        const icon = {
            'success': 'bi-check-circle',
            'error': 'bi-exclamation-triangle',
            'warning': 'bi-exclamation-triangle',
            'info': 'bi-info-circle',
            'primary': 'bi-info-circle'
        }[type] || 'bi-info-circle';
        notification.className = `alert ${alertClass} alert-dismissible fade show`;
        notification.innerHTML = `
            <i class="bi ${icon} me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        `;
        container.appendChild(notification);
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 4000);
    }
    const style = document.createElement('style');
    style.textContent = `
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    `;
    document.head.appendChild(style);
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            hideLoading();
        }
    });
</script>
</body>
</html>