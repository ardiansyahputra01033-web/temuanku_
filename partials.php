<?php
function page_start(string $title, string $active = 'dashboard'): void
{
    $u = user();
    $admin = ($u['role'] ?? '') === 'admin';
?>
    <!doctype html>
    <html lang="id">

    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width,initial-scale=1">
        <title><?= e($title) ?> | TemuKu</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="assets/style.css">
    </head>

    <body>
        <div class="app-shell">
            <aside class="sidebar" id="sidebar"><a class="brand" href="dashboard.php"><span class="brand-mark">TK</span><span>TemuKu<small>Barang Hilang Kampus</small></span></a>
                <div class="side-caption">MENU UTAMA</div>
                <a class="nav-link <?= $active === 'dashboard' ? 'active' : '' ?>" href="dashboard.php"><span>▦</span> Dashboard</a>
                <a class="nav-link <?= $active === 'reports' ? 'active' : '' ?>" href="reports.php"><span>▤</span> Data Barang</a>
                <a class="nav-link <?= $active === 'recap' ? 'active' : '' ?>" href="recap.php"><span>▥</span> Rekap Laporan</a>
                <?php if ($admin): ?><div class="side-caption">PENGELOLAAN</div><a class="nav-link <?= $active === 'categories' ? 'active' : '' ?>" href="categories.php"><span>▧</span> Kategori Barang</a><a class="nav-link <?= $active === 'admin' ? 'active' : '' ?>" href="admin.php"><span>⚙</span> Panel Admin</a><?php endif; ?>
                <div class="sidebar-bottom">
                    <div class="user-mini"><span class="avatar"><?= e(strtoupper(substr($u['nama'] ?? 'U', 0, 1))) ?></span>
                        <div><b><?= e($u['nama'] ?? 'Pengguna') ?></b><small><?= e(ucfirst($u['role'] ?? 'mahasiswa')) ?></small></div>
                    </div><a class="nav-link logout-link" href="logout.php">↪ Keluar</a>
                </div>
            </aside>
            <main class="main-area">
                <header class="topbar"><button class="mobile-menu" onclick="document.getElementById('sidebar').classList.toggle('open')">☰</button>
                    <div><span class="top-kicker">SISTEM INFORMASI KAMPUS</span><b><?= e($title) ?></b></div>
                    <div class="top-user"><span class="avatar small"><?= e(strtoupper(substr($u['nama'] ?? 'U', 0, 1))) ?></span><span><?= e($u['nama'] ?? '') ?></span></div>
                </header>
                <section class="page-content"><?php show_flash(); ?>
                <?php }
            function page_end(): void
            { ?></section>
            </main>
        </div>
        <script src="assets/app.js"></script>
    </body>

    </html><?php }
            function status_badge(string $s): string
            {
                $cls = 'pending';
                if (in_array($s, ['Selesai', 'Cocok/Ditemukan'], true)) $cls = 'done';
                elseif (in_array($s, ['Aktif', 'Ditemukan'], true)) $cls = 'active';
                elseif ($s === 'Ditolak') $cls = 'rejected';
                return '<span class="status ' . $cls . '">' . e($s) . '</span>';
            }
