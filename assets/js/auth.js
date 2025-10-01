// Fungsi untuk handle login
document.getElementById('loginForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const username = document.getElementById('loginUsername')?.value || document.getElementById('username')?.value;
    const password = document.getElementById('loginPassword')?.value || document.getElementById('password')?.value;
    
    try {
        // Ganti URL dengan endpoint backend Anda
        const response = await fetch('../../api/login/index.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ username, password })
        });
        
        const data = await response.json();
        
        if (data.success) {
            // Simpan token/user data di localStorage
            localStorage.setItem('authToken', data.token);
            localStorage.setItem('userData', JSON.stringify(data.user));
            
            // Redirect berdasarkan role
            if (data.user.role === 'admin') {
                window.location.href = 'admin/dashboard.html';
            } else {
                window.location.href = 'index.html';
            }
        } else {
            alert('Login gagal: ' + data.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat login');
    }
});

// Fungsi untuk handle register
document.getElementById('registerForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();
    
    if (document.getElementById('password').value !== document.getElementById('confirmPassword').value) {
        alert('Password dan konfirmasi password tidak sama!');
        return;
    }
    
    const userData = {
        full_name: document.getElementById('fullName').value,
        username: document.getElementById('username').value,
        email: document.getElementById('email').value,
        password: document.getElementById('password').value,
        phone_number: document.getElementById('phone').value,
        address: document.getElementById('address').value,
        role: 'customer'
    };
    
    try {
        // Ganti URL dengan endpoint backend Anda
        const response = await fetch('../../api/register/index.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify(userData)
        });
        
        const data = await response.json();
        
        if (data.success) {
            alert('Registrasi berhasil! Silakan login.');
            window.location.href = 'login.html';
        } else {
            alert('Registrasi gagal: ' + data.message);
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat registrasi');
    }
});

// Cek apakah user sudah login
function checkAuth() {
    const token = localStorage.getItem('authToken');
    if (token) {
        // Ubah tampilan navbar jika sudah login
        const loginLink = document.getElementById('loginLink');
        if (loginLink) {
            const userData = JSON.parse(localStorage.getItem('userData'));
            loginLink.innerHTML = `<i class="fas fa-user"></i> ${userData.username}`;
            loginLink.href = '#';
            
            // Tambahkan dropdown atau link logout
        }
    }
}

// Panggil fungsi checkAuth saat halaman dimuat
document.addEventListener('DOMContentLoaded', checkAuth);