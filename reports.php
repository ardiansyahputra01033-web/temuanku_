<?php require 'config.php';
require 'partials.php';
logged();
$u = user();
$admin = $u['role'] === 'admin';
$q = trim($_GET['q'] ?? '');
$tipe = $_GET['tipe'] ?? '';
$status = $_GET['status'] ?? '';
$kategori = $_GET['kategori'] ?? '';
$where = [];
$types = '';
$params = [];
if (!$admin) {
    $where[] = "(l.id_pelapor=? OR l.verifikasi='Terverifikasi')";
    $types .= 'i';
    $params[] = (int)$u['id_pelapor'];
}
if ($q !== '') {
    $where[] = '(l.nama_barang LIKE ? OR l.lokasi LIKE ? OR p.nama LIKE ?)';
    $types .= 'sss';
    $v = "%$q%";
    array_push($params, $v, $v, $v);
}
if (in_array($tipe, ['Hilang', 'Ditemukan'], true)) {
    $where[] = 'l.tipe=?';
    $types .= 's';
    $params[] = $tipe;
}
if ($status !== '') {
    $where[] = 'l.status=?';
    $types .= 's';
    $params[] = $status;
}
if ($kategori !== '' && ctype_digit((string)$kategori)) {
    $where[] = "l.id_kategori = ?";
    $types .= "i";
    $params[] = (int)$kategori;
}
$sql = "SELECT l.*,k.nama_kategori,p.nama AS pelapor_nama FROM laporan_barang l JOIN kategori_barang k ON k.id=l.id_kategori JOIN pelapor p ON p.id_pelapor=l.id_pelapor" . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . " ORDER BY l.id_laporan DESC";
$st = $db->prepare($sql);
if ($types) $st->bind_param($types, ...$params);
$st->execute();
$rows = $st->get_result();
$queryKategori = mysqli_query(
    $db,
    "SELECT id, nama_kategori
     FROM kategori_barang
     ORDER BY nama_kategori ASC"
);
page_start('Data Barang', 'reports'); ?>
<div class="page-heading">
    <div>
        <h1>Data Barang</h1>
        <p>Cari dan kelola laporan barang hilang maupun ditemukan.</p>
    </div><a class="btn btn-primary" href="report_form.php">＋ Tambah Laporan</a>
</div>
<div class="content-card">
    <div class="card-body">

        <form class="toolbar" method="get">

            <!-- PENCARIAN -->
            <input
                class="search"
                name="q"
                value="<?= e($q) ?>"
                placeholder="Cari nama barang, lokasi, atau pelapor...">

            <!-- FILTER TIPE -->
            <select class="filter" name="tipe">
                <option value="">Semua tipe</option>
                <option value="Hilang" <?= $tipe === 'Hilang' ? 'selected' : '' ?>>
                    Hilang
                </option>
                <option value="Ditemukan" <?= $tipe === 'Ditemukan' ? 'selected' : '' ?>>
                    Ditemukan
                </option>
            </select>

            <!-- FILTER KATEGORI -->
            <select class="filter" name="kategori">
                <option value="">Semua Kategori</option>

                <?php while ($kat = mysqli_fetch_assoc($queryKategori)) : ?>
                    <option value="<?= $kat['id'] ?>"
                        <?= ($kategori == $kat['id']) ? 'selected' : '' ?>>
                        <?= e($kat['nama_kategori']) ?>
                    </option>
                <?php endwhile; ?>
            </select>

            <!-- FILTER STATUS -->
            <select class="filter" name="status">
                <option value="">Semua status</option>

                <?php foreach (['Aktif', 'Menunggu', 'Cocok/Ditemukan', 'Selesai', 'Ditolak'] as $s) : ?>
                    <option value="<?= e($s) ?>"
                        <?= $status === $s ? 'selected' : '' ?>>
                        <?= e($s) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <!-- TOMBOL -->
            <button class="btn btn-primary" type="submit">
                Cari
            </button>

            <a class="btn btn-light" href="reports.php">
                Reset
            </a>

        </form>

    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama Barang</th>
                    <th>Tipe</th>
                    <th>Kategori</th>
                    <th>Tanggal</th>
                    <th>Lokasi</th>
                    <th>Pelapor</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody><?php if (!$rows->num_rows): ?><tr>
                        <td colspan="8" class="empty">Data tidak ditemukan.</td>
                    </tr><?php else: while ($r = $rows->fetch_assoc()): $can = $admin || (int)$r['id_pelapor'] === (int)$u['id_pelapor']; ?><tr>
                            <td><b><?= e($r['nama_barang']) ?></b><br><small class="muted">#<?= $r['id_laporan'] ?></small></td>
                            <td><?= e($r['tipe']) ?></td>
                            <td><?= e($r['nama_kategori']) ?></td>
                            <td><?= e($r['tanggal']) ?></td>
                            <td><?= e($r['lokasi']) ?></td>
                            <td><?= e($r['pelapor_nama']) ?></td>
                            <td><?= status_badge($r['status']) ?></td>
                            <td>
                                <div class="actions"><a class="action" href="detail.php?id=<?= $r['id_laporan'] ?>">Detail</a><?php if ($can): ?><a class="action" href="report_form.php?id=<?= $r['id_laporan'] ?>">Edit</a><a class="action" data-confirm="Hapus laporan ini?" href="delete_report.php?id=<?= $r['id_laporan'] ?>">Hapus</a><?php endif; ?></div>
                            </td>
                        </tr><?php endwhile;
                        endif; ?></tbody>
        </table>
    </div>
</div><?php page_end(); ?>