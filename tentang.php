<?php 
require 'koneksi.php'; 
$kontak = ambil_kontak($db); // <-- Mengambil data kontak dari database
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tentang — Laras Harum Budaya</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="style.css" />
  </head>
  <body class="about-page">
    <nav class="navbar scrolled" id="navbar">
      <div class="container">
        <a href="index.php" class="nav-brand">
          <img src="assets/gunungan.png" alt="Logo Laras Harum Budaya" width="40" height="40" style="width:40px;height:40px;flex-shrink:0;object-fit:contain">
          Laras Harum Budaya
        </a>
        <ul class="nav-links" id="navLinks">
          <li><a href="index.php">Beranda</a></li>
          <li><a href="tentang.php" style="color: var(--ochre)">Tentang</a></li>
          <li><a href="index.php#program">Program</a></li>
          <li><a href="index.php#lokasi">Lokasi</a></li>
          <li><a href="index.php#galeri">Galeri</a></li>
          <li><a href="index.php#dampak">Dampak</a></li>
          <li><a href="<?= is_admin() ? 'admin.php' : 'login.php' ?>" class="nav-cta"><?= is_admin() ? 'Dashboard Admin' : 'Login Admin' ?></a></li>
        </ul>
        <button class="hamburger" id="hamburger" aria-label="Menu"><span></span><span></span><span></span></button>
      </div>
    </nav>

    <?php
    $query_tentang = $db->query("SELECT * FROM tentang WHERE id=1");
    $tentang = $query_tentang->fetch_assoc();
    if (!$tentang) {
        $tentang = [
            'header_title' => 'Tentang',
            'header_highlight' => 'Program',
            'header_desc' => 'Menghidupkan kembali ruang publik melalui seni, budaya, dan nilai kearifan lokal.',
            'latar_p1' => 'Data belum tersedia.',
            'latar_p2' => 'Data belum tersedia.',
            'quote_text' => '"Budaya bukan sekadar warisan masa lalu..."'
        ];
    }
    ?>

    <header class="page-header">
      <div class="container reveal">
        <a href="index.php" class="btn-back">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="width: 16px; height: 16px;"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
          Kembali ke Beranda
        </a>
        <div class="hero-badge">
          <span class="dot"></span>
          Mengenal Lebih Dekat
        </div>
        <h1><?= e($tentang['header_title']) ?> <span class="highlight"><?= e($tentang['header_highlight']) ?></span></h1>
        <p><?= e($tentang['header_desc']) ?></p>
      </div>
    </header>

    <section class="section">
      <div class="container">
        <div class="about-grid">
          <div class="about-text-content reveal">
            <span class="section-label">Latar Belakang</span>
            <h2>Budaya yang Mulai Terpinggirkan</h2>
            <p><?= e($tentang['latar_p1']) ?></p>
            <p><?= e($tentang['latar_p2']) ?></p>
          </div>
          <div class="about-image-box reveal reveal-delay-2">
            <div class="ornament-circle"></div>
            <div class="quote-card">
              <svg viewBox="0 0 24 24" fill="var(--gold)" xmlns="http://www.w3.org/2000/svg" class="quote-icon">
                <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z" />
              </svg>
              <p><?= e($tentang['quote_text']) ?></p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="section bg-alt">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-label">Rasional Kegiatan</span>
          <h2>Mengapa Laras Harum Budaya?</h2>
          <p>Kegiatan ini hadir sebagai bentuk respons terhadap semakin berkurangnya ruang ekspresi dan apresiasi budaya lokal di tengah arus modernisasi.</p>
        </div>
        <div class="rasional-grid">
          <?php
          $query_rasional = $db->query("SELECT * FROM rasional ORDER BY id");
          $delay = 0;
          if ($query_rasional->num_rows > 0) {
              while ($row = $query_rasional->fetch_assoc()) {
                  $delay_class = $delay > 0 ? "reveal-delay-" . min($delay, 4) : "";
                  echo '
                  <div class="rasional-card reveal ' . $delay_class . '">
                    <div class="icon-box">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3 7h7l-5.5 4.5 2 7L12 16l-6.5 4.5 2-7L2 9h7z" /></svg>
                    </div>
                    <h3>' . e($row['title']) . '</h3>
                    <p>' . e($row['description']) . '</p>
                  </div>';
                  $delay++;
              }
          } else {
              echo "<p class='center muted'>Data rasional belum ada di database.</p>";
          }
          ?>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="section-header reveal">
          <span class="section-label">Kontribusi</span>
          <h2>Apa yang Kami Tawarkan?</h2>
          <p>Melalui pendekatan partisipatif dan berbasis komunitas, program ini ditujukan untuk memberikan kontribusi konkret.</p>
        </div>
        <div class="kontribusi-list">
          <?php
          $query_kontribusi = $db->query("SELECT * FROM kontribusi ORDER BY id");
          $delay_k = 0;
          if ($query_kontribusi->num_rows > 0) {
              while ($row = $query_kontribusi->fetch_assoc()) {
                  $delay_class = $delay_k > 0 ? "reveal-delay-" . min($delay_k, 4) : "";
                  echo '
                  <div class="kontribusi-item reveal ' . $delay_class . '">
                    <div class="number">' . e($row['nomor']) . '</div>
                    <div class="content">
                      <h3>' . e($row['title']) . '</h3>
                      <p>' . e($row['description']) . '</p>
                    </div>
                  </div>';
                  $delay_k++;
              }
          } else {
              echo "<p class='center muted'>Data kontribusi belum ada di database.</p>";
          }
          ?>
        </div>
      </div>
    </section>

    <footer class="footer">
      <div class="container">
        <div class="footer-bottom" style="border-top: none; padding-top: 0">
          <p>&copy; 2026 Laras Harum Budaya. Hak Cipta Dilindungi.</p>
          <div class="socials">
            <?php if (!empty($kontak['instagram'])): ?>
            <a href="<?= e(url_aman($kontak['instagram'])) ?>" target="_blank" rel="noopener" aria-label="Instagram">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="2" y="2" width="20" height="20" rx="5" />
                <circle cx="12" cy="12" r="4" />
                <circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none" />
              </svg>
            </a>
            <?php endif; ?>
            <?php if (!empty($kontak['youtube'])): ?>
            <a href="<?= e(url_aman($kontak['youtube'])) ?>" target="_blank" rel="noopener" aria-label="YouTube">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M22.54 6.42a2.78 2.78 0 00-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 00-1.94 2A29 29 0 001 11.75a29 29 0 00.46 5.33A2.78 2.78 0 003.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 001.94-2 29 29 0 00.46-5.25 29 29 0 00-.46-5.33z" />
                <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02" />
              </svg>
            </a>
            <?php endif; ?>
            <?php if (!empty($kontak['facebook'])): ?>
            <a href="<?= e(url_aman($kontak['facebook'])) ?>" target="_blank" rel="noopener" aria-label="Facebook">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z" />
              </svg>
            </a>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </footer>

    <script src="script.js"></script>
  </body>
</html>