<?php
include 'api/koneksi/config.php';
include 'alert/alert.php';


if(isset($_SESSION['user_id'])){
    header("Location: dashboard/index.php");
    exit();
}

if (isset($_SESSION['gagal_login'])) {
  echo $_SESSION['gagal_login'];
  unset($_SESSION['gagal_login']);
}


if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (empty($username) || empty($password)) {
        $_SESSION['gagal_login'] = showDisruptiveAlert('danger', 'Gagal!','Email dan password harus diisi!');
        header("Location: login.php");
        exit();
    }

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$user) {
    $_SESSION['gagal_login'] = showDisruptiveAlert('danger', 'Gagal!','Username dan Password salah');
    header("Location: login.php");
    exit();
    }
    
    if (!password_verify($password, $user['password'])) {
       $_SESSION['gagal_login'] = showDisruptiveAlert('danger', 'Gagal!','Email dan password Salah!');
        header("Location: login.php");
        exit();
    }
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];

        if($user['role'] == 'admin'){
        $_SESSION['sukses_login'] = showDisruptiveAlert('success', 'Success!','Login Berhasil');
        header("Location: admin/index.php");
        exit(); 
        }else{
        $_SESSION['sukses_login'] = showDisruptiveAlert('success', 'Success!','Login Berhasil');
        header("Location: dashboard/index.php");
        exit();
        } 

}


?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Restoran Enak</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="auth-container">
        <div class="card auth-card">
            <div class="card-body">
                <h2 class="text-center mb-4">Login</h2>
                <form action="" method="POST">
                    <div class="mb-3">
                        <label for="username" name="username" class="form-label">Username</label>
                        <input type="text" class="form-control" id="username" name="username" required>
                    </div>
                    <div class="mb-3">
                        <label for="password"  name="password" class="form-label">Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary w-100">Login</button>
                </form>
                <div class="text-center mt-3">
                    <p>Belum punya akun? <a href="register.html">Daftar disini</a></p>
                    <p><a href="index.html">Kembali ke menu</a></p>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>