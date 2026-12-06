<?php
require 'koneksi.php';

$hero = $db->query('SELECT * FROM hero WHERE id=1')->fetch_assoc() ?: [
  'badge' => 'Program Kebudayaan 2026', 'title' => 'Laras Harum', 'highlight' => 'Budaya',
  'description' => 'Data hero belum tersedia.'
];
$kegiatan = $db->query('SELECT * FROM kegiatan ORDER BY id')->fetch_all(MYSQLI_ASSOC);
$lokasi   = $db->query('SELECT * FROM lokasi ORDER BY id')->fetch_all(MYSQLI_ASSOC);
$dampak   = $db->query('SELECT * FROM dampak ORDER BY id')->fetch_all(MYSQLI_ASSOC);
$galeri   = $db->query('SELECT * FROM galeri ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);
$kontak   = ambil_kontak($db); // <-- Mengambil data kontak dari database

// Hitungan statistik otomatis
$jml_kegiatan = count($kegiatan);
$jml_foto = count($galeri);
$jml_lokasi = 0;
foreach ($lokasi as $i => $l) {
  $lokasi[$i]['baris'] = array_values(array_filter(array_map('trim', preg_split('/\R/', (string)$l['daftar']))));
  $jml_lokasi += count($lokasi[$i]['baris']);
}

$ikon = [
  '<path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/>',
  '<path d="M12 2l3 7h7l-5.5 4.5 2 7L12 16l-6.5 4.5 2-7L2 9h7z"/>',
  '<rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/>',
];
$ada_proposal = is_file(__DIR__ . '/Proposal_Laras_Harum_Budaya_Fix.pdf');
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laras Harum Budaya — Revitalisasi Ruang Publik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- ===== NAVBAR ===== -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <a href="index.php" class="nav-brand">
                <img src="assets/gunungan.png" alt="Logo Laras Harum Budaya" width="40" height="40" style="width:40px;height:40px;flex-shrink:0;object-fit:contain">
                Laras Harum budaya
            </a>
            <ul class="nav-links" id="navLinks">
                <li><a href="index.php">Beranda</a></li>
                <li><a href="tentang.php">Tentang</a></li>
                <li><a href="#program">Program</a></li>
                <li><a href="#lokasi">Lokasi</a></li>
                <li><a href="index.php#galeri">Galeri</a></li>
                <li><a href="#dampak">Dampak</a></li>
                <li><a href="<?= is_admin() ? 'admin.php' : 'login.php' ?>" class="nav-cta"><?= is_admin() ? 'Dashboard Admin' : 'Login Admin' ?></a></li>
            </ul>
            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    <!-- ===== HERO ===== -->
    <section class="hero">
        <div class="container">
            <div class="hero-content reveal">
                <div class="hero-badge">
                    <span class="dot"></span>
                    <?= e($hero['badge']) ?>
                </div>
                <h1><?= e($hero['title']) ?> <span class="highlight"><?= e($hero['highlight']) ?></span></h1>
                <p><?= e($hero['description']) ?></p>
                <div class="hero-actions">
                    <a href="#program" class="btn btn-primary">
                        Jelajahi Program
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M12 5l7 7-7 7"/></svg>
                    </a>
                    <a href="tentang.php" class="btn btn-outline">Pelajari Lebih</a>
                </div>
            </div>
            <div class="hero-visual reveal reveal-delay-2">
                <div class="hero-orb">
                    <img src="assets/gunungan.png" alt="Gunungan - logo Laras Harum Budaya" style="width:72%;height:72%;object-fit:contain">
                </div>
                <div class="hero-float-card card-1">
                    <div class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 18V5l12-2v13"/><circle cx="6" cy="18" r="3"/><circle cx="18" cy="16" r="3"/></svg>
                    </div>
                    <div class="text">Kacapi Suling <span>Pertunjukan Tradisional</span></div>
                </div>
                <div class="hero-float-card card-2">
                    <div class="icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3 7h7l-5.5 4.5 2 7L12 16l-6.5 4.5 2-7L2 9h7z"/></svg>
                    </div>
                    <div class="text">Batik Cirebon <span>Workshop Edukatif</span></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== TENTANG ===== -->
    <section class="section about" id="tentang">
        <div class="container">
            <div class="about-grid">
                <div class="about-visual reveal">
                    <div class="about-image-wrapper">
                        <img class="about-art" src="assets/hero-budaya.svg" alt="Ilustrasi seni budaya: gunungan wayang, suling, kecapi, gong, dan batik">
                        <div class="caption">
                            <h4>Ruang Budaya di Transportasi Publik</h4>
                            <p>Stasiun &amp; Terminal sebagai titik temu budaya</p>
                        </div>
                    </div>
                </div>
                <div class="about-content reveal reveal-delay-1">
                    <span class="section-label">Tentang Program</span>
                    <h2>Menghidupkan Budaya di Ruang Publik Modern</h2>
                    <p>Laras Harum Budaya hadir sebagai gerakan pelestarian budaya yang menghadirkan seni tradisional dan nilai kearifan lokal secara langsung di ruang-ruang publik transportasi modern. Memadukan seni pertunjukan, edukasi budaya, pengalaman ruang publik, serta pemanfaatan kawasan transportasi sebagai media interaksi sosial.</p>
                    <a href="tentang.php" class="btn btn-outline" style="margin-bottom:8px">Baca selengkapnya</a>
                    <div class="about-stats">
                        <div class="stat-card">
                            <div class="number"><?= $jml_lokasi ?></div>
                            <div class="label">Lokasi Strategis</div>
                        </div>
                        <div class="stat-card">
                            <div class="number"><?= $jml_kegiatan ?></div>
                            <div class="label">Kegiatan</div>
                        </div>
                        <div class="stat-card">
                            <div class="number"><?= $jml_foto ?></div>
                            <div class="label">Foto Dokumentasi</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== PROGRAM ===== -->
    <section class="section program" id="program">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Program Kami</span>
                <h2>Rangkaian Kegiatan Budaya</h2>
                <p>Beragam aktivasi seni dan budaya yang dirancang untuk menghidupkan kembali ruang transportasi publik.</p>
            </div>
            <div class="program-grid">
                <?php foreach ($kegiatan as $i => $k): ?>
                <div class="program-card reveal<?= $i % 3 ? ' reveal-delay-' . ($i % 3) : '' ?>">
                    <div class="program-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><?= $ikon[$i % 3] ?></svg>
                    </div>
                    <h3><?= e($k['judul']) ?></h3>
                    <p><?= nl2br(e($k['deskripsi'])) ?></p>
                    <div class="tag-list">
                        <?php if ($k['lokasi']): ?><span class="tag"><?= e($k['lokasi']) ?></span><?php endif; ?>
                        <?php if ($k['waktu']): ?><span class="tag"><?= e($k['waktu']) ?></span><?php endif; ?>
                    </div>
                </div>
                <?php endforeach; ?>
                <?php if (!$kegiatan): ?><p class="center muted">Belum ada kegiatan.</p><?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ===== LOKASI ===== -->
    <section class="section lokasi-section" id="lokasi">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Lokasi Kegiatan</span>
                <h2>Pusat Transportasi Strategis</h2>
                <p>Menjangkau berbagai simpul mobilitas masyarakat di Jawa Barat, DKI Jakarta, dan sekitarnya.</p>
            </div>
            <div class="lokasi-grid">
                <?php foreach ($lokasi as $i => $l): ?>
                <div class="lokasi-card reveal<?= $i % 3 ? ' reveal-delay-' . ($i % 3) : '' ?>">
                    <div class="lokasi-icon">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
                    </div>
                    <h3><?= e($l['nama']) ?></h3>
                    <ul><?php foreach ($l['baris'] as $b): ?><li><?= e($b) ?></li><?php endforeach; ?></ul>
                </div>
                <?php endforeach; ?>
                <?php if (!$lokasi): ?><p class="center muted">Belum ada data lokasi.</p><?php endif; ?>
            </div>
        </div>
    </section>

    <?php if ($galeri): ?>
    <!-- ===== GALERI ===== -->
    <section class="section" id="galeri">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Galeri</span>
                <h2>Dokumentasi Kegiatan</h2>
                <p>Potret momen kegiatan Laras Harum Budaya.</p>
            </div>
            <div class="galeri-publik">
                <?php foreach ($galeri as $g): ?>
                <figure>
                    <img src="uploads/<?= e($g['file']) ?>" alt="<?= e($g['judul']) ?>" loading="lazy">
                    <?php if ($g['judul']): ?><figcaption><?= e($g['judul']) ?></figcaption><?php endif; ?>
                </figure>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <div class="lightbox" id="lightbox"><img src="" alt=""></div>
    <?php endif; ?>

    <!-- ===== DAMPAK ===== -->
    <section class="section dampak<?= $galeri ? ' bg-alt' : '' ?>" id="dampak">
        <div class="container">
            <div class="section-header reveal">
                <span class="section-label">Dampak &amp; Manfaat</span>
                <h2>Perubahan Nyata yang Dituju</h2>
                <p>Program ini dirancang untuk menciptakan dampak sosial dan kultural yang berkelanjutan.</p>
            </div>
            <div class="dampak-grid">
                <?php foreach ($dampak as $i => $d): ?>
                <div class="dampak-item reveal<?= $i % 4 ? ' reveal-delay-' . ($i % 4) : '' ?>">
                    <div class="icon-wrapper">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2l3 7h7l-5.5 4.5 2 7L12 16l-6.5 4.5 2-7L2 9h7z"/></svg>
                    </div>
                    <p><?= e($d['teks']) ?></p>
                </div>
                <?php endforeach; ?>
                <?php if (!$dampak): ?><p class="center muted">Belum ada data dampak.</p><?php endif; ?>
            </div>
        </div>
    </section>

    <!-- ===== CTA ===== -->
    <section class="cta-section" id="kontak">
        <div class="container">
            <div class="cta-box reveal">
                <h2>Mari Bergabung dalam Gerakan Budaya</h2>
                <p>Dukung pelestarian seni dan budaya lokal di ruang publik. Bersama, kita hadirkan budaya di tengah kehidupan modern.</p>
                <div class="btn-group">
                    <a href="mailto:<?= e($kontak['email'] ?: 'info@larasharum.id') ?>" class="btn btn-primary">
                        Hubungi Kami
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
                    </a>
                    <?php if ($ada_proposal): ?><a href="Proposal_Laras_Harum_Budaya_Fix.pdf" class="btn btn-outline" target="_blank" rel="noopener">Unduh Proposal</a><?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <div class="footer-brand">
                        <img src="assets/gunungan-terang.png" alt="" width="36" height="36" style="width:36px;height:36px;object-fit:contain">
                        Laras Harum Budaya
                    </div>
                    <p class="footer-desc">Pelestarian dan revitalisasi pusat harian transportasi umum berbasis seni budaya dan nilai kearifan lokal.</p>
                </div>
                <div>
                    <h4>Menu</h4>
                    <ul>
                        <li><a href="tentang.php">Tentang</a></li>
                        <li><a href="#program">Program</a></li>
                        <li><a href="#lokasi">Lokasi</a></li>
                        <li><a href="#dampak">Dampak</a></li>
                    </ul>
                </div>
                <div>
                    <h4>Program</h4>
                    <ul>
                        <?php foreach ($kegiatan as $k): ?><li><a href="#program"><?= e($k['judul']) ?></a></li><?php endforeach; ?>
                    </ul>
                </div>
                <div>
                    <h4>Kontak</h4>
                    <ul>
                        <?php if ($kontak['nama']): ?><li><?= e($kontak['nama']) ?></li><?php endif; ?>
                        <?php if ($kontak['email']): ?><li><a href="mailto:<?= e($kontak['email']) ?>"><?= e($kontak['email']) ?></a></li><?php endif; ?>
                        <?php if ($kontak['telepon']): ?><li><a href="tel:<?= e($kontak['telepon']) ?>"><?= e($kontak['telepon']) ?></a></li><?php endif; ?>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2026 Laras Harum Budaya. Hak Cipta Dilindungi.</p>
                <div class="socials">
                    <?php if (!empty($kontak['instagram'])): ?>
                    <a href="<?= e(url_aman($kontak['instagram'])) ?>" target="_blank" rel="noopener" aria-label="Instagram">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg>
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($kontak['youtube'])): ?>
                    <a href="<?= e(url_aman($kontak['youtube'])) ?>" target="_blank" rel="noopener" aria-label="YouTube">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22.54 6.42a2.78 2.78 0 00-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 00-1.94 2A29 29 0 001 11.75a29 29 0 00.46 5.33A2.78 2.78 0 003.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 001.94-2 29 29 0 00.46-5.25 29 29 0 00-.46-5.33z"/><polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"/></svg>
                    </a>
                    <?php endif; ?>
                    <?php if (!empty($kontak['facebook'])): ?>
                    <a href="<?= e(url_aman($kontak['facebook'])) ?>" target="_blank" rel="noopener" aria-label="Facebook">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </footer>

    <script src="script.js"></script>
</body>
</html>