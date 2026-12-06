<?php
require 'koneksi.php';
if (is_admin()) { header('Location: admin.php'); exit; }

$ada = $db->query('SELECT COUNT(*) c FROM admin')->fetch_assoc()['c'] > 0;
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  cek_csrf();
  $u = trim($_POST['username'] ?? ''); $p = $_POST['password'] ?? '';
  if (!$ada) {
    if (strlen($u) < 3 || strlen($u) > 50 || strlen($p) < 8) $err = 'Username 3–50 karakter dan password minimal 8 karakter.';
    else {
      $h = password_hash($p, PASSWORD_DEFAULT);
      $s = $db->prepare('INSERT INTO admin(username, password) VALUES(?, ?)'); $s->bind_param('ss', $u, $h); $s->execute();
      session_regenerate_id(true);
      $_SESSION['admin'] = $u; $_SESSION['aktif'] = time();
      header('Location: admin.php'); exit;
    }
  } else {
    $s = $db->prepare('SELECT password FROM admin WHERE username = ?'); $s->bind_param('s', $u); $s->execute();
    $r = $s->get_result()->fetch_assoc();
    if ($r && password_verify($p, $r['password'])) {
      session_regenerate_id(true);
      $_SESSION['admin'] = $u; $_SESSION['aktif'] = time();
      header('Location: admin.php'); exit;
    }
    usleep(500000); // memperlambat tebak-tebakan password
    $err = 'Username atau password salah.';
  }
}
?><!doctype html>
<html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login Admin — Laras Harum Budaya</title>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css"></head>
<body class="login-page"><form class="login-box" method="post" autocomplete="off">
  <div class="avatar"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg></div>
  <h1>Admin</h1><p><?= $ada ? 'Masuk untuk mengelola konten website.' : 'Belum ada admin. Buat akun admin pertama.' ?></p>
  <?php if ($err): ?><div class="alert"><?= e($err) ?></div><?php endif; ?>
  <input type="hidden" name="csrf" value="<?= e(csrf()) ?>">
  <label>Username<input name="username" required autofocus maxlength="50" autocomplete="off" readonly onfocus="this.removeAttribute('readonly')"></label>
  <label>Password<input type="password" name="password" required autocomplete="new-password" readonly onfocus="this.removeAttribute('readonly')"></label>
  <button class="btn btn-primary" type="submit"><?= $ada ? 'Login' : 'Buat Admin' ?></button>
  <a class="kembali" href="index.php">&larr; Kembali ke beranda</a>
</form></body></html>