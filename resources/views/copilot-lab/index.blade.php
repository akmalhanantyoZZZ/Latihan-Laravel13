<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laravel Bug Lab</title>
    <style>
        :root { color-scheme: light; --ink:#172033; --muted:#64748b; --line:#e5eaf2; --blue:#4f46e5; --bg:#f5f7fb; }
        * { box-sizing:border-box; }
        body { margin:0; background:var(--bg); color:var(--ink); font-family:Inter,ui-sans-serif,system-ui,-apple-system,BlinkMacSystemFont,"Segoe UI",sans-serif; }
        .shell { max-width:1080px; margin:0 auto; padding:42px 22px 64px; }
        .top { display:flex; justify-content:space-between; align-items:center; gap:18px; margin-bottom:34px; }
        .brand { display:flex; align-items:center; gap:12px; font-weight:800; letter-spacing:-.03em; font-size:19px; }
        .mark { display:grid; place-items:center; width:42px; height:42px; border-radius:13px; background:#1e1b4b; color:white; font-size:20px; }
        .pill { border:1px solid #c7d2fe; color:#4338ca; background:#eef2ff; padding:7px 12px; border-radius:999px; font-size:12px; font-weight:700; }
        .hero { background:linear-gradient(125deg,#171c3b,#3730a3 72%,#6366f1); border-radius:24px; padding:34px; color:white; box-shadow:0 18px 45px #312e8130; }
        .eyebrow { color:#c7d2fe; text-transform:uppercase; letter-spacing:.14em; font-size:11px; font-weight:800; }
        h1 { margin:12px 0 10px; font-size:clamp(30px,5vw,46px); letter-spacing:-.045em; line-height:1.08; }
        .hero p { max-width:650px; margin:0; color:#e0e7ff; line-height:1.7; }
        .stats { display:grid; grid-template-columns:repeat(3,1fr); gap:14px; margin:20px 0 34px; }
        .stat,.card,.hint { background:white; border:1px solid var(--line); border-radius:17px; }
        .stat { padding:17px 19px; }
        .stat strong { display:block; font-size:25px; letter-spacing:-.04em; }
        .stat span { color:var(--muted); font-size:12px; }
        .section-head { display:flex; align-items:end; justify-content:space-between; gap:12px; margin-bottom:15px; }
        h2 { margin:0; font-size:21px; letter-spacing:-.03em; }
        .section-head p { margin:5px 0 0; color:var(--muted); font-size:13px; }
        .grid { display:grid; grid-template-columns:repeat(3,1fr); gap:15px; }
        .card { padding:21px; display:flex; flex-direction:column; min-height:238px; }
        .icon { display:grid; place-items:center; width:42px; height:42px; border-radius:12px; background:#eef2ff; color:#4338ca; font-size:20px; }
        .card h3 { margin:16px 0 7px; font-size:16px; }
        .card p { margin:0 0 18px; color:var(--muted); font-size:13px; line-height:1.65; flex:1; }
        .tag { display:inline-flex; width:max-content; margin-bottom:10px; border-radius:6px; padding:4px 8px; background:#fff1f2; color:#be123c; font-size:10px; font-weight:800; text-transform:uppercase; letter-spacing:.06em; }
        .btn { display:inline-flex; justify-content:center; align-items:center; gap:8px; border:0; border-radius:10px; padding:11px 14px; background:var(--blue); color:white; font-weight:700; font-size:13px; text-decoration:none; transition:.15s; }
        .btn:hover { background:#3730a3; transform:translateY(-1px); }
        .hint { margin-top:20px; padding:19px 21px; display:flex; gap:13px; align-items:flex-start; }
        .hint strong { display:block; margin-bottom:4px; font-size:13px; }
        .hint p { margin:0; color:var(--muted); font-size:12px; line-height:1.65; }
        code { background:#f1f5f9; border-radius:5px; padding:2px 5px; font-size:.92em; }
        footer { margin-top:28px; color:#94a3b8; font-size:11px; text-align:center; }
        @media(max-width:760px) { .grid { grid-template-columns:1fr; } .stats { grid-template-columns:1fr; } .top { align-items:flex-start; flex-direction:column; } .hero { padding:26px; } }
    </style>
</head>
<body>
    <main class="shell">
        <header class="top">
            <div class="brand"><div class="mark">⌘</div><span>Laravel Bug Lab</span></div>
            <span class="pill">LATIHAN DEBUGGING · PHP 8.3 / LARAVEL 13</span>
        </header>

        <section class="hero">
            <div class="eyebrow">Practice environment</div>
            <h1>Temukan bug-nya.<br>Pelajari solusinya.</h1>
            <p>Area latihan kecil untuk mencoba GitHub Copilot. Pilih satu skenario, amati pesan error yang muncul, lalu minta Copilot menelusuri penyebabnya di project Laravel ini.</p>
        </section>

        <section class="stats" aria-label="Ringkasan latihan">
            <div class="stat"><strong>03</strong><span>Skenario error</span></div>
            <div class="stat"><strong>01</strong><span>Project latihan</span></div>
            <div class="stat"><strong>100%</strong><span>Aman untuk data utama</span></div>
        </section>

        <section>
            <div class="section-head">
                <div>
                    <h2>Pilih skenario latihan</h2>
                    <p>Setiap tombol sengaja memicu satu jenis error yang berbeda.</p>
                </div>
            </div>

            <div class="grid">
                <article class="card">
                    <div class="icon">⌁</div>
                    <h3>Blade: variabel tidak ditemukan</h3>
                    <p>Halaman mencoba menampilkan variabel yang tidak dikirim oleh route. Cari nama variabel yang bermasalah.</p>
                    <span class="tag">Error tampilan</span>
                    <a class="btn" href="{{ route('copilot-lab.error.blade') }}">Jalankan skenario <span>→</span></a>
                </article>

                <article class="card">
                    <div class="icon">▤</div>
                    <h3>Database: tabel tidak ditemukan</h3>
                    <p>Aplikasi menjalankan query ke tabel latihan yang memang tidak tersedia. Perhatikan pesan SQLSTATE.</p>
                    <span class="tag">Error database</span>
                    <a class="btn" href="{{ route('copilot-lab.error.database') }}">Jalankan skenario <span>→</span></a>
                </article>

                <article class="card">
                    <div class="icon">↗</div>
                    <h3>Routing: nama route tidak dikenal</h3>
                    <p>Template memanggil nama route yang belum didaftarkan. Telusuri pemanggilan route pada file Blade.</p>
                    <span class="tag">Error routing</span>
                    <a class="btn" href="{{ route('copilot-lab.error.routing') }}">Jalankan skenario <span>→</span></a>
                </article>
            </div>
        </section>

        <aside class="hint">
            <div style="font-size:20px">💡</div>
            <div>
                <strong>Cara menggunakan latihan ini</strong>
                <p>Setelah error muncul, salin pesan error dan stack trace. Buka Copilot Chat di VS Code, lalu minta: <code>Jelaskan penyebab error ini dan tunjukkan file serta baris yang perlu diperiksa. Jangan ubah kode dulu.</code></p>
            </div>
        </aside>

        <footer>Laravel Bug Lab · Halaman latihan terpisah dari fitur utama project.</footer>
    </main>
</body>
</html>
