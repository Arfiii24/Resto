document.addEventListener('DOMContentLoaded', function() {
    // Fungsi untuk mengambil menu dari API/backend
    async function fetchMenu() {
        try {
            // Ganti URL dengan endpoint backend Anda
            const response = await fetch('http://localhost:3000/api/menu');
            const data = await response.json();
            
            if (data.success) {
                displayMenu(data.menu);
                populateCategories(data.categories);
            } else {
                console.error('Gagal mengambil menu:', data.message);
            }
        } catch (error) {
            console.error('Error:', error);
        }
    }
    
    // Fungsi untuk menampilkan menu
    function displayMenu(menuItems) {
        const menuContainer = document.getElementById('menuContainer');
        menuContainer.innerHTML = '';
        
        menuItems.forEach(item => {
            const menuCard = `
                <div class="col-md-4 mb-4">
                    <div class="card menu-card h-100">
                        <img src="${item.image_url || 'assets/images/default-food.jpg'}" class="card-img-top menu-img" alt="${item.item_name}">
                        <div class="card-body">
                            <h5 class="card-title">${item.item_name}</h5>
                            <p class="card-text text-muted">${item.description || 'Tidak ada deskripsi'}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="h5 text-primary">Rp${item.price.toLocaleString()}</span>
                                <button class="btn btn-sm btn-outline-primary add-to-cart" data-id="${item.item_id}">
                                    <i class="fas fa-plus"></i> Tambah
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            menuContainer.innerHTML += menuCard;
        });
        
        // Tambahkan event listener untuk tombol tambah ke keranjang
        document.querySelectorAll('.add-to-cart').forEach(button => {
            button.addEventListener('click', addToCart);
        });
    }
    
    // Fungsi untuk mengisi dropdown kategori
    function populateCategories(categories) {
        const categoryFilter = document.getElementById('categoryFilter');
        
        categories.forEach(category => {
            const option = document.createElement('option');
            option.value = category.category_id;
            option.textContent = category.category_name;
            categoryFilter.appendChild(option);
        });
        
        // Tambahkan event listener untuk filter
        categoryFilter.addEventListener('change', function() {
            // Implementasi filter berdasarkan kategori
            console.log('Filter by category:', this.value);
        });
    }
    
    // Fungsi untuk menambah item ke keranjang
    function addToCart(e) {
        const itemId = e.target.getAttribute('data-id');
        console.log('Added to cart:', itemId);
        // Implementasi logika keranjang belanja
        updateCartCount(1); // Contoh: menambah jumlah di keranjang
    }
    
    // Fungsi untuk update jumlah di keranjang
    function updateCartCount(quantity) {
        const cartCount = document.getElementById('cartCount');
        let currentCount = parseInt(cartCount.textContent) || 0;
        cartCount.textContent = currentCount + quantity;
    }
    
    // Panggil fungsi fetchMenu saat halaman dimuat
    fetchMenu();
    
    // Event listener untuk modal login
    document.getElementById('loginLink')?.addEventListener('click', function(e) {
        e.preventDefault();
        const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
        loginModal.show();
    });
});