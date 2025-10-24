<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>MTs Al Muhsin</title>
  <meta name="description" content="Selamat Datang di MTs Al Muhsin - Madrasah Tsanawiyah dengan lingkungan belajar modern, islami, dan berprestasi." />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --primary: #1f7a55; /* calming green */
      --primary-600: #1a6a49;
      --primary-700: #15573c;
      --accent-yellow: #f8c30b; /* bright yellow */
      --accent-blue: #e6f4ff;  /* soft light blue */
      --text: #1a1f2b;
      --muted: #5b6574;
      --bg: #ffffff;
      --bg-soft: #f7faf9;
      --radius: 14px;
      --radius-sm: 10px;
      --shadow-sm: 0 2px 10px rgba(0,0,0,0.06);
      --shadow-md: 0 10px 30px rgba(0,0,0,0.10);
      --container: 1200px;
      --space: 20px;
    }
    * { box-sizing: border-box; }
    html, body { margin: 0; padding: 0; }
    body { font-family: Poppins, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; color: var(--text); background: var(--bg); line-height: 1.6; }
    a { color: inherit; text-decoration: none; }
    img { max-width: 100%; display: block; }

    .container { width: 100%; max-width: var(--container); margin: 0 auto; padding: 0 20px; }

    /* Header */
    .header { position: sticky; top: 0; z-index: 100; background: rgba(74 116 230 / 90%); backdrop-filter: saturate(150%) blur(8px);border-bottom: 2px solid #fbf851ff; background-image: url('{{ asset('images/border.png') }}'); background-repeat: repeat-x; background-size:contain; }
    .nav { display: flex; align-items: center; justify-content: space-between; padding: 16px 0; }
    .brand { display: flex; align-items: center; gap: 12px; background: var(--bg); color: white; padding-right: 1rem; border-radius: 999px; font-weight: 600; box-shadow: var(--shadow-sm); border: 1px solid rgba(0,0,0,0.05);}
    .logo { width: 70px; height: 70px; border-radius: 10px; display: grid; place-items: center; color: white; font-weight: 700; box-shadow: var(--shadow-sm); }
    .brand-name { font-weight: 700; font-size: 20px; color: yellow; text-shadow: 2px 2px 0px rgb(0, 0, 0); }

    .menu { display: flex; gap: 20px; align-items: center; }
    .menu a { color: var(--muted); font-weight: 500; padding: 10px 12px; border-radius: 10px; transition: background .2s, color .2s; }
    .menu a:hover, .menu a[aria-current="page"] { color: var(--primary-700); background: #eef6f3; }

    .cta { display: inline-flex; align-items: center; gap: 10px; background: var(--primary); color: white; padding: 10px 16px; border-radius: 999px; font-weight: 600; box-shadow: var(--shadow-sm); border: 1px solid rgba(0,0,0,0.05); }
    .cta--outline { background: #fff; color: var(--primary-700); border: 1px solid #dbe7e3; }
    .cta--accent { background: var(--accent-yellow); color: #1a1a1a; }

    .menu-toggle { display: none; border: 1px solid #e7ecea; background: #fff; border-radius: 10px; padding: 8px 10px; }

    @media (max-width: 900px) {
      .menu { display: none; position: absolute; left: 16px; right: 16px; top: 68px; background: #fff; border: 1px solid #e7ecea; border-radius: 14px; padding: 10px; box-shadow: var(--shadow-md); flex-direction: column; }
      .menu.show { display: flex; }
      .menu-toggle { display: inline-flex; }
    }

    /* Hero */
    .hero { position: relative;  }
    .hero-card { background: linear-gradient(180deg, #ffffff, #f8fcfb); overflow: hidden;  display: grid; grid-template-columns: 1.15fr 1fr; }
    .hero-content { padding: 48px; display: flex; flex-direction: column; gap: 18px; justify-content: center; }
    .eyebrow { display: inline-flex; align-items: center; gap: 8px; background: var(--accent-blue); color: #184d88; border: 1px solid #cfe6ff; margin-bottom: 2vh; padding: 6px 12px; border-radius: 999px; font-weight: 600; width: fit-content; }
    .hero h1 { font-size: clamp(28px, 4vw, 44px); line-height: 1.15; margin: 0; color: var(--primary-700); }
    .hero p { margin: 0; color: var(--muted); font-size: 16px; }
    .hero-actions { display: flex; gap: 12px; flex-wrap: wrap; margin-top: 2vh; }

    .hero-media { position: relative; min-height: 320px; }
    .hero-img { width: 100%; height: 100%; object-fit: cover; }
    .slider { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 40%; }
    .slide { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; opacity: 0; transition: opacity .6s ease; }
    .slide.active { opacity: 1; }
    .hero-badge { position: absolute; left: 16px; bottom: 16px; background: rgba(255,255,255,0.92); backdrop-filter: blur(6px); border: 1px solid #e8efe9; border-radius: 12px; padding: 10px 12px; display: flex; gap: 10px; align-items: center; box-shadow: var(--shadow-sm); z-index: 2; }
    .dot { width: 10px; height: 10px; border-radius: 50%; background: var(--primary); box-shadow: 0 0 0 4px #eaf6f2; }

    @media (max-width: 900px) {
      .hero-card { grid-template-columns: 1fr; }
      .hero-content { padding: 24px; }
    }

    /* Reveal animation */
    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(14px); }
      to { opacity: 1; transform: translateY(0); }
    }
    .reveal { opacity: 0; transform: translateY(14px); }
    .reveal.in-view { opacity: 1; transform: none; animation: fadeUp .6s ease both; }

    /* Section */
    .section { padding: 64px 0; }
    .section-header { display: flex; align-items: end; margin-bottom: 24px; justify-content: space-between;} 
    .section-title { margin: 0; font-size: 26px; color: var(--text);}
    .section-sub { margin: 0; color: var(--muted); font-size: 14px;}

    /* Programs */
    .grid { display: grid; gap: 16px; }
    .grid-cols-2 { grid-template-columns: repeat(2, 1fr); text-align: center; margin-bottom: 16px; }
    .grid.cols-3 { grid-template-columns: repeat(3, 1fr); }
    @media (max-width: 1000px) { .grid.cols-3 { grid-template-columns: repeat(2, 1fr); } }
    @media (max-width: 640px) { .grid.cols-3 { grid-template-columns: 1fr; } }

    .card { text-align: center; background: #fff; border: 1px solid #e6efec; border-radius: var(--radius-sm); box-shadow: var(--shadow-sm); padding: 18px; display: flex; gap: 14px; align-items: flex-start; transition: transform .2s, box-shadow .2s; }
    .card:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
    .icon { width: 42px; height: 42px; border-radius: 12px; display: grid; place-items: center; font-weight: 700; }
    .icon.green { background: #e9f7f1; color: var(--primary-700); border: 1px solid #d7eee5; }
    .icon.yellow { background: #fff7db; color: #8a6c00; border: 1px solid #ffecb3; }
    .icon.blue { background: #eef7ff; color: #1f5f92; border: 1px solid #d7ebff; }
    .card h3 { margin: 2px 0 4px; font-size: 18px; }
    .card p { margin: 0; color: var(--muted); font-size: 14px; }
    .card span { font-weight:700;color:var(--primary-700); font-size: 70px;}

    /* News */
    .news-list { display: grid; gap: 12px; }
    .news-item { display: grid; grid-template-columns: 120px 1fr; gap: 14px; background: #fff; border: 1px solid #e6efec; border-radius: 12px; overflow: hidden; box-shadow: var(--shadow-sm); transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease; cursor: pointer; }
    .news-item:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); border-color: #dbe7e3; }
    .news-thumb { background: #eef7ff; height: 100%; }
    .news-content { padding: 12px 14px; }
    .tag { display: inline-flex; font-size: 12px; padding: 4px 8px; border-radius: 999px; border: 1px solid #dbe7e3; background: #f7faf9; color: var(--primary-700); font-weight: 600; }
    .news-title { margin: 6px 0 4px; font-size: 16px; }
    .news-meta { color: var(--muted); font-size: 12px; }

    @media (max-width: 640px) {
      .news-item { grid-template-columns: 1fr; }
      .news-thumb { height: 140px; }
    }

    /* Contact/Footer */
    .contact { background: var(--bg-soft); border-top: 1px solid #e8efec; }
    .contact-grid { display: grid; grid-template-columns: 1.2fr 1fr; gap: 18px; }
    @media (max-width: 900px) { .contact-grid { grid-template-columns: 1fr; } }
    .map { border: 1px solid #e6efec; border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow-sm); }
    .footer { padding: 20px 0 32px; color: var(--muted); font-size: 14px; }
    .footer-top { display: flex; gap: 16px; flex-wrap: wrap; align-items: center; justify-content: space-between; padding: 16px 0; border-bottom: 1px solid #e8efec; }
    .links { display: flex; gap: 14px; flex-wrap: wrap; }
  </style>
  <link rel="stylesheet" href="../css/app.css">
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
          <a href="/" aria-current="page">Home</a>
          <a href="/profile" class="cta cta--outline">Profile</a>
          <a href="#news" class="cta cta--outline">News</a>
          <a href="#contact" class="cta cta--outline">Contact</a>
          <a href="https://psb.almuhsin.or.id/" class="cta cta--outline">Daftar Sekarang</a>

        </div>
      </nav>
    </div>
  </header>

  <!-- Hero -->
  <section class="hero" aria-labelledby="hero-title">
    <div class="container">
      <div class="hero-card">
        <div class="slider" role="region" aria-label="Galeri">
            <img class="slide active" src="{{ asset('images/2.jpg') }}" alt="" />
            <img class="slide" src="{{ asset('images/5.jpg') }}" alt="" />
            <img class="slide" src="{{ asset('images/3.jpg') }}" alt="" />
            <img class="slide" src="{{ asset('images/4.jpg') }}" alt="" />
          </div>
        <div class="hero-media"aria-hidden="true">
          <span class="eyebrow">Madrasah modern, islami, dan berprestasi</span>
          <h1 id="hero-title">Selamat Datang di MTs Al Muhsin</h1>
          <p style="color: black; font-weight: 600;">Kami membimbing generasi berakhlak mulia, cerdas, dan siap menghadapi masa depan melalui kurikulum yang relevan dan lingkungan belajar yang menyenangkan.</p>
          <div class="hero-actions">
            <a href="#profile" class="cta">Pelajari Profil</a>
            <a href="#contact" class="cta cta--accent">Pendaftaran</a>
          </div>
        </div>
        <!-- <div class="hero-media" aria-hidden="true">
          <div class="slider" role="region" aria-label="Galeri">
            <img class="slide active" src="{{ asset('images/2.jpg') }}" alt="" />
            <img class="slide" src="{{ asset('images/5.jpg') }}" alt="" />
            <img class="slide" src="{{ asset('images/3.jpg') }}" alt="" />
            <img class="slide" src="{{ asset('images/4.jpg') }}" alt="" />
          </div>
          <div class="hero-badge">
            <div class="dot"></div>
            <div>
              <div style="font-weight:700;color:var(--primary-700)">Lingkungan Nyaman</div>
              <div style="font-size:12px;color:var(--muted)">Fasilitas lengkap & pengajar berpengalaman</div>
            </div>
          </div>
        </div> -->
      </div>
    </div>
  </section>

  <!-- Programs -->
  <section id="programs" class="section" aria-labelledby="programs-title">
    <div class="container">
      <div class="grid-cols-2">
        <div style="margin-bottom: 16px;">
          <h2 id="programs-title" class="section-title">Visi</h2>
          <p class="section-sub">Pembelajaran terpadu dengan penekanan pada akhlak, sains, dan teknologi.</p>
          <p class="section-sub">Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quod.</p>
        </div>
        <div>
          <h2 id="programs-title" class="section-title">Misi</h2>
          <p class="section-sub">Pembelajaran terpadu dengan penekanan pada akhlak, sains, dan teknologi.</p>
          <p class="section-sub">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Nam quia distinctio explicabo, impedit corporis esse molestias commodi similique iure. Enim alias voluptate corrupti sapiente quo pariatur quam soluta aut adipisci modi provident voluptatibus culpa ratione facere quaerat ipsum magni tempore dolor excepturi, neque nam molestiae. Numquam magni ducimus, esse, illum officia quos ea maiores cumque totam incidunt quis, alias quibusdam suscipit et eveniet obcaecati. Quisquam saepe itaque, eos molestiae quis provident iure in architecto nulla reprehenderit molestias sapiente quaerat error voluptates vitae inventore libero dolorem quasi doloribus repellat odit perspiciatis aut? Amet excepturi provident accusantium? Sit quos dolorum quidem asperiores?</p>
        </div>
        <!-- <a href="#" class="cta cta--outline">Lihat Semua</a> -->
      </div>
      <div class="grid cols-3">
        <article class="card">
          <!-- <div class="icon green">Q</div> -->
          <div>
            <h3>Akreditasi</h3>
            <!-- <p class="akreditasi" data-reveal style="animation-delay: .1s;">B</p> -->
            <span data-reveal style="animation-delay: .1s;">B</span>
            <p>Mts Al Muhsin telah Terakreditasi B oleh Badan Akreditasi Nasional Pendidikan (BAN-PT)</p>
          </div>
        </article>
        <article class="card">
          <!-- <div class="icon blue">S</div> -->
          <div>
            <h3>Jumalah Siswa</h3>
            <span class="count" data-count="100" aria-label="100" data-reveal style="animation-delay: .1s;">0</span>
            <p>MTs Al Muhsin memiliki 100 siswa yang terdiri dari 50 siswa laki-laki dan 50 siswa perempuan.</p>
          </div>
        </article>
        <article class="card">
          <!-- <div class="icon yellow">T</div> -->
          <div>
            <h3>Alumni</h3>
            <span class="count" data-count="10000" aria-label="10000" data-reveal style="animation-delay: .1s;">0</span>
            <p>MTs Al Muhsin memiliki 10000 alumni yang terdiri dari 5000 alumni laki-laki dan 5000 alumni perempuan.</p>
          </div>
        </article>
       
      </div>
    </div>
  </section>

  <!-- News -->
  <section id="news" class="section" aria-labelledby="news-title">
    <div class="container">
      <div class="section-header">
        <div>
          <h2 id="news-title" class="section-title">Berita & Pengumuman</h2>
          <p class="section-sub">Kabar terbaru kegiatan dan informasi sekolah.</p>
        </div>
        <a href="{{ route('berita.index') }}" class="cta cta--outline" rel="noopener">Lihat Semua</a>
      </div>
      <div class="news-list">
        @forelse($beritas as $berita)
          <a class="news-item" href="{{ route('berita.show', $berita->slug) }}" aria-label="Buka detail: {{ $berita->judul }}">
            <div class="news-thumb">
              @if($berita->gambar_sampul)
                <img src="{{ asset($berita->gambar_sampul) }}" alt="{{ $berita->judul }}" />
              @else
                <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=800&auto=format&fit=crop" alt="{{ $berita->judul }}" />
              @endif
            </div>
            <div class="news-content">
              <span class="tag">{{ $berita->category->name ?? 'Berita' }}</span>
              <h3 class="news-title">{{ $berita->judul }}</h3>
              <div class="news-meta">{{ $berita->published_at?->format('d F Y') ?? '—' }} • {{ $berita->user->name ?? 'Admin' }}</div>
            </div>
          </a>
        @empty
          <div style="text-align:center;padding:20px;color:var(--muted)">
            <p>Belum ada berita yang dipublikasikan.</p>
          </div>
        @endforelse
      </div>
    </div>
  </section>

  <!-- Contact / Footer -->
  <section id="contact" class="section contact" aria-labelledby="contact-title">
    <div class="container">
      <div class="section-header">
        <div>
          <h2 id="contact-title" class="section-title">Kontak & Lokasi</h2>
          <p class="section-sub">Hubungi kami untuk informasi pendaftaran dan kunjungan.</p>
        </div>  
      </div>

      <div class="contact-grid">
        <div class="map" role="img" aria-label="Peta lokasi MTs Al Muhsin">
           <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3974.1164270058516!2d105.3001338750292!3d-5.084867194891984!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e40bb9d00000001%3A0x9c46b04f1a796956!2sPondok%20Pesantren%20Islam%20Al%20Muhsin%20Metro%20Lampung!5e0!3m2!1sid!2sid!4v1760731673654!5m2!1sid!2sid" width="600" height="350" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div class="card" style="flex-direction:column;">
          <h3>Informasi</h3>
          <p>Alamat: Jl. Dr Sutomo 28 Purwosari Metro Utara Kota Metro Lampung </p>
          <p>Telepon: (0274) 123-456 • WA: 0812-3456-7890 • <p>Email: mtsalmuhsin28@gmail.com</p>
          <div style="margin-top:8px; display:flex; gap:8px; flex-wrap: wrap;">
            <a class="cta cta--outline" href="mailto:info@mts-almuhsin.sch.id">Email Kami</a>
            <a class="cta cta--accent" href="https://wa.me/628979595889">Chat WA</a>
          </div>
        </div>
      </div>

      <footer class="footer" style="text-align:center">
        <!-- <div class="footer-top">
          <div class="brand" style="gap:10px">
            <div class="logo" aria-hidden="true">MA</div>
            <div class="brand-name">MTs Al Muhsin</div>
          </div>
          <div class="links">
            <a href="#profile">Profile</a>
            <a href="#programs">Programs</a>
            <a href="#news">News</a>
            <a href="#contact">Contact</a>
          </div>
        </div> -->
        <div style="margin-top:12px">© <span id="y"></span> MTs Al Muhsin. All rights reserved.</div>
      </footer>
    </div>
  </section>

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

    // Hero slider (auto-rotate with pause on hover)
    (function() {
      const hero = document.querySelector('.hero-card');
      const slides = hero?.querySelectorAll('.slide') || [];
      if (!slides.length) return;
      let index = 0;
      let timerId;

      const show = (i) => {
        slides.forEach((el, idx) => {
          el.classList.toggle('active', idx === i);
          el.setAttribute('aria-hidden', String(idx !== i));
        });
      };

      const start = () => {
        stop();
        timerId = setInterval(() => {
          index = (index + 1) % slides.length;
          show(index);
        }, 3000);
      };
      const stop = () => timerId && clearInterval(timerId);

      hero?.addEventListener('mouseenter', stop);
      hero?.addEventListener('mouseleave', start);

      // init
      show(index);
      start();
    })();

    // Reveal on scroll for Programs cards and specific elements
    (function() {
      const items = document.querySelectorAll('[data-reveal]');
      if (!items.length) return;
      items.forEach(el => el.classList.add('reveal'));
      const io = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('in-view');
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.2 });
      items.forEach(el => io.observe(el));
    })();

    // Count-up animation for numbers
    (function() {
      const counters = document.querySelectorAll('.count[data-count]');
      if (!counters.length) return;

      const animate = (el) => {
        const target = parseInt(el.getAttribute('data-count') || '0', 10);
        const duration = 3000; // ms
        const startTime = performance.now();

        const step = (now) => {
          const progress = Math.min((now - startTime) / duration, 1);
          const eased = 1 - Math.pow(1 - progress, 3); // easeOutCubic
          const value = Math.floor(eased * target);
          el.textContent = String(value);
          if (progress < 1) requestAnimationFrame(step);
          else el.textContent = String(target);
        };
        requestAnimationFrame(step);
      };

      const io = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            animate(entry.target);
            io.unobserve(entry.target);
          }
        });
      }, { threshold: 0.3 });

      counters.forEach(el => io.observe(el));
    })();
  </script>
</body>
</html>
