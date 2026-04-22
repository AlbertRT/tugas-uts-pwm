<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$user = $_SESSION['user'] ?? null;
function old(string $field, array $oldInput, string $default = ''): string {
    return htmlspecialchars($oldInput[$field] ?? $default, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ajukan Klaim — Lost & Found</title>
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
            --error-bg: #fff5f2;
            --error-tx: #d4500a;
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
        .nav-links a { font-size: 14px; font-weight: 500; color: var(--muted); text-decoration: none; padding: 8px 16px; border-radius: var(--radius); transition: all 0.2s; }
        .nav-links a:hover { background: var(--accent-soft); color: var(--text); }
        .container { max-width: 680px; margin: 0 auto; padding: 120px 24px 60px; }
        .page-header { display: flex; align-items: center; gap: 16px; margin-bottom: 32px; }
        .back-btn { display: inline-flex; align-items: center; justify-content: center; width: 40px; height: 40px; border: 1px solid var(--border); border-radius: 12px; color: var(--text); text-decoration: none; transition: all 0.2s; background: #fff; }
        .back-btn:hover { border-color: var(--text); background: var(--bg); }
        .page-title { font-family: -apple-system, 'SF Pro Display', sans-serif; font-size: 24px; font-weight: 700; letter-spacing: -0.02em; }
        .item-banner { background: var(--accent-soft); border-radius: 16px; padding: 20px; margin-bottom: 32px; display: flex; align-items: center; gap: 16px; }
        .item-banner-icon { font-size: 28px; }
        .item-banner-title { font-weight: 700; font-size: 16px; margin-bottom: 4px; }
        .item-banner-meta { font-size: 13px; color: var(--muted); }
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 20px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        .section-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted); margin-bottom: 20px; display: flex; align-items: center; gap: 10px; }
        .section-label::after { content: ''; flex: 1; height: 1px; background: var(--border); }
        .alert { border-radius: 12px; padding: 12px 16px; font-size: 14px; margin-bottom: 24px; background: var(--error-bg); color: var(--error-tx); border: 1px solid rgba(212, 80, 10, 0.1); }
        .alert ul { list-style: none; }
        .field { margin-bottom: 24px; }
        .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        label { display: block; font-size: 14px; font-weight: 600; color: var(--text); margin-bottom: 8px; margin-left: 4px; }
        input, textarea { display: block; width: 100%; padding: 12px 16px; background: #fff; border: 1px solid var(--border); border-radius: 12px; font-family: inherit; font-size: 15px; color: var(--text); outline: none; transition: all 0.2s; }
        input:focus, textarea:focus { border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-soft); }
        textarea { height: 140px; resize: none; line-height: 1.6; }
        .upload-area { border: 2px dashed var(--border); border-radius: 16px; padding: 32px 20px; text-align: center; cursor: pointer; transition: all 0.2s; position: relative; }
        .upload-area:hover { border-color: var(--accent); background: var(--accent-soft); }
        .upload-area input[type=file] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
        .upload-icon { font-size: 32px; margin-bottom: 8px; display: block; }
        .upload-text { font-size: 14px; color: var(--muted); }
        #preview-wrap { margin-top: 16px; display: none; }
        #preview-wrap img { width: 100%; border-radius: 12px; border: 1px solid var(--border); }
        .btn-row { display: flex; gap: 16px; margin-top: 32px; }
        .btn { flex: 2; height: 54px; background: var(--accent); color: #fff; border: none; border-radius: 14px; font-family: inherit; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); box-shadow: 0 10px 20px rgba(212, 80, 10, 0.15); }
        .btn:hover { background: var(--accent-h); transform: translateY(-2px); }
        .btn-cancel { flex: 1; height: 54px; background: #fff; color: var(--text); border: 1px solid var(--border); border-radius: 14px; font-size: 15px; font-weight: 600; text-decoration: none; display: flex; align-items: center; justify-content: center; transition: all 0.2s; }
        .btn-cancel:hover { border-color: var(--text); }
    </style>
</head>
<body>
<nav>
    <a href="<?= url("/") ?>" class="nav-brand">lost & found</a>
    <div class="nav-links">
        <?php if ($user): ?>
            <a href="<?= url("/user/reports") ?>">Laporan Saya</a>
            <a href="<?= url("/auth/logout") ?>">Keluar</a>
        <?php else: ?>
            <a href="<?= url("/auth/login") ?>">Masuk</a>
            <a href="<?= url("/auth/register") ?>">Daftar</a>
        <?php endif; ?>
    </div>
</nav>
<div class="container">
    <div class="page-header">
        <a href="<?= url("/report/". htmlspecialchars($item['report_number'], ENT_QUOTES, 'UTF-8')) ?>" class="back-btn">←</a>
        <h1 class="page-title">Ajukan Klaim</h1>
    </div>
    <div class="item-banner">
        <div class="item-banner-icon">🔍</div>
        <div>
            <div class="item-banner-title"><?= htmlspecialchars($item['title'], ENT_QUOTES, 'UTF-8') ?></div>
            <div class="item-banner-meta"><?= htmlspecialchars($item['report_number'], ENT_QUOTES, 'UTF-8') ?> · <?= htmlspecialchars($item['category_name'], ENT_QUOTES, 'UTF-8') ?></div>
        </div>
    </div>
    <div class="card">
        <?php if (!empty($errors)): ?>
            <div class="alert">
                <ul><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>
        <form action="<?= url("/claim/" .htmlspecialchars($item['report_number'], ENT_QUOTES, 'UTF-8')) ?>" method="POST" enctype="multipart/form-data">
            <div class="section-label">Bukti Kepemilikan</div>
            <div class="field">
                <label for="proof_description">Deskripsi Bukti</label>
                <textarea name="proof_description" id="proof_description" placeholder="Ceritakan ciri khusus barang ini yang hanya diketahui oleh pemilik asli..."><?= old('proof_description', $oldInput) ?></textarea>
            </div>
            <div class="field">
                <label>Foto Bukti (Opsional)</label>
                <div class="upload-area">
                    <input type="file" name="proof_image" id="proof_image" accept="image/*">
                    <span class="upload-icon">📸</span>
                    <p class="upload-text"><strong>Klik untuk upload</strong> foto bukti</p>
                </div>
                <div id="preview-wrap"><img id="preview-img" src=""></div>
            </div>
            <?php if (!$user): ?>
                <div class="section-label">Informasi Kontak</div>
                <div class="field">
                    <label for="claimer_name">Nama Lengkap</label>
                    <input type="text" name="claimer_name" id="claimer_name" placeholder="Nama Anda" value="<?= old('claimer_name', $oldInput) ?>">
                </div>
                <div class="field-row">
                    <div class="field">
                        <label for="claimer_email">Email</label>
                        <input type="email" name="claimer_email" id="claimer_email" placeholder="nama@email.com" value="<?= old('claimer_email', $oldInput) ?>">
                    </div>
                    <div class="field">
                        <label for="claimer_phone">WhatsApp</label>
                        <input type="text" name="claimer_phone" id="claimer_phone" placeholder="0812..." value="<?= old('claimer_phone', $oldInput) ?>">
                    </div>
                </div>
            <?php endif; ?>
            <div class="btn-row">
                <a href="<?= url("/report/" . htmlspecialchars($item['report_number'], ENT_QUOTES, 'UTF-8')) ?>" class="btn-cancel">Batal</a>
                <button type="submit" class="btn">Kirim Klaim</button>
            </div>
        </form>
    </div>
</div>
<script>
    document.getElementById('proof_image').onchange = function() {
        const [file] = this.files;
        if (file) {
            document.getElementById('preview-img').src = URL.createObjectURL(file);
            document.getElementById('preview-wrap').style.display = 'block';
        }
    };
</script>
</body>
</html>