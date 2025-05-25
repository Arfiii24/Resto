<?php
include '../../connection/koneksi.php';
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Kelola Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="bg-light">
    <div class="container py-5">
        <h2 class="text-center mb-4 text-primary">Admin - Order</h2>
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="card-header bg-success text-white">Daftar Order</div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Customer Id</th>
                                <th>Tanggal Order</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $order = mysqli_query(
                                $conn,
                                "SELECT m.*, oi.*, o.*
                                FROM order_items oi
                                INNER JOIN menu m ON oi.menu_id = m.id
                                INNER JOIN orders o ON oi.order_id = o.id"
                            );
                            while ($row = $order->fetch_assoc()) {
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= htmlspecialchars($row['customer_id']) ?></td>
                                    <td><?= date("d F Y", strtotime($row['tanggal_order'])) ?></td>
                                    <td><?= $row['status'] ?></td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <div class="card-header bg-success text-white">Daftar Order Items</div>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center">
                        <thead class="table-success">
                            <tr>
                                <th>No</th>
                                <th>Order Id</th>
                                <th>Menu Id</th>
                                <th>Jumlah</th>
                                <th>Harga Satuan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $order = mysqli_query(
                                $conn,
                                "SELECT m.*, oi.*, o.*
                                FROM order_items oi
                                INNER JOIN menu m ON oi.menu_id = m.id
                                INNER JOIN orders o ON oi.order_id = o.id"
                            );
                            while ($row = $order->fetch_assoc()) {
                            ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?= $row['order_id'] ?></td>
                                    <td><?= $row['menu_id'] ?></td>
                                    <td><?= $row['jumlah'] ?></td>
                                    <td><?= $row['harga_satuan'] ?></td>
                                </tr>
                            <?php
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
                <a href="../" class="btn btn-primary">Home</a>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>