<?php
require 'api/koneksi/config.php';
include 'alert/alert.php';

if (isset($_SESSION['logout_alert'])) {
    echo showDisruptiveAlert('success', 'Berhasil!', 'Anda telah berhasil keluar!');
    unset($_SESSION['logout_alert']);
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resto Nusantara  - Menu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            --dark-gradient: linear-gradient(135deg, #2c3e50 0%, #3498db 100%);
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            scroll-behavior: smooth;
        }
        .navbar {
            background: var(--dark-gradient) !important;
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        .navbar.scrolled {
            padding: 0.5rem 0;
            box-shadow: 0 2px 30px rgba(0,0,0,0.2);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
            background: linear-gradient(45deg, #fff, #f8f9fa);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 20px rgba(255,255,255,0.3);
        }
        .nav-link {
            position: relative;
            transition: all 0.3s ease;
        }
        .nav-link:hover {
            transform: translateY(-2px);
        }
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: 0;
            left: 50%;
            background: linear-gradient(45deg, #4facfe, #00f2fe);
            transition: all 0.3s ease;
            transform: translateX(-50%);
        }
        .nav-link:hover::after, .nav-link.active::after {
            width: 80%;
        }
        .hero {
            background: var(--primary-gradient);
            position: relative;
            overflow: hidden;
            min-height: 60vh;
            display: flex;
            align-items: center;
        }
        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 100" fill="white" opacity="0.1"><polygon points="0,0 1000,100 1000,0"/></svg>');
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        .hero h1 {
            font-weight: 800;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            animation: slideInDown 1s ease-out;
        }
        .hero p {
            font-size: 1.2rem;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.2);
            animation: slideInUp 1s ease-out 0.3s both;
        }
        @keyframes slideInDown {
            from { opacity: 0; transform: translateY(-50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes slideInUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .menu-card-img {
            height: 200px;
            object-fit: cover;
            transition: all 0.4s ease;
        }
        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            background: rgba(255,255,255,0.95);
            backdrop-filter: blur(10px);
            position: relative;
        }
        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.1), rgba(255,255,255,0));
            opacity: 0;
            transition: opacity 0.3s ease;
            pointer-events: none;
        }
        .card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        .card:hover::before {
            opacity: 1;
        }
        .card:hover .menu-card-img {
            transform: scale(1.1);
        }
        .card-title {
            min-height: 48px;
            font-weight: 600;
            color: #2c3e50;
        }
        .btn-pesan {
            background: var(--success-gradient);
            border: none;
            border-radius: 25px;
            padding: 8px 20px;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        .btn-pesan::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255,255,255,0.3);
            border-radius: 50%;
            transition: all 0.5s ease;
            transform: translate(-50%, -50%);
        }
        .btn-pesan:hover::before {
            width: 300px;
            height: 300px;
        }
        .btn-pesan:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }
        .form-select {
            border-radius: 25px;
            border: 2px solid #e9ecef;
            padding: 12px 20px;
            transition: all 0.3s ease;
            background: rgba(255,255,255,0.9);
        }
        .form-select:focus {
            border-color: #4facfe;
            box-shadow: 0 0 0 0.2rem rgba(79, 172, 254, 0.25);
            background: white;
        }
        .modal-content {
            border-radius: 20px;
            border: none;
            backdrop-filter: blur(10px);
        }
        .modal-header {
            background: var(--primary-gradient);
            color: white;
            border-radius: 20px 20px 0 0;
        }
        .cart-item-action .btn {
            padding: .4rem .8rem;
            font-size: .9rem;
            border-radius: 50%;
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }
        .cart-item-action .btn:hover {
            transform: scale(1.1);
        }
        #cartCount {
            animation: pulse 2s infinite;
        }
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }
        .cart-bounce {
            animation: bounce 0.6s ease;
        }
        @keyframes bounce {
            0%, 20%, 53%, 80%, 100% { transform: translateY(0); }
            40%, 43% { transform: translateY(-10px); }
            70% { transform: translateY(-5px); }
            90% { transform: translateY(-2px); }
        }
        .menu-skeleton {
            background: linear-gradient(90deg, #f0f0f0 25%, #e0e0e0 50%, #f0f0f0 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
        }
        @keyframes loading {
            0% { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }
        .success-checkmark {
            animation: checkmark 0.6s ease-in-out;
        }
        @keyframes checkmark {
            0% { transform: scale(0); }
            50% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
        .toast {
            border-radius: 15px;
            backdrop-filter: blur(10px);
            border: none;
        }
        .toast-success {
            background: linear-gradient(135deg, #4facfe, #00f2fe);
            color: white;
        }
        .toast-error {
            background: linear-gradient(135deg, #ff6b6b, #ee5a24);
            color: white;
        }
        @media (max-width: 768px) {
            .hero h1 { font-size: 2rem; }
            .hero p { font-size: 1rem; }
            .card { margin-bottom: 20px; }
        }
        .menu-item-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.7);
            opacity: 0;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.2rem;
            font-weight: 600;
        }
        .card:hover .menu-item-overlay {
            opacity: 1;
        }
        .price-highlight {
            background: var(--warning-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 800;
            font-size: 1.2rem;
        }
        .fab-cart {
            position: fixed;
            bottom: 20px;
            right: 20px;
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--success-gradient);
            border: none;
            color: white;
            font-size: 1.5rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
            transition: all 0.3s ease;
            z-index: 1000;
        }
        .fab-cart:hover {
            transform: scale(1.1);
            box-shadow: 0 6px 25px rgba(0,0,0,0.4);
        }
        @media (min-width: 992px) {
            .fab-cart { display: none; }
        }
    </style>
</head>
<body>
    <div class="toast-container" id="toastContainer"></div>

    <nav class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNavbar">
        <div class="container">
            <a class="navbar-brand" href="#" data-aos="fade-right">
                <i class="fas fa-utensils me-2"></i>Resto Nusantara 
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item" data-aos="fade-left" data-aos-delay="100">
                        <a class="nav-link active" href="index.php">
                            <i class="fas fa-home me-1"></i>Menu
                        </a>
                    </li>
                    <?php if (isset($_SESSION['user_id']) && !empty($_SESSION['user_id'])): ?>
                        <li class="nav-item" data-aos="fade-left" data-aos-delay="200">
                            <a class="nav-link" href="dashboard/">
                                <i class="fas fa-tachometer-alt me-1"></i>Dasbor Saya
                            </a>
                        </li>
                        <li class="nav-item" data-aos="fade-left" data-aos-delay="300">
                            <a class="nav-link" href="api/logout.php">
                                <i class="fas fa-sign-out-alt me-1"></i>Logout
                            </a>
                        </li>
                    <?php else: ?>
                        <li class="nav-item" data-aos="fade-left" data-aos-delay="200">
                            <a class="nav-link" href="login.php">
                                <i class="fas fa-sign-in-alt me-1"></i>Login
                            </a>
                        </li>
                        <li class="nav-item" data-aos="fade-left" data-aos-delay="300">
                            <a class="nav-link" href="register.php">
                                <i class="fas fa-user-plus me-1"></i>Register
                            </a>
                        </li>
                    <?php endif; ?>
                    <li class="nav-item" data-aos="fade-left" data-aos-delay="400">
                        <a class="nav-link position-relative" href="#" id="cartLink" data-bs-toggle="modal" data-bs-target="#cartModal">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="badge bg-danger position-absolute top-0 start-100 translate-middle" id="cartCount">0</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <header class="hero">
        <div class="container text-center text-white">
            <h1 class="display-4 mb-4" data-aos="fade-down">
                Selamat Datang di Resto Nusantara
            </h1>
            <p class="lead mb-4" data-aos="fade-up" data-aos-delay="300">
                Nikmati hidangan lezat dengan bahan-bahan terbaik dan pelayanan terdepan
            </p>
            <div data-aos="zoom-in" data-aos-delay="600">
                <button class="btn btn-light btn-lg rounded-pill px-5 py-3" onclick="document.getElementById('menuSection').scrollIntoView({behavior: 'smooth'})">
                    <i class="fas fa-arrow-down me-2"></i>Jelajahi Menu
                </button>
            </div>
        </div>
    </header>

    <section class="menu py-5" id="menuSection">
        <div class="container">
            <div class="text-center mb-5" data-aos="fade-up">
                <h2 class="display-5 fw-bold mb-3">Menu Spesial Kami</h2>
                <p class="lead text-muted">Dipilih khusus untuk Anda dengan cita rasa yang tak terlupakan</p>
            </div>
            
            <div class="row mb-5">
                <div class="col-md-6 mx-auto" data-aos="fade-up" data-aos-delay="200">
                    <div class="position-relative">
                        <select class="form-select shadow" id="categoryFilter">
                            <option value="all">🍽️ Semua Kategori</option>
                        </select>
                        <i class="fas fa-filter position-absolute top-50 end-0 translate-middle-y me-3 text-muted"></i>
                    </div>
                </div>
            </div>
            
            <div class="row g-4" id="menuContainer"></div>
        </div>
    </section>

    <button class="fab-cart d-lg-none" data-bs-toggle="modal" data-bs-target="#cartModal">
        <i class="fas fa-shopping-cart"></i>
        <span class="badge bg-light text-dark position-absolute top-0 start-100 translate-middle" id="fabCartCount">0</span>
    </button>

    <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title fw-bold" id="cartModalLabel">
                        <i class="fas fa-shopping-cart me-2"></i>Keranjang Belanja Anda
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="cartItemsContainer" style="max-height: 60vh; overflow-y: auto;">
                </div>
                <form id="checkoutForm" action="dashboard/transaksi/index.php" method="POST" style="display: none;">
                    <input type="hidden" name="cart_data" id="cartDataInput">
                </form>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Tutup
                    </button>
                    <button class="btn btn-primary rounded-pill px-4" id="checkoutButton">
                        <i class="fas fa-credit-card me-2"></i>Lanjutkan ke Pembayaran
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                easing: 'ease-in-out',
                once: true,
                offset: 100
            });

            const navbar = document.getElementById('mainNavbar');
            window.addEventListener('scroll', function() {
                if (window.scrollY > 100) {
                    navbar.classList.add('scrolled');
                } else {
                    navbar.classList.remove('scrolled');
                }
            });

            const categoryFilter = document.getElementById('categoryFilter');
            const menuContainer = document.getElementById('menuContainer');
            const cartCountElement = document.getElementById('cartCount');
            const fabCartCount = document.getElementById('fabCartCount');
            const cartItemsContainer = document.getElementById('cartItemsContainer');
            const checkoutButton = document.getElementById('checkoutButton');
            const checkoutForm = document.getElementById('checkoutForm');
            const cartDataInput = document.getElementById('cartDataInput');

            function showToast(message, type = 'success') {
                const toastId = 'toast-' + Date.now();
                const toastHtml = `
                    <div class="toast toast-${type} show" role="alert" id="${toastId}">
                        <div class="toast-body d-flex align-items-center">
                            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'} me-2"></i>
                            ${message}
                            <button type="button" class="btn-close ms-auto" data-bs-dismiss="toast"></button>
                        </div>
                    </div>
                `;
                document.getElementById('toastContainer').insertAdjacentHTML('beforeend', toastHtml);
                
                setTimeout(() => {
                    const toastEl = document.getElementById(toastId);
                    if (toastEl) {
                        toastEl.remove();
                    }
                }, 4000);
            }

            checkoutButton.addEventListener('click', function(event) {
                event.preventDefault();
                const cart = getCart();
                if (cart.length > 0) {
                    cartDataInput.value = JSON.stringify(cart);
                    checkoutForm.submit();
                } else {
                    showToast('Keranjang Anda kosong!', 'error');
                }
            });

            function getCart() {
                const cart = sessionStorage.getItem('shoppingCart');
                return cart ? JSON.parse(cart) : [];
            }

            function saveCart(cart) {
                sessionStorage.setItem('shoppingCart', JSON.stringify(cart));
                updateCartUI();
            }

            function addToCart(newItem) {
                let cart = getCart();
                const existingItem = cart.find(item => item.id === newItem.id);
                if (existingItem) {
                    existingItem.quantity += 1;
                } else {
                    cart.push({ ...newItem, quantity: 1 });
                }
                saveCart(cart);
                
                cartCountElement.classList.add('cart-bounce');
                setTimeout(() => cartCountElement.classList.remove('cart-bounce'), 600);
            }
            
            function updateItemQuantity(itemId, change) {
                let cart = getCart();
                const item = cart.find(i => i.id === itemId);
                if (item) {
                    item.quantity += change;
                    if (item.quantity <= 0) {
                        cart = cart.filter(i => i.id !== itemId);
                    }
                }
                saveCart(cart);
                renderCartItems();
            }

            function updateCartUI() {
                let cart = getCart();
                const totalItems = cart.reduce((sum, item) => sum + item.quantity, 0);
                cartCountElement.textContent = totalItems;
                fabCartCount.textContent = totalItems;
                checkoutButton.classList.toggle('disabled', totalItems === 0);
                
                cartCountElement.style.display = totalItems > 0 ? 'inline-block' : 'none';
                fabCartCount.style.display = totalItems > 0 ? 'inline-block' : 'none';
            }
            
            function renderCartItems() {
                const cart = getCart();
                cartItemsContainer.innerHTML = '';

                if (cart.length === 0) {
                    cartItemsContainer.innerHTML = `
                        <div class="text-center py-5">
                            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                            <p class="text-muted fs-5">Keranjang Anda masih kosong</p>
                            <p class="text-muted">Pilih menu favorit Anda untuk memulai</p>
                        </div>
                    `;
                    return;
                }

                const table = document.createElement('table');
                table.className = 'table align-middle';
                table.innerHTML = `
                    <thead class="table-light">
                        <tr>
                            <th class="border-0">Produk</th>
                            <th class="text-center border-0">Jumlah</th>
                            <th class="text-end border-0">Subtotal</th>
                            <th class="border-0"></th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                    <tfoot></tfoot>
                `;

                const tbody = table.querySelector('tbody');
                let totalAmount = 0;
                cart.forEach(item => {
                    const subtotal = item.harga * item.quantity;
                    totalAmount += subtotal;
                    const row = document.createElement('tr');
                    row.innerHTML = `
                        <td>
                            <div class="fw-semibold">${item.nama}</div>
                            <small class="text-muted">Rp ${Number(item.harga).toLocaleString('id-ID')} per item</small>
                        </td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center align-items-center cart-item-action">
                                <button class="btn btn-outline-danger btn-sm btn-decrease" data-id="${item.id}">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <span class="mx-3 fw-bold fs-5">${item.quantity}</span>
                                <button class="btn btn-outline-success btn-sm btn-increase" data-id="${item.id}">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                        </td>
                        <td class="text-end">
                            <div class="fw-bold price-highlight">Rp ${subtotal.toLocaleString('id-ID')}</div>
                        </td>
                        <td class="text-center">
                            <button class="btn btn-outline-danger btn-sm btn-remove" data-id="${item.id}" title="Hapus item">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    `;
                    tbody.appendChild(row);
                });
                
                table.querySelector('tfoot').innerHTML = `
                    <tr class="table-dark">
                        <td colspan="2" class="text-end fw-bold fs-5">Total Pembayaran</td>
                        <td class="text-end fw-bold fs-4 text-success">Rp ${totalAmount.toLocaleString('id-ID')}</td>
                        <td></td>
                    </tr>
                `;

                cartItemsContainer.appendChild(table);
            }

            async function fetchCategories() {
                try {
                    const response = await fetch('api/menu_handler.php?action=get_categories');
                    const categories = await response.json();
                    categories.forEach(category => {
                        const option = document.createElement('option');
                        option.value = category.category_id;
                        option.textContent = `🍽️ ${category.category_name}`;
                        categoryFilter.appendChild(option);
                    });
                } catch (error) {
                    console.error('Gagal memuat kategori:', error);
                    showToast('Gagal memuat kategori menu', 'error');
                }
            }

            async function fetchMenus(categoryId = 'all') {
                menuContainer.innerHTML = Array(8).fill().map(() => `
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <div class="card h-100">
                            <div class="menu-skeleton" style="height: 200px;"></div>
                            <div class="card-body">
                                <div class="menu-skeleton mb-2" style="height: 20px; width: 80%;"></div>
                                <div class="menu-skeleton mb-3" style="height: 15px;"></div>
                                <div class="d-flex justify-content-between">
                                    <div class="menu-skeleton" style="height: 15px; width: 60px;"></div>
                                    <div class="menu-skeleton" style="height: 30px; width: 80px;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                `).join('');

                try {
                    const response = await fetch(`api/menu_handler.php?action=get_menus&category_id=${categoryId}`);
                    const menus = await response.json();
                    menuContainer.innerHTML = ''; 
                    
                    if (menus.length === 0) {
                        menuContainer.innerHTML = `
                            <div class="col-12 text-center py-5">
                                <i class="fas fa-utensils fa-3x text-muted mb-3"></i>
                                <p class="text-muted fs-5">Tidak ada menu yang ditemukan</p>
                            </div>
                        `;
                        return;
                    }
                    
                    menus.forEach((menu, index) => {
                        const menuCard = `
                            <div class="col-sm-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="${(index % 4) * 100}">
                                <div class="card h-100 shadow-sm">
                                    <img src="assets/images/menu/${menu.image_url}" class="card-img-top menu-card-img" alt="${menu.item_name}">
                                    <div class="card-body d-flex flex-column">
                                        <h5 class="card-title">${menu.item_name}</h5>
                                        <p class="card-text small text-muted flex-grow-1">${menu.description || ''}</p>
                                        <div class="d-flex justify-content-between align-items-center mt-auto">
                                            <p class="card-text price-highlight mb-0">Rp ${Number(menu.price).toLocaleString('id-ID')}</p>
                                            <button class="btn btn-sm btn-pesan" 
                                                    data-id="${menu.item_id}" 
                                                    data-nama="${menu.item_name}" 
                                                    data-harga="${menu.price}">
                                                <i class="fas fa-cart-plus me-2"></i>Pesan
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        `;
                        menuContainer.insertAdjacentHTML('beforeend', menuCard);
                    });
                    AOS.refresh();
                } catch (error) {
                    menuContainer.innerHTML = '<p class="text-center text-danger">Gagal memuat menu. Silakan coba lagi nanti.</p>';
                    showToast('Gagal memuat menu', 'error');
                }
            }

            categoryFilter.addEventListener('change', function() { fetchMenus(this.value); });

            menuContainer.addEventListener('click', function(event) {
                const tombol = event.target.closest('.btn-pesan');
                if (tombol) {
                    event.preventDefault();
                    addToCart({
                        id: tombol.dataset.id,
                        nama: tombol.dataset.nama,
                        harga: parseFloat(tombol.dataset.harga)
                    });
                    
                    showToast(`${tombol.dataset.nama} telah ditambahkan ke keranjang!`);

                    tombol.innerHTML = '<i class="fas fa-check success-checkmark"></i> Ditambahkan';
                    tombol.disabled = true;
                    setTimeout(() => {
                        tombol.innerHTML = '<i class="fas fa-cart-plus me-2"></i>Pesan';
                        tombol.disabled = false;
                    }, 2000);
                }
            });

            cartItemsContainer.addEventListener('click', function(event) {
                const target = event.target.closest('button');
                if (!target) return;

                const id = target.dataset.id;
                if (target.classList.contains('btn-increase')) {
                    updateItemQuantity(id, 1);
                } else if (target.classList.contains('btn-decrease')) {
                    updateItemQuantity(id, -1);
                } else if (target.classList.contains('btn-remove')) {
                    updateItemQuantity(id, -Infinity); 
                }
            });
            
            document.getElementById('cartModal').addEventListener('show.bs.modal', renderCartItems);
            
            updateCartUI();
            fetchCategories();
            fetchMenus();
        });
    </script>
</body>
</html>