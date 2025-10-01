<?php
require_once '../../api/koneksi/config.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    $_SESSION['return_to'] = $_SERVER['REQUEST_URI'];
    header('Location: ../../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

try {
    $stmt_user = $pdo->prepare("SELECT nama, email, foto FROM users WHERE user_id = ?");
    $stmt_user->execute([$user_id]);
    $user_data = $stmt_user->fetch();
} catch (PDOException $e) {
    die("Gagal mengambil data pengguna: " . $e->getMessage());
}

$filter_status = $_GET['status'] ?? 'all';
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$orders_per_page = 10;
$offset = ($page - 1) * $orders_per_page;

$where_clauses = ["user_id = ?"];
$params = [$user_id];

if ($filter_status !== 'all') {
    $where_clauses[] = "status = ?";
    $params[] = $filter_status;
}

$sql_where = " WHERE " . implode(" AND ", $where_clauses);

try {
    $sql_total = "SELECT COUNT(order_id) FROM orders" . $sql_where;
    $stmt_total = $pdo->prepare($sql_total);
    $stmt_total->execute($params);
    $total_orders = $stmt_total->fetchColumn();
    $total_pages = ceil($total_orders / $orders_per_page);

    $sql_orders = "SELECT * FROM orders" . $sql_where . " ORDER BY order_date DESC LIMIT ? OFFSET ?";
    $stmt_orders = $pdo->prepare($sql_orders);
    
    $params_with_pagination = array_merge($params, [$orders_per_page, $offset]);
    foreach ($params_with_pagination as $key => &$value) {
        $stmt_orders->bindParam($key + 1, $value, is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR);
    }
    $stmt_orders->execute();
    $orders = $stmt_orders->fetchAll();

} catch (PDOException $e) {
    die("Gagal mengambil data pesanan: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Pesanan - Restoran Enak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root {
            --primary-color: #6c63ff;
            --secondary-color: #f8f9fa;
            --accent-color: #ff6b6b;
            --dark-color: #343a40;
            --light-color: #ffffff;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --info-color: #17a2b8;
        }
        
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .order-history-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        .filter-card {
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: none;
        }
        
        .filter-nav .nav-link {
            color: #6c757d;
            border-bottom: 3px solid transparent;
            border-radius: 0;
            padding: 0.75rem 1.25rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .filter-nav .nav-link:hover {
            color: var(--primary-color);
        }
        
        .filter-nav .nav-link.active {
            color: var(--primary-color);
            border-bottom-color: var(--primary-color);
            background-color: transparent;
        }
        
        .order-card {
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            border: none;
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
            overflow: hidden;
            position: relative;
        }
        
        .order-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary-color);
            transition: all 0.3s ease;
            transform: scaleY(0);
        }
        
        .order-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }
        
        .order-card:hover::before {
            transform: scaleY(1);
        }
        
        .order-status {
            font-weight: 600;
            text-transform: capitalize;
        }
        
        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-weight: 500;
        }
        
        .status-pending {
            background-color: rgba(var(--warning-color-rgb), 0.1);
            color: var(--warning-color);
        }
        
        .status-processing {
            background-color: rgba(var(--info-color-rgb), 0.1);
            color: var(--info-color);
        }
        
        .status-completed {
            background-color: rgba(var(--success-color-rgb), 0.1);
            color: var(--success-color);
        }
        
        .status-cancelled {
            background-color: rgba(var(--danger-color-rgb), 0.1);
            color: var(--danger-color);
        }
        
        .empty-state {
            text-align: center;
            padding: 3rem;
        }
        
        .empty-state-icon {
            font-size: 4rem;
            color: #dee2e6;
            margin-bottom: 1rem;
        }
        
        .pagination .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .pagination .page-link {
            color: var(--primary-color);
        }
        
        .order-date {
            color: #6c757d;
            font-size: 0.9rem;
        }
        
        .order-total {
            font-weight: 600;
            color: var(--dark-color);
        }
        
        .detail-btn {
            border-radius: 8px;
            padding: 0.5rem 1.25rem;
            font-weight: 500;
            transition: all 0.3s ease;
        }
        
        .detail-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(108, 99, 255, 0.2);
        }
        
        @media (max-width: 768px) {
            .order-card .col-md-3 {
                margin-top: 1rem;
            }
        }
        
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.8);
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
            display: none;
        }
        
        .spinner {
            width: 3rem;
            height: 3rem;
        }
    </style>
</head>
<body>
    <?php require_once '../navbar.php'; ?>

    <div class="order-history-container py-5">
        <div class="container">
            <div class="row mb-4">
                <div class="col-12">
                    <h1 class="h2 mb-3 animate__animated animate__fadeIn">Riwayat Pesanan Saya</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="../index.php">Beranda</a></li>
                            <li class="breadcrumb-item active" aria-current="page">Riwayat Pesanan</li>
                        </ol>
                    </nav>
                </div>
            </div>

            <div class="card filter-card mb-4 animate__animated animate__fadeIn">
                <div class="card-body p-2">
                    <ul class="nav nav-pills filter-nav justify-content-center">
                        <li class="nav-item">
                            <a class="nav-link <?= $filter_status == 'all' ? 'active' : '' ?>" href="all_transaksi.php?status=all">
                                <i class="bi bi-list-check me-1"></i> Semua
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $filter_status == 'pending' ? 'active' : '' ?>" href="all_transaksi.php?status=pending">
                                <i class="bi bi-hourglass me-1"></i> Pending
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $filter_status == 'processing' ? 'active' : '' ?>" href="all_transaksi.php?status=processing">
                                <i class="bi bi-gear me-1"></i> Diproses
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $filter_status == 'completed' ? 'active' : '' ?>" href="all_transaksi.php?status=completed">
                                <i class="bi bi-check-circle me-1"></i> Selesai
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link <?= $filter_status == 'cancelled' ? 'active' : '' ?>" href="all_transaksi.php?status=cancelled">
                                <i class="bi bi-x-circle me-1"></i> Dibatalkan
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <?php if (empty($orders)): ?>
                <div class="card animate__animated animate__fadeIn">
                    <div class="card-body empty-state">
                        <i class="bi bi-cart-x empty-state-icon"></i>
                        <h4 class="mb-3">Tidak Ada Pesanan</h4>
                        <p class="text-muted mb-4">Anda belum memiliki riwayat pesanan dengan status ini.</p>
                        <a href="../index.php" class="btn btn-primary">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Menu
                        </a>
                    </div>
                </div>
            <?php else: ?>
                <div class="row animate__animated animate__fadeIn">
                    <?php foreach ($orders as $order): ?>
                        <div class="col-12 mb-3">
                            <div class="card order-card">
                                <div class="card-body">
                                    <div class="row align-items-center">
                                        <div class="col-md-4 mb-3 mb-md-0">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-receipt fs-4 text-primary me-3"></i>
                                                <div>
                                                    <h6 class="mb-1">Nomor Pesanan</h6>
                                                    <p class="text-muted mb-0"><?= htmlspecialchars($order['order_id']) ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 mb-3 mb-md-0">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-calendar fs-4 text-primary me-3"></i>
                                                <div>
                                                    <h6 class="mb-1">Tanggal</h6>
                                                    <p class="text-muted mb-0"><?= htmlspecialchars(date('d F Y, H:i', strtotime($order['order_date']))) ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-2 mb-3 mb-md-0">
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-cash-coin fs-4 text-primary me-3"></i>
                                                <div>
                                                    <h6 class="mb-1">Total</h6>
                                                    <p class="fw-bold mb-0">Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3 text-md-end">
                                            <span class="status-badge status-<?= $order['status'] ?> me-2">
                                                <?= ucfirst($order['status']) ?>
                                            </span>
                                            <a href="detail.php?id=<?= htmlspecialchars($order['order_id']) ?>" class="btn btn-primary detail-btn">
                                                <i class="bi bi-eye me-1"></i> Detail
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if ($total_pages > 1): ?>
                    <nav aria-label="Navigasi Halaman" class="mt-4 animate__animated animate__fadeIn">
                        <ul class="pagination justify-content-center">
                            <li class="page-item <?= $page == 1 ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= $page - 1 ?>&status=<?= htmlspecialchars($filter_status) ?>">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                            </li>
                            
                            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                                    <a class="page-link" href="?page=<?= $i ?>&status=<?= htmlspecialchars($filter_status) ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>
                            
                            <li class="page-item <?= $page == $total_pages ? 'disabled' : '' ?>">
                                <a class="page-link" href="?page=<?= $page + 1 ?>&status=<?= htmlspecialchars($filter_status) ?>">
                                    <i class="bi bi-chevron-right"></i>
                                </a>
                            </li>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>

    <div class="loading-overlay">
        <div class="spinner-border text-primary spinner" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Show loading overlay when clicking links
            document.querySelectorAll('a[href^="all_transaksi.php"], a[href^="detail.php"]').forEach(link => {
                link.addEventListener('click', function(e) {
                    document.querySelector('.loading-overlay').style.display = 'flex';
                });
            });

            // Animate cards on scroll
            const animateOnScroll = () => {
                const cards = document.querySelectorAll('.order-card');
                cards.forEach((card, index) => {
                    const cardPosition = card.getBoundingClientRect().top;
                    const screenPosition = window.innerHeight / 1.2;
                    
                    if (cardPosition < screenPosition) {
                        card.classList.add('animate__fadeInUp');
                        card.style.animationDelay = `${index * 0.1}s`;
                    }
                });
            };

            // Initial animation
            animateOnScroll();
            
            // Animate on scroll
            window.addEventListener('scroll', animateOnScroll);

            // Status badge colors
            const statusColors = {
                'pending': 'warning',
                'processing': 'info',
                'completed': 'success',
                'cancelled': 'danger'
            };

            // Apply status colors
            document.querySelectorAll('.status-badge').forEach(badge => {
                const status = badge.classList[1].split('-')[1];
                badge.classList.add(`bg-${statusColors[status]}-subtle`, `text-${statusColors[status]}`);
            });
        });
    </script>
</body>
</html>