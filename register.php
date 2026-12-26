<?php require 'config.php';
if (user()) go('dashboard.php');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $nama = trim($_POST['nama'] ?? '');
    $nim = trim($_POST['nim'] ?? '');
    $kontak = trim($_POST['kontak'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pass = $_POST['password'] ?? '';
    $konf = $_POST['konfirmasi'] ?? '';
    if (!$nama || !$nim || !$kontak || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) $err = 'Lengkapi semua data dan gunakan password minimal 6 karakter.';
    elseif ($pass !== $konf) $err = 'Konfirmasi password tidak sama.';
    else {
        $st = $db->prepare('SELECT id_pelapor FROM pelapor WHERE email=?');
        $st->bind_param('s', $email);
        $st->execute();
        $exists = $st->get_result()->num_rows;
        $st->close();
        if ($exists) $err = 'Email sudah terdaftar.';
        else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $role = 'mahasiswa';
            $st = $db->prepare('INSERT INTO pelapor(nama,nim,kontak,email,password,role) VALUES(?,?,?,?,?,?)');
            $st->bind_param('ssssss', $nama, $nim, $kontak, $email, $hash, $role);
            $st->execute();
            $st->close();
            flash('success', 'Pendaftaran berhasil. Silakan masuk.');
            go('login.php');
        }
    }
} ?>
<!doctype html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Daftar | TemuKu</title>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>

<body class="auth-page">
    <div class="auth-card">
        <div class="auth-side"><span class="login-logo">TK · TEMUKU</span>
            <h1>Laporkan. Temukan. Kembalikan.</h1>
            <p>Bergabunglah dengan komunitas kampus untuk membantu mengembalikan barang kepada pemiliknya.</p>
        </div>
        <form class="auth-form" method="post">
            <h2>Buat akun</h2>
            <p>Isi data diri untuk mulai menggunakan TemuKu.</p><?php if ($err): ?><div class="alert error"><?= e($err) ?></div><?php endif; ?><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <div class="field"><label>Nama lengkap</label><input name="nama" required value="<?= e($_POST['nama'] ?? '') ?>"></div>
            <div class="field"><label>NIM</label><input name="nim" required value="<?= e($_POST['nim'] ?? '') ?>"></div>
            <div class="field"><label>Kontak</label><input name="kontak" required value="<?= e($_POST['kontak'] ?? '') ?>"></div>
            <div class="field"><label>Email</label><input type="email" name="email" required value="<?= e($_POST['email'] ?? '') ?>"></div>
            <div class="field"><label>Password</label><input type="password" name="password" required minlength="6"></div>
            <div class="field"><label>Konfirmasi password</label><input type="password" name="konfirmasi" required minlength="6"></div><button class="btn btn-primary">Daftar</button>
            <div class="auth-note">Sudah punya akun? <a href="login.php">Masuk</a></div>
        </form>
    </div>
</body>

</html>