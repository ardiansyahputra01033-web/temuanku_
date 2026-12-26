<?php require 'config.php';
if (user()) go('dashboard.php');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $st = $db->prepare("SELECT id_pelapor,nama,nim,kontak,email,password,role FROM pelapor WHERE email=? LIMIT 1");
    $st->bind_param('s', $email);
    $st->execute();
    $u = $st->get_result()->fetch_assoc();
    $st->close();
    if ($u && password_verify($pass, $u['password'])) {
        session_regenerate_id(true);
        unset($u['password']);
        $_SESSION['user'] = $u;
        go('dashboard.php');
    } else $err = 'Email atau password tidak sesuai.';
} ?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Masuk | TemuKu</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="auth-page">
    <div class="auth-card">
        <div class="auth-side"><span class="login-logo">TK · TEMUKU</span>
            <h1>Temukan kembali barang berhargamu.</h1>
            <p>Platform pelaporan barang hilang dan ditemukan di lingkungan kampus. Buat laporan, cari barang, dan pantau statusnya dengan mudah.</p>
        </div>
        <form class="auth-form" method="post">
            <h2>Selamat datang</h2>
            <p>Masuk ke akun TemuKu kamu.</p><?php if ($err): ?><div class="alert error"><?= e($err) ?></div><?php endif; ?><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <div class="field"><label>Email</label><input type="email" name="email" required autocomplete="username" placeholder="nama@email.com"></div>
            <div class="field"><label>Password</label><input type="password" name="password" required autocomplete="current-password" placeholder="Masukkan password"></div><button class="btn btn-primary" type="submit">Masuk ke TemuKu</button>
            <div class="auth-note">Belum punya akun? <a href="register.php">Daftar sekarang</a></div>
        </form>
    </div>
</body>

</html>