<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$errors   = $_SESSION['errors']    ?? [];
$oldInput = $_SESSION['old_input'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_input']);
function old(string $field, array $oldInput, string $default = ''): string {
    return htmlspecialchars($oldInput[$field] ?? $default, ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan — Lost & Found</title>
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
        .container { max-width: 720px; margin: 0 auto; padding: 120px 24px 60px; }
        .page-header { text-align: center; margin-bottom: 40px; }
        .page-title { font-family: -apple-system, 'SF Pro Display', sans-serif; font-size: 32px; font-weight: 700; letter-spacing: -0.02em; margin-bottom: 8px; }
        .page-subtitle { font-size: 16px; color: var(--muted); }
        .card { background: var(--card); border: 1px solid var(--border); border-radius: 24px; padding: 40px; box-shadow: 0 10px 30px rgba(0,0,0,0.03); }
        .section-label { font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--muted); margin-bottom: 24px; display: flex; align-items: center; gap: 12px; }
        .section-label::after { content: ''; flex: 1; height: 1px; background: var(--border); }
        .type-toggle { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 32px; }
        .type-toggle input { display: none; }
        .type-toggle label { display: flex; flex-direction: column; align-items: center; padding: 24px; border: 1px solid var(--border); border-radius: 20px; cursor: pointer; transition: all 0.2s; font-weight: 600; color: var(--muted); gap: 8px; }
        .type-toggle input:checked + label { border-color: var(--accent); background: var(--accent-soft); color: var(--accent); transform: translateY(-2px); box-shadow: 0 4px 12px rgba(212, 80, 10, 0.1); }
        .field { margin-bottom: 24px; }
        .field-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        label { display: block; font-size: 14px; font-weight: 600; color: var(--text); margin-bottom: 8px; margin-left: 4px; }
        input, select, textarea { display: block; width: 100%; padding: 12px 16px; background: #fff; border: 1px solid var(--border); border-radius: 12px; font-family: inherit; font-size: 15px; color: var(--text); outline: none; transition: all 0.2s; }
        input:focus, select:focus, textarea:focus { border-color: var(--accent); box-shadow: 0 0 0 4px var(--accent-soft); }
        textarea { height: 120px; resize: none; }
        .upload-area { border: 2px dashed var(--border); border-radius: 16px; padding: 40px 20px; text-align: center; cursor: pointer; transition: all 0.2s; position: relative; }
        .upload-area:hover { border-color: var(--accent); background: var(--accent-soft); }
        .upload-area input[type=file] { position: absolute; inset: 0; opacity: 0; cursor: pointer; }
        .btn { display: block; width: 100%; height: 56px; margin-top: 32px; background: var(--accent); color: #fff; border: none; border-radius: 16px; font-family: inherit; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1); box-shadow: 0 10px 20px rgba(212, 80, 10, 0.15); }
        .btn:hover { background: var(--accent-h); transform: translateY(-2px); }
        #preview-wrap { margin-top: 16px; display: none; }
        #preview-wrap img { width: 100%; border-radius: 12px; border: 1px solid var(--border); }
    </style>
</head>
<body>
<nav>
    <a href="<?= url("/web-lost-n-found") ?>" class="nav-brand">lost & found</a>
</nav>
<div class="container">
    <header class="page-header">
        <h1 class="page-title">Buat Laporan</h1>
        <p class="page-subtitle">Laporkan barang hilang atau ditemukan.</p>
    </header>
    <div class="card">
        <form action="<?= url("/report/create") ?>" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="type" value="lost">
            <div class="section-label">Detail Barang</div>
            <div class="field">
                <label for="title">Judul Laporan</label>
                <input type="text" name="title" id="title" placeholder="cth: MacBook Pro M3 Silver" value="<?= old('title', $oldInput) ?>">
            </div>
            <div class="field-row">
                <div class="field"><label for="category_id">Kategori</label><select name="category_id" id="category_id"><option value="">Pilih</option><?php foreach ($categories as $cat): ?><option value="<?= $cat['id'] ?>" <?= old('category_id', $oldInput) == $cat['id'] ? 'selected' : '' ?>><?= $cat['name'] ?></option><?php endforeach; ?></select></div>
                <div class="field"><label for="incident_date">Tanggal</label><input type="date" name="incident_date" id="incident_date" value="<?= old('incident_date', $oldInput) ?>"></div>
            </div>
            <div class="field"><label for="description">Deskripsi</label><textarea name="description" id="description" placeholder="Ciri-ciri detail barang..."><?= old('description', $oldInput) ?></textarea></div>
            <div class="section-label">Lokasi Stasiun</div>
            <div class="field"><label for="location_id">Stasiun</label><select name="location_id" id="location_id"><option value="">Pilih</option><?php foreach ($locationGroups as $line => $stations): ?><optgroup label="<?= $line ?>"><?php foreach ($stations as $station): ?><option value="<?= $station['id'] ?>" <?= old('location_id', $oldInput) == $station['id'] ? 'selected' : '' ?>><?= $station['name'] ?></option><?php endforeach; ?></optgroup><?php endforeach; ?></select></div>
            <div class="section-label">Lampiran Foto</div>
            <div class="upload-area"><input type="file" name="photo" id="photo" accept="image/*"><span>📸</span><p><strong>Klik untuk pilih foto</strong></p></div>
            <div id="preview-wrap"><img id="preview-img" src=""></div>
            <?php if (empty($_SESSION['user'])): ?>
                <div class="section-label">Informasi Kontak</div>
                <div class="field"><label for="contact_name">Nama</label><input type="text" name="contact_name" id="contact_name" value="<?= old('contact_name', $oldInput) ?>"></div>
                <div class="field-row">
                    <div class="field"><label for="contact_email">Email</label><input type="email" name="contact_email" id="contact_email" value="<?= old('contact_email', $oldInput) ?>"></div>
                    <div class="field"><label for="contact_phone">WhatsApp</label><input type="text" name="contact_phone" id="contact_phone" value="<?= old('contact_phone', $oldInput) ?>"></div>
                </div>
            <?php endif; ?>
            <button type="submit" class="btn">Kirim Laporan</button>
        </form>
    </div>
</div>
<script>
    document.getElementById('photo').onchange = function() {
        const [file] = this.files;
        if (file) {
            document.getElementById('preview-img').src = URL.createObjectURL(file);
            document.getElementById('preview-wrap').style.display = 'block';
        }
    };
</script>
</body>
</html>