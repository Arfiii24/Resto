<?php
include "api/koneksi/config.php";
include "alert/alert.php";

if (isset($_SESSION['showDisruptiveAlert'])) {
  echo $_SESSION['showDisruptiveAlert'];
  unset($_SESSION['showDisruptiveAlert']);
}

if (isset ($_POST['submit'])){
    //cek apakah ada gambar
    $namafile = $_FILES['foto']['name'];
    $ukuranfile = $_FILES['foto']['size'];
    $error = $_FILES['foto']['error'];
    $tmpname = $_FILES['foto']['tmp_name'];


    //nama default klo gada gambar
    $namabaru = 'default.jpeg';

    if ($error === 0) {
        // Cek apakah file yang diunggah adalah gambar
        $ekstensivalid = ['jpg', 'jpeg', 'png'];
        $ekstensigambar = strtolower(pathinfo($namafile, PATHINFO_EXTENSION));
        
        if (!in_array($ekstensigambar, $ekstensivalid)) {
           $_SESSION['showDisruptiveAlert'] = showDisruptiveAlert('danger', 'Gagal!','Format gambar harus JPG, JPEG, atau PNG!');
            header("Location: register.php");
            exit();
        }

        // Cek ukuran gambar
        if ($ukuranfile > 4000000) {
            $_SESSION['showDisruptiveAlert'] = showDisruptiveAlert('danger', 'Gagal!','Ukuran gambar terlalu besar!');
            header("Location: register.php");
            exit();
        }

        // Generate nama unik untuk gambar
        $namabaru = uniqid() . '.' . $ekstensigambar;
        // Pindahkan file ke direktori yang diinginkan
        move_uploaded_file($tmpname, 'assets/imgages/' . $namabaru);
    }

    $username = $_POST['username'];
    $email = $_POST['email'];
    $alamat = $_POST['alamat'];
    $nama = $_POST['name'];
    $password = $_POST['password'];
    $no_telfon = $_POST['no_telfon'];
    $password_hash = password_hash($_POST['password'], PASSWORD_BCRYPT);
    //set random id user
    $id = bin2hex(random_bytes(10));
    //set default role
    $role = 'customer';

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['showDisruptiveAlert'] = showDisruptiveAlert('danger', 'Gagal!','Format email tidak valid!');
        header("Location: register.php");
        exit();
    }

    // Validate password confirmation
    if ($_POST['password'] !== $_POST['confirm_password']) {
        $_SESSION['showDisruptiveAlert'] = showDisruptiveAlert('danger', 'Gagal!','Konfirmasi password tidak cocok!');
        header("Location: register.php");
        exit();
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    if ($stmt->rowCount() > 0) {
        $_SESSION['showDisruptiveAlert'] = showDisruptiveAlert('danger', 'Gagal!','Username atau password salah!');
        header("Location: register.php");
        exit();
    }
    // Check if email already exists
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        $_SESSION['showDisruptiveAlert'] = showDisruptiveAlert('danger', 'Gagal!','Email Atau password salah!');
        header("Location: register.php");
        exit();
    }


        // Insert into database
    $stmt = $pdo->prepare("INSERT INTO users (user_id, username, `password`, email, password_plain, nama, foto, no_telfon, `address`, `role`     ) 
                           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    if ($stmt->execute([$id, $username, $password_hash, $email, $password, $nama, $namabaru, $no_telfon, $alamat, $role])) {
        $_SESSION['showDisruptiveAlert'] = showDisruptiveAlert('success', 'Berhasil!','Registrasi berhasil! Silakan login.');
        header("Location: login.php");
        exit();
    } else {
        $_SESSION['showDisruptiveAlert'] = showDisruptiveAlert('danger', 'Gagal!','Registrasi gagal! Silakan coba lagi.');
        header("Location: register.php");
        exit();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restoran - Sedappp</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary-color: #dc3545; /* Warna merah utama (Bootstrap danger) */
      --primary-hover-color: #c82333; /* Warna merah saat hover */
      --secondary-color: #6c757d; /* Warna abu-abu untuk teks sekunder */
      --light-gray: #f8f9fa;
      --border-color: #ddd;
      --input-focus-color: rgba(220, 53, 69, 0.25); /* Warna shadow saat input focus (merah transparan) */
    }

    .register-page {
      background-color: var(--light-gray);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px 0; /* Padding untuk tampilan mobile yang lebih baik */
    }

    .register-container {
      max-width: 550px;
      width: 100%;
      padding: 2.5rem;
      background: white;
      border-radius: 12px;
      box-shadow: 0 8px 25px rgba(0,0,0,0.15);
      transition: all 0.3s ease-in-out;
      /* Menambahkan ini untuk menengahkan .register-container di dalam .container Bootstrap */
      margin-left: auto;
      margin-right: auto;
    }

    .register-header {
      text-align: center;
      margin-bottom: 2.5rem;
    }

    .register-header i {
      font-size: 3.5rem;
      color: var(--primary-color);
      margin-bottom: 1rem;
      transition: transform 0.3s ease-in-out;
    }

    .register-header i:hover {
      transform: scale(1.1);
    }

    .register-header h2 {
      color: #212529;
      font-weight: bold;
    }

    .form-label {
      font-weight: 500;
      margin-bottom: 0.5rem;
    }

    .form-control {
      border-radius: 0.375rem;
      transition: border-color 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
    }

    .form-control:focus {
      border-color: var(--primary-color);
      box-shadow: 0 0 0 0.25rem var(--input-focus-color);
    }

    .input-group-text {
      background-color: #e9ecef;
      border-radius: 0.375rem 0 0 0.375rem;
    }
    .input-group .form-control {
      border-top-left-radius: 0;
      border-bottom-left-radius: 0;
    }
    .input-group .password-toggle {
        border-top-right-radius: 0.375rem;
        border-bottom-right-radius: 0.375rem;
        border-left: 0;
    }

    .password-toggle {
      cursor: pointer;
      transition: color 0.2s ease-in-out;
    }
    .password-toggle:hover {
      color: var(--primary-color);
    }

    .btn-register {
      background-color: var(--primary-color);
      color: white;
      padding: 0.75rem;
      font-weight: bold;
      margin-top: 1.5rem;
      border: none;
      border-radius: 0.375rem;
      transition: background-color 0.2s ease-in-out, transform 0.1s ease;
    }

    .btn-register:hover {
      background-color: var(--primary-hover-color);
      transform: translateY(-2px);
    }
    .btn-register:active {
        transform: translateY(0);
    }

    .register-link {
      color: var(--primary-color);
      font-weight: bold;
      margin-left: 0.3rem;
      text-decoration: none;
      transition: color 0.2s ease-in-out;
    }

    .register-link:hover {
      color: var(--primary-hover-color);
      text-decoration: underline;
    }

    .file-upload-label {
      display: block;
      padding: 12px;
      border: 2px dashed var(--border-color);
      border-radius: 5px;
      text-align: center;
      cursor: pointer;
      transition: all 0.3s ease;
      color: var(--secondary-color);
    }

    .file-upload-label:hover,
    .file-upload-label.dragover {
      border-color: var(--primary-color);
      background-color: #ffeeef; /* Warna merah muda sangat terang */
      color: var(--primary-color);
    }
    .file-upload-label i {
        margin-right: 8px;
    }

    .photo-preview-container {
      margin-top: 15px;
      text-align: center;
      display: none;
    }

    .photo-preview {
      max-width: 180px;
      max-height: 180px;
      border-radius: 8px;
      border: 2px solid var(--border-color);
      object-fit: cover;
      padding: 5px;
      background-color: #fff;
    }

    .remove-photo {
      margin-top: 10px;
      display: none;
      font-size: 0.85rem;
    }

    .btn-google {
      background-color: #DB4437; /* Warna Google */
      color: white;
      transition: background-color 0.2s ease-in-out, transform 0.1s ease;
    }
    .btn-google:hover {
      background-color: #c23321; /* Warna Google saat hover */
      color: white;
      transform: translateY(-2px);
    }
    .btn-google:active {
        transform: translateY(0);
    }

    .social-register {
      margin: 25px 0;
      padding: 20px 0;
      border-top: 1px solid #eee;
      border-bottom: 1px solid #eee;
    }

    .btn-block {
      display: block;
      width: 100%;
      padding: 0.6rem;
      font-weight: 500;
    }
    .btn-block i {
        margin-right: 8px;
    }

    .text-muted-custom {
        color: var(--secondary-color) !important;
        font-size: 0.9rem;
    }
    .alert-custom { /* Untuk custom alert jika menggunakan komponen alert.php */
        border-left: 5px solid var(--primary-color);
        background-color: #ffebee; /* Warna latar alert merah muda yang lebih soft */
        color: var(--primary-color); /* Warna teks alert */
        padding: 1rem;
        margin-bottom: 1rem;
        border-radius: .25rem;
    }

  </style>
</head>
<body class="register-page">
  <div class="container">
    <div class="register-container">
      <div class="register-header">
        <i class="fas fa-utensils"></i>
        <h2>DAFTAR AKUN BARU</h2>
      </div>

      <form action="" method="POST" enctype="multipart/form-data" id="registrationForm">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(generate_csrf_token(), ENT_QUOTES, 'UTF-8') ?>">

        <div class="mb-3">
          <label for="username" class="form-label">Username</label>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-user"></i></span>
            <input type="text" class="form-control" id="username" name="username" placeholder="username" required>
          </div>
        </div>

        <div class="mb-3">
          <label for="fullname" class="form-label">Nama Lengkap</label>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
            <input type="text" class="form-control" id="fullname" name="name" placeholder="John Doe" required>
          </div>
        </div>

        <div class="mb-3">
          <label for="fullname" class="form-label">Nomor Telfon</label>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
            <input type="number" class="form-control" id="telfone" name="no_telfon" placeholder="0988123182321" required>
          </div>
        </div>

         <div class="mb-3">
          <label for="fullname" class="form-label">Alamat</label>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-user-tag"></i></span>
            <input type="text" class="form-control" id="alamat" name="alamat" placeholder="Bekasi jl 01/22...." required>
          </div>
        </div>

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
            <input type="email" class="form-control" id="email" name="email" placeholder="user@example.com" required>
          </div>
        </div>

        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
            <input type="password" class="form-control" id="password" name="password" placeholder="••••••••" required minlength="8">
            <span class="input-group-text password-toggle" onclick="togglePassword('password', this)">
              <i class="fas fa-eye"></i>
            </span>
          </div>
          <small id="passwordHelpBlock" class="form-text text-muted-custom">
            Minimal 8 karakter.
          </small>
        </div>

        <div class="mb-3">
          <label for="confirm_password" class="form-label">Konfirmasi Password</label>
          <div class="input-group">
            <span class="input-group-text"><i class="fas fa-lock"></i></span>
            <input type="password" class="form-control" id="confirm_password" name="confirm_password" placeholder="••••••••" required>
            <span class="input-group-text password-toggle" onclick="togglePassword('confirm_password', this)">
              <i class="fas fa-eye"></i>
            </span>
          </div>
          <div id="passwordMatchFeedback" class="invalid-feedback" style="display: none;">
            Password dan Konfirmasi Password tidak cocok!
          </div>
        </div>

        <div class="mb-3">
          <label class="form-label">Foto Profil (Opsional)</label>
          <label for="foto" class="file-upload-label" id="fileUploadLabel">
            <i class="fas fa-camera"></i>
            <span id="fileLabelText">Pilih atau Jatuhkan Foto Di Sini</span>
          </label>
          <input type="file" name="foto" id="foto" class="d-none" accept="image/*">

          <div class="photo-preview-container" id="photoPreviewContainer">
            <img id="photoPreview" class="photo-preview" src="#" alt="Preview Foto"/>
            <button type="button" class="btn btn-sm btn-danger remove-photo mt-2" id="removePhoto">
              <i class="fas fa-times"></i> Hapus Foto
            </button>
          </div>
        </div>

        <button type="submit" name="submit" class="btn btn-register w-100">
          <i class="fas fa-user-plus"></i> DAFTAR
        </button>
          <div class="text-center mt-3">
            <small class="text-muted-custom">Dengan mendaftar, Anda menyetujui Syarat & Ketentuan kami.</small>
          </div>
        </div>

        <div class="text-center mt-3">
          <span class="text-muted-custom">Sudah punya akun?</span>
          <a href="login.php" class="register-link">Login di sini</a>
        </div>
      </form>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Fungsi toggle password
    function togglePassword(fieldId, toggleElement) {
      const field = document.getElementById(fieldId);
      const icon = toggleElement.querySelector('i');

      if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
      } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
      }
    }

    // Validasi password match
    const registrationForm = document.getElementById('registrationForm');
    const passwordInput = document.getElementById('password');
    const confirmPasswordInput = document.getElementById('confirm_password');
    const passwordMatchFeedback = document.getElementById('passwordMatchFeedback');

    function validatePasswordMatch() {
      if (passwordInput.value !== confirmPasswordInput.value && confirmPasswordInput.value.length > 0) { // Cek juga jika confirm_password tidak kosong
        confirmPasswordInput.classList.add('is-invalid');
        passwordMatchFeedback.style.display = 'block'; // Tampilkan pesan error
        return false;
      } else {
        confirmPasswordInput.classList.remove('is-invalid');
        passwordMatchFeedback.style.display = 'none'; // Sembunyikan pesan error
        return true;
      }
    }

    passwordInput.addEventListener('input', validatePasswordMatch);
    confirmPasswordInput.addEventListener('input', validatePasswordMatch);

    registrationForm.addEventListener('submit', function(e) {
      if (!validatePasswordMatch()) {
        e.preventDefault();
        confirmPasswordInput.focus();
      }
      // Anda bisa menambahkan validasi lain di sini sebelum submit
    });

    // Photo Preview and Drag & Drop Functionality
    const fileInput = document.getElementById('foto');
    const fileUploadLabel = document.getElementById('fileUploadLabel');
    const fileLabelText = document.getElementById('fileLabelText');
    const previewContainer = document.getElementById('photoPreviewContainer');
    const previewImage = document.getElementById('photoPreview');
    const removeBtn = document.getElementById('removePhoto');

    fileInput.addEventListener('change', function(e) {
      handleFile(e.target.files[0]);
    });

    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
      fileUploadLabel.addEventListener(eventName, preventDefaults, false);
      document.body.addEventListener(eventName, preventDefaults, false); // Mencegah browser membuka file jika dijatuhkan di luar area
    });

    function preventDefaults(e) {
      e.preventDefault();
      e.stopPropagation();
    }

    ['dragenter', 'dragover'].forEach(eventName => {
      fileUploadLabel.addEventListener(eventName, () => {
        fileUploadLabel.classList.add('dragover');
      }, false);
    });

    ['dragleave', 'drop'].forEach(eventName => {
      fileUploadLabel.addEventListener(eventName, () => {
        fileUploadLabel.classList.remove('dragover');
      }, false);
    });

    fileUploadLabel.addEventListener('drop', function(e) {
      const dt = e.dataTransfer;
      const file = dt.files[0];
      handleFile(file);
      fileInput.files = dt.files; // Mengisi ulang file input agar bisa di-submit
    }, false);

    function handleFile(file) {
      if (file) {
        if (file.size > 2 * 1024 * 1024) { // Batas ukuran file 2MB
            alert("Ukuran file terlalu besar! Maksimal 2MB.");
            resetFileInput();
            return;
        }
        if (!file.type.startsWith('assets/images/')) { // Validasi tipe file gambar
            alert("Hanya file gambar yang diperbolehkan! (jpg, png, gif, dll)");
            resetFileInput();
            return;
        }

        fileLabelText.textContent = file.name.length > 30 ? file.name.substring(0, 27) + "..." : file.name;
        fileUploadLabel.style.borderColor = 'var(--primary-color)';

        const reader = new FileReader();
        reader.onload = function(e) {
          previewImage.src = e.target.result;
          previewContainer.style.display = 'block';
          removeBtn.style.display = 'inline-block';
        }
        reader.readAsDataURL(file);
      } else {
        resetFileInput(); // Reset jika tidak ada file
        fileLabelText.textContent = 'Pilih atau Jatuhkan Foto Di Sini';
        previewImage.src = '#';
        previewContainer.style.display = 'none';
        removeBtn.style.display = 'none';
        fileUploadLabel.style.borderColor = 'var(--border-color)';
        fileUploadLabel.classList.remove('dragover');
        
      }
    }

    removeBtn.addEventListener('click', function(e) {
      e.preventDefault();
      resetFileInput();
    });

    function resetFileInput() {
      fileInput.value = '';
      fileLabelText.textContent = 'Pilih atau Jatuhkan Foto Di Sini';
      previewImage.src = '#';
      previewContainer.style.display = 'none';
      removeBtn.style.display = 'none';
      fileUploadLabel.style.borderColor = 'var(--border-color)';
      fileUploadLabel.classList.remove('dragover');
    }

    var alertList = document.querySelectorAll('.alert');
    alertList.forEach(function (alertEl) {
      new bootstrap.Alert(alertEl);
    });

  </script>
</body>
</html>