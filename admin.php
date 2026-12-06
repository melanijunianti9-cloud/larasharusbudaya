<?php
require 'koneksi.php'; 
wajib_admin();

if (isset($_GET['keluar'])) { session_destroy(); header('Location: index.php'); exit; }
if (!is_dir('uploads')) @mkdir('uploads', 0775, true);

// Daftar tabel yang datanya bisa ditambah/diedit/hapus
$daftar = [
  'kegiatan'   => ['Kegiatan',   ['judul' => ['Judul', 'text'], 'lokasi' => ['Lokasi', 'text'], 'waktu' => ['Waktu (mis. Januari 2027)', 'text'], 'deskripsi' => ['Deskripsi', 'area']]],
  'lokasi'     => ['Lokasi',     ['nama' => ['Nama kelompok lokasi', 'text'], 'daftar' => ['Daftar lokasi', 'area']]],
  'dampak'     => ['Dampak',     ['teks' => ['Teks dampak', 'text']]],
  'rasional'   => ['Rasional',   ['title' => ['Judul', 'text'], 'description' => ['Deskripsi', 'area']]],
  'kontribusi' => ['Kontribusi', ['nomor' => ['Nomor (mis. 01)', 'text'], 'title' => ['Judul', 'text'], 'description' => ['Deskripsi', 'area']]],
];

// Daftar tabel yang datanya cuma satu (hanya bisa diedit)
$tunggal = [
  'hero'    => ['Hero Beranda', ['badge' => ['Badge', 'text'], 'title' => ['Judul', 'text'], 'highlight' => ['Kata sorot', 'text'], 'description' => ['Deskripsi', 'area']]],
  'kontak'  => ['Kontak & Sosmed', ['nama' => ['Nama kontak', 'text'], 'email' => ['Email', 'text'], 'telepon' => ['Nomor telepon/WhatsApp (mis. +62 812 3456 7890)', 'text'], 'instagram' => ['Link Instagram (kosongkan jika tidak ada)', 'text'], 'youtube' => ['Link YouTube (kosongkan jika tidak ada)', 'text'], 'facebook' => ['Link Facebook (kosongkan jika tidak ada)', 'text']]],
  'tentang' => ['Halaman Tentang', ['header_title' => ['Judul header', 'text'], 'header_highlight' => ['Kata sorot header', 'text'], 'header_desc' => ['Deskripsi header', 'area'], 'latar_p1' => ['Latar belakang paragraf 1', 'area'], 'latar_p2' => ['Latar belakang paragraf 2', 'area'], 'quote_text' => ['Kutipan', 'area']]],
];

$tabs = [];
foreach ($daftar as $k => $d) $tabs[$k] = $d[0];
$tabs['galeri'] = 'Galeri Foto';
foreach ($tunggal as $k => $d) $tabs[$k] = $d[0];

$batas = ['judul'=>200,'lokasi'=>200,'waktu'=>100,'nama'=>200,'nomor'=>5,'title'=>150,'teks'=>65535,'deskripsi'=>65535,'daftar'=>65535,
          'badge'=>100,'highlight'=>100,'header_title'=>100,'header_highlight'=>100,
          'nama_kontak'=>200,'email'=>200,'telepon'=>50,'instagram'=>200,'youtube'=>200,'facebook'=>200];
$pesan = flash(); $tab = $_GET['tab'] ?? 'kegiatan';
if (!isset($tabs[$tab])) $tab = 'kegiatan';
// Redirect balik ke tab yang sedang diproses setelah POST
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['tabel']) && isset($tabs[$_POST['tabel']])) {
  $tab = $_POST['tabel'];
}

function field($nama, $label, $tipe, $nilai) {
  $v = e($nilai);
  return $tipe === 'area'
    ? "<label>$label<textarea name=\"$nama\" rows=\"4\">$v</textarea></label>"
    : "<label>$label<input name=\"$nama\" value=\"$v\"></label>";
}
function aksi_form($aksi, $tabel, $id, $label, $konfirm = true) {
  $c = $konfirm ? ' onsubmit="return confirm(\'Yakin hapus?\')"' : '';
  return '<form method="post"' . $c . '><input type="hidden" name="csrf" value="' . e(csrf()) . '"><input type="hidden" name="aksi" value="' . $aksi . '"><input type="hidden" name="tabel" value="' . $tabel . '"><input type="hidden" name="id" value="' . (int)$id . '"><button class="btn-kecil bahaya">' . $label . '</button></form>';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  cek_csrf(); $a = $_POST['aksi'] ?? ''; $t = $_POST['tabel'] ?? ''; $id = (int)($_POST['id'] ?? 0);

  if (in_array($a, ['simpan', 'hapus'], true) && isset($daftar[$t])) {
    $tab = $t; $kol = array_keys($daftar[$t][1]); $n = count($kol);
    if ($a === 'hapus') {
      $s = $db->prepare("DELETE FROM $t WHERE id=?"); $s->bind_param('i', $id); $s->execute(); $pesan = 'Data dihapus.';
    } else {
      $val = [];
      foreach ($kol as $c) $val[] = trim($_POST[$c] ?? '');
      // Validasi panjang field (mencegah error SQL)
      $terlalu_panjang = false;
      foreach ($kol as $i => $c) {
        if (isset($batas[$c]) && mb_strlen($val[$i]) > $batas[$c]) {
          $pesan = "Kolom '{$daftar[$t][1][$c][0]}' maksimal {$batas[$c]} karakter.";
          $terlalu_panjang = true; break;
        }
      }
      if ($terlalu_panjang) {
        // pesan sudah di-set
      } elseif ($val[0] === '') {
        $pesan = 'Kolom pertama wajib diisi.';
      } elseif ($id) {
        $set = implode(',', array_map(fn($c) => "$c=?", $kol)); $val[] = $id;
        $s = $db->prepare("UPDATE $t SET $set WHERE id=?");
        $s->bind_param(str_repeat('s', $n) . 'i', ...$val); $s->execute(); $pesan = 'Data diperbarui.';
      } else {
        $s = $db->prepare("INSERT INTO $t(" . implode(',', $kol) . ") VALUES(" . implode(',', array_fill(0, $n, '?')) . ")");
        $s->bind_param(str_repeat('s', $n), ...$val); $s->execute(); $pesan = 'Data ditambahkan.';
      }
    }

  } elseif ($a === 'simpan_tunggal' && isset($tunggal[$t])) {
    $tab = $t; $kol = array_keys($tunggal[$t][1]); $n = count($kol); $val = [];
    foreach ($kol as $c) $val[] = trim($_POST[$c] ?? '');
    foreach ($kol as $i => $c) if (isset($batas[$c]) && mb_strlen($val[$i]) > $batas[$c]) { flash("Kolom '{$tunggal[$t][1][$c][0]}' maksimal {$batas[$c]} karakter."); header('Location: admin.php?tab=' . $t); exit; }
    $upd = implode(',', array_map(fn($c) => "$c=VALUES($c)", $kol));
    $s = $db->prepare("INSERT INTO $t(id," . implode(',', $kol) . ") VALUES(1," . implode(',', array_fill(0, $n, '?')) . ") ON DUPLICATE KEY UPDATE $upd");
    $s->bind_param(str_repeat('s', $n), ...$val); $s->execute(); $pesan = 'Perubahan disimpan.';

  } elseif ($a === 'upload_foto') {
    $tab = 'galeri'; $f = $_FILES['foto'] ?? null; $ok = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
    $info = ($f && $f['error'] === 0) ? @getimagesize($f['tmp_name']) : false;
    if ($f && in_array($f['error'], [UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE], true)) $pesan = 'Ukuran foto melebihi batas server (upload_max_filesize di php.ini).';
    elseif (!$info || !isset($ok[$info['mime']])) $pesan = 'Pilih file foto JPG, PNG, atau WEBP.';
    elseif ($f['size'] > 5 * 1024 * 1024) $pesan = 'Ukuran foto maksimal 5 MB.';
    else {
      $nama = bin2hex(random_bytes(8)) . '.' . $ok[$info['mime']]; $j = trim($_POST['judul'] ?? '');
      if (move_uploaded_file($f['tmp_name'], 'uploads/' . $nama)) { $s = $db->prepare('INSERT INTO galeri(judul, file) VALUES(?,?)'); $s->bind_param('ss', $j, $nama); $s->execute(); $pesan = 'Foto ditambahkan.'; }
      else $pesan = 'Gagal menyimpan foto. Periksa izin folder uploads.';
    }

  } elseif ($a === 'edit_foto') {
    $tab = 'galeri'; $j = trim($_POST['judul'] ?? '');
    $s = $db->prepare('UPDATE galeri SET judul=? WHERE id=?'); $s->bind_param('si', $j, $id); $s->execute(); $pesan = 'Keterangan foto diperbarui.';

  } elseif ($a === 'hapus_foto') {
    $tab = 'galeri'; $s = $db->prepare('SELECT file FROM galeri WHERE id=?'); $s->bind_param('i', $id); $s->execute();
    if ($r = $s->get_result()->fetch_assoc()) { @unlink('uploads/' . basename($r['file'])); $s = $db->prepare('DELETE FROM galeri WHERE id=?'); $s->bind_param('i', $id); $s->execute(); $pesan = 'Foto dihapus.'; }
  }
  flash($pesan); header('Location: admin.php?tab=' . urlencode($tab)); exit;
}
?><!doctype html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin — Laras Harum Budaya</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css"></head>
<body class="admin-page">
<header class="adm-bar">
  <strong>Dashboard Admin</strong>
  <span><a href="index.php" target="_blank">Lihat Website &rarr;</a> &nbsp;|&nbsp; <a href="admin.php?keluar=1">Keluar (<?= e($_SESSION['admin']) ?>)</a></span>
</header>
<main class="adm-wrap">
  <nav class="tabs"><?php foreach ($tabs as $k => $nama): ?><a href="admin.php?tab=<?= $k ?>" class="<?= $k === $tab ? 'aktif' : '' ?>"><?= e($nama) ?></a><?php endforeach; ?></nav>
  <?php if ($pesan): ?><div class="alert"><?= e($pesan) ?></div><?php endif; ?>

  <?php if (isset($daftar[$tab])):
    $kolom = $daftar[$tab][1]; $keys = array_keys($kolom); $edit = null;
    if (isset($_GET['edit'])) { $s = $db->prepare("SELECT * FROM $tab WHERE id=?"); $i = (int)$_GET['edit']; $s->bind_param('i', $i); $s->execute(); $edit = $s->get_result()->fetch_assoc(); }
    $rows = $db->query("SELECT * FROM $tab ORDER BY id"); ?>
  <section class="adm-card"><h2><?= $edit ? 'Edit' : 'Tambah' ?> <?= e($tabs[$tab]) ?></h2>
  <form method="post" class="adm-form">
    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="aksi" value="simpan"><input type="hidden" name="tabel" value="<?= $tab ?>"><input type="hidden" name="id" value="<?= (int)($edit['id'] ?? 0) ?>">
    <?php foreach ($kolom as $c => [$lab, $tipe]) echo field($c, $lab, $tipe, $edit[$c] ?? ''); ?>
    <div><button class="btn btn-primary" type="submit">Simpan</button> <?php if ($edit): ?><a href="admin.php?tab=<?= $tab ?>" class="btn btn-outline">Batal</a><?php endif; ?></div>
  </form>
  <div class="adm-table"><table>
  <?php while ($r = $rows->fetch_assoc()): ?>
  <tr><td><b><?= e($r[$keys[0]]) ?></b><?php if (isset($keys[1])): ?><br><small><?= e(mb_strimwidth($r[$keys[1]], 0, 90, '…')) ?></small><?php endif; ?></td>
  <td class="aksi"><a class="btn-kecil" href="admin.php?tab=<?= $tab ?>&edit=<?= (int)$r['id'] ?>">Edit</a><?= aksi_form('hapus', $tab, $r['id'], 'Hapus') ?></td></tr>
  <?php endwhile; ?></table></div></section>

  <?php elseif (isset($tunggal[$tab])):
    $kolom = $tunggal[$tab][1]; $row = $db->query("SELECT * FROM $tab WHERE id=1")->fetch_assoc() ?: []; ?>
  <section class="adm-card"><h2><?= e($tabs[$tab]) ?></h2>
  <form method="post" class="adm-form">
    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="aksi" value="simpan_tunggal"><input type="hidden" name="tabel" value="<?= $tab ?>">
    <?php foreach ($kolom as $c => [$lab, $tipe]) echo field($c, $lab, $tipe, $row[$c] ?? ''); ?>
    <div><button class="btn btn-primary" type="submit">Simpan Perubahan</button></div>
  </form></section>

  <?php else: $galeri = $db->query('SELECT * FROM galeri ORDER BY id DESC'); ?>
  <section class="adm-card"><h2>Galeri Foto</h2>
  <form method="post" enctype="multipart/form-data" class="adm-form">
    <input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="aksi" value="upload_foto">
    <label>Keterangan foto<input name="judul" placeholder="mis. Pagelaran di Stasiun Bandung"></label>
    <label>File foto (JPG/PNG/WEBP, maks 5 MB)<input type="file" name="foto" accept="image/jpeg,image/png,image/webp" required></label>
    <div><button class="btn btn-primary" type="submit">Unggah Foto</button></div>
  </form>
  <div class="galeri-grid">
  <?php while ($g = $galeri->fetch_assoc()): ?>
  <figure><img src="uploads/<?= e($g['file']) ?>" alt="<?= e($g['judul']) ?>">
    <form method="post" class="cap"><input type="hidden" name="csrf" value="<?= e(csrf()) ?>"><input type="hidden" name="aksi" value="edit_foto"><input type="hidden" name="tabel" value="galeri"><input type="hidden" name="id" value="<?= (int)$g['id'] ?>"><input name="judul" value="<?= e($g['judul']) ?>" placeholder="Keterangan"><button class="btn-kecil">Simpan</button></form>
    <?= aksi_form('hapus_foto', 'galeri', $g['id'], 'Hapus') ?></figure>
  <?php endwhile; ?></div></section>
  <?php endif; ?>
</main></body></html>