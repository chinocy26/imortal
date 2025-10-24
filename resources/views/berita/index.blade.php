<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Berita & Pengumuman • MTs Al Muhsin</title>
  <meta name="description" content="Daftar berita dan pengumuman terbaru MTs Al Muhsin." />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
  <style>
    :root {
      --primary: #1f7a55;
      --primary-700: #15573c;
      --muted: #5b6574;
      --bg: #ffffff;
      --bg-soft: #f7faf9;
      --text: #1a1f2b;
      --radius: 14px;
      --radius-sm: 10px;
      --shadow-sm: 0 2px 10px rgba(0,0,0,0.06);
      --shadow-md: 0 10px 30px rgba(0,0,0,0.10);
      --container: 1100px;
    }
    *{box-sizing:border-box}
    html,body{margin:0;padding:0}
    body{font-family:Poppins, system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif;color:var(--text);background:var(--bg);line-height:1.6}
    a{text-decoration:none;color:inherit}
    img{max-width:100%;display:block}

    .container{width:100%;max-width:var(--container);margin:0 auto;padding:0 20px}

    /* Header */
    .header{ position: sticky; top: 0; z-index: 100; background: rgba(74 116 230 / 90%); backdrop-filter: saturate(150%) blur(8px);border-bottom: 2px solid #fbf851ff; background-image: url('{{ asset('images/border.png') }}'); background-repeat: repeat-x; background-size:cover; }
    .nav{display:flex;align-items:center;justify-content:space-between;padding:14px 0}
    .brand{ display: flex; align-items: center; gap: 12px; background: var(--bg); color: white; padding-right: 1rem; border-radius: 999px; font-weight: 600; box-shadow: var(--shadow-sm); border: 1px solid rgba(0,0,0,0.05);}
    .logo{width:48px;height:48px;border-radius:10px;display:grid;place-items:center;overflow:hidden;box-shadow:var(--shadow-sm)}
    .brand-name{ font-weight: 700; font-size: 20px; color: yellow; text-shadow: 2px 2px 0px rgb(0, 0, 0); }

    /* Page header */
    .page-head{padding:26px 0 12px;border-bottom:1px solid #eef2f0;margin-bottom:16px}
    .title{margin:0;font-weight:700;font-size:28px;color:var(--primary-700)}
    .subtitle{margin:6px 0 0;color:var(--muted);font-size:14px}

    /* Filters */
    .filters{display:flex;gap:8px;flex-wrap:wrap;margin:14px 0}
    .chip{display:inline-flex;align-items:center;gap:8px;padding:8px 12px;border:1px solid #e6efec;border-radius:999px;background:#fff;color:var(--primary-700);font-weight:600}
    .chip[aria-current="true"]{background:#eef6f3}
    .search{margin-left:auto;display:flex;gap:8px}
    .input{border:1px solid #e6efec;border-radius:12px;padding:10px 12px;min-width:220px}

    /* List */
    .grid{display:grid;grid-template-columns:1fr 1fr;gap:14px}
    @media (max-width: 820px){.grid{grid-template-columns:1fr}}
    .card{display:grid;grid-template-columns:160px 1fr;gap:14px;background:#fff;border:1px solid #e6efec;border-radius:12px;overflow:hidden;box-shadow:var(--shadow-sm);transition:transform .18s ease,box-shadow .18s ease,border-color .18s ease;cursor:pointer}
    .card:hover{transform:translateY(-2px);box-shadow:var(--shadow-md);border-color:#dbe7e3}
    .thumb{background:#eef7ff;height:100%;overflow:hidden}
    .thumb img{width:100%;height:100%;object-fit:cover}
    .body{padding:12px 14px}
    .k{display:inline-flex;font-size:12px;padding:4px 8px;border-radius:999px;border:1px solid #dbe7e3;background:#f7faf9;color:var(--primary-700);font-weight:600}
    .h3{margin:6px 0 4px;font-size:18px}
    .meta{color:var(--muted);font-size:12px}

    /* Pagination */
    .pager{display:flex;justify-content:center;gap:8px;margin:20px 0 40px;flex-wrap:wrap}
    .btn{padding:10px 14px;border:1px solid #e6efec;border-radius:10px;background:#fff;font-weight:600;transition:all .2s}
    .btn:hover{background:#eef6f3;border-color:#dbe7e3}
    .btn.active{background:var(--primary);color:#fff;border-color:var(--primary)}

    /* Footer */
    .footer{padding:20px 0 32px;color:var(--muted);font-size:14px;border-top:1px solid #eef2f0}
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
        <a href="/" class="btn">← Kembali</a>
      </nav>
    </div>
  </header>

  <main>
    <div class="container">
      <div class="page-head">
        <h1 class="title">Berita & Pengumuman</h1>
        <p class="subtitle">Kumpulan kabar terbaru kegiatan, pengumuman, dan prestasi siswa.</p>
      </div>

      <div class="filters" role="group" aria-label="Filter kategori">
        <a class="chip" href="{{ route('berita.index') }}" @if(!request('category')) aria-current="true" @endif>Semua</a>
        <a class="chip" href="{{ route('berita.index', ['category' => 'pengumuman']) }}" @if(request('category') == 'pengumuman') aria-current="true" @endif>Pengumuman</a>
        <a class="chip" href="{{ route('berita.index', ['category' => 'kegiatan']) }}" @if(request('category') == 'kegiatan') aria-current="true" @endif>Kegiatan</a>
        <a class="chip" href="{{ route('berita.index', ['category' => 'prestasi']) }}" @if(request('category') == 'prestasi') aria-current="true" @endif>Prestasi</a>
        <div class="search">
          <form method="GET" action="{{ route('berita.index') }}">
            <input class="input" type="search" name="q" value="{{ request('q') }}" placeholder="Cari berita..." aria-label="Cari" />
          </form>
        </div>
      </div>

      <section class="grid" aria-label="Daftar berita">
        @forelse($beritas as $berita)
          <a class="card" href="{{ route('berita.show', $berita->slug) }}" aria-label="Buka detail: {{ $berita->judul }}">
            <div class="thumb">
              @if($berita->gambar_sampul)
                <img src="{{ asset($berita->gambar_sampul) }}" alt="{{ $berita->judul }}" />
              @else
                <img src="{{ asset('images/logo.png') }}" alt="{{ $berita->judul }}" />
              @endif
            </div>
            <div class="body">
              <span class="k">{{ $berita->category->name ?? 'Berita' }}</span>
              <h3 class="h3">{{ $berita->judul }}</h3>
              <div class="meta">{{ $berita->published_at?->format('d F Y') ?? '—' }} • {{ $berita->user->name ?? 'Admin' }}</div>
            </div>
          </a>
        @empty
          <div style="grid-column:1/-1;text-align:center;padding:40px;color:var(--muted)">
            <p>Belum ada berita yang dipublikasikan.</p>
          </div>
        @endforelse
      </section>

      @if($beritas->hasPages())
        <nav class="pager" role="navigation" aria-label="Pagination">
          @if($beritas->onFirstPage())
            <span class="btn" style="opacity:0.5;cursor:not-allowed">← Sebelumnya</span>
          @else
            <a class="btn" href="{{ $beritas->previousPageUrl() }}">← Sebelumnya</a>
          @endif

          @foreach($beritas->getUrlRange(1, $beritas->lastPage()) as $page => $url)
            <a class="btn @if($page == $beritas->currentPage()) active @endif" href="{{ $url }}">{{ $page }}</a>
          @endforeach

          @if($beritas->hasMorePages())
            <a class="btn" href="{{ $beritas->nextPageUrl() }}">Selanjutnya →</a>
          @else
            <span class="btn" style="opacity:0.5;cursor:not-allowed">Selanjutnya →</span>
          @endif
        </nav>
      @endif
    </div>
  </main>

  <footer class="footer">
    <div class="container" style="text-align:center">
      © <span id="y"></span> MTs Al Muhsin. All rights reserved.
    </div>
  </footer>

  <script>
    document.getElementById('y').textContent = new Date().getFullYear();
  </script>
</body>
</html>
