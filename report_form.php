<?php require 'config.php';
require 'partials.php';
logged();
$u = user();
$admin = $u['role'] === 'admin';
$id = (int)($_GET['id'] ?? 0);
$data = ['tipe' => 'Hilang', 'nama_barang' => '', 'id_kategori' => '', 'tanggal' => date('Y-m-d'), 'lokasi' => '', 'ciri' => '', 'kontak' => $u['kontak']];
$err = '';
if ($id) {
    $st = $db->prepare('SELECT * FROM laporan_barang WHERE id_laporan=?');
    $st->bind_param('i', $id);
    $st->execute();
    $data = $st->get_result()->fetch_assoc();
    $st->close();
    if (!$data) exit('Laporan tidak ditemukan.');
    if (!$admin && (int)$data['id_pelapor'] !== (int)$u['id_pelapor']) exit('Tidak berhak mengubah laporan ini.');
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $tipe = $_POST['tipe'] ?? 'Hilang';
    $nama = trim($_POST['nama_barang'] ?? '');
    $kat = (int)($_POST['id_kategori'] ?? 0);
    $tanggal = $_POST['tanggal'] ?? '';
    $lokasi = trim($_POST['lokasi'] ?? '');
    $ciri = trim($_POST['ciri'] ?? '');
    $kontak = trim($_POST['kontak'] ?? '');
    if (!in_array($tipe, ['Hilang', 'Ditemukan'], true) || !$nama || !$kat || !$tanggal || !$lokasi || !$ciri || !$kontak) $err = 'Semua kolom wajib diisi.';
    else {
        $cek = $db->prepare('SELECT id FROM kategori_barang WHERE id=?');
        $cek->bind_param('i', $kat);
        $cek->execute();
        $valid = $cek->get_result()->num_rows;
        $cek->close();
        if (!$valid) $err = 'Kategori tidak valid.';
        else {
            if ($id) {
                $st = $db->prepare("UPDATE laporan_barang SET id_kategori=?,tipe=?,nama_barang=?,tanggal=?,lokasi=?,ciri=?,kontak=?,verifikasi='Belum' WHERE id_laporan=?");
                $st->bind_param('issssssi', $kat, $tipe, $nama, $tanggal, $lokasi, $ciri, $kontak, $id);
            } else {
                $status = 'Aktif';
                $ver = 'Belum';
                $pel = (int)$u['id_pelapor'];
                $st = $db->prepare('INSERT INTO laporan_barang(id_kategori,id_pelapor,tipe,nama_barang,tanggal,lokasi,ciri,status,kontak,verifikasi) VALUES(?,?,?,?,?,?,?,?,?,?)');
                $st->bind_param('iissssssss', $kat, $pel, $tipe, $nama, $tanggal, $lokasi, $ciri, $status, $kontak, $ver);
            }
            $st->execute();
            $st->close();
            flash('success', $id ? 'Laporan berhasil diperbarui.' : 'Laporan berhasil ditambahkan. Menunggu verifikasi admin.');
            go('reports.php');
        }
    }
    $data = array_merge($data, ['tipe' => $tipe ?? $data['tipe'], 'nama_barang' => $nama ?? $data['nama_barang'], 'id_kategori' => $kat ?? $data['id_kategori'], 'tanggal' => $tanggal ?? $data['tanggal'], 'lokasi' => $lokasi ?? $data['lokasi'], 'ciri' => $ciri ?? $data['ciri'], 'kontak' => $kontak ?? $data['kontak']]);
}
$cats = $db->query('SELECT id,nama_kategori FROM kategori_barang ORDER BY nama_kategori');
page_start($id ? 'Ubah Laporan' : 'Tambah Laporan', 'reports'); ?>
<div class="page-heading">
    <div>
        <h1><?= $id ? 'Ubah' : 'Tambah' ?> Laporan</h1>
        <p>Masukkan informasi barang dengan benar agar mudah ditemukan.</p>
    </div><a class="btn btn-light" href="reports.php">← Kembali</a>
</div>
<div class="content-card">
    <div class="card-body"><?php if ($err): ?><div class="alert error"><?= e($err) ?></div><?php endif; ?><form method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
            <div class="form-grid">
                <div class="field"><label>Jenis laporan *</label><select name="tipe" required>
                        <option value="Hilang" <?= $data['tipe'] === 'Hilang' ? 'selected' : '' ?>>Barang Hilang</option>
                        <option value="Ditemukan" <?= $data['tipe'] === 'Ditemukan' ? 'selected' : '' ?>>Barang Ditemukan</option>
                    </select></div>
                <div class="field"><label>Nama barang *</label><input name="nama_barang" required maxlength="120" value="<?= e($data['nama_barang']) ?>"></div>
                <div class="field"><label>Kategori *</label><select name="id_kategori" required>
                        <option value="">Pilih kategori</option><?php while ($c = $cats->fetch_assoc()): ?><option value="<?= $c['id'] ?>" <?= $data['id_kategori'] == $c['id'] ? 'selected' : '' ?>><?= e($c['nama_kategori']) ?></option><?php endwhile; ?>
                    </select></div>
                <div class="field"><label>Tanggal kejadian *</label><input type="date" name="tanggal" required value="<?= e($data['tanggal']) ?>"></div>
                <div class="field"><label>Lokasi *</label><input name="lokasi" required maxlength="150" value="<?= e($data['lokasi']) ?>"></div>
                <div class="field"><label>Kontak yang bisa dihubungi *</label><input name="kontak" required maxlength="20" value="<?= e($data['kontak']) ?>"></div>
                <div class="field full"><label>Ciri-ciri barang *</label><textarea name="ciri" required><?= e($data['ciri']) ?></textarea></div>
            </div>
            <div class="form-actions"><a class="btn btn-light" href="reports.php">Batal</a><button class="btn btn-primary">Simpan Laporan</button></div>
        </form>
    </div>
</div><?php page_end(); ?>