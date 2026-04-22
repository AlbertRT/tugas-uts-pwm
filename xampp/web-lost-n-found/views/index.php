<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$user  = $_SESSION['user'] ?? null;
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

function statusBadge(string $status): string {
    return match($status) {
        'open'    => '<span class="badge badge-open">Open</span>',
        'claimed' => '<span class="badge badge-claimed">Claimed</span>',
        'closed'  => '<span class="badge badge-closed">Closed</span>',
        'expired' => '<span class="badge badge-expired">Expired</span>',
        default   => '<span class="badge">' . htmlspecialchars($status) . '</span>',
    };
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost & Found</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; -webkit-font-smoothing: antialiased; }
        :root {
            --bg: #f9f8f6;
            --card: #ffffff;
            --border: rgba(0,0,0,0.06);
            --text: #1a1916;
            --muted: #7a776f;
            --accent: #d4500a;
            --accent-soft: rgba(212, 80, 10, 0.08);
            --accent-h: #b84008;
            --radius: 12px;
        }
        body { min-height: 100vh; background: var(--bg); font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", "SF Pro Display", sans-serif; color: var(--text); line-height: 1.5; }

        nav {
            background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); border-bottom: 1px solid var(--border);
            padding: 0 5%; height: 72px; display: flex; align-items: center; justify-content: space-between;
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
        }
        .nav-brand {
            font-family: -apple-system, 'SF Pro Display', sans-serif; font-size: 19px; font-weight: 700; letter-spacing: -0.03em;
            color: var(--text); text-decoration: none; display: flex; align-items: center; gap: 10px;
        }
        .nav-brand::before { content: ''; width: 10px; height: 10px; background: var(--accent); border-radius: 50%; }
        .nav-links { display: flex; align-items: center; gap: 8px; }
        .nav-links a { font-size: 14px; font-weight: 500; color: var(--muted); text-decoration: none; padding: 8px 16px; border-radius: var(--radius); transition: all 0.2s; }
        .nav-links a:hover { background: var(--accent-soft); color: var(--text); }
        .btn-nav-accent { background: var(--text) !important; color: #fff !important; font-weight: 600 !important; }

        .nav-acc { display: flex; align-items: center; gap: 8px; }
        .nav-acc a { font-size: 14px; font-weight: 500; color: var(--muted); text-decoration: none; padding: 8px 16px; border-radius: var(--radius); transition: all 0.2s; }

        .container { max-width: 1100px; margin: 0 auto; padding: 120px 24px 60px; }

        .alert { border-radius: 12px; padding: 12px 20px; font-size: 14px; margin-bottom: 32px; border: 1px solid transparent; }
        .alert-success { background: #edfaf3; border-color: #a3dfc0; color: #1a6b42; }
        .alert-error { background: #fff1ee; border-color: #f4c4b4; color: #9b2c0a; }

        .hero { text-align: center; padding: 40px 0 80px; position: relative; }
        .hero-label {
            display: inline-block; background: var(--accent-soft); padding: 6px 14px; border-radius: 100px;
            font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--accent); margin-bottom: 24px;
        }
        .hero h1 { font-family: -apple-system, 'SF Pro Display', sans-serif; font-size: clamp(32px, 5vw, 56px); font-weight: 600; line-height: 1.15; letter-spacing: -0.02em; margin-bottom: 24px; overflow: visible; padding-bottom: 4px; }
        .hero p { font-size: 18px; color: var(--muted); max-width: 500px; margin: 0 auto 40px; }
        .hero-actions { display: flex; gap: 16px; justify-content: center; }
        .hero-actions a {
            display: inline-flex; align-items: center; height: 54px; padding: 0 32px; border-radius: 14px;
            font-size: 15px; font-weight: 600; text-decoration: none; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .btn-primary { background: var(--accent); color: #fff; box-shadow: 0 10px 20px rgba(212, 80, 10, 0.2); }
        .btn-primary:hover { background: var(--accent-h); transform: translateY(-2px); }
        .btn-secondary { background: transparent; color: var(--text); border: 1px solid var(--border); }
        .btn-secondary:hover { background: #fff; border-color: var(--text); }

        .section-header { display: flex; align-items: center; justify-content: space-between; margin: 48px 0 32px; }
        .section-title { font-family: -apple-system, 'SF Pro Display', sans-serif; font-size: 24px; font-weight: 700; letter-spacing: -0.02em; }
        .section-link { font-size: 14px; color: var(--accent); text-decoration: none; font-weight: 600; }

        .report-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 24px; }
        .report-card { background: var(--card); border: 1px solid var(--border); border-radius: 20px; overflow: hidden; transition: all 0.3s ease; text-decoration: none; color: inherit; display: flex; flex-direction: column; }
        .report-card:hover { transform: translateY(-6px); box-shadow: 0 20px 40px rgba(0,0,0,0.04); }
        .report-card-img { width: 100%; height: 180px; background: #eee; display: flex; align-items: center; justify-content: center; font-size: 40px; }
        .report-card-img img { width: 100%; height: 100%; object-fit: cover; }
        .report-card-body { padding: 20px; flex-grow: 1; display: flex; flex-direction: column; }
        .report-card-title { font-weight: 700; font-size: 16px; margin-bottom: 12px; }
        .report-card-meta { display: flex; flex-wrap: wrap; gap: 8px; font-size: 12px; color: var(--muted); margin-bottom: 16px; }

        .badge { display: inline-flex; align-items: center; font-size: 10px; font-weight: 700; padding: 4px 10px; border-radius: 6px; text-transform: uppercase; }
        .badge-lost { background: #fff1ee; color: var(--accent); }
        .badge-found { background: #edfaf3; color: #1a6b42; }
        .badge-open { background: #e8f4fd; color: #1a6fa8; }

        .claim-btn { display: flex; align-items: center; justify-content: center; height: 40px; background: var(--text); color: #fff; border-radius: 10px; font-size: 13px; font-weight: 600; text-decoration: none; margin-top: auto; }

        .bg-blur { position: absolute; width: 300px; height: 300px; background: var(--accent); filter: blur(120px); opacity: 0.05; z-index: -1; top: 10%; left: 5%; }
    </style>
</head>
<body>
<div class="bg-blur"></div>
<nav>
    <div style="display: flex; align-items: center; gap: 16px;">
        <a href="<?= url("/") ?>" class="nav-brand">lost & found</a>
        <?php if ($user): ?>
            <span style="font-size: 15px; font-weight: 500; color: var(--text); opacity: 0.8;">
                Halo, <?= htmlspecialchars($user['username'], ENT_QUOTES, 'UTF-8') ?>
            </span>
        <?php endif; ?>
    </div>

    <div class="nav-links">
        <?php if ($user): ?>
            <a href="<?= url("/user/reports") ?>">Laporan Saya</a>
            <a href="<?= url("/report/create") ?>" class="btn-nav-accent">+ Laporan</a>
            <?php if($user["role"] === "admin"): ?>
                <a href="<?= url("/dashboard") ?>">Dashboard</a>
            <?php endif; ?>
            <a href="<?= url("/auth/logout") ?>">Keluar</a>
        <?php else: ?>
            <a href="<?= url("/auth/login") ?>">Masuk</a>
            <a href="<?= url("/auth/register") ?>" class="btn-nav-accent">Daftar</a>
        <?php endif; ?>
    </div>
</nav>
<div class="container">
    <?php if ($flash): ?><div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div><?php endif; ?>
    <div class="hero">
        <div class="hero-label">Community Driven</div>
        <h1>Temukan yang hilang,<br>kembalikan yang ditemukan.</h1>
        <p>Platform terpercaya untuk saling membantu mengembalikan barang yang tertinggal.</p>
        <div class="hero-actions">
            <a href="<?= url("/report/create") ?>" class="btn-primary">+ Buat Laporan</a>
            <a href="<?= url("/user/reports") ?>" class="btn-secondary">Laporan Saya</a>
        </div>
    </div>
    <div class="section-header">
        <h2 class="section-title">Laporan Terbaru</h2>
        <a href="<?= url("/report/search") ?>" class="section-link">Semua Laporan →</a>
    </div>
    <?php if (empty($recentItems)): ?>
        <div style="text-align:center; padding:60px; background:#fff; border-radius:24px; border:1px solid var(--border); color:var(--muted);"> Belum ada laporan terbaru. </div>
    <?php else: ?>
        <div class="report-grid">
            <?php foreach ($recentItems as $item): ?>
                <div class="report-card">
                    <div class="report-card-img"><?php if (!empty($item['photo'])): ?><img src="/web-lost-n-found/public<?= htmlspecialchars($item['photo']) ?>" alt="Foto"><?php else: ?>📦<?php endif; ?></div>
                    <div class="report-card-body">
                        <div class="report-card-title"><?= htmlspecialchars($item['title']) ?></div>
                        <div class="report-card-meta">
                            <?= $item['type'] === 'lost' ? '<span class="badge badge-lost">Hilang</span>' : '<span class="badge badge-claims">Temu</span>' ?>
                            <?= statusBadge($item['status']) ?>
                            <span>📅 <?= date('d M Y', strtotime($item['incident_date'])) ?></span>
                        </div>
                        <?php if ($item['user_id'] != $user['id']): ?>
                            <?php if ($item['type'] === 'lost' && $item['status'] === 'open'): ?>
                                <a href="<?= url("/claim/" . $item['report_number']) ?>" class="claim-btn">🙋 Saya Menemukannya</a>
                            <?php endif; ?>
                        <?php endif ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>