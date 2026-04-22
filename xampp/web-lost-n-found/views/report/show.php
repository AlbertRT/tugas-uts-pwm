<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$user  = $_SESSION['user'] ?? null;
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Laporan — Lost & Found</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; -webkit-font-smoothing: antialiased; }
        :root {
            --bg: #f9f8f6;
            --card: #ffffff;
            --border: rgba(0,0,0,0.06);
            --text: #1a1916;
            --muted: #6b6961;
            --accent: #d4500a;
            --accent-soft: rgba(212, 80, 10, 0.06);
            --accent-h: #b84008;
            --radius: 14px;
            --ok-bg: #edfaf3;
            --ok-tx: #1a6b42;
        }
        body { min-height: 100vh; background: var(--bg); font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", sans-serif; color: var(--text); line-height: 1.5; }

        nav {
            background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); border-bottom: 1px solid var(--border);
            padding: 0 5%; height: 72px; display: flex; align-items: center; justify-content: space-between;
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
        }
        .nav-brand {
            font-family: -apple-system, 'SF Pro Display', sans-serif; font-size: 19px; font-weight: 700; letter-spacing: -0.03em;
            color: var(--text); text-decoration: none; display: flex; align-items: center; gap: 10px;
        }
        .nav-brand::before { content: ''; width: 8px; height: 8px; background: var(--accent); border-radius: 50%; }
        .nav-links { display: flex; align-items: center; gap: 12px; }
        .nav-links a { font-size: 14px; font-weight: 500; color: var(--muted); text-decoration: none; padding: 8px 16px; border-radius: var(--radius); transition: all 0.2s; }
        .nav-links a:hover { background: var(--accent-soft); color: var(--text); }
        .btn-nav-accent { background: var(--text) !important; color: #fff !important; font-weight: 600 !important; }

        .container { max-width: 800px; margin: 0 auto; padding: 120px 24px 60px; }
        .back-btn { display: inline-flex; align-items: center; gap: 8px; font-size: 14px; font-weight: 600; color: var(--muted); text-decoration: none; margin-bottom: 32px; transition: color 0.2s; }
        .back-btn:hover { color: var(--text); }

        .search-card { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 32px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); margin-bottom: 32px; }
        .search-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted); margin-bottom: 16px; }
        .search-row { display: flex; gap: 12px; }
        .search-input { flex: 1; height: 50px; padding: 0 16px; background: #fff; border: 1px solid var(--border); border-radius: 12px; font-family: inherit; font-size: 16px; font-weight: 600; color: var(--text); outline: none; transition: all 0.2s; text-transform: uppercase; }
        .search-input:focus { border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-soft); }
        .search-input::placeholder { text-transform: none; font-weight: 400; color: #b5b2aa; }
        .search-btn { height: 50px; padding: 0 24px; background: var(--text); color: #fff; border: none; border-radius: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s; }
        .search-btn:hover { opacity: 0.9; transform: translateY(-1px); }

        .report-number-banner { background: var(--accent-soft); border-radius: 16px; padding: 20px 24px; display: flex; align-items: center; justify-content: space-between; margin-bottom: 24px; }
        .report-number-value { font-family: -apple-system, 'SF Pro Display', sans-serif; font-size: 20px; font-weight: 700; color: var(--accent); letter-spacing: -0.01em; }
        .copy-btn { background: #fff; border: 1px solid var(--border); padding: 8px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; color: var(--text); cursor: pointer; transition: all 0.2s; }
        .copy-btn.copied { background: var(--ok-bg); color: var(--ok-tx); border-color: transparent; }

        .card { background: var(--card); border: 1px solid var(--border); border-radius: 24px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.04); }
        .item-photo { width: 100%; height: 400px; background: #eee; display: flex; align-items: center; justify-content: center; font-size: 64px; }
        .item-photo img { width: 100%; height: 100%; object-fit: cover; }
        .card-body { padding: 40px; }

        .badges { display: flex; gap: 10px; margin-bottom: 24px; }
        .badge { font-size: 12px; font-weight: 700; padding: 6px 12px; border-radius: 8px; text-transform: uppercase; letter-spacing: 0.02em; }
        .badge-lost { background: var(--accent-soft); color: var(--accent); }
        .badge-found { background: var(--ok-bg); color: var(--ok-tx); }
        .badge-status { background: var(--bg); color: var(--text); }

        .item-title { font-family: -apple-system, 'SF Pro Display', sans-serif; font-size: 32px; font-weight: 700; letter-spacing: -0.02em; margin-bottom: 20px; color: var(--text); }
        .item-description { font-size: 17px; color: var(--muted); line-height: 1.7; margin-bottom: 32px; }

        .meta-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 32px; padding-top: 32px; border-top: 1px solid var(--border); }
        .meta-label { font-size: 11px; font-weight: 700; text-transform: uppercase; color: var(--muted); margin-bottom: 6px; letter-spacing: 0.05em; }
        .meta-value { font-size: 16px; font-weight: 600; color: var(--text); }

        .not-found { text-align: center; padding: 60px 20px; background: var(--card); border-radius: 20px; border: 1px solid var(--border); }
        .alert-success { background: var(--ok-bg); color: var(--ok-tx); border-radius: 12px; padding: 12px 16px; font-size: 14px; margin-bottom: 24px; text-align: center; font-weight: 500; }

        @media (max-width: 600px) { .item-photo { height: 250px; } .card-body { padding: 24px; } .item-title { font-size: 24px; } .search-row { flex-direction: column; } }
    </style>
</head>
<body>
<nav>
    <a href="<?= url("/") ?>" class="nav-brand">lost & found</a>
    <div class="nav-links">
        <?php if ($user): ?>
            <a href="<?= url("/user/reports") ?>">Laporan Saya</a>
            <a href="<?= url("/report/create") ?>" class="btn-nav-accent">+ Laporan</a>
            <a href="<?= url("/auth/logout") ?>">Keluar</a>
        <?php else: ?>
            <a href="<?= url("/auth/login") ?>">Masuk</a>
            <a href="<?= url("/auth/register") ?>" class="btn-nav-accent">Daftar</a>
        <?php endif; ?>
    </div>
</nav>
<div class="container">
    <a href="<?= url("/") ?>" class="back-btn">← Beranda</a>
    <?php if ($flash): ?><div class="alert-success"><?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
    <div class="search-card">
        <div class="search-label">Cek Status Laporan</div>
        <form class="search-row" action="<?= url("/report/search") ?>" method="GET">
            <input class="search-input" type="text" name="q" placeholder="RPT-XXXX-XXXX" value="<?= isset($item) ? htmlspecialchars($item['report_number'], ENT_QUOTES, 'UTF-8') : '' ?>" autocomplete="off">
            <button type="submit" class="search-btn">Lacak Laporan</button>
        </form>
    </div>
    <?php if (isset($notFound) && $notFound): ?>
        <div class="not-found"><span style="font-size: 48px; display: block; margin-bottom: 16px;">🔍</span><h3 style="font-size: 20px; margin-bottom: 8px;">Laporan tidak ditemukan</h3><p style="color: var(--muted);">Pastikan nomor laporan yang Anda masukkan sudah benar.</p></div>
    <?php elseif (isset($item)): ?>
        <div class="report-number-banner">
            <div><div style="font-size: 12px; font-weight: 600; color: var(--muted); margin-bottom: 2px;">Nomor Laporan</div><div class="report-number-value"><?= htmlspecialchars($item['report_number'], ENT_QUOTES, 'UTF-8') ?></div></div>
            <button class="copy-btn" id="copy-btn" onclick="copyNumber('<?= htmlspecialchars($item['report_number'], ENT_QUOTES, 'UTF-8') ?>')">Salin Nomor</button>
        </div>
        <div class="card">
            <div class="item-photo">
                <?php if (!empty($item['photo'])): ?>
                    <img src="/web-lost-n-found/public<?= htmlspecialchars($item['photo'], ENT_QUOTES, 'UTF-8') ?>" alt="Foto Barang">
                <?php else: ?>📦<?php endif; ?>
            </div>
            <div class="card-body">
                <div class="badges">
                    <span class="badge <?= $item['type'] === 'lost' ? 'badge-lost' : 'badge-claims' ?>"><?= $item['type'] === 'lost' ? 'Barang Hilang' : 'Barang Ditemukan' ?></span>
                    <span class="badge badge-status"><?= ucfirst($item['status']) ?></span>
                    <span class="badge" style="background: var(--bg); color: var(--muted); border: 1px solid var(--border);"><?= htmlspecialchars($item['category_name'], ENT_QUOTES, 'UTF-8') ?></span>
                </div>
                <h1 class="item-title"><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p class="item-description"><?= nl2br(htmlspecialchars($item['description'], ENT_QUOTES, 'UTF-8')) ?></p>
                <div class="meta-grid">
                    <div><div class="meta-label">Waktu Kejadian</div><div class="meta-value"><?= date('d F Y', strtotime($item['incident_date'])) ?></div></div>
                    <div><div class="meta-label">Dilaporkan Oleh</div><div class="meta-value"><?= htmlspecialchars($item['reporter_name'] ?? 'Anonim', ENT_QUOTES, 'UTF-8') ?></div></div>
                    <?php if (!empty($item['location_name'])): ?>
                        <div><div class="meta-label">Stasiun</div><div class="meta-value"><?= htmlspecialchars($item['location_name'], ENT_QUOTES, 'UTF-8') ?><br><span style="font-size: 12px; font-weight: 400; color: var(--muted);"><?= htmlspecialchars($item['location_line'] ?? '', ENT_QUOTES, 'UTF-8') ?></span></div></div>
                    <?php endif; ?>
                    <div><div class="meta-label">Tanggal Laporan</div><div class="meta-value"><?= date('d F Y', strtotime($item['created_at'])) ?></div></div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>
<script>
    function copyNumber(text) {
        navigator.clipboard.writeText(text).then(() => {
            const btn = document.getElementById('copy-btn');
            btn.textContent = '✓ Tersalin';
            btn.classList.add('copied');
            setTimeout(() => { btn.textContent = 'Salin Nomor'; btn.classList.remove('copied'); }, 2000);
        });
    }
</script>
</body>
</html>