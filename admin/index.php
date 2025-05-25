<?php include "../connection/koneksi.php"; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body class="bg-light">

    <div class="container py-5">
        <h1 class="text-center mb-4 text-primary">Dashboard Admin</h1>

        <div class="row justify-content-center g-4">
            <!-- Data Menu Card -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title text-primary">Data Menu</h5>
                        <p class="card-text">Lihat daftar menu yang tersedia di website.</p>
                        <a href="./admin_menu/" class="btn btn-primary">Lihat Menu</a>
                    </div>
                </div>
            </div>

            <!-- Data Customer Card -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title text-success">Data Customer</h5>
                        <p class="card-text">Lihat daftar pengguna yang terdaftar di sistem.</p>
                        <a href="./admin_customer/" class="btn btn-success">Lihat Customer</a>
                    </div>
                </div>
            </div>

            <!-- Data Order Card -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title text-warning">Data Transaksi</h5>
                        <p class="card-text">Kelola data transaksi yang terjadi.</p>
                        <a href="./admin_orders/" class="btn btn-warning">Lihat Order</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>