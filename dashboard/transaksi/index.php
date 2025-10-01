<?php
require '../../api/koneksi/config.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    $_SESSION['return_to'] = $_SERVER['REQUEST_URI'];
    $_SESSION['login_message'] = "Anda harus login untuk melanjutkan ke checkout.";
    header('Location: ../../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$errors = [];
$secure_cart = [];
$cart_json_from_client = '';
$order_success = false;
$order_id = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (isset($_POST['cart_data']) || isset($_POST['cart_data_repost']))) {
    $cart_json_from_client = $_POST['cart_data'] ?? $_POST['cart_data_repost'];
    $client_cart = json_decode($cart_json_from_client, true);

    if (!empty($client_cart) && is_array($client_cart)) {
        $item_ids = array_map(function($item) {
            return $item['id'];
        }, $client_cart);

        if (!empty($item_ids)) {
            $placeholders = implode(',', array_fill(0, count($item_ids), '?'));
            $sql_items = "SELECT item_id, item_name, price FROM menu_items WHERE item_id IN ($placeholders)";
            $stmt_items_db = $pdo->prepare($sql_items);
            $stmt_items_db->execute($item_ids);
            $db_items_raw = $stmt_items_db->fetchAll(PDO::FETCH_ASSOC);
            
            $db_items = [];
            foreach ($db_items_raw as $item) {
                $db_items[$item['item_id']] = $item;
            }

            foreach ($client_cart as $cart_item) {
                if (isset($db_items[$cart_item['id']])) {
                    $secure_cart[] = [
                        'id' => $cart_item['id'],
                        'quantity' => (int)$cart_item['quantity'],
                        'nama' => $db_items[$cart_item['id']]['item_name'],
                        'harga' => (float)$db_items[$cart_item['id']]['price']
                    ];
                }
            }
        }
    }

    if (empty($secure_cart) && !(isset($_POST['action']) && $_POST['action'] === 'place_order')) {
        header('Location: ../index.php');
        exit();
    }
} else if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'place_order') {
    $payment_method = $_POST['payment_method'];

    $payment_proof_filename = null;
    if (isset($_FILES['payment_proof']) && $_FILES['payment_proof']['error'] === UPLOAD_ERR_OK) {
        $image = $_FILES['payment_proof'];
        $target_dir = "../../assets/images/bukti/";
        if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }
        $image_extension = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];

        if (in_array($image_extension, $allowed_extensions) && $image['size'] <= 2000000) {
            $payment_proof_filename = 'proof_' . time() . '_' . bin2hex(random_bytes(8)) . '.' . $image_extension;
            if (!move_uploaded_file($image['tmp_name'], $target_dir . $payment_proof_filename)) {
                $errors[] = "Gagal mengunggah bukti pembayaran.";
            }
        } else {
            $errors[] = "File bukti pembayaran tidak valid (format: JPG, PNG, WebP, maks 2MB).";
        }
    } else {
        $errors[] = "Anda wajib mengunggah bukti pembayaran.";
    }

    if (empty($errors)) {
        $total_amount = 0;
        foreach($secure_cart as $item) {
            $total_amount += $item['harga'] * $item['quantity'];
        }
        $service_fee = 1000;
        $total_amount += $service_fee;
        $order_id = 'ORD-' . strtoupper(bin2hex(random_bytes(8)));

        try {
            $pdo->beginTransaction();
            $sql_order = "INSERT INTO orders (order_id, user_id, total_amount, status, payment_method, notes, foto) VALUES (?, ?, ?, 'pending', ?, ?, ?)";
            $stmt_order = $pdo->prepare($sql_order);
            $stmt_order->execute([$order_id, $user_id, $total_amount, $payment_method, 'Pesanan dari website.', $payment_proof_filename]);
            
            $sql_items = "INSERT INTO order_items (order_item_id, order_id, item_id, quantity, unit_price, subtotal) VALUES (?, ?, ?, ?, ?, ?)";
            $stmt_items = $pdo->prepare($sql_items);
            foreach ($secure_cart as $item) {
                $order_item_id = 'ITM-' . bin2hex(random_bytes(10));
                $subtotal = $item['harga'] * $item['quantity'];
                $stmt_items->execute([$order_item_id, $order_id, $item['id'], $item['quantity'], $item['harga'], $subtotal]);
            }

            $pdo->commit();
            $order_success = true;
            $secure_cart = [];

        } catch (Exception $e) {
            $pdo->rollBack();
            $errors[] = "Terjadi kesalahan saat memproses pesanan: " . $e->getMessage();
        }
    }
}

$stmt_user = $pdo->prepare("SELECT nama, email FROM users WHERE user_id = ?");
$stmt_user->execute([$user_id]);
$user = $stmt_user->fetch();

$subtotal = 0;
foreach($secure_cart as $item) {
    $subtotal += $item['harga'] * $item['quantity'];
}
$service_fee = 1000;
$total = $subtotal + $service_fee;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Resto Nusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #6c63ff;
            --secondary-color: #f8f9fa;
            --accent-color: #ff6b6b;
            --dark-color: #343a40;
            --light-color: #ffffff;
        }
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .checkout-container {
            max-width: 1200px;
            margin: 0 auto;
        }
        .card {
            border-radius: 12px;
            border: none;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            overflow: hidden;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 20px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: var(--primary-color);
            color: white;
            font-weight: 600;
            padding: 1.2rem;
            border-bottom: none;
        }
        .summary-card {
            position: sticky;
            top: 20px;
        }
        .list-group-item {
            border: none;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 1.2rem;
        }
        .list-group-item:last-child {
            border-bottom: none;
        }
        .payment-method-card {
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            margin-bottom: 15px;
        }
        .payment-method-card:hover {
            border-color: var(--primary-color);
        }
        .payment-method-card.active {
            border-color: var(--primary-color);
            background-color: rgba(108, 99, 255, 0.05);
        }
        .payment-method-icon {
            font-size: 1.8rem;
            margin-right: 15px;
            color: var(--primary-color);
        }
        .payment-info {
            border-left: 3px solid var(--primary-color);
            background-color: rgba(108, 99, 255, 0.03);
            padding: 1rem;
            border-radius: 8px;
            margin-top: 15px;
            display: none;
            animation: fadeIn 0.5s ease;
        }
        .upload-area {
            border: 2px dashed #ddd;
            border-radius: 8px;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 20px;
            background-color: rgba(108, 99, 255, 0.02);
        }
        .upload-area:hover {
            border-color: var(--primary-color);
            background-color: rgba(108, 99, 255, 0.05);
        }
        .upload-area i {
            font-size: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 15px;
        }
        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            padding: 12px 24px;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #5a52e0;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(108, 99, 255, 0.3);
        }
        .badge {
            font-weight: 500;
            padding: 8px 12px;
        }
        .item-quantity {
            color: var(--primary-color);
            font-weight: 600;
        }
        .total-amount {
            font-size: 1.3rem;
            color: var(--primary-color);
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .error-message {
            color: #dc3545;
            font-size: 0.9rem;
            margin-top: 5px;
            display: none;
        }
        .file-preview {
            max-width: 100%;
            max-height: 200px;
            margin-top: 15px;
            border-radius: 8px;
            display: none;
        }
        .progress {
            height: 8px;
            margin-top: 10px;
            display: none;
        }
        .service-fee {
            color: #6c757d;
        }
    </style>
</head>
<body>
    <?php include '../navbar.php'; ?>
    
    <div class="checkout-container py-5">
        <div class="container">
            <?php if ($order_success): ?>
                <div class="row justify-content-center">
                    <div class="col-lg-8">
                        <div class="card text-center border-success animate__animated animate__fadeIn">
                            <div class="card-header bg-success text-white">
                                <i class="fas fa-check-circle me-2"></i> Pesanan Berhasil!
                            </div>
                            <div class="card-body py-5">
                                <div class="mb-4">
                                    <i class="fas fa-check-circle text-success" style="font-size: 5rem;"></i>
                                    <h2 class="mt-3">Terima kasih atas pesanan Anda!</h2>
                                    <p class="lead">Pesanan Anda telah berhasil diterima dengan nomor order:</p>
                                    <div class="alert alert-primary d-inline-block">
                                        <h4 class="mb-0"><?= $order_id ?></h4>
                                    </div>
                                </div>
                                <div class="mb-4">
                                    <p>Kami telah mengirim detail pesanan ke email <strong><?= htmlspecialchars($user['email']) ?></strong>.</p>
                                    <p>Silakan menunggu konfirmasi dari kami melalui WhatsApp atau email.</p>
                                </div>
                                <div class="d-flex justify-content-center gap-3">
                                    <a href="../index.php" class="btn btn-primary px-4">
                                        <i class="fas fa-home me-2"></i> Kembali ke Beranda
                                    </a>
                                    <a href="order_history.php" class="btn btn-outline-primary px-4">
                                        <i class="fas fa-history me-2"></i> Lihat Riwayat Order
                                    </a>
                                </div>
                            </div>
                            <div class="card-footer text-muted">
                                <small>Jika ada pertanyaan, silakan hubungi kami di WhatsApp: 08123456789</small>
                            </div>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <div class="row mb-4">
                    <div class="col-12">
                        <h1 class="fw-bold text-center animate__animated animate__fadeIn">Checkout Pesanan</h1>
                        <p class="text-center text-muted">Lengkapi informasi pembayaran untuk menyelesaikan pesanan Anda</p>
                    </div>
                </div>
                
                <form action="" method="POST" enctype="multipart/form-data" id="checkoutForm">
                    <input type="hidden" name="action" value="place_order">
                    <input type="hidden" name="cart_data_repost" value="<?= htmlspecialchars($cart_json_from_client) ?>">
                    
                    <div class="row g-4">
                        <div class="col-lg-7">
                            <div class="card mb-4 animate__animated animate__fadeInLeft">
                                <div class="card-header">
                                    <i class="fas fa-user-circle me-2"></i> Informasi Pelanggan
                                </div>
                                <div class="card-body">
                                    <?php if (!empty($errors)): ?>
                                        <div class="alert alert-danger animate__animated animate__shakeX">
                                            <h5><i class="fas fa-exclamation-triangle me-2"></i> Terjadi Kesalahan</h5>
                                            <?php foreach ($errors as $error): ?>
                                                <p class="mb-1">• <?= htmlspecialchars($error) ?></p>
                                            <?php endforeach; ?>
                                        </div>
                                    <?php endif; ?>
                                    
                                    <div class="mb-3">
                                        <label for="nama" class="form-label">Nama Lengkap</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                            <input type="text" id="nama" class="form-control" value="<?= htmlspecialchars($user['nama']) ?>" readonly>
                                        </div>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label for="email" class="form-label">Alamat Email</label>
                                        <div class="input-group">
                                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                            <input type="email" id="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card animate__animated animate__fadeInLeft animate__delay-1s">
                                <div class="card-header">
                                    <i class="fas fa-credit-card me-2"></i> Metode Pembayaran
                                </div>
                                <div class="card-body">
                                    <h5 class="mb-3">Pilih metode pembayaran</h5>
                                    
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="payment-method-card rounded p-3" data-method="Transfer BCA" data-info="info-bca">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-university payment-method-icon"></i>
                                                    <div>
                                                        <h6 class="mb-0">Transfer BCA</h6>
                                                        <small class="text-muted">Bank Transfer</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="payment-method-card rounded p-3" data-method="Transfer Mandiri" data-info="info-mandiri">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-university payment-method-icon"></i>
                                                    <div>
                                                        <h6 class="mb-0">Transfer Mandiri</h6>
                                                        <small class="text-muted">Bank Transfer</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="payment-method-card rounded p-3" data-method="GoPay" data-info="info-gopay">
                                                <div class="d-flex align-items-center">
                                                    <i class="fab fa-google-wallet payment-method-icon"></i>
                                                    <div>
                                                        <h6 class="mb-0">GoPay</h6>
                                                        <small class="text-muted">E-Wallet</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="payment-method-card rounded p-3" data-method="OVO" data-info="info-ovo">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-wallet payment-method-icon"></i>
                                                    <div>
                                                        <h6 class="mb-0">OVO</h6>
                                                        <small class="text-muted">E-Wallet</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6">
                                            <div class="payment-method-card rounded p-3" data-method="DANA" data-info="info-dana">
                                                <div class="d-flex align-items-center">
                                                    <i class="fas fa-money-bill-wave payment-method-icon"></i>
                                                    <div>
                                                        <h6 class="mb-0">DANA</h6>
                                                        <small class="text-muted">E-Wallet</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <input type="hidden" id="payment_method" name="payment_method" value="" required>
                                    <div id="payment-method-error" class="error-message">
                                        <i class="fas fa-exclamation-circle me-2"></i> Silakan pilih metode pembayaran
                                    </div>
                                    
                                    <div id="info-bca" class="payment-info">
                                        <h6><i class="fas fa-info-circle me-2"></i> Instruksi Pembayaran BCA</h6>
                                        <p class="mb-1">1. Silakan transfer ke rekening BCA: <strong>1234567890</strong></p>
                                        <p class="mb-1">2. Atas nama: <strong>Resto Nusantara</strong></p>
                                        <p class="mb-0">3. Jumlah transfer: <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></p>
                                    </div>
                                    
                                    <div id="info-mandiri" class="payment-info">
                                        <h6><i class="fas fa-info-circle me-2"></i> Instruksi Pembayaran Mandiri</h6>
                                        <p class="mb-1">1. Silakan transfer ke rekening Mandiri: <strong>0987654321</strong></p>
                                        <p class="mb-1">2. Atas nama: <strong>Resto Nusantara</strong></p>
                                        <p class="mb-0">3. Jumlah transfer: <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></p>
                                    </div>
                                    
                                    <div id="info-gopay" class="payment-info">
                                        <h6><i class="fas fa-info-circle me-2"></i> Instruksi Pembayaran GoPay</h6>
                                        <p class="mb-1">1. Silakan bayar ke nomor GoPay: <strong>08123456789</strong></p>
                                        <p class="mb-1">2. Atas nama: <strong>Restoran Nusantara</strong></p>
                                        <p class="mb-0">3. Jumlah transfer: <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></p>
                                    </div>
                                    
                                    <div id="info-ovo" class="payment-info">
                                        <h6><i class="fas fa-info-circle me-2"></i> Instruksi Pembayaran OVO</h6>
                                        <p class="mb-1">1. Silakan bayar ke nomor OVO: <strong>08987654321</strong></p>
                                        <p class="mb-1">2. Atas nama: <strong>Restoran Nusantara</strong></p>
                                        <p class="mb-0">3. Jumlah transfer: <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></p>
                                    </div>
                                    
                                    <div id="info-dana" class="payment-info">
                                        <h6><i class="fas fa-info-circle me-2"></i> Instruksi Pembayaran DANA</h6>
                                        <p class="mb-1">1. Silakan bayar ke nomor DANA: <strong>08555555555</strong></p>
                                        <p class="mb-1">2. Atas nama: <strong>Restoran Nusantara</strong></p>
                                        <p class="mb-0">3. Jumlah transfer: <strong>Rp <?= number_format($total, 0, ',', '.') ?></strong></p>
                                    </div>
                                    
                                    <div id="upload-section" class="mt-4" style="display: none;">
                                        <h5 class="mb-3">Upload Bukti Pembayaran</h5>
                                        
                                        <div class="upload-area" id="uploadTrigger">
                                            <i class="fas fa-cloud-upload-alt"></i>
                                            <h5>Seret atau klik untuk mengunggah</h5>
                                            <p class="text-muted">Format: JPG, PNG, WebP (Maks. 2MB)</p>
                                        </div>
                                        <input type="file" id="payment_proof" name="payment_proof" accept="image/*" style="display: none;">
                                        
                                        <div id="file-error" class="error-message">
                                            <i class="fas fa-exclamation-circle me-2"></i> Silakan unggah bukti pembayaran
                                        </div>
                                        
                                        <div class="progress" id="upload-progress">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%"></div>
                                        </div>
                                        
                                        <img id="file-preview" class="file-preview" src="#" alt="Preview Bukti Pembayaran">
                                        <div id="file-name" class="mt-2 text-muted small"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-lg-5">
                            <div class="card summary-card animate__animated animate__fadeInRight">
                                <div class="card-header">
                                    <i class="fas fa-receipt me-2"></i> Ringkasan Pesanan
                                </div>
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <h5 class="mb-0">Items (<?= count($secure_cart) ?>)</h5>
                                        <span class="badge bg-primary"><?= count($secure_cart) ?> Produk</span>
                                    </div>
                                    
                                    <ul class="list-group mb-3">
                                        <?php foreach ($secure_cart as $item): ?>
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <div>
                                                    <h6 class="mb-1"><?= htmlspecialchars($item['nama']) ?></h6>
                                                    <small class="text-muted item-quantity"><?= htmlspecialchars($item['quantity']) ?>x</small>
                                                </div>
                                                <span class="fw-bold">Rp <?= number_format($item['harga'] * $item['quantity'], 0, ',', '.') ?></span>
                                            </li>
                                        <?php endforeach; ?>
                                        
                                        <li class="list-group-item d-flex justify-content-between">
                                            <span>Subtotal</span>
                                            <strong>Rp <?= number_format($subtotal, 0, ',', '.') ?></strong>
                                        </li>
                                        
                                        <li class="list-group-item d-flex justify-content-between">
                                            <span class="service-fee">Biaya Layanan</span>
                                            <strong class="service-fee">Rp <?= number_format($service_fee, 0, ',', '.') ?></strong>
                                        </li>
                                        
                                        <li class="list-group-item d-flex justify-content-between bg-light">
                                            <span class="fw-bold fs-5">Total</span>
                                            <strong class="fs-5 total-amount">Rp <?= number_format($total, 0, ',', '.') ?></strong>
                                        </li>
                                    </ul>
                                    
                                    <button type="submit" class="btn btn-primary w-100 py-3 mt-2" id="submitBtn">
                                        <i class="fas fa-paper-plane me-2"></i> Konfirmasi & Pesan Sekarang
                                    </button>
                                    
                                    <div class="text-center mt-3">
                                        <small class="text-muted">
                                            <i class="fas fa-lock me-1"></i> Pembayaran aman dan terenkripsi
                                        </small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('.payment-method-card').click(function() {
                $('.payment-method-card').removeClass('active');
                $(this).addClass('active');
                
                const method = $(this).data('method');
                const infoId = $(this).data('info');
                
                $('#payment_method').val(method);
                $('#payment-method-error').hide();
                
                $('.payment-info').hide();
                $('#' + infoId).show();
                
                $('#upload-section').slideDown(300);
            });
            
            $('#uploadTrigger').click(function() {
                $('#payment_proof').click();
            });
            
            $('#payment_proof').change(function(e) {
                const file = e.target.files[0];
                if (file) {
                    const validTypes = ['image/jpeg', 'image/png', 'image/webp'];
                    const maxSize = 2 * 1024 * 1024;
                    
                    if (!validTypes.includes(file.type)) {
                        $('#file-error').text('Format file tidak didukung (hanya JPG, PNG, WebP)').show();
                        return;
                    }
                    
                    if (file.size > maxSize) {
                        $('#file-error').text('Ukuran file terlalu besar (maks 2MB)').show();
                        return;
                    }
                    
                    $('#file-error').hide();
                    
                    $('#upload-progress').show();
                    let progress = 0;
                    const interval = setInterval(() => {
                        progress += 10;
                        $('#upload-progress .progress-bar').css('width', progress + '%');
                        
                        if (progress >= 100) {
                            clearInterval(interval);
                            $('#upload-progress').delay(300).fadeOut();
                        }
                    }, 100);
                    
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        $('#file-preview').attr('src', e.target.result).fadeIn();
                        $('#file-name').text(file.name).fadeIn();
                    }
                    reader.readAsDataURL(file);
                }
            });
            
            $('#uploadTrigger').on('dragover', function(e) {
                e.preventDefault();
                $(this).css('border-color', '#6c63ff');
                $(this).css('background-color', 'rgba(108, 99, 255, 0.1)');
            });
            
            $('#uploadTrigger').on('dragleave', function(e) {
                e.preventDefault();
                $(this).css('border-color', '#ddd');
                $(this).css('background-color', 'rgba(108, 99, 255, 0.02)');
            });
            
            $('#uploadTrigger').on('drop', function(e) {
                e.preventDefault();
                $(this).css('border-color', '#ddd');
                $(this).css('background-color', 'rgba(108, 99, 255, 0.02)');
                
                const file = e.originalEvent.dataTransfer.files[0];
                if (file) {
                    const dataTransfer = new DataTransfer();
                    dataTransfer.items.add(file);
                    $('#payment_proof')[0].files = dataTransfer.files;
                    $('#payment_proof').trigger('change');
                }
            });
            
            $('#checkoutForm').submit(function(e) {
                let valid = true;
                
                if (!$('#payment_method').val()) {
                    $('#payment-method-error').show();
                    valid = false;
                } else {
                    $('#payment-method-error').hide();
                }
                
                if (!$('#payment_proof')[0].files[0]) {
                    $('#file-error').show();
                    valid = false;
                } else {
                    $('#file-error').hide();
                }
                
                if (!valid) {
                    e.preventDefault();
                    $('html, body').animate({
                        scrollTop: $('.alert-danger').offset().top - 100
                    }, 500);
                    
                    if (!$('#payment_method').val()) {
                        $('html, body').animate({
                            scrollTop: $('.payment-method-card').first().offset().top - 100
                        }, 500);
                    }
                    
                    return false;
                }
                
                $('#submitBtn').html('<i class="fas fa-spinner fa-spin me-2"></i> Memproses...');
                $('#submitBtn').prop('disabled', true);
            });
            
            $(window).scroll(function() {
                $('.animate-on-scroll').each(function() {
                    const position = $(this).offset().top;
                    const scroll = $(window).scrollTop();
                    const windowHeight = $(window).height();
                    
                    if (scroll > position - windowHeight + 200) {
                        $(this).addClass('animate__fadeInUp');
                    }
                });
            });
        });
    </script>
</body>
</html>