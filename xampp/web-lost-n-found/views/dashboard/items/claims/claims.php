<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$username = $_SESSION['user']['username'] ?? 'Admin';

function claimStatusBadge(string $status): string {
    return match($status) {
        'pending'  => '<span class="badge badge-pending">Pending</span>',
        'approved' => '<span class="badge badge-approved">Approved</span>',
        'rejected' => '<span class="badge badge-rejected">Rejected</span>',
        default    => '<span class="badge">' . htmlspecialchars($status) . '</span>',
    };
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Claims — iFound Admin</title>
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
        .sidebar { width:var(--sidebar-w); min-height:100vh; background:var(--accent); color:#fff; padding:24px 16px; position:fixed; top:0; left:0; display:flex; flex-direction:column; z-index:100; }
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
        .badge-pending  { background:#fef3e2; color:#a06000; }
        .badge-approved { background:var(--ok-bg); color:var(--ok-tx); }
        .badge-rejected { background:#f1f0ee; color:var(--muted); }
        .rn { font-family:monospace; font-size:11px; color:var(--accent); }
        .proof-img { width:40px; height:40px; border-radius:6px; object-fit:cover; border:1px solid var(--border); }
        .claimer-cell { display:flex; flex-direction:column; gap:2px; }
        .claimer-name { font-weight:500; font-size:13px; }
        .claimer-contact { font-size:11px; color:var(--muted); }
        .empty-row td { text-align:center; color:var(--muted); padding:32px; }
        .proof-desc { max-width:200px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; color:var(--muted); font-size:12px; }
    </style>
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">iFound</div>

    <div class="sidebar-label">Menu</div>
    <a href="<?= url("/dashboard") ?>">🏠 Dashboard</a>
    <a href="<?= url("/dashboard/items/lost") ?>">🔍 Lost Items</a>
    <a href="<?= url("/dashboard/items/claims") ?> " class="active">📋 Claims</a>
    <a href="<?= url("/dashboard/users") ?>">👥 Users</a>

    <div class="sidebar-bottom">
        <div class="sidebar-label">Akun</div>
        <a href="<?= url("/") ?>" >🌐 Ke Halaman Utama</a>
        <a href="<?= url("/auth/logout") ?>" class="logout">⏻ Logout</a>
    </div>
</div>

<div class="main">
    <div class="topbar">
        <div class="topbar-title">Claims</div>
        <div class="topbar-user">Hi, <span><?= htmlspecialchars($username, ENT_QUOTES, 'UTF-8') ?></span></div>
    </div>
    <div class="content">
        <div class="page-header">
            <div>
                <h1 class="page-title">Claimed Items</h1>
                <p class="count-label"><?= count($claims) ?> klaim ditemukan</p>
            </div>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Laporan</th>
                        <th>Pengklaim</th>
                        <th>Bukti</th>
                        <th>Status</th>
                        <th>Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($claims)): ?>
                        <tr class="empty-row"><td colspan="5">Belum ada klaim</td></tr>
                    <?php else: ?>
                        <?php foreach ($claims as $c): ?>
                            <tr>
                                <td>
                                    <span class="rn"><?= htmlspecialchars($c['report_number'] ?? '-', ENT_QUOTES, 'UTF-8') ?></span>
                                    <br>
                                    <span style="font-size:12px"><?= htmlspecialchars($c['item_title'], ENT_QUOTES, 'UTF-8') ?></span>
                                </td>
                                <td>
                                    <div class="claimer-cell">
                                        <span class="claimer-name">
                                            <?= htmlspecialchars(
                                                $c['claimer_username'] ?? $c['claimer_name'] ?? 'Anonim',
                                                ENT_QUOTES, 'UTF-8'
                                            ) ?>
                                        </span>
                                        <?php if (!empty($c['claimer_email'])): ?>
                                            <span class="claimer-contact">✉ <?= htmlspecialchars($c['claimer_email'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <?php endif; ?>
                                        <?php if (!empty($c['claimer_phone'])): ?>
                                            <span class="claimer-contact">📱 <?= htmlspecialchars($c['claimer_phone'], ENT_QUOTES, 'UTF-8') ?></span>
                                        <?php endif; ?>
                                    </div>
                                </td>
                                <td>
                                    <div style="display:flex;align-items:center;gap:8px">
                                        <?php if (!empty($c['proof_image'])): ?>
                                            <img src="/web-lost-n-found/public<?= htmlspecialchars($c['proof_image'], ENT_QUOTES, 'UTF-8') ?>"
                                                 class="proof-img" alt="Bukti">
                                        <?php endif; ?>
                                        <span class="proof-desc">
                                            <?= htmlspecialchars($c['proof_description'], ENT_QUOTES, 'UTF-8') ?>
                                        </span>
                                    </div>
                                </td>
                                <td><?= claimStatusBadge($c['status']) ?></td>
                                <td><?= date('d M Y', strtotime($c['created_at'])) ?></td>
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