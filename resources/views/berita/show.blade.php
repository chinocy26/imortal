<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>{{ $berita->judul ?? 'Detail Berita' }} • MTs Al Muhsin</title>
  <meta name="description" content="{{ Str::limit(strip_tags($berita->isi_berita ?? ''), 150) }}" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --primary:#1f7a55; --primary-700:#15573c; --muted:#5b6574; --text:#1a1f2b; --bg:#ffffff; --bg-soft:#f7faf9;
      --radius:14px; --radius-sm:10px; --shadow-sm:0 2px 10px rgba(0,0,0,0.06); --shadow-md:0 10px 30px rgba(0,0,0,0.10);
      --border:#e6efec; --container: 1000px;
    }
    *{box-sizing:border-box}
    html,body{margin:0;padding:0}
    body{font-family:Poppins, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;color:var(--text);background:var(--bg);line-height:1.7}
    a{text-decoration:none;color:inherit}
    img{max-width:100%;display:block;object-fit:cover;object-position:center}

    .container{width:100%;max-width:var(--container);margin:0 auto;padding:0 20px}

    /* Header */
    .header{position:sticky;top:0;z-index:40;background:rgba(255,255,255,0.9);backdrop-filter:saturate(150%) blur(8px);border-bottom:1px solid #eef2f0}
    .nav{display:flex;align-items:center;justify-content:space-between;padding:14px 0}
    .brand{display:flex;align-items:center;gap:10px}
    .logo{width:48px;height:48px;border-radius:10px;display:grid;place-items:center;overflow:hidden;box-shadow:var(--shadow-sm)}
    .brand-name{font-weight:700;color:var(--primary-700)}

    /* Breadcrumb */
    .breadcrumb{display:flex;gap:8px;align-items:center;color:var(--muted);font-size:14px;margin:12px 0}
    .breadcrumb a{color:var(--muted)}

    /* Title */
    .title{margin:8px 0 6px;font-weight:800;font-size:32px;color:var(--primary-700)}
    .meta{display:flex;gap:12px;flex-wrap:wrap;color:var(--muted);font-size:13px}
    .badge{display:inline-flex;align-items:center;padding:6px 10px;border:1px solid var(--border);border-radius:999px;background:#f7faf9;color:var(--primary-700);font-weight:600}

    /* Layout */
    .grid{display:grid;grid-template-columns:1.8fr .9fr;gap:16px;margin-top:16px}
    @media (max-width: 880px){.grid{grid-template-columns:1fr}}

    /* Article */
    .cover{width:100%;aspect-ratio:16/9;overflow:hidden;background:#eef7ff}
    .cover img{width:100%;height:100%;object-fit:cover}
    .article{background:#fff;border:1px solid var(--border);border-radius:12px;box-shadow:var(--shadow-sm);overflow:hidden}
    .content{padding:18px}
    .content p{margin:1em 0}
    .content h2,.content h3{margin:1.4em 0 .6em}
    .content ul{padding-left:20px}
    .content blockquote{margin:16px 0;padding:12px 16px;border-left:3px solid var(--primary);background:#f3faf7;color:#244e3e;border-radius:10px}

    /* Sidebar */
    .side{background:#fff;border:1px solid var(--border);border-radius:12px;box-shadow:var(--shadow-sm);padding:16px}
    .side h3{margin:0 0 10px;font-size:16px;color:#2b2f3b}
    .item{display:flex;gap:10px;padding:8px 0;border-bottom:1px solid #f0f3f2}
    .item:last-child{border-bottom:0}
    .k{min-width:100px;color:var(--muted)}

    /* Related */
    .related{margin-top:16px}
    .r-item{display:flex;gap:10px;padding:10px 0;border-top:1px solid #f0f3f2}
    .r-item:first-child{border-top:0}
    .r-meta{font-size:12px;color:var(--muted)}

    /* Footer */
    .footer{padding:20px 0 32px;color:var(--muted);font-size:14px;border-top:1px solid #eef2f0;margin-top:26px}
    .chip{display:inline-flex;gap:8px;align-items:center;padding:8px 12px;border:1px solid var(--border);border-radius:12px;background:#fff;transition:all .2s}
    .chip:hover{background:#eef6f3;border-color:#dbe7e3}
    .actions{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-top:8px}

    /* Prev/Next */
    .navPN{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:20px}
    .navLink{padding:14px;border:1px solid var(--border);border-radius:12px;background:#fff;transition:all .2s}
    .navLink:hover{background:#eef6f3;border-color:#dbe7e3}
    .navLink small{display:block;color:var(--muted);font-size:12px}
    @media (max-width: 700px){.navPN{grid-template-columns:1fr}}
  </style>
</head>
<body>
  <header class="header">
    <div class="container">
      <nav class="nav" aria-label="Breadcrumb">
        <div class="brand">
          <div class="logo"><img src="{{ asset('images/logo.png') }}" alt="Logo MTs Al Muhsin" width="48" height="48"></div>
          <div class="brand-name">MTs Al Muhsin</div>
        </div>
        <a href="{{ route('berita.index') }}" class="chip">← Semua Berita</a>
      </nav>
    </div>
  </header>

  <main>
    <div class="container">
      <div class="breadcrumb"><a href="/">Beranda</a> / <a href="{{ route('berita.index') }}">Berita</a> / <span>Detail</span></div>
      <h1 class="title">{{ $berita->judul ?? 'Judul Berita' }}</h1>
      <div class="meta">
        <span class="badge">{{ $berita->category->name ?? 'Berita' }}</span>
        <span>{{ $berita->published_at?->format('d F Y') ?? '—' }}</span>
        <span>Oleh {{ $berita->user->name ?? 'Admin' }}</span>
      </div>

      <div class="grid">
        <article class="article">
          @if($berita->gambar_sampul)
            <div class="cover">
              <img src="{{ asset($berita->gambar_sampul) }}" alt="Cover {{ $berita->judul }}" />
            </div>
          @endif
          <div class="content">
            {!! $berita->isi_berita ?? '<p>Konten berita akan ditampilkan di sini.</p>' !!}

            <div class="actions">
              <div style="display:flex;gap:8px;flex-wrap:wrap">
                <a class="chip" href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}" target="_blank" rel="noopener">Bagikan Facebook</a>
                <a class="chip" href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($berita->judul) }}" target="_blank" rel="noopener">Bagikan X</a>
                <a class="chip" href="https://wa.me/?text={{ urlencode($berita->judul.' - '.request()->fullUrl()) }}" target="_blank" rel="noopener">Bagikan WA</a>
              </div>
            </div>

            @if(isset($prev) || isset($next))
              <div class="navPN">
                @if($prev)
                  <a class="navLink" href="{{ route('berita.show', $prev->slug) }}">
                    <small>← Sebelumnya</small>
                    <div>{{ $prev->judul }}</div>
                  </a>
                @endif
                @if($next)
                  <a class="navLink" href="{{ route('berita.show', $next->slug) }}" style="text-align:right">
                    <small>Selanjutnya →</small>
                    <div>{{ $next->judul }}</div>
                  </a>
                @endif
              </div>
            @endif
          </div>
        </article>

        <aside>
          <div class="side">
            <h3>Informasi</h3>
            <div class="item"><div class="k">Status</div><div>{{ strtoupper($berita->status) }}</div></div>
            <div class="item"><div class="k">Dipublikasikan</div><div>{{ $berita->published_at?->format('d M Y, H:i') ?? '—' }}</div></div>
            <div class="item"><div class="k">Penulis</div><div>{{ $berita->user->name ?? 'Admin' }}</div></div>
            <div class="item"><div class="k">Kategori</div><div>{{ $berita->category->name ?? '—' }}</div></div>
          </div>

          @if(isset($lainnya) && $lainnya->count() > 0)
            <div class="side related">
              <h3>Berita Lainnya</h3>
              @foreach($lainnya as $item)
                <div class="r-item">
                  <div>
                    <a href="{{ route('berita.show', $item->slug) }}">{{ $item->judul }}</a>
                    <div class="r-meta">{{ $item->published_at?->format('d M Y') }}</div>
                  </div>
                </div>
              @endforeach
            </div>
          @endif
        </aside>
      </div>
    </div>
  </main>

  <footer class="footer">
    <div class="container" style="text-align:center">© <span id="y"></span> MTs Al Muhsin. All rights reserved.</div>
  </footer>

  <script>
    document.getElementById('y').textContent = new Date().getFullYear();
  </script>
</body>
</html>
