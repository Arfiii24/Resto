<?php
require_once '../../api/koneksi/config.php';

if (!isset($_SESSION['user_id']) || empty($_SESSION['user_id'])) {
    $_SESSION['return_to'] = $_SERVER['REQUEST_URI'];
    header('Location: ../../login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$success_message = '';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'update_profile') {
        $nama = trim($_POST['nama']);
        $no_telfon = trim($_POST['no_telfon']);
        $address = trim($_POST['address']);
        if (empty($nama)) {
            $errors[] = 'Nama tidak boleh kosong.';
        } else {
            try {
                $sql = "UPDATE users SET nama = ?, no_telfon = ?, address = ? WHERE user_id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$nama, $no_telfon, $address, $user_id]);
                $success_message = 'Profil berhasil diperbarui.';
            } catch (PDOException $e) {
                $errors[] = 'Gagal memperbarui profil: ' . $e->getMessage();
            }
        }
    } 
    elseif ($action === 'update_photo') {
        if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
            $image = $_FILES['foto'];
            $target_dir = "../../assets/images/";
            $image_extension = strtolower(pathinfo($image['name'], PATHINFO_EXTENSION));
            $allowed_extensions = ['jpg', 'jpeg', 'png', 'webp'];
            if (in_array($image_extension, $allowed_extensions) && $image['size'] <= 2000000) {
                $stmt_old_photo = $pdo->prepare("SELECT foto FROM users WHERE user_id = ?");
                $stmt_old_photo->execute([$user_id]);
                $old_photo = $stmt_old_photo->fetchColumn();
                $new_filename = 'user_' . $user_id . '_' . time() . '.' . $image_extension;
                if (move_uploaded_file($image['tmp_name'], $target_dir . $new_filename)) {
                    $sql = "UPDATE users SET foto = ? WHERE user_id = ?";
                    $stmt = $pdo->prepare($sql);
                    $stmt->execute([$new_filename, $user_id]);
                    if ($old_photo && $old_photo !== 'default.jpg' && file_exists($target_dir . $old_photo)) {
                        unlink($target_dir . $old_photo);
                    }
                    $success_message = 'Foto profil berhasil diperbarui.';
                } else {
                    $errors[] = 'Gagal memindahkan file yang diunggah.';
                }
            } else {
                $errors[] = 'File tidak valid (hanya JPG, PNG, WebP, maks 2MB).';
            }
        } else {
            $errors[] = 'Silakan pilih file untuk diunggah.';
        }
    } 
    elseif ($action === 'change_password') {
        $password_lama = $_POST['password_lama'];
        $password_baru = $_POST['password_baru'];
        $konfirmasi_password = $_POST['konfirmasi_password'];
        $stmt_pass = $pdo->prepare("SELECT password FROM users WHERE user_id = ?");
        $stmt_pass->execute([$user_id]);
        $current_password_hash = $stmt_pass->fetchColumn();
        if (empty($password_lama) || empty($password_baru) || empty($konfirmasi_password)) {
            $errors[] = 'Semua field password harus diisi.';
        } elseif (!password_verify($password_lama, $current_password_hash)) {
            $errors[] = 'Password lama salah.';
        } elseif (strlen($password_baru) < 6) {
            $errors[] = 'Password baru minimal harus 6 karakter.';
        } elseif ($password_baru !== $konfirmasi_password) {
            $errors[] = 'Konfirmasi password baru tidak cocok.';
        } else {
            try {
                $new_password_hash = password_hash($password_baru, PASSWORD_DEFAULT);
                $sql = "UPDATE users SET password = ?, password_plain = ? WHERE user_id = ?";
                $stmt = $pdo->prepare($sql);
                $stmt->execute([$new_password_hash, $password_baru, $user_id]);
                $success_message = 'Password berhasil diganti.';
            } catch (PDOException $e) {
                $errors[] = 'Gagal mengganti password: ' . $e->getMessage();
            }
        }
    }
}

try {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE user_id = ?");
    $stmt->execute([$user_id]);
    $user_data = $stmt->fetch();
} catch (PDOException $e) {
    die("Gagal mengambil data pengguna: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Resto Nusantara </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <style>
        :root { --primary-color: #6c63ff; --dark-color: #343a40; }
        body { background-color: #f5f7fa; font-family: 'Segoe UI', sans-serif; }
        .profile-card { border-radius: 15px; border: none; box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08); overflow: hidden; }
        .profile-header { background: linear-gradient(135deg, var(--primary-color), #8a82ff); color: white; padding: 2rem; text-align: center; }
        .profile-avatar { width: 120px; height: 120px; border-radius: 50%; border: 4px solid white; object-fit: cover; box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1); }
        .profile-name { font-weight: 700; margin-bottom: 0.5rem; }
        .profile-username { opacity: 0.8; font-size: 0.9rem; }
        .nav-tabs { border-bottom: none; }
        .nav-tabs .nav-link { border: none; color: #6c757d; font-weight: 500; padding: 1rem 1.5rem; }
        .nav-tabs .nav-link:hover { color: var(--primary-color); background-color: rgba(108, 99, 255, 0.05); }
        .nav-tabs .nav-link.active { color: var(--primary-color); background-color: transparent; border-bottom: 3px solid var(--primary-color); }
        .tab-content { padding: 2rem; }
        .form-label { font-weight: 600; color: var(--dark-color); }
        .form-control { border-radius: 8px; padding: 0.75rem 1rem; border: 1px solid #e0e0e0; }
        .form-control:focus { border-color: var(--primary-color); box-shadow: 0 0 0 0.25rem rgba(108, 99, 255, 0.25); }
        .btn-primary { background-color: var(--primary-color); border: none; border-radius: 8px; padding: 0.75rem 1.5rem; font-weight: 600; }
        .btn-primary:hover { background-color: #5a52e0; transform: translateY(-2px); box-shadow: 0 4px 12px rgba(108, 99, 255, 0.3); }
        .password-toggle { position: absolute; right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #6c757d; }
    </style>
</head>
<body>
    <?php require_once '../navbar.php'; ?>
    <div class="profile-container py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="profile-card animate__animated animate__fadeIn">
                        <div class="profile-header">
                            <img src="../../assets/images/<?= htmlspecialchars($user_data['foto'] ?? 'default.jpeg') ?>" class="profile-avatar" id="profile-avatar" alt="Foto Profil">
                            <h3 class="profile-name" id="profile-name-header"><?= htmlspecialchars($user_data['nama']) ?></h3>
                            <div class="profile-username">@<?= htmlspecialchars($user_data['username']) ?></div>
                        </div>
                        
                        <?php if (!empty($success_message)): ?>
                            <div class="alert alert-success m-3"><i class="fas fa-check-circle me-2"></i> <?= htmlspecialchars($success_message) ?></div>
                        <?php endif; ?>
                        <?php if (!empty($errors)): ?>
                            <div class="alert alert-danger m-3"><i class="fas fa-exclamation-triangle me-2"></i><?php foreach ($errors as $error): ?><p class="mb-0"><?= htmlspecialchars($error) ?></p><?php endforeach; ?></div>
                        <?php endif; ?>

                        <div class="card-body p-0">
                            <ul class="nav nav-tabs nav-fill">
                                <li class="nav-item"><a class="nav-link active" data-bs-toggle="tab" href="#edit-profil"><i class="fas fa-user-edit me-2"></i>Edit Profil</a></li>
                                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#ganti-foto"><i class="fas fa-camera me-2"></i>Ganti Foto</a></li>
                                <li class="nav-item"><a class="nav-link" data-bs-toggle="tab" href="#ganti-password"><i class="fas fa-key me-2"></i>Ganti Password</a></li>
                            </ul>
                            <div class="tab-content">
                                <div class="tab-pane fade show active" id="edit-profil">
                                    <form action="" method="POST"><input type="hidden" name="action" value="update_profile"><div class="row"><div class="col-md-6 mb-3"><label for="nama" class="form-label">Nama Lengkap</label><input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($user_data['nama']) ?>" required></div><div class="col-md-6 mb-3"><label for="no_telfon" class="form-label">Nomor Telepon</label><input type="tel" class="form-control" id="no_telfon" name="no_telfon" value="<?= htmlspecialchars($user_data['no_telfon']) ?>"></div></div><div class="mb-3"><label for="username" class="form-label">Username</label><input type="text" class="form-control" id="username" value="<?= htmlspecialchars($user_data['username']) ?>" readonly disabled><small class="form-text text-muted">Username tidak dapat diubah.</small></div><div class="mb-3"><label for="email" class="form-label">Email</label><input type="email" class="form-control" id="email" value="<?= htmlspecialchars($user_data['email']) ?>" readonly disabled><small class="form-text text-muted">Email tidak dapat diubah.</small></div><div class="mb-4"><label for="address" class="form-label">Alamat</label><textarea class="form-control" id="address" name="address" rows="3"><?= htmlspecialchars($user_data['address']) ?></textarea></div><button type="submit" class="btn btn-primary px-4 py-2"><i class="fas fa-save me-2"></i>Simpan Perubahan</button></form>
                                </div>
                                <div class="tab-pane fade" id="ganti-foto">
                                    <div class="text-center mb-4"><img src="../../assets/images/<?= htmlspecialchars($user_data['foto'] ?? 'default.jpeg') ?>" class="rounded-circle shadow" width="150" height="150" id="photoPreview" alt="Foto Profil"></div>
                                    <form action="" method="POST" enctype="multipart/form-data"><input type="hidden" name="action" value="update_photo"><div class="mb-4"><label class="form-label">Pilih Foto Baru</label><input type="file" class="form-control" id="foto" name="foto" accept="image/*" required><small class="form-text text-muted">Format: JPG, PNG, WebP (maks 2MB)</small></div><button type="submit" class="btn btn-primary px-4 py-2"><i class="fas fa-upload me-2"></i>Upload Foto</button></form>
                                </div>
                                <div class="tab-pane fade" id="ganti-password">
                                    <form action="" method="POST"><input type="hidden" name="action" value="change_password"><div class="mb-3 position-relative"><label for="password_lama" class="form-label">Password Lama</label><input type="password" class="form-control" id="password_lama" name="password_lama" required><i class="fas fa-eye password-toggle"></i></div><div class="mb-3 position-relative"><label for="password_baru" class="form-label">Password Baru</label><input type="password" class="form-control" id="password_baru" name="password_baru" required><i class="fas fa-eye password-toggle"></i></div><div class="mb-4 position-relative"><label for="konfirmasi_password" class="form-label">Konfirmasi Password Baru</label><input type="password" class="form-control" id="konfirmasi_password" name="konfirmasi_password" required><i class="fas fa-eye password-toggle"></i></div><button type="submit" class="btn btn-primary px-4 py-2"><i class="fas fa-sync-alt me-2"></i>Ganti Password</button></form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#nama').on('keyup', function() {
                const newName = $(this).val();
                $('#profile-name-header').text(newName || 'Nama Pengguna');
            });

            $('#foto').change(function(e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const newImageUrl = e.target.result;
                        $('#photoPreview').attr('src', newImageUrl);
                        $('#profile-avatar').attr('src', newImageUrl);
                    }
                    reader.readAsDataURL(file);
                }
            });

            $('.password-toggle').click(function() {
                const input = $(this).prev('input');
                const icon = $(this);
                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    input.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });
        });
    </script>
</body>
</html>