<?php require 'config.php';
require 'partials.php';
logged();
$u = user();
$id = (int)($_GET['id'] ?? 0);
$st = $db->prepare('SELECT l.*,k.nama_kategori,p.nama AS pelapor_nama,p.nim FROM laporan_barang l JOIN kategori_barang k ON k.id=l.id_kategori JOIN pelapor p ON p.id_pelapor=l.id_pelapor WHERE l.id_laporan=?');
$st->bind_param('i', $id);
$st->execute();
$r = $st->get_result()->fetch_assoc();
$st->close();
if (!$r) exit('Laporan tidak ditemukan.');
if ($u['role'] !== 'admin' && (int)$r['id_pelapor'] !== (int)$u['id_pelapor'] && $r['verifikasi'] !== 'Terverifikasi') exit('Laporan belum tersedia untuk dilihat.');
page_start('Detail Laporan', 'reports'); ?>
<div class="page-heading">
    <div>
        <h1>Detail Laporan</h1>
        <p>Informasi lengkap barang yang dilaporkan.</p>
    </div><a class="btn btn-light" href="reports.php">← Kembali</a>
</div>
<div class="content-card">
    <div class="card-head">
        <h3><?= e($r['nama_barang']) ?></h3><?= status_badge($r['status']) ?>
    </div>
    <div class="card-body">
        <div class="detail-grid"><?php foreach (['Jenis laporan' => $r['tipe'], 'Kategori' => $r['nama_kategori'], 'Tanggal' => $r['tanggal'], 'Lokasi' => $r['lokasi'], 'Pelapor' => $r['pelapor_nama'], 'NIM' => $r['nim'], 'Kontak' => $r['kontak'], 'Verifikasi' => $r['verifikasi']] as $k => $v): ?><div class="detail-item"><small><?= e($k) ?></small><b><?= e($v) ?></b></div><?php endforeach; ?></div>
        <hr class="divider">
        <div class="detail-item"><small>Ciri-ciri barang</small><b><?= nl2br(e($r['ciri'])) ?></b></div><?php if ($u['role'] === 'admin'): ?><form method="post" action="admin_action.php" class="form-actions"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= $id ?>"><select name="verifikasi">
                    <option value="Belum" <?= $r['verifikasi'] === 'Belum' ? 'selected' : '' ?>>Belum diverifikasi</option>
                    <option value="Terverifikasi" <?= $r['verifikasi'] === 'Terverifikasi' ? 'selected' : '' ?>>Terverifikasi</option>
                    <option value="Ditolak" <?= $r['verifikasi'] === 'Ditolak' ? 'selected' : '' ?>>Ditolak</option>
                </select><select name="status"><?php foreach (['Aktif', 'Cocok/Ditemukan', 'Selesai', 'Ditolak'] as $s): ?><option <?= $r['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option><?php endforeach; ?></select><button class="btn btn-primary">Perbarui</button></form><?php endif; ?>
    </div>
</div><?php page_end(); ?>