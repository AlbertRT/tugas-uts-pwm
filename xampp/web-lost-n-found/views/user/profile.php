<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil — Lost & Found</title>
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
        .nav-links a:hover, .nav-links a.active { background: var(--accent-soft); color: var(--text); }
        .btn-nav-accent { background: var(--text) !important; color: #fff !important; font-weight: 600 !important; }

        .container { max-width: 800px; margin: 0 auto; padding: 120px 24px 60px; }

        .alert { border-radius: 12px; padding: 12px 16px; font-size: 14px; margin-bottom: 24px; text-align: center; }
        .alert-success { background: var(--ok-bg); color: var(--ok-tx); }

        .profile-card {
            background: var(--card); border: 1px solid var(--border); border-radius: 24px; padding: 32px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02); margin-bottom: 24px;
            display: flex; align-items: center; gap: 24px;
        }
        .avatar {
            width: 80px; height: 80px; border-radius: 50%; background: var(--text); color: #fff;
            display: flex; align-items: center; justify-content: center; font-size: 32px; font-weight: 700;
        }
        .profile-info { flex: 1; }
        .profile-name { font-family: -apple-system, 'SF Pro Display', sans-serif; font-size: 24px; font-weight: 700; letter-spacing: -0.01em; }
        .profile-email { font-size: 15px; color: var(--muted); margin-bottom: 8px; }
        .profile-role { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 4px 10px; border-radius: 6px; background: var(--accent-soft); color: var(--accent); }

        .btn-logout { font-size: 14px; font-weight: 600; color: #ff3b30; text-decoration: none; padding: 10px 16px; border: 1px solid rgba(255, 59, 48, 0.1); border-radius: 12px; transition: all 0.2s; }
        .btn-logout:hover { background: rgba(255, 59, 48, 0.05); }

        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 32px; }
        .stat-card { background: #fff; border: 1px solid var(--border); border-radius: 20px; padding: 20px; text-align: center; }
        .stat-value { font-family: -apple-system, 'SF Pro Display', sans-serif; font-size: 28px; font-weight: 700; color: var(--text); }
        .stat-label { font-size: 12px; color: var(--muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.03em; }

        .quick-links { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 40px; }
        .quick-link { background: #fff; border: 1px solid var(--border); border-radius: 20px; padding: 24px; text-decoration: none; color: var(--text); display: flex; align-items: center; gap: 16px; transition: all 0.2s; }
        .quick-link:hover { border-color: var(--text); transform: translateY(-2px); }
        .quick-link-icon { font-size: 28px; }
        .quick-link-title { font-weight: 700; font-size: 16px; margin-bottom: 2px; }
        .quick-link-desc { font-size: 13px; color: var(--muted); }

        .section-title { font-family: -apple-system, 'SF Pro Display', sans-serif; font-size: 20px; font-weight: 700; margin-bottom: 20px; padding-left: 8px; }
        .report-list { display: flex; flex-direction: column; gap: 12px; }
        .report-row { background: #fff; border: 1px solid var(--border); border-radius: 16px; padding: 16px 20px; display: flex; align-items: center; gap: 16px; text-decoration: none; color: inherit; transition: all 0.2s; }
        .report-row:hover { border-color: var(--accent); }
        .report-row-info { flex: 1; }
        .report-row-title { font-weight: 700; font-size: 15px; margin-bottom: 4px; }
        .report-row-meta { display: flex; gap: 10px; align-items: center; font-size: 12px; color: var(--muted); }

        .badge { font-size: 10px; font-weight: 700; padding: 3px 8px; border-radius: 5px; text-transform: uppercase; }
        .badge-open { background: #e8f4fd; color: #1a6fa8; }
        .badge-claimed { background: #fef3e2; color: #a06000; }
        .badge-closed { background: var(--ok-bg); color: var(--ok-tx); }
        .badge-lost { background: var(--accent-soft); color: var(--accent); }
        .badge-found { background: var(--ok-bg); color: var(--ok-tx); }

        .btn-close-item { background: var(--text); color: #fff; border: none; padding: 8px 14px; border-radius: 10px; font-size: 11px; font-weight: 600; cursor: pointer; }

        @media (max-width: 600px) { .stats-grid { grid-template-columns: 1fr 1fr; } .quick-links { grid-template-columns: 1fr; } .profile-card { flex-direction: column; text-align: center; } }
    </style>
</head>
<body>
<nav>
    <a href="<?= url("/") ?>" class="nav-brand">lost & found</a>
    <div class="nav-links">
        <a href="<?= url("/user/reports") ?>">Laporan Saya</a>
        <a href="<?= url("/user/profile") ?>" class="active">Profil</a>
        <a href="<?= url("/report/create") ?>" class="btn-nav-accent">+ Laporan</a>
    </div>
</nav>
<div class="container">
    <?php if ($flash): ?><div class="alert alert-<?= $flash['type'] ?>"><?= htmlspecialchars($flash['message']) ?></div><?php endif; ?>
    <div class="profile-card">
        <div class="avatar"><?= strtoupper(mb_substr($user['username'], 0, 1)) ?></div>
        <div class="profile-info">
            <h1 class="profile-name"><?= htmlspecialchars($user['username']) ?></h1>
            <p class="profile-email"><?= htmlspecialchars($user['email']) ?></p>
            <span class="profile-role"><?= $user['role'] ?></span>
        </div>
        <a href="<?= url("/auth/logout") ?>" class="btn-logout">Keluar</a>
    </div>
    <div class="stats-grid">
        <div class="stat-card"><div class="stat-value"><?= $summary['total'] ?></div><div class="stat-label">Total</div></div>
        <div class="stat-card"><div class="stat-value" style="color: #007aff;"><?= $summary['open'] ?></div><div class="stat-label">Open</div></div>
        <div class="stat-card"><div class="stat-value" style="color: #ff9500;"><?= $summary['claimed'] ?></div><div class="stat-label">Klaim</div></div>
        <div class="stat-card"><div class="stat-value" style="color: #34c759;"><?= $summary['closed'] ?></div><div class="stat-label">Selesai</div></div>
    </div>
    <div class="quick-links">
        <a href="<?= url("/user/reports") ?>" class="quick-link"><span class="quick-link-icon">📋</span><div><p class="quick-link-title">Laporan Saya</p><p class="quick-link-desc">Kelola history laporan</p></div></a>
        <a href="<?= url("/report/create") ?>" class="quick-link"><span class="quick-link-icon">✍️</span><div><p class="quick-link-title">Buat Laporan</p><p class="quick-link-desc">Input barang baru</p></div></a>
    </div>
    <?php if (!empty($reports)): ?>
        <h2 class="section-title">Aktivitas Terakhir</h2>
        <div class="report-list">
            <?php foreach (array_slice($reports, 0, 5) as $r): ?>
                <div class="report-row">
                    <div class="report-row-info">
                        <p class="report-row-title"><?= htmlspecialchars($r['title']) ?></p>
                        <div class="report-row-meta">
                            <span class="badge <?= $r['type'] === 'lost' ? 'badge-lost' : 'badge-claims' ?>"><?= $r['type'] ?></span>
                            <span>📅 <?= date('d M Y', strtotime($r['created_at'])) ?></span>
                        </div>
                    </div>
                    <?php if ($r['status'] === 'claimed'): ?>
                        <form action="/user/reports/<?= $r['id'] ?>/close" method="POST"><button type="submit" class="btn-close-item">Selesaikan</button></form>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>