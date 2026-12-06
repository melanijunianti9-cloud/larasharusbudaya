<?php
// Cookie sesi lebih aman
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
if (session_status() === PHP_SESSION_NONE) session_start();

// Admin otomatis keluar jika tidak aktif 30 menit
if (!empty($_SESSION['admin'])) {
  if (time() - ($_SESSION['aktif'] ?? time()) > 1800) {
    session_unset(); session_destroy();
    session_start();
  } else {
    $_SESSION['aktif'] = time();
  }
}

// PHP 8.1+ melempar exception saat koneksi gagal, jadi harus ditangkap dengan try/catch
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
  $db = new mysqli('localhost', 'root', '', 'larassenibudaya1');
  $db->set_charset('utf8mb4');
} catch (mysqli_sql_exception $ex) {
  http_response_code(500);
  die('Koneksi database gagal. Pastikan MySQL di XAMPP aktif dan larassenibudaya1.sql sudah diimpor.');
}

$koneksi = $db; // alias kompatibilitas

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function is_admin() { return !empty($_SESSION['admin']); }
function wajib_admin() { if (!is_admin()) { header('Location: login.php'); exit; } }
function csrf() { if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(16)); return $_SESSION['csrf']; }
function cek_csrf() {
  if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    http_response_code(419);
    die('Token keamanan tidak valid. Silakan muat ulang halaman dan coba lagi.');
  }
}
// Pesan sekali tampil (dipakai setelah redirect)
function flash($pesan = null) {
  if ($pesan !== null) { $_SESSION['flash'] = $pesan; return ''; }
  $p = $_SESSION['flash'] ?? ''; unset($_SESSION['flash']); return $p;
}

// Pastikan link sosial media hanya http/https (kosong = tidak ditampilkan)
function url_aman($u) {
  $u = trim((string)$u);
  if ($u === '') return '';
  if (!preg_match('~^https?://~i', $u)) $u = 'https://' . $u;
  return filter_var($u, FILTER_VALIDATE_URL) ? $u : '';
}
function ambil_kontak($db) {
  $k = $db->query('SELECT * FROM kontak WHERE id=1')->fetch_assoc() ?: [];
  return $k + ['nama' => '', 'email' => '', 'telepon' => '', 'instagram' => '', 'youtube' => '', 'facebook' => ''];
}