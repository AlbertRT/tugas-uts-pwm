<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
function statusBadge(string $status): string {
    return match($status) {
        'open' => '<span class="badge badge-open">Open</span>',
        'claimed' => '<span class="badge badge-claimed">Claimed</span>',
        'closed' => '<span class="badge badge-closed">Closed</span>',
        default => '<span class="badge">' . htmlspecialchars($status) . '</span>',
    };
}
function claimStatusBadge(string $status): string {
    return match($status) {
        'pending' => '<span class="badge badge-pending">Menunggu</span>',
        'approved' => '<span class="badge badge-closed">Disetujui</span>',
        default => '<span class="badge">' . htmlspecialchars($status) . '</span>',
    };
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Saya — Lost & Found</title>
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
        }
        body { min-height: 100vh; background: var(--bg); font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", sans-serif; color: var(--text); line-height: 1.5; }
        nav {
            background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(12px); border-bottom: 1px solid var(--border);
            padding: 0 5%; height: 72px; display: flex; align-items: center; justify-content: space-between;
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
        }
        .nav-brand { font-family: -apple-system, 'SF Pro Display', sans-serif; font-size: 19px; font-weight: 700; letter-spacing: -0.03em; color: var(--text); text-decoration: none; display: flex; align-items: center; gap: 10px; }
        .nav-brand::before { content: ''; width: 8px; height: 8px; background: var(--accent); border-radius: 50%; }
        .container { max-width: 800px; margin: 0 auto; padding: 120px 24px 60px; }
        .page-header { display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 32px; }
        .page-title { font-family: -apple-system, 'SF Pro Display', sans-serif; font-size: 32px; font-weight: 700; letter-spacing: -0.02em; }
        .btn-new { background: var(--text); color: #fff; text-decoration: none; padding: 12px 20px; border-radius: 12px; font-size: 14px; font-weight: 600; transition: all 0.2s; }
        .btn-new:hover { opacity: 0.9; transform: translateY(-1px); }
        .report-card { background: #fff; border: 1px solid var(--border); border-radius: 20px; margin-bottom: 20px; overflow: hidden; box-shadow: 0 4px 20px rgba(0,0,0,0.02); }
        .report-card-header { padding: 24px; display: flex; justify-content: space-between; align-items: flex-start; }
        .report-title { font-weight: 700; font-size: 18px; margin-bottom: 8px; }
        .report-meta { display: flex; flex-wrap: wrap; gap: 10px; font-size: 12px; color: var(--muted); }
        .badge { font-size: 10px; font-weight: 700; padding: 4px 10px; border-radius: 6px; text-transform: uppercase; }
        .badge-open { background: #e8f4fd; color: #1a6fa8; }
        .badge-claimed { background: #fef3e2; color: #a06000; }
        .badge-closed { background: #edfaf3; color: #1a6b42; }
        .badge-lost { background: var(--accent-soft); color: var(--accent); }
        .badge-found { background: #edfaf3; color: #1a6b42; }
        .badge-pending { background: #fef3e2; color: #a06000; }
        .btn-delete { background: none; border: none; color: #ff3b30; font-weight: 600; font-size: 13px; cursor: pointer; }
        .claims-section { background: var(--bg); padding: 20px 24px; border-top: 1px solid var(--border); }
        .claims-title { font-size: 12px; font-weight: 700; color: var(--muted); text-transform: uppercase; margin-bottom: 16px; }
        .claim-row { background: #fff; border: 1px solid var(--border); border-radius: 14px; padding: 16px; display: flex; align-items: center; gap: 16px; margin-bottom: 12px; }
        .claim-row:last-child { margin-bottom: 0; }
        .claim-info { flex: 1; }
        .claim-name { font-weight: 700; font-size: 14px; margin-bottom: 4px; }
        .claim-desc { font-size: 13px; color: var(--muted); }
        .claim-actions { display: flex; gap: 8px; }
        .btn-approve { background: var(--text); color: #fff; border: none; padding: 8px 16px; border-radius: 10px; font-size: 12px; font-weight: 600; cursor: pointer; }
        .claim-proof-img { width: 44px; height: 44px; border-radius: 8px; object-fit: cover; }
    </style>
</head>
<body>
<nav><a href="/" class="nav-brand">lost & found</a></nav>
<div class="container">
    <div class="page-header">
        <div><h1 class="page-title">Laporan Saya</h1><p style="color: var(--muted); font-size: 14px;">Total <?= count($reports) ?> laporan</p></div>
        <a href="/report/create" class="btn-new">+ Laporan Baru</a>
    </div>
    <?php if (empty($reports)): ?>
        <div style="text-align: center; padding: 80px 20px; background: #fff; border-radius: 24px; border: 1px solid var(--border);">
            <p style="color: var(--muted);">Belum ada laporan yang dibuat.</p>
        </div>
    <?php else: ?>
        <?php foreach ($reports as $r): ?>
            <div class="report-card">
                <div class="report-card-header">
                    <div class="report-info">
                        <h2 class="report-title"><?= htmlspecialchars($r['title']) ?></h2>
                        <div class="report-meta">
                            <span class="badge <?= $r['type'] === 'lost' ? 'badge-lost' : 'badge-claims' ?>"><?= $r['type'] ?></span>
                            <?= statusBadge($r['status']) ?>
                            <span>📅 <?= date('d M Y', strtotime($r['created_at'])) ?></span>
                            <span style="color: var(--accent); font-weight: 700;"><?= $r['report_number'] ?></span>
                        </div>
                    </div>
                    <?php if ($r['status'] !== 'closed'): ?>
                        <form action="/user/reports/<?= $r['id'] ?>/delete" method="POST" onsubmit="return confirm('Hapus laporan?')"><button type="submit" class="btn-delete">Hapus</button></form>
                    <?php endif; ?>
                </div>
                <?php $claims = $claimsMap[$r['id']] ?? []; if (!empty($claims)): ?>
                    <div class="claims-section">
                        <p class="claims-title"><?= count($claims) ?> Klaim Masuk</p>
                        <?php foreach ($claims as $claim): ?>
                            <div class="claim-row">
                                <?php if ($claim['proof_image']): ?><img src="<?= $claim['proof_image'] ?>" class="claim-proof-img"><?php endif; ?>
                                <div class="claim-info">
                                    <p class="claim-name"><?= htmlspecialchars($claim['claimer_name'] ?? 'Anonim') ?> <?= claimStatusBadge($claim['status']) ?></p>
                                    <p class="claim-desc"><?= htmlspecialchars($claim['proof_description']) ?></p>
                                </div>
                                <?php if ($claim['status'] === 'pending'): ?>
                                    <form action="/claim/<?= $claim['id'] ?>/approve" method="POST"><button type="submit" class="btn-approve">Setujui</button></form>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>
</body>
</html>