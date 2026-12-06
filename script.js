// Navbar Scroll Effect
const navbar = document.getElementById('navbar');
if (navbar) {
  const cekScroll = () => {
    if (window.scrollY > 50 || document.body.classList.contains('about-page')) {
      navbar.classList.add('scrolled');
    } else {
      navbar.classList.remove('scrolled');
    }
  };
  window.addEventListener('scroll', cekScroll);
  cekScroll();
}

// Mobile Menu Toggle (Hamburger)
const hamburger = document.getElementById('hamburger');
const navLinks = document.getElementById('navLinks');

if (hamburger && navLinks) {
  hamburger.addEventListener('click', () => {
    navLinks.classList.toggle('active');
    hamburger.classList.toggle('active');
  });

  navLinks.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => {
      navLinks.classList.remove('active');
      hamburger.classList.remove('active');
    });
  });
}

// Reveal Animation on Load
window.addEventListener('load', () => {
  document.querySelectorAll('.reveal').forEach((el, i) => {
    setTimeout(() => el.classList.add('active'), 100 + i * 150);
  });
});

// Lightbox galeri
const lightbox = document.getElementById('lightbox');
if (lightbox) {
  const gambarBesar = lightbox.querySelector('img');
  document.querySelectorAll('.galeri-publik img').forEach((img) => {
    img.addEventListener('click', () => {
      gambarBesar.src = img.src;
      gambarBesar.alt = img.alt;
      lightbox.classList.add('active');
    });
  });
  lightbox.addEventListener('click', () => lightbox.classList.remove('active'));
  document.addEventListener('keydown', (ev) => {
    if (ev.key === 'Escape') lightbox.classList.remove('active');
  });
}
