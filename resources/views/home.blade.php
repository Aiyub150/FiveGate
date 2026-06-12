<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>FiveGate</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,wght@0,300;0,400;0,500;1,300&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="/fivegate/fivegate.css">
<style>
  .nav-logout-form { margin: 0; }
  .nav-logout {
    background: transparent;
    border: 1px solid transparent;
    border-radius: 2px;
    color: var(--muted);
    cursor: none;
    font-family: 'Space Mono', monospace;
    font-size: 11px;
    letter-spacing: 2px;
    padding: 8px 16px;
    text-transform: uppercase;
    transition: all 0.25s ease;
  }
  .nav-logout:hover {
    border-color: var(--accent3);
    color: var(--accent3);
  }
  .login-alert {
    border: 1px solid rgba(255,107,157,0.45);
    color: #ffd9e7;
    background: rgba(255,107,157,0.12);
    padding: 10px 12px;
    margin-bottom: 18px;
    font-size: 13px;
  }
  .login-helper {
    color: var(--muted);
    font-size: 12px;
    margin-top: -4px;
  }
</style>
</head>
<body>
@php($fivegateUser = session('fivegate_user'))

<div class="cursor" id="cursor"></div>
<div class="cursor-trail" id="cursorTrail"></div>

<!-- NAV -->
<nav>
  <a href="#home" class="nav-logo">FIVE<span>GATE</span></a>
  <ul class="nav-links">
    <li><a href="#home">Home</a></li>
    <li><a href="#deskripsi">Deskripsi</a></li>
    <li><a href="#anggota">Anggota</a></li>
    <li><a href="#kontak">Kontak</a></li>
    @if ($fivegateUser)
      <li><a href="{{ route('fivegate.dashboard') }}">Dashboard</a></li>
      <li>
        <form class="nav-logout-form" method="POST" action="{{ route('fivegate.logout') }}">
          @csrf
          <button class="nav-logout" type="submit">Logout</button>
        </form>
      </li>
    @else
      <li><a href="#login" class="btn-login" id="navLoginBtn" onclick="openLogin(event)">Login</a></li>
    @endif
  </ul>
</nav>

<!-- HOME -->
<section id="home">
  <div class="home-bg"></div>
  <div class="home-grid-overlay"></div>
  <div class="home-eyebrow">— Project Akhir semester 4 Tahun 2026</div>
  <h1 class="home-title">
    <span class="line1">FIVE</span><br>
    <span class="line2">GATE</span><br>
    <span class="line3">PROJECT</span>
  </h1>
  <p class="home-sub">
    Sebuah platform inovatif yang menghubungkan <strong>lima pintu</strong> menuju solusi digital terbaik. Dibangun dengan semangat kolaborasi dan teknologi mutakhir.
  </p>
  <div class="home-cta">
    <a href="#deskripsi" class="btn-primary">Pelajari Lebih Lanjut</a>
    <a href="#anggota" class="btn-secondary">Tim Perancang</a>
  </div>
  <!-- <div class="home-badge">
    <div class="home-badge-text">5</div>
    <div class="home-badge-sub">Anggota</div>
  </div> -->
</section>

<!-- DESKRIPSI -->
<section id="deskripsi">
  <div class="section-label">Tentang Proyek</div>
  <h2 class="section-title reveal">DESKRIPSI</h2>
  <div class="desc-grid">
    <div class="desc-main reveal">
      <p>
        <strong>FiveGate</strong> adalah sistem kontrol akses pintu cerdas berbasis IoT yang menggabungkan teknologi <strong>RFID, kamera, dan konektivitas Wi-Fi</strong> untuk menghadirkan keamanan akses yang modern, efisien, dan dapat dipantau secara real-time.
      </p>
      <p>
        Sistem ini menggunakan <strong>ESP32-C6</strong> sebagai otak utama yang mengelola komunikasi antara modul RFID dan relay, serta <strong>ESP32-CAM</strong> sebagai modul kamera untuk verifikasi visual setiap kali akses dilakukan. Data kartu dibaca oleh <strong>RFID RC522</strong>, kemudian divalidasi — jika kartu terdaftar, sinyal dikirim ke <strong>Relay & Solenoid XG-01</strong> untuk membuka kunci pintu secara otomatis.
      </p>
      <p>
        Seluruh log akses, rekaman kamera, dan status pintu dapat dipantau melalui <strong>dashboard web</strong> yang terintegrasi, memberikan kendali penuh kepada administrator dari mana saja.
      </p>
      <!-- CARA KERJA FLOW -->
      <div class="ck-wrap">
        <div class="ck-header">
          <span class="ck-pulse"></span>
          <span class="ck-label">⚡ Cara Kerja Sistem</span>
        </div>
        <div class="ck-flow">
          <div class="ck-step" data-step="0">
            <div class="ck-icon">📳</div>
            <div class="ck-body">
              <div class="ck-num">01</div>
              <div class="ck-stitle">Tap Kartu RFID</div>
              <div class="ck-sdesc">Pengguna menempelkan kartu ke modul <em>RC522</em> — UID terbaca dalam &lt;50ms</div>
            </div>
            <div class="ck-chip">RC522</div>
          </div>
          <div class="ck-arrow"><span></span><span></span><span></span></div>
          <div class="ck-step" data-step="1">
            <div class="ck-icon">🧠</div>
            <div class="ck-body">
              <div class="ck-num">02</div>
              <div class="ck-stitle">Validasi ESP32-C6</div>
              <div class="ck-sdesc">Mikrokontroler mencocokan UID dengan database via Wi-Fi 6 secara real-time</div>
            </div>
            <div class="ck-chip">ESP32-C6</div>
          </div>
          <div class="ck-arrow"><span></span><span></span><span></span></div>
          <div class="ck-step" data-step="2">
            <div class="ck-icon">📸</div>
            <div class="ck-body">
              <div class="ck-num">03</div>
              <div class="ck-stitle">Capture & Log</div>
              <div class="ck-sdesc"><em>ESP32-CAM</em> mengambil foto otomatis & mengunggah log waktu akses ke server</div>
            </div>
            <div class="ck-chip">ESP32-CAM</div>
          </div>
          <div class="ck-arrow"><span></span><span></span><span></span></div>
          <div class="ck-step" data-step="3">
            <div class="ck-icon">🔓</div>
            <div class="ck-body">
              <div class="ck-num">04</div>
              <div class="ck-stitle">Buka Kunci</div>
              <div class="ck-sdesc">Relay aktif → <em>Solenoid XG-01</em> membuka mekanisme kunci pintu secara fisik</div>
            </div>
            <div class="ck-chip">Solenoid XG-01</div>
          </div>
          <div class="ck-arrow"><span></span><span></span><span></span></div>
          <div class="ck-step" data-step="4">
            <div class="ck-icon">📊</div>
            <div class="ck-body">
              <div class="ck-num">05</div>
              <div class="ck-stitle">Dashboard Update</div>
              <div class="ck-sdesc">Status, foto, dan timestamp tersimpan di dashboard web untuk monitoring admin</div>
            </div>
            <div class="ck-chip">Web App</div>
          </div>
        </div>
      </div>
    </div>
    <div class="desc-features">

      <div class="feature-card reveal">
        <div class="feature-img-wrap">
          <img src="/fivegate/assets/esp32-c6.png" alt="ESP32-C6" class="feature-img">
          <div class="feature-img-overlay"></div>
        </div>
        <div class="feature-body">
          <div class="feature-num">01 — Mikrokontroler</div>
          <div class="feature-title">ESP32-C6</div>
          <div class="feature-desc">Otak utama sistem dengan dukungan Wi-Fi 6 & Zigbee. Memproses data RFID, mengontrol relay, dan mengirim notifikasi ke server secara nirkabel.</div>
        </div>
      </div>

      <div class="feature-card reveal" style="transition-delay:0.1s">
        <div class="feature-img-wrap">
          <img src="/fivegate/assets/esp32-cam.jpeg" alt="ESP32-CAM" class="feature-img">
          <div class="feature-img-overlay"></div>
        </div>
        <div class="feature-body">
          <div class="feature-num">02 — Kamera IoT</div>
          <div class="feature-title">ESP32-CAM</div>
          <div class="feature-desc">Modul kamera terintegrasi untuk verifikasi visual. Mengambil foto otomatis setiap akses dan mengunggahnya ke dashboard untuk rekam jejak.</div>
        </div>
      </div>

      <div class="feature-card reveal" style="transition-delay:0.2s">
        <div class="feature-img-wrap">
          <img src="/fivegate/assets/rfid.jpeg" alt="RFID RC522" class="feature-img">
          <div class="feature-img-overlay"></div>
        </div>
        <div class="feature-body">
          <div class="feature-num">03 — Pembaca Kartu</div>
          <div class="feature-title">RFID RC522</div>
          <div class="feature-desc">Membaca UID kartu RFID 13.56 MHz dengan akurasi tinggi. Terhubung ke ESP32-C6 via SPI untuk autentikasi yang cepat dan aman.</div>
        </div>
      </div>

      <div class="feature-card reveal" style="transition-delay:0.3s">
        <div class="feature-img-wrap">
          <img src="/fivegate/assets/relay.jpeg" alt="Relay" class="feature-img">
          <div class="feature-img-overlay"></div>
        </div>
        <div class="feature-body">
          <div class="feature-num">04 — Aktuator Kunci</div>
          <div class="feature-title">Relay</div>
          <div class="feature-desc">Relay menerima sinyal dari ESP32-C6 lalu mengalirkan arus ke solenoid XG-01.</div>
        </div>
      </div>

      <div class="feature-card reveal" style="transition-delay:0.3s">
        <div class="feature-img-wrap">
          <img src="/fivegate/assets/solenoid.jpeg" alt="Solenoid XG-01" class="feature-img">
          <div class="feature-img-overlay"></div>
        </div>
        <div class="feature-body">
          <div class="feature-num">05 — Aktuator Kunci</div>
          <div class="feature-title">Solenoid XG-01</div>
          <div class="feature-desc">Menerima arus dari relay untuk membuka kunci pintu secara otomatis.</div>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- ANGGOTA -->
<section id="anggota">
  <div class="section-label">Tim Kami</div>
  <h2 class="section-title reveal">ANGGOTA</h2>
  <div class="members-grid">
    <div class="member-card reveal">
      <div class="member-avatar">
        <img src="/fivegate/assets/Aunida.jpeg" alt="Aiyub Heriyanto" class="member-photo">
      </div>
      <div class="member-role">UI/UX Designer</div>
      <div class="member-name">Aunida Faradila Baisyura</div>
      <div class="member-nim">E32240265</div>
      <span class="member-tag">Frontend Web Developer</span>
    </div>
    <div class="member-card reveal" style="transition-delay:0.1s">
      <div class="member-avatar">
        <img src="/fivegate/assets/Tsaqif.jpeg" alt="Tsaqif Umron" class="member-photo">
      </div>
      <div class="member-role">IOT Enggineering</div>
      <div class="member-name">Tsaqif Umron</div>
      <div class="member-nim">E32240020</div>
      <span class="member-tag">IOT and Packaging</span>
    </div>
    <div class="member-card reveal" style="transition-delay:0.2s">
      <div class="member-avatar">
        <img src="/fivegate/assets/Aiyub.jpeg" alt="Aunida Faradila Baisyura" class="member-photo">
      </div>
      <div class="member-role">Leader Team</div>
      <div class="member-name">Aiyub Heriyanto</div>
      <div class="member-nim">E32240140</div>
      <span class="member-tag">Backend Web Developer</span>
    </div>
    <div class="member-card reveal" style="transition-delay:0.3s">
      <div class="member-avatar">
        <img src="/fivegate/assets/Adib.jpeg" alt="Moh.Adib Abidillah" class="member-photo">
      </div>
      <div class="member-role">Database administrator</div>
      <div class="member-name">Moh.Adib Abidillah</div>
      <div class="member-nim">E32240347</div>
      <span class="member-tag">Database Manage</span>
    </div>
    <div class="member-card reveal" style="transition-delay:0.4s">
      <div class="member-avatar">
        <img src="/fivegate/assets/Rafif.jpeg" alt="Rafif Dhiaulhaq" class="member-photo">
      </div>
      <div class="member-role">Cloud Enggineering</div>
      <div class="member-name">Rafif Dhiaulhaq</div>
      <div class="member-nim">E32240342</div>
      <span class="member-tag">Cloud Architect</span>
    </div>
  </div>
</section>

<!-- KONTAK -->
<section id="kontak">
  <div class="section-label">Hubungi Kami</div>
  <h2 class="section-title reveal">KONTAK</h2>
  <div class="kontak-grid">
    <div class="reveal">
      <div class="contact-item">
        <div class="contact-icon">📧</div>
        <div>
          <div class="contact-label">Email</div>
          <div class="contact-value">fivegate.team@gmail.com</div>
        </div>
      </div>
      <div class="contact-item">
        <div class="contact-icon">📱</div>
        <div>
          <div class="contact-label">WhatsApp</div>
          <div class="contact-value">+62 856-0470-0315</div>
        </div>
      </div>
      <div class="contact-item">
        <div class="contact-icon">🏫</div>
        <div>
          <div class="contact-label">Institusi</div>
          <div class="contact-value">Politeknik Negeri Jember, Jawa Timur</div>
        </div>
      </div>

    </div>
    <div class="reveal" style="transition-delay:0.2s">
      <div class="map-container">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3949.5!2d113.7230733!3d-8.1599551!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd695b617d8f623%3A0xf6c4437632474338!2sPoliteknik%20Negeri%20Jember!5e0!3m2!1sid!2sid!4v1000000000000"
          allowfullscreen=""
          loading="lazy">
        </iframe>
        <div class="map-overlay">📍 Politeknik Negeri Jember</div>
      </div>
    </div>
  </div>
</section>


<!-- LOGIN MODAL -->
<div class="modal-overlay" id="loginModal" onclick="handleOverlayClick(event)">
  <div class="modal-box">
    <!-- LEFT PANEL -->
    <div class="modal-left">
      <div class="modal-left-img">
        <img src="/fivegate/assets/login.png" alt="FiveGate" class="modal-bg-img">
        <div class="modal-img-overlay"></div>
        <div class="modal-left-content">
          <div class="modal-logo"><span style="color:#fff">FIVE</span><span style="color:var(--accent)">GATE</span></div>
          <div class="modal-tagline">Sistem Akses Pintu<br>Berbasis RFID dan<br>Face Recognition</div>
          <div class="modal-features">
            <div class="mf-item"><span class="mf-dot"></span>Akses via kartu RFID RC522</div>
            <div class="mf-item"><span class="mf-dot" style="background:var(--accent2)"></span>Verifikasi kamera ESP32-CAM</div>
            <div class="mf-item"><span class="mf-dot" style="background:var(--accent3)"></span>Monitor real-time via dashboard</div>
          </div>
        </div>
      </div>
    </div>
    <!-- RIGHT PANEL (form) -->
    <div class="modal-right">
      <button class="modal-close" onclick="closeLogin()">✕</button>
      <div class="login-title">LOGIN</div>
      <p class="login-sub">Masuk ke dashboard FiveGate Anda</p>
      @if ($errors->has('login'))
        <div class="login-alert">{{ $errors->first('login') }}</div>
      @endif
      <form method="POST" action="{{ route('fivegate.login') }}">
        @csrf
        <div class="form-group">
          <label class="form-label">UID Kartu</label>
          <input name="uid" type="text" class="form-input" value="{{ old('uid') }}" placeholder="Contoh: 1B9J8C" required autofocus>
          @error('uid')
            <div class="login-helper">{{ $message }}</div>
          @enderror
        </div>
        <div class="form-group">
          <label class="form-label">Nama Pengguna</label>
          <input name="nama" type="text" class="form-input" value="{{ old('nama') }}" placeholder="Nama sesuai database" required>
          @error('nama')
            <div class="login-helper">{{ $message }}</div>
          @enderror
        </div>
        <div class="form-options">
          <label class="form-check">
            <input type="checkbox" name="remember"> Ingat saya
          </label>
          <a href="{{ route('fivegate.dashboard') }}" class="form-link">Buka dashboard</a>
        </div>
        <button class="btn-submit" type="submit">Masuk Sekarang →</button>
      </form>
      <div class="login-divider">atau</div>
      <p class="login-register">Gunakan data dari collection <a href="{{ url('/api/pengguna') }}">pengguna</a></p>
    </div>
  </div>
</div>

<!-- FOOTER -->
<footer>
  <div class="footer-logo"><span style="color:var(--text)">FIVE</span><span style="color:var(--accent)">GATE</span></div>
  <div class="footer-text">© 2026 FiveGate Project — All rights reserved</div>
  <div class="footer-text">Made with ♥ by 5 people</div>
</footer>

<script>
  // Login modal
  function openLogin(e) {
    if (e) e.preventDefault();
    document.getElementById('loginModal').classList.add('open');
    document.body.style.overflow = 'hidden';
  }
  function closeLogin() {
    document.getElementById('loginModal').classList.remove('open');
    document.body.style.overflow = '';
  }
  function handleOverlayClick(e) {
    if (e.target === document.getElementById('loginModal')) closeLogin();
  }
  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLogin(); });
  @if ($openLogin ?? false)
  window.addEventListener('DOMContentLoaded', () => openLogin());
  @endif

  // Custom cursor
  const cursor = document.getElementById('cursor');
  const trail = document.getElementById('cursorTrail');
  let mx = 0, my = 0, tx = 0, ty = 0;

  document.addEventListener('mousemove', e => {
    mx = e.clientX; my = e.clientY;
    cursor.style.left = mx + 'px';
    cursor.style.top = my + 'px';
  });

  function animTrail() {
    tx += (mx - tx) * 0.12;
    ty += (my - ty) * 0.12;
    trail.style.left = tx + 'px';
    trail.style.top = ty + 'px';
    requestAnimationFrame(animTrail);
  }
  animTrail();

  document.querySelectorAll('a, button, input, label').forEach(el => {
    el.addEventListener('mouseenter', () => {
      cursor.style.transform = 'translate(-50%,-50%) scale(2)';
      cursor.style.background = 'var(--accent2)';
    });
    el.addEventListener('mouseleave', () => {
      cursor.style.transform = 'translate(-50%,-50%) scale(1)';
      cursor.style.background = 'var(--accent)';
    });
  });

  // Scroll reveal
  const reveals = document.querySelectorAll('.reveal');
  const observer = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        e.target.classList.add('visible');
      }
    });
  }, { threshold: 0.1 });
  reveals.forEach(r => observer.observe(r));

  // Cara Kerja step animation
  const ckSteps = document.querySelectorAll('.ck-step');
  let ckCurrent = 0;
  let ckTimer = null;

  function ckActivate(i) {
    ckSteps.forEach((s, idx) => {
      s.classList.remove('ck-active');
      if (idx < i) s.classList.add('ck-done');
      else s.classList.remove('ck-done');
    });
    if (ckSteps[i]) ckSteps[i].classList.add('ck-active');
  }

  function ckAutoPlay() {
    ckTimer = setInterval(() => {
      ckCurrent = (ckCurrent + 1) % ckSteps.length;
      ckActivate(ckCurrent);
    }, 1800);
  }

  // trigger when section is visible
  const ckObserver = new IntersectionObserver(entries => {
    entries.forEach(e => {
      if (e.isIntersecting) {
        // stagger reveal
        ckSteps.forEach((s, i) => {
          setTimeout(() => {
            s.style.opacity = '1';
            s.style.transform = 'translateX(0)';
            s.style.transition = `opacity 0.4s ease ${i*0.1}s, transform 0.4s ease ${i*0.1}s, border-color 0.3s, background 0.3s, box-shadow 0.3s`;
            s.classList.add('ck-done');
          }, i * 120);
        });
        setTimeout(() => { ckActivate(0); ckAutoPlay(); }, 800);
        ckObserver.disconnect();
      }
    });
  }, { threshold: 0.3 });

  const ckWrap = document.querySelector('.ck-wrap');
  if (ckWrap) ckObserver.observe(ckWrap);

  // manual hover
  ckSteps.forEach((s, i) => {
    s.addEventListener('mouseenter', () => {
      clearInterval(ckTimer);
      ckActivate(i);
    });
    s.addEventListener('mouseleave', () => {
      ckAutoPlay();
    });
  });
  // Active nav highlight
  const sections = document.querySelectorAll('section');
  const navLinks = document.querySelectorAll('.nav-links a');

  window.addEventListener('scroll', () => {
    let current = '';
    sections.forEach(s => {
      if (window.scrollY >= s.offsetTop - 100) current = s.id;
    });
    navLinks.forEach(a => {
      a.style.color = a.getAttribute('href') === '#' + current ? 'var(--accent)' : '';
    });
  });
</script>
</body>
</html>

