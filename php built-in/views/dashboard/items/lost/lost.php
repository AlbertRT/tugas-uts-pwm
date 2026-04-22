<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$username = $_SESSION['user']['username'] ?? 'Admin';

function statusBadge(string $status): string {
    return match($status) {
        'open'    => '<span class="badge badge-open">Open</span>',
        'claimed' => '<span class="badge badge-claimed">Claimed</span>',
        'closed'  => '<span class="badge badge-closed">Closed</span>',
        default   => '<span class="badge">' . htmlspecialchars($status) . '</span>',
    };
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost Items — iFound Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700&family=Mulish:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg:#fff7f0; --card:#ffffff; --border:#e2dfd8;
            --text:#1a1916; --muted:#7a776f;
            --accent:#d4500a; --accent-h:#b84008;
            --sidebar-w:220px;
            --ok-bg:#edfaf3; --ok-br:#a3dfc0; --ok-tx:#1a6b42;
            --error-bg:#fff1ee; --error-br:#f4c4b4; --error-tx:#9b2c0a;
        }
        body { display:flex; min-height:100vh; font-family:'Mulish',sans-serif; color:var(--text); background:var(--bg); }
        .sidebar {
            width:var(--sidebar-w); min-height:100vh; background:var(--accent);
            color:#fff; padding:24px 16px; position:fixed; top:0; left:0;
            display:flex; flex-direction:column; z-index:100;
        }
        .sidebar-brand { font-family:'Syne',sans-serif; font-size:20px; font-weight:700; text-align:center; margin-bottom:32px; }
        .sidebar-label { font-size:10px; font-weight:600; letter-spacing:.14em; text-transform:uppercase; color:rgba(255,255,255,.5); padding:0 10px; margin-bottom:8px; margin-top:16px; }
        .sidebar a { display:flex; align-items:center; gap:10px; color:rgba(255,255,255,.85); text-decoration:none; padding:9px 12px; border-radius:8px; margin-bottom:4px; font-size:14px; font-weight:500; transition:background .15s; }
        .sidebar a:hover, .sidebar a.active { background:rgba(255,255,255,.18); color:#fff; }
        .sidebar-bottom { margin-top:auto; }
        .sidebar a.logout { color:rgba(255,255,255,.6); }
        .main { margin-left:var(--sidebar-w); flex:1; }
        .topbar { background:var(--card); border-bottom:1px solid var(--border); padding:0 32px; height:56px; display:flex; align-items:center; justify-content:space-between; position:sticky; top:0; z-index:50; }
        .topbar-title { font-family:'Syne',sans-serif; font-size:15px; font-weight:700; }
        .topbar-user { font-size:13px; color:var(--muted); }
        .topbar-user span { color:var(--accent); font-weight:600; }
        .content { padding:32px; }
        .page-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:24px; }
        .page-title { font-family:'Syne',sans-serif; font-size:22px; font-weight:700; }
        .count-label { font-size:13px; color:var(--muted); }
        .table-wrap { background:var(--card); border:1px solid var(--border); border-radius:12px; overflow:hidden; }
        table { width:100%; border-collapse:collapse; font-size:13px; }
        th { background:var(--bg); padding:10px 16px; text-align:left; font-family:'Syne',sans-serif; font-size:11px; font-weight:600; letter-spacing:.08em; text-transform:uppercase; color:var(--muted); border-bottom:1px solid var(--border); }
        td { padding:12px 16px; border-bottom:1px solid var(--border); vertical-align:middle; }
        tr:last-child td { border-bottom:none; }
        tr:hover td { background:#faf9f7; }
        .badge { display:inline-flex; align-items:center; font-size:11px; font-weight:600; font-family:'Syne',sans-serif; padding:2px 8px; border-radius:4px; }
        .badge-open    { background:#e8f4fd; color:#1a6fa8; }
        .badge-claimed { background:#fef3e2; color:#a06000; }
        .badge-closed  { background:var(--ok-bg); color:var(--ok-tx); }
        .badge-lost    { background:var(--error-bg); color:var(--accent); }
        .rn { font-family:monospace; font-size:11px; color:var(--accent); }
        .btn-del {
            height:28px; padding:0 10px;
            background:var(--error-bg); border:1px solid var(--error-br);
            border-radius:5px; color:var(--error-tx);
            font-size:11px; font-weight:600; cursor:pointer;
            transition:background .15s;
        }
        .btn-del:hover { background:#fde0d8; }
        .empty-row td { text-align:center; color:var(--muted); padding:32px; }
    </style>
</head>
<body>
<div class="sidebar">
    <div class="sidebar-brand">iFound</div>
    <div class="sidebar-label">Menu</div>
    <a href="/dashboard">🏠 Dashboard</a>
    <a href="/dashboard/items/lost" class="active">🔍 Lost Items</a>
    <a href="/dashboard/items/claims">📋 Claims</a>
    <a href="/dashboard/users">👥 Users</a>
    <div class="sidebar-bottom">
        <div class="sidebar-label">Akun</div>
        <a href="/">🌐 Ke Halaman Utama</a>
        <a href="/auth/logout" class="logout">⏻ Logout</a>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <div class="topbar-title">Lost Items</div>
        <div class="topbar-user">Hi, <span><?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?></span></div>
    </div>
    <div class="content">
        <div class="page-header">
            <div>
                <h1 class="page-title">Lost Items</h1>
                <p class="count-label"><?= count($items) ?> laporan barang hilang</p>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Nomor</th>
                        <th>Judul</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Pelapor</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($items)): ?>
                        <tr class="empty-row"><td colspan="8">Belum ada laporan barang hilang</td></tr>
                    <?php else: ?>
                        <?php foreach ($items as $item): ?>
                            <tr>
                                <td><span class="rn"><?= htmlspecialchars($item['report_number'] ?? '-', ENT_QUOTES, 'UTF-8') ?></span></td>
                                <td><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($item['category_name'], ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($item['location_name'] ?? '-', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= htmlspecialchars($item['reporter_name'] ?? 'Anonim', ENT_QUOTES, 'UTF-8') ?></td>
                                <td><?= statusBadge($item['status']) ?></td>
                                <td><?= date('d M Y', strtotime($item['created_at'])) ?></td>
                                <td>
                                    <form action="/dashboard/items/<?= $item['id'] ?>/delete" method="POST"
                                          onsubmit="return confirm('Hapus laporan ini?')">
                                        <button type="submit" class="btn-del">🗑 Hapus</button>
                                    </form>
                                </td>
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