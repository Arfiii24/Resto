<?php
require 'koneksi/config.php';

header('Content-Type: application/json');

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    http_response_code(403);
    echo json_encode(['success' => false, 'message' => 'Akses ditolak. Silakan login kembali.']);
    exit();
}

$user_id = $_SESSION['user_id'];
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $payment_method = $_POST['payment_method'] ?? null;
    $cart_json = $_POST['cart_data_repost'] ?? null;
    $cart = json_decode($cart_json, true);

    if (empty($cart) || empty($payment_method)) {
        http_response_code(400);
        echo json_encode(['success' => false, 'message' => 'Data tidak lengkap.']);
        exit();
    }
    
    $secure_cart = [];
    $item_ids = array_map(fn($item) => $item['id'], $cart);
    if (!empty($item_ids)) {
        $placeholders = implode(',', array_fill(0, count($item_ids), '?'));
        $sql_items = "SELECT item_id, item_name, price FROM menu_items WHERE item_id IN ($placeholders)";
        $stmt_items_db = $pdo->prepare($sql_items);
        $stmt_items_db->execute($item_ids);
        $db_items_raw = $stmt_items_db->fetchAll(PDO::FETCH_ASSOC);
        $db_items = [];
        foreach ($db_items_raw as $item) { $db_items[$item['item_id']] = $item; }
        foreach ($cart as $cart_item) {
            if (isset($db_items[$cart_item['id']])) {
                $secure_cart[] = ['id' => $cart_item['id'], 'quantity' => (int)$cart_item['quantity'], 'nama' => $db_items[$cart_item['id']]['item_name'], 'harga' => (float)$db_items[$cart_item['id']]['price']];
            }
        }
    }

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
        foreach($secure_cart as $item) { $total_amount += $item['harga'] * $item['quantity']; }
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
            
            echo json_encode(['success' => true, 'order_id' => $order_id]);
            exit();

        } catch (Exception $e) {
            $pdo->rollBack();
            http_response_code(500);
            echo json_encode(['success' => false, 'message' => 'Terjadi kesalahan internal saat menyimpan pesanan.']);
            exit();
        }
    }
    
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => implode(', ', $errors)]);
    exit();
}