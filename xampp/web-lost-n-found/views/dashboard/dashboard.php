<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$username = $_SESSION['user']['username'] ?? 'Admin';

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
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin — iFound</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700&family=Mulish:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg:#fff7f0; --card:#ffffff; --border:#e2dfd8;
            --text:#1a1916; --muted:#7a776f;
            --accent:#d4500a; --accent-h:#b84008;
            --sidebar:#d4500a; --sidebar-w:220px;
            --ok-bg:#edfaf3; --ok-br:#a3dfc0; --ok-tx:#1a6b42;
            --error-bg:#fff1ee; --error-br:#f4c4b4; --error-tx:#9b2c0a;
        }
        body { display:flex; min-height:100vh; font-family:'Mulish',sans-serif; color:var(--text); background:var(--bg); }

        /* Sidebar */
        .sidebar {
            width:var(--sidebar-w); min-height:100vh;
            background:var(--sidebar); color:#fff;
            padding:24px 16px; position:fixed; top:0; left:0;
            display:flex; flex-direction:column; z-index:100;
        }
        .sidebar-brand {
            font-family:'Syne',sans-serif; font-size:20px; font-weight:700;
            text-align:center; margin-bottom:32px; letter-spacing:.06em;
        }
        .sidebar-label {
            font-size:10px; font-weight:600; letter-spacing:.14em;
            text-transform:uppercase; color:rgba(255,255,255,.5);
            padding:0 10px; margin-bottom:8px; margin-top:16px;
        }
        .sidebar a {
            display:flex; align-items:center; gap:10px;
            color:rgba(255,255,255,.85); text-decoration:none;
            padding:9px 12px; border-radius:8px; margin-bottom:4px;
            font-size:14px; font-weight:500;
            transition:background .15s, color .15s;
        }
        .sidebar a:hover, .sidebar a.active {
            background:rgba(255,255,255,.18); color:#fff;
        }
        .sidebar-bottom { margin-top:auto; }
        .sidebar a.logout { color:rgba(255,255,255,.6); }
        .sidebar a.logout:hover { background:rgba(255,255,255,.1); color:#fff; }

        /* Main */
        .main { margin-left:var(--sidebar-w); flex:1; display:flex; flex-direction:column; }

        /* Topbar */
        .topbar {
            background:var(--card); border-bottom:1px solid var(--border);
            padding:0 32px; height:56px;
            display:flex; align-items:center; justify-content:space-between;
            position:sticky; top:0; z-index:50;
        }
        .topbar-title { font-family:'Syne',sans-serif; font-size:15px; font-weight:700; }
        .topbar-user { font-size:13px; color:var(--muted); }
        .topbar-user span { color:var(--accent); font-weight:600; }

        /* Content */
        .content { padding:32px; }

        /* Flash */
        .alert { border-radius:8px; padding:10px 14px; font-size:13px; margin-bottom:24px; }
        .alert-success { background:var(--ok-bg); border:1px solid var(--ok-br); color:var(--ok-tx); }
        .alert-error   { background:var(--error-bg); border:1px solid var(--error-br); color:var(--error-tx); }

        /* Stats */
        .stats-grid {
            display:grid; grid-template-columns:repeat(5, 1fr);
            gap:16px; margin-bottom:32px;
        }
        .stat-card {
            background:var(--card); border:1px solid var(--border);
            border-radius:12px; padding:20px;
            border-top:3px solid var(--accent);
        }
        .stat-value {
            font-family:'Syne',sans-serif; font-size:32px;
            font-weight:700; color:var(--accent); margin-bottom:4px;
        }
        .stat-label { font-size:13px; color:var(--muted); }

        /* Table */
        .section-header {
            display:flex; align-items:center; justify-content:space-between;
            margin-bottom:16px;
        }
        .section-title { font-family:'Syne',sans-serif; font-size:16px; font-weight:700; }
        .section-link { font-size:13px; color:var(--accent); text-decoration:none; }
        .section-link:hover { text-decoration:underline; }

        .table-wrap {
            background:var(--card); border:1px solid var(--border);
            border-radius:12px; overflow:hidden;
        }
        table { width:100%; border-collapse:collapse; font-size:13px; }
        th {
            background:var(--bg); padding:10px 16px;
            text-align:left; font-family:'Syne',sans-serif;
            font-size:11px; font-weight:600; letter-spacing:.08em;
            text-transform:uppercase; color:var(--muted);
            border-bottom:1px solid var(--border);
        }
        td { padding:12px 16px; border-bottom:1px solid var(--border); }
        tr:last-child td { border-bottom:none; }
        tr:hover td { background:#faf9f7; }

        .badge {
            display:inline-flex; align-items:center;
            font-size:11px; font-weight:600; font-family:'Syne',sans-serif;
            padding:2px 8px; border-radius:4px;
        }
        .badge-open    { background:#e8f4fd; color:#1a6fa8; }
        .badge-claimed { background:#fef3e2; color:#a06000; }
        .badge-closed  { background:var(--ok-bg); color:var(--ok-tx); }
        .badge-expired { background:#f1f0ee; color:var(--muted); }
        .badge-lost    { background:var(--error-bg); color:var(--accent); }
        .badge-found   { background:var(--ok-bg); color:var(--ok-tx); }

        .rn { font-family:monospace; font-size:11px; color:var(--accent); }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-brand">iFound</div>

    <div class="sidebar-label">Menu</div>
    <a href="<?= url("/dashboard") ?>" class="active">🏠 Dashboard</a>
    <a href="<?= url("/dashboard/items/lost") ?>">🔍 Lost Items</a>
    <a href="<?= url("/dashboard/items/claims") ?> ">📋 Claims</a>
    <a href="<?= url("/dashboard/users") ?>">👥 Users</a>

    <div class="sidebar-bottom">
        <div class="sidebar-label">Akun</div>
        <a href="<?= url("/") ?>" >🌐 Ke Halaman Utama</a>
        <a href="<?= url("/auth/logout") ?>" class="logout">⏻ Logout</a>
    </div>
</div>

<!-- Main -->
<div class="main">
    <div class="topbar">
        <div class="topbar-title">Dashboard</div>
        <div class="topbar-user">Hi, <span><?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?></span></div>
    </div>

    <div class="content">

        <?php if ($flash): ?>
            <div class="alert alert-<?= htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8') ?>">
                <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
            </div>
        <?php endif; ?>

        <!-- Stats -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-value"><?= $stats['total_reports'] ?></div>
                <div class="stat-label">Total Laporan</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color:#1a6fa8"><?= $stats['lost'] ?></div>
                <div class="stat-label">Lost Items</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color:var(--ok-tx)"><?= $stats['claims'] ?></div>
                <div class="stat-label">Found Items</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color:#a06000"><?= $stats['pending_claims'] ?></div>
                <div class="stat-label">Klaim Pending</div>
            </div>
            <div class="stat-card">
                <div class="stat-value" style="color:var(--muted)"><?= $stats['users'] ?></div>
                <div class="stat-label">Total User</div>
            </div>
        </div>

        <!-- Recent Reports -->
        <div class="section-header">
            <div class="section-title">Laporan Terbaru</div>
            <a href="<?= url("/dashboard/items/lost") ?>" class="section-link">Lihat semua →</a>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Judul</th>
                        <th>Tipe</th>
                        <th>Kategori</th>
                        <th>Pelapor</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentReports)): ?>
                        <tr><td colspan="7" style="text-align:center;color:var(--muted);padding:24px">Belum ada laporan</td></tr>
                    <?php else: ?>
                        <?php foreach ($recentReports as $r): ?>
                            <tr>
                                <td><span class="rn"><?= htmlspecialchars($r['report_number'] ?? '-', ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td><?= htmlspecialchars($r['title'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td>
                                    <?= $r['type'] === 'lost'
                                        ? '<span class="badge badge-lost">Lost</span>'
                                        : '<span class="badge badge-claims">Found</span>' ?>
                                </td>
                                <td><?= htmlspecialchars($r['category_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($r['reporter_name'] ?? 'Anonim', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= statusBadge($r['status']) ?></td>
                                <td><?= date('d M Y', strtotime($r['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>