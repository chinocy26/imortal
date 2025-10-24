<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Profil Sekolah • MTs Al Muhsin</title>
  <meta name="description" content="Profil lengkap MTs Al Muhsin - Visi, Misi, Sejarah, Fasilitas, dan Prestasi." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --primary: #1f7a55;
      --primary-600: #1a6a49;
      --primary-700: #15573c;
      --accent-yellow: #f8c30b;
      --accent-blue: #e6f4ff;
      --text: #1a1f2b;
      --muted: #5b6574;
      --bg: #ffffff;
      --bg-soft: #f7faf9;
      --radius: 14px;
      --radius-sm: 10px;
      --shadow-sm: 0 2px 10px rgba(0,0,0,0.06);
      --shadow-md: 0 10px 30px rgba(0,0,0,0.10);
      --container: 1200px;
    }
    * { box-sizing: border-box; }
    html, body { margin: 0; padding: 0; }
    body { font-family: Poppins, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; color: var(--text); background: var(--bg); line-height: 1.6; }
    a { color: inherit; text-decoration: none; }
    img { max-width: 100%; display: block; }

    .container { width: 100%; max-width: var(--container); margin: 0 auto; padding: 0 20px; }

    /* Header */
    .header { position: sticky; top: 0; z-index: 100; background: rgba(74 116 230 / 90%); backdrop-filter: saturate(150%) blur(8px); border-bottom: 2px solid #fbf851ff; background-image: url('{{ asset('images/border.png') }}'); background-repeat: repeat-x; background-size:contain; }
    .nav { display: flex; align-items: center; justify-content: space-between; padding: 16px 0; }
    .brand { display: flex; align-items: center; gap: 12px; background: var(--bg); color: white; padding-right: 1rem; border-radius: 999px; font-weight: 600; box-shadow: var(--shadow-sm); border: 1px solid rgba(0,0,0,0.05);}
    .logo { width: 70px; height: 70px; border-radius: 10px; display: grid; place-items: center; color: white; font-weight: 700; box-shadow: var(--shadow-sm); }
    .brand-name { font-weight: 700; font-size: 20px; color: yellow; text-shadow: 2px 2px 0px rgb(0, 0, 0); }

    .menu { display: flex; gap: 20px; align-items: center; }
    .menu a { color: var(--muted); font-weight: 500; padding: 10px 12px; border-radius: 10px; transition: background .2s, color .2s; }
    .menu a:hover, .menu a[aria-current="page"] { color: var(--primary-700); background: #eef6f3; }

    .cta { display: inline-flex; align-items: center; gap: 10px; background: var(--primary); color: white; padding: 10px 16px; border-radius: 999px; font-weight: 600; box-shadow: var(--shadow-sm); border: 1px solid rgba(0,0,0,0.05); }
    .cta--outline { background: #fff; color: var(--primary-700); border: 1px solid #dbe7e3; }

    .menu-toggle { display: none; border: 1px solid #e7ecea; background: #fff; border-radius: 10px; padding: 8px 10px; }

    @media (max-width: 900px) {
      .menu { display: none; position: absolute; left: 16px; right: 16px; top: 68px; background: #fff; border: 1px solid #e7ecea; border-radius: 14px; padding: 10px; box-shadow: var(--shadow-md); flex-direction: column; }
      .menu.show { display: flex; }
      .menu-toggle { display: inline-flex; }
    }

    /* Page Header */
    .page-header { padding: 32px 0 20px; border-bottom: 1px solid #eef2f0; margin-bottom: 24px; }
    .page-title { margin: 0; font-size: 32px; font-weight: 800; color: var(--primary-700); }
    .page-subtitle { margin: 8px 0 0; color: var(--muted); font-size: 16px; }

    /* Section */
    .section { padding: 40px 0; }
    .section-title { margin: 0 0 12px; font-size: 24px; font-weight: 700; color: var(--text); }
    .section-sub { margin: 0 0 16px; color: var(--muted); font-size: 14px; }

    /* Grid */
    .grid { display: grid; gap: 16px; }
    .grid-2 { grid-template-columns: repeat(2, 1fr); }
    .grid-3 { grid-template-columns: repeat(3, 1fr); }
    @media (max-width: 900px) { .grid-2, .grid-3 { grid-template-columns: 1fr; } }

    /* Card */
    .card { background: #fff; border: 1px solid #e6efec; border-radius: var(--radius-sm); box-shadow: var(--shadow-sm); padding: 20px; }
    .card h3 { margin: 0 0 8px; font-size: 18px; color: var(--primary-700); }
    .card p { margin: 0; color: var(--muted); font-size: 14px; line-height: 1.7; }
    .card ul { margin: 8px 0; padding-left: 20px; color: var(--muted); }

    /* Stats */
    .stats { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin: 24px 0; }
    @media (max-width: 900px) { .stats { grid-template-columns: repeat(2, 1fr); } }
    .stat { text-align: center; background: linear-gradient(180deg, #ffffff, #f8fcfb); border: 1px solid #e6efec; border-radius: 12px; padding: 20px; }
    .stat-value { font-size: 36px; font-weight: 800; color: var(--primary-700); margin: 0; }
    .stat-label { font-size: 13px; color: var(--muted); margin: 4px 0 0; }

    /* Hero Image */
    .hero-img { width: 100%; aspect-ratio: 16/7; border: 1px solid #e6efec; border-radius: 14px; overflow: hidden; background: #eef7ff; margin-bottom: 24px; }

    /* Footer */
    .footer { padding: 20px 0 32px; color: var(--muted); font-size: 14px; border-top: 1px solid #eef2f0; margin-top: 40px; text-align: center; }
  </style>
</head>
<body>
  <!-- Header -->
  <header class="header" role="banner">
    <div class="container">
      <nav class="nav" role="navigation" aria-label="Primary">
        <div class="brand">
          <div class="logo">
            <img src="{{ asset('images/logo.png') }}" alt="Logo MTs Al Muhsin" width="70" height="70" style="border-radius: 10px;">
          </div>
          <div class="brand-name">MTs Al Muhsin</div>
        </div>
        <button class="menu-toggle" aria-expanded="false" aria-controls="menu">☰</button>
        <div id="menu" class="menu">
          <a href="/"class="cta cta--outline">Home</a>
          <a href="/profile"class="cta cta--outline" aria-current="page">Profile</a>
          <a href="/#news"class="cta cta--outline">News</a>
          <a href="/#contact"class="cta cta--outline">Contact</a>
          <a href="https://psb.almuhsin.or.id/" class="cta cta--outline">Daftar Sekarang</a>
        </div>
      </nav>
    </div>
  </header>

  <!-- Page Header -->
  <section class="page-header">
    <div class="container">
      <h1 class="page-title">Profil Sekolah</h1>
      <p class="page-subtitle">Mengenal lebih dekat MTs Al Muhsin - Madrasah Tsanawiyah modern, islami, dan berprestasi.</p>
    </div>
  </section>

  <!-- Hero Image -->
  <div class="container">
    <div class="hero-img">
      <img src="{{ asset('images/2.jpg') }}" alt="Gedung MTs Al Muhsin" style="width:100%;height:100%;object-fit:cover;" />
    </div>
  </div>

  <!-- Statistik -->
  <section class="section">
    <div class="container">
      <div class="stats">
        <div class="stat">
          <div class="stat-value">B</div>
          <div class="stat-label">Akreditasi</div>
        </div>
        <div class="stat">
          <div class="stat-value">100+</div>
          <div class="stat-label">Siswa Aktif</div>
        </div>
        <div class="stat">
          <div class="stat-value">10K+</div>
          <div class="stat-label">Alumni</div>
        </div>
        <div class="stat">
          <div class="stat-value">20+</div>
          <div class="stat-label">Tenaga Pendidik</div>
        </div>
      </div>
    </div>
  </section>

  <!-- Visi & Misi -->
  <section class="section">
    <div class="container">
      <div class="grid grid-2">
        <div class="card">
          <h3>Visi</h3>
          <p>Menjadi madrasah tsanawiyah yang unggul dalam prestasi, berakhlak mulia, dan berwawasan global dengan tetap menjunjung tinggi nilai-nilai keislaman.</p>
        </div>
        <div class="card">
          <h3>Misi</h3>
          <ul>
            <li>Menyelenggarakan pendidikan berkualitas berbasis kurikulum nasional dan nilai-nilai Islam.</li>
            <li>Membentuk generasi yang cerdas, kreatif, dan berakhlak mulia.</li>
            <li>Mengembangkan potensi siswa melalui kegiatan ekstrakurikuler dan pembinaan karakter.</li>
            <li>Menciptakan lingkungan belajar yang kondusif, modern, dan islami.</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Sejarah -->
  <section class="section">
    <div class="container">
      <h2 class="section-title">Sejarah Singkat</h2>
      <p class="section-sub">Perjalanan MTs Al Muhsin dalam membentuk generasi berakhlak mulia.</p>
      <div class="card">
        <p>MTs Al Muhsin didirikan pada tahun 1995 dengan visi menjadi lembaga pendidikan Islam yang modern dan berkualitas. Berawal dari gedung sederhana dengan 30 siswa, kini MTs Al Muhsin telah berkembang menjadi salah satu madrasah terkemuka di wilayah Metro, Lampung.</p>
        <p style="margin-top:12px">Dengan komitmen kuat terhadap pendidikan berkualitas, MTs Al Muhsin terus berinovasi dalam metode pembelajaran, pengembangan fasilitas, dan pembinaan karakter siswa. Hingga saat ini, ribuan alumni telah tersebar di berbagai perguruan tinggi terkemuka dan berkontribusi positif bagi masyarakat.</p>
      </div>
    </div>
  </section>

  <!-- Fasilitas -->
  <section class="section">
    <div class="container">
      <h2 class="section-title">Fasilitas</h2>
      <p class="section-sub">Sarana dan prasarana penunjang pembelajaran yang lengkap dan modern.</p>
      <div class="grid grid-3">
        <div class="card">
          <h3>Ruang Kelas</h3>
          <p>Ruang kelas ber-AC dengan proyektor dan papan tulis interaktif untuk pembelajaran yang nyaman dan efektif.</p>
        </div>
        <div class="card">
          <h3>Laboratorium</h3>
          <p>Lab komputer, IPA, dan bahasa yang dilengkapi peralatan modern untuk mendukung praktikum siswa.</p>
        </div>
        <div class="card">
          <h3>Perpustakaan</h3>
          <p>Koleksi buku lengkap, ruang baca nyaman, dan akses digital untuk menunjang literasi siswa.</p>
        </div>
        <div class="card">
          <h3>Masjid</h3>
          <p>Masjid luas untuk kegiatan ibadah, kajian keislaman, dan pembinaan spiritual siswa.</p>
        </div>
        <div class="card">
          <h3>Lapangan Olahraga</h3>
          <p>Lapangan basket, voli, dan futsal untuk kegiatan olahraga dan ekstrakurikuler.</p>
        </div>
        <div class="card">
          <h3>Kantin Sehat</h3>
          <p>Kantin dengan menu sehat dan higienis untuk memenuhi kebutuhan nutrisi siswa.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Prestasi -->
  <section class="section">
    <div class="container">
      <h2 class="section-title">Prestasi</h2>
      <p class="section-sub">Pencapaian siswa di berbagai kompetisi akademik dan non-akademik.</p>
      <div class="grid grid-2">
        <div class="card">
          <h3>🏆 Juara 1 Olimpiade Sains Provinsi 2024</h3>
          <p>Tim sains MTs Al Muhsin berhasil meraih juara 1 dalam Olimpiade Sains tingkat Provinsi Lampung.</p>
        </div>
        <div class="card">
          <h3>🥇 Juara Umum MTQ Kecamatan 2024</h3>
          <p>Meraih juara umum dalam Musabaqah Tilawatil Qur'an tingkat kecamatan dengan berbagai cabang lomba.</p>
        </div>
        <div class="card">
          <h3>🎖️ Juara 2 Lomba Debat Bahasa Inggris 2023</h3>
          <p>Tim debat berhasil meraih juara 2 dalam kompetisi debat bahasa Inggris tingkat kabupaten.</p>
        </div>
        <div class="card">
          <h3>⚽ Juara 3 Futsal Antar Madrasah 2023</h3>
          <p>Tim futsal putra meraih juara 3 dalam turnamen futsal antar madrasah se-Lampung.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="footer">
    <div class="container">
      © <span id="y"></span> MTs Al Muhsin. All rights reserved.
    </div>
  </footer>

  <script>
    // Mobile menu toggle
    const toggle = document.querySelector('.menu-toggle');
    const menu = document.getElementById('menu');
    toggle?.addEventListener('click', () => {
      const expanded = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!expanded));
      menu.classList.toggle('show');
    });
    // Year
    document.getElementById('y').textContent = new Date().getFullYear();
  </script>
</body>
</html>
