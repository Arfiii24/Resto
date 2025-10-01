<?php
// File ini tidak perlu include config.php lagi karena sudah di-include oleh halaman pemanggil.
// Variabel seperti $pdo dan $admin_data sudah tersedia di sini.
?>
<div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
  <div class="offcanvas-header">
    <h5 class="offcanvas-title" id="adminSidebarLabel">
        <i class="bi bi-egg-fried me-2"></i>Admin Panel
    </h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
  </div>
  <div class="offcanvas-body sidebar-body-custom">
    <ul class="nav nav-pills flex-column">
        <li>
            <a href="/resto/admin/" class="nav-link text-white <?= (str_contains($_SERVER['REQUEST_URI'], '/admin/index.php') || substr($_SERVER['REQUEST_URI'], -7) === '/admin/') ? 'active' : '' ?>">
                <i class="bi bi-speedometer2 me-2"></i> Dasbor
            </a>
        </li>
        <li>
            <a href="/resto/admin/pesanan/" class="nav-link text-white <?= (str_contains($_SERVER['REQUEST_URI'], '/admin/pesanan')) ? 'active' : '' ?>">
                <i class="bi bi-receipt me-2"></i> Manajemen Pesanan
            </a>
        </li>
        <li>
            <a href="/resto/admin/menu/" class="nav-link text-white <?= (str_contains($_SERVER['REQUEST_URI'], '/admin/pesanan')) ? 'active' : '' ?>">
                <i class="bi bi-receipt me-2"></i> Manajemen Menu
            </a>
        </li>
        <li>
            <a href="/resto/admin/kategori/" class="nav-link text-white <?= (str_contains($_SERVER['REQUEST_URI'], '/admin/pesanan')) ? 'active' : '' ?>">
                <i class="bi bi-receipt me-2"></i> Manajemen Kategori
            </a>
        </li>
        </ul>
    <hr>
    <div class="dropdown">
        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
            <img src="/resto/assets/images/<?= htmlspecialchars($admin_data['foto'] ?? 'default.jpg') ?>" alt="foto profil" width="32" height="32" class="rounded-circle me-2">
            <strong><?= htmlspecialchars($admin_data['nama'] ?? 'Admin') ?></strong>
        </a>
        <ul class="dropdown-menu dropdown-menu-dark text-small shadow dropdown-menu-end">
             <li><a class="dropdown-item" href="/resto/api/logout.php">Logout</a></li>
        </ul>
    </div>
  </div>
</div>

<header class="main-header p-3 mb-4">
    <div class="d-flex justify-content-between align-items-center">
        <button class="btn btn-dark" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar">
            <i class="bi bi-list fs-4"></i>
        </button>
        <h4 class="mb-0">Restoran Nusantara</h4>
        <div></div> </div>
</header>