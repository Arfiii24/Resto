<?php
require_once '../../api/koneksi/config.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    header('Location: ../../login.php');
    exit();
}
$user_id = $_SESSION['user_id'];

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Halaman tidak valid.");
}
$order_id = $_GET['id'];

try {
    $stmt_order = $pdo->prepare(
       "SELECT * FROM orders WHERE order_id = ? AND user_id = ? AND status = 'completed'"
    );
    $stmt_order->execute([$order_id, $user_id]);
    $order = $stmt_order->fetch();

    if (!$order) {
        die("Struk tidak ditemukan atau pesanan belum selesai.");
    }

    $stmt_user = $pdo->prepare("SELECT nama FROM users WHERE user_id = ?");
    $stmt_user->execute([$user_id]);
    $user_data = $stmt_user->fetch();

    $stmt_items = $pdo->prepare(
       "SELECT oi.quantity, oi.unit_price, oi.subtotal, mi.item_name
        FROM order_items oi 
        JOIN menu_items mi ON oi.item_id = mi.item_id 
        WHERE oi.order_id = ?"
    );
    $stmt_items->execute([$order_id]);
    $order_items = $stmt_items->fetchAll();

} catch (PDOException $e) {
    die("Gagal mengambil data pesanan: " . $e->getMessage());
}

// --- PERBAIKAN DI SINI ---
$service_fee = 1000;
$subtotal = $order['total_amount'] - $service_fee;
// --- BATAS PERBAIKAN ---

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Struk Pesanan #<?= htmlspecialchars($order['order_id']) ?></title>
    <style>
        body { font-family: 'Courier New', Courier, monospace; color: #000; background-color: #fff; margin: 0; padding: 20px; }
        .receipt-container { max-width: 380px; margin: auto; border: 2px dashed #000; padding: 15px; }
        .header { text-align: center; margin-bottom: 15px; }
        .header h2 { margin: 0; font-size: 1.5em; }
        .header p { margin: 0; font-size: 0.9em; }
        .separator { border-top: 1px dashed #000; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; font-size: 0.9em; }
        table th, table td { padding: 5px 0; }
        .text-left { text-align: left; }
        .text-right { text-align: right; }
        .totals-section { margin-top: 10px; }
        .footer { text-align: center; margin-top: 20px; font-size: 0.9em; }
        .print-button-container { text-align: center; margin-top: 20px; }
        @media print {
            body { padding: 0; }
            .print-button-container { display: none; }
            .receipt-container { border: none; margin: 0; max-width: 100%; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="receipt-container">
        <div class="header">
            <h2>RESTORAN ENAK</h2>
            <p>Bekasi</p>
            <p>--- STRUK PEMBAYARAN ---</p>
        </div>
        
        <table>
            <tr>
                <td class="text-left">No. Pesanan</td>
                <td class="text-right"><?= htmlspecialchars($order['order_id']) ?></td>
            </tr>
            <tr>
                <td class="text-left">Tanggal</td>
                <td class="text-right"><?= htmlspecialchars(date('d/m/Y H:i', strtotime($order['order_date']))) ?></td>
            </tr>
            <tr>
                <td class="text-left">Pelanggan</td>
                <td class="text-right"><?= htmlspecialchars($user_data['nama']) ?></td>
            </tr>
        </table>

        <div class="separator"></div>

        <table>
            <?php foreach ($order_items as $item): ?>
            <tr>
                <td colspan="2" class="text-left"><?= htmlspecialchars($item['item_name']) ?></td>
            </tr>
            <tr>
                <td class="text-left"><?= htmlspecialchars($item['quantity']) ?> x <?= number_format($item['unit_price'], 0, ',', '.') ?></td>
                <td class="text-right"><?= number_format($item['subtotal'], 0, ',', '.') ?></td>
            </tr>
            <?php endforeach; ?>
        </table>

        <div class="separator"></div>

        <div class="totals-section">
            <table>
                <tr>
                    <td class="text-left">Subtotal</td>
                    <td class="text-right"><?= number_format($subtotal, 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <td class="text-left">Biaya Layanan</td>
                    <td class="text-right"><?= number_format($service_fee, 0, ',', '.') ?></td>
                </tr>
                <tr>
                    <td class="text-left"><strong>TOTAL</strong></td>
                    <td class="text-right"><strong><?= number_format($order['total_amount'], 0, ',', '.') ?></strong></td>
                </tr>
            </table>
        </div>
        
        <div class="separator"></div>

        <table>
            <tr>
                <td class="text-left">Metode Bayar</td>
                <td class="text-right"><?= htmlspecialchars($order['payment_method']) ?></td>
            </tr>
            <tr>
                <td class="text-left">Status</td>
                <td class="text-right">LUNAS</td>
            </tr>
        </table>
        <div class="footer">
            <p>Web By K9</p>
        </div>
        <div class="footer">
            <p>Terima kasih atas kunjungan Anda!</p>
        </div>
    </div>

    <div class="print-button-container">
        <button onclick="window.print()">Cetak Ulang</button>
    </div>
</body>
</html>