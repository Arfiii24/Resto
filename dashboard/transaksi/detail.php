<?php
require_once '../../api/koneksi/config.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    $_SESSION['return_to'] = $_SERVER['REQUEST_URI'];
    header('Location: ../../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Halaman tidak valid.");
}
$order_id = $_GET['id'];

try {
    $stmt_user = $pdo->prepare("SELECT nama, email, foto FROM users WHERE user_id = ?");
    $stmt_user->execute([$user_id]);
    $user_data = $stmt_user->fetch();

    $stmt_order = $pdo->prepare(
       "SELECT * FROM orders WHERE order_id = ? AND user_id = ?"
    );
    $stmt_order->execute([$order_id, $user_id]);
    $order = $stmt_order->fetch();

    if (!$order) {
        die("Pesanan tidak ditemukan atau Anda tidak memiliki akses ke pesanan ini.");
    }

    $stmt_items = $pdo->prepare(
       "SELECT oi.quantity, oi.unit_price, oi.subtotal, mi.item_id, mi.item_name, mi.price, mi.image_url 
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
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #ff6b35;
            --secondary-color: #2c5aa0;
            --success-color: #28a745;
            --warning-color: #ffc107;
            --danger-color: #dc3545;
            --light-bg: #f8f9fa;
            --card-shadow: 0 10px 30px rgba(0,0,0,0.1);
            --border-radius: 15px;
        }

        * {
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 20px 0;
        }

        .main-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--card-shadow);
            overflow: hidden;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card-header-custom {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 2rem;
        }

        .order-id-badge {
            background: rgba(255,255,255,0.2);
            padding: 0.5rem 1rem;
            border-radius: 25px;
            backdrop-filter: blur(10px);
        }

        .status-badge {
            padding: 0.7rem 1.5rem;
            border-radius: 25px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }

        .timeline {
            display: flex;
            justify-content: space-between;
            list-style: none;
            padding: 0;
            position: relative;
            margin: 2rem 0;
        }

        .timeline::before {
            content: '';
            position: absolute;
            top: 25px;
            left: 5%;
            right: 5%;
            height: 4px;
            background: #e9ecef;
            border-radius: 2px;
        }

        .timeline-item {
            text-align: center;
            width: 33.33%;
            position: relative;
            transition: all 0.3s ease;
        }

        .timeline-icon {
            position: relative;
            z-index: 2;
            background: #e9ecef;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            border: 4px solid white;
            transition: all 0.4s ease;
            cursor: pointer;
        }

        .timeline-icon:hover {
            transform: scale(1.1);
        }

        .timeline-icon i {
            font-size: 1.3rem;
            color: #6c757d;
            transition: all 0.3s ease;
        }

        .timeline-item.completed .timeline-icon {
            background: linear-gradient(45deg, var(--success-color), #20c997);
            animation: checkmark 0.6s ease-in-out;
        }

        .timeline-item.completed .timeline-icon i {
            color: white;
        }

        @keyframes checkmark {
            0% { transform: scale(0); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        .timeline-item.completed::before {
            content: '';
            position: absolute;
            top: 25px;
            left: -50%;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, var(--success-color), #20c997);
            z-index: 1;
            animation: progressLine 1s ease-out;
        }

        @keyframes progressLine {
            from { width: 0%; }
            to { width: 100%; }
        }

        .timeline-item:first-child::before {
            content: none;
        }

        .timeline-item.active .timeline-icon {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            animation: activeGlow 2s infinite;
        }

        @keyframes activeGlow {
            0%, 100% { box-shadow: 0 0 0 0 rgba(255, 107, 53, 0.4); }
            50% { box-shadow: 0 0 0 10px rgba(255, 107, 53, 0); }
        }

        .timeline-item.active .timeline-icon i {
            color: white;
        }

        .timeline-item.cancelled .timeline-icon {
            background: linear-gradient(45deg, var(--danger-color), #e74c3c);
        }

        .timeline-item.cancelled .timeline-icon i {
            color: white;
        }

        .item-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            border: 1px solid #f0f0f0;
        }

        .item-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .item-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 12px;
            transition: all 0.3s ease;
        }

        .item-img:hover {
            transform: scale(1.05);
        }

        .btn-reorder {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border: none;
            color: white;
            padding: 0.6rem 1.2rem;
            border-radius: 25px;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-reorder::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }

        .btn-reorder:hover::before {
            left: 100%;
        }

        .btn-reorder:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(255, 107, 53, 0.3);
        }

        .summary-card {
            background: linear-gradient(135deg, #f8f9fa, #e9ecef);
            border-radius: var(--border-radius);
            padding: 2rem;
            border: 1px solid #dee2e6;
        }

        .price-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.8rem 0;
            border-bottom: 1px solid rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }

        .price-row:hover {
            background: rgba(255, 107, 53, 0.05);
            border-radius: 8px;
            padding-left: 1rem;
            padding-right: 1rem;
        }

        .total-row {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-color);
            border-bottom: none !important;
            padding-top: 1rem;
        }

        .print-btn {
            background: linear-gradient(45deg, var(--success-color), #20c997);
            border: none;
            color: white;
            padding: 0.8rem 2rem;
            border-radius: 25px;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }

        .print-btn:hover {
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(40, 167, 69, 0.3);
        }

        .section-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 1.5rem;
            position: relative;
            padding-left: 1rem;
        }

        .section-title::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 4px;
            height: 100%;
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            border-radius: 2px;
        }

        .fade-in {
            opacity: 0;
            animation: fadeIn 0.8s ease-out forwards;
        }

        @keyframes fadeIn {
            to { opacity: 1; }
        }

        .payment-method {
            background: white;
            padding: 1.5rem;
            border-radius: var(--border-radius);
            border: 2px solid #e9ecef;
            text-align: center;
            font-weight: 600;
            color: var(--secondary-color);
        }

        .loading-spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            .timeline {
                flex-direction: column;
                align-items: center;
            }
            
            .timeline::before {
                top: 0;
                left: 50%;
                right: auto;
                width: 4px;
                height: 100%;
                transform: translateX(-50%);
            }
            
            .timeline-item {
                width: 100%;
                margin-bottom: 2rem;
                display: flex;
                align-items: center;
            }
            
            .timeline-item.completed::before {
                top: -50%;
                left: 50%;
                width: 4px;
                height: 100%;
                transform: translateX(-50%);
            }
        }
    </style>
</head>
<body>
    <?php require_once '../navbar.php'; ?>

    <main class="container py-5">
        <div class="main-card">
            <div class="card-header-custom">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h2 class="h3 mb-2 fw-bold">🍽️ Detail Pesanan</h2>
                        <div class="order-id-badge">
                            <i class="bi bi-receipt"></i>
                            ID: <?= htmlspecialchars($order['order_id']) ?>
                        </div>
                    </div>
                    <div class="col-md-6 text-md-end mt-3 mt-md-0">
                        <span class="status-badge bg-<?= ['pending' => 'warning text-dark', 'processing' => 'primary', 'completed' => 'success', 'cancelled' => 'danger'][$order['status']] ?? 'secondary' ?>">
                            <i class="bi bi-<?= ['pending' => 'clock', 'processing' => 'gear', 'completed' => 'check-circle', 'cancelled' => 'x-circle'][$order['status']] ?? 'question' ?>"></i>
                            <?= ucfirst($order['status']) ?>
                        </span>
                        <?php if ($order['status'] == 'completed'): ?>
                            <a href="struk.php?id=<?= htmlspecialchars($order['order_id']) ?>" class="print-btn ms-3" target="_blank">
                                <i class="bi bi-printer"></i> Cetak Struk
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="card-body p-4">
                <div class="section-title fade-in">📋 Status Pesanan</div>
                <ul class="timeline fade-in">
                    <?php if ($order['status'] == 'cancelled'): ?>
                        <li class="timeline-item cancelled w-100">
                            <div class="timeline-icon" data-bs-toggle="tooltip" title="Pesanan dibatalkan">
                                <i class="bi bi-x-lg"></i>
                            </div>
                            <h6 class="mb-0">Pesanan Dibatalkan</h6>
                            <small class="text-muted">Maaf atas ketidaknyamanannya</small>
                        </li>
                    <?php else: ?>
                        <li class="timeline-item completed" data-bs-toggle="tooltip" title="Pesanan berhasil diterima">
                            <div class="timeline-icon">
                                <i class="bi bi-receipt"></i>
                            </div>
                            <h6 class="mb-0">Pesanan Diterima</h6>
                            <small class="text-muted">Terima kasih!</small>
                        </li>
                        <li class="timeline-item <?= ($order['status'] == 'processing' || $order['status'] == 'completed') ? 'completed' : '' ?> <?= ($order['status'] == 'processing') ? 'active' : '' ?>" data-bs-toggle="tooltip" title="Pesanan sedang diproses">
                            <div class="timeline-icon">
                                <i class="bi bi-gear"></i>
                            </div>
                            <h6 class="mb-0">Diproses</h6>
                            <small class="text-muted">Sedang disiapkan</small>
                        </li>
                        <li class="timeline-item <?= ($order['status'] == 'completed') ? 'completed active' : '' ?>" data-bs-toggle="tooltip" title="Pesanan selesai">
                            <div class="timeline-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <h6 class="mb-0">Selesai</h6>
                            <small class="text-muted">Siap disajikan!</small>
                        </li>
                    <?php endif; ?>
                </ul>

                <hr class="my-5">

                <div class="row">
                    <div class="col-lg-7">
                        <div class="section-title fade-in">🛍️ Rincian Pesanan</div>
                        <div id="rincianItemContainer" class="fade-in">
                            <?php foreach ($order_items as $index => $item): ?>
                                <div class="item-card" style="animation-delay: <?= $index * 0.1 ?>s">
                                    <div class="row align-items-center">
                                        <div class="col-md-2 col-3">
                                            <img src="../../assets/images/menu/<?= htmlspecialchars($item['image_url']) ?>" 
                                                 class="item-img" 
                                                 alt="<?= htmlspecialchars($item['item_name']) ?>"
                                                 loading="lazy">
                                        </div>
                                        <div class="col-md-6 col-9">
                                            <h6 class="mb-1 fw-bold"><?= htmlspecialchars($item['item_name']) ?></h6>
                                            <small class="text-muted">
                                                <i class="bi bi-bag"></i> <?= htmlspecialchars($item['quantity']) ?> item × 
                                                <i class="bi bi-cash"></i> Rp <?= number_format($item['unit_price'], 0, ',', '.') ?>
                                            </small>
                                            <div class="mt-1">
                                                <span class="badge bg-light text-dark">
                                                    Total: Rp <?= number_format($item['subtotal'], 0, ',', '.') ?>
                                                </span>
                                            </div>
                                        </div>
                                        <div class="col-md-4 text-md-end mt-2 mt-md-0">
                                            <button class="btn-reorder btn-pesan-lagi" 
                                                    data-id="<?= htmlspecialchars($item['item_id']) ?>" 
                                                    data-nama="<?= htmlspecialchars($item['item_name']) ?>" 
                                                    data-harga="<?= htmlspecialchars($item['price']) ?>"
                                                    onclick="reorderItem(this)">
                                                <div class="loading-spinner"></div>
                                                <span class="btn-text">
                                                    <i class="bi bi-arrow-clockwise"></i> Pesan Lagi
                                                </span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="section-title fade-in">💰 Ringkasan Pembayaran</div>
                        <div class="summary-card fade-in">
                            <div class="price-row">
                                <span><i class="bi bi-calculator"></i> Subtotal</span>
                                <span class="fw-semibold">Rp <?= number_format($order['total_amount'] - 1000, 0, ',', '.') ?></span>
                            </div>
                            <div class="price-row">
                                <span><i class="bi bi-gear"></i> Biaya Layanan</span>
                                <span class="fw-semibold">Rp 1.000</span>
                            </div>
                            <div class="price-row total-row">
                                <span><i class="bi bi-cash-stack"></i> Total Pembayaran</span>
                                <span>Rp <?= number_format($order['total_amount'], 0, ',', '.') ?></span>
                            </div>
                        </div>

                        <div class="section-title fade-in mt-4">💳 Metode Pembayaran</div>
                        <div class="payment-method fade-in">
                            <i class="bi bi-credit-card fs-4 mb-2 d-block"></i>
                            <?= htmlspecialchars($order['payment_method']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-body text-center p-4">
                    <div class="text-success mb-3">
                        <i class="bi bi-check-circle fs-1"></i>
                    </div>
                    <h5 class="mb-3">Item berhasil ditambahkan!</h5>
                    <p class="text-muted">Item telah ditambahkan ke keranjang Anda.</p>
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">OK</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="cartModal"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Initialize tooltips
        const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });

        // Enhanced reorder functionality
        function reorderItem(button) {
            const loadingSpinner = button.querySelector('.loading-spinner');
            const btnText = button.querySelector('.btn-text');
            
            // Show loading state
            loadingSpinner.style.display = 'inline-block';
            btnText.style.opacity = '0.5';
            button.disabled = true;
            
            // Simulate API call
            setTimeout(() => {
                // Hide loading state
                loadingSpinner.style.display = 'none';
                btnText.style.opacity = '1';
                button.disabled = false;
                
                // Show success animation
                button.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    button.style.transform = 'scale(1)';
                }, 100);
                
                // Show success modal
                const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                successModal.show();
                
                // Add success feedback
                const originalText = btnText.innerHTML;
                btnText.innerHTML = '<i class="bi bi-check-lg"></i> Ditambahkan!';
                btnText.style.color = '#28a745';
                
                setTimeout(() => {
                    btnText.innerHTML = originalText;
                    btnText.style.color = '';
                }, 2000);
                
            }, 1000);
        }

        // Add smooth scroll behavior
        document.addEventListener('DOMContentLoaded', function() {
            // Animate elements on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };
            
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);
            
            // Observe all fade-in elements
            document.querySelectorAll('.fade-in').forEach(el => {
                el.style.opacity = '0';
                el.style.transform = 'translateY(20px)';
                el.style.transition = 'all 0.6s ease';
                observer.observe(el);
            });
            
            // Add click effects to timeline items
            document.querySelectorAll('.timeline-item').forEach(item => {
                item.addEventListener('click', function() {
                    this.style.transform = 'scale(0.98)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 100);
                });
            });
        });

        // Add periodic status check (simulate real-time updates)
        let statusCheckInterval;
        
        function startStatusCheck() {
            const currentStatus = '<?= $order['status'] ?>';
            
            if (currentStatus === 'pending' || currentStatus === 'processing') {
                statusCheckInterval = setInterval(() => {
                    // Simulate status update check
                    console.log('Checking order status...');
                    // In real implementation, make AJAX call to check status
                }, 30000); // Check every 30 seconds
            }
        }
        
        // Start status checking
        startStatusCheck();
        
        // Cleanup on page unload
        window.addEventListener('beforeunload', () => {
            if (statusCheckInterval) {
                clearInterval(statusCheckInterval);
            }
        });
        
        // Add hover effects to item cards
        document.querySelectorAll('.item-card').forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.borderColor = 'var(--primary-color)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.borderColor = '#f0f0f0';
            });
        });
    </script>
    <script src="/resto/assets/js/app.js"></script>
</body>
</html>