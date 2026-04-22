<?php
if (session_status() === PHP_SESSION_NONE) session_start();
$errors   = $_SESSION['errors']    ?? [];
$oldInput = $_SESSION['old_input'] ?? [];
unset($_SESSION['errors'], $_SESSION['old_input']);
function old(string $field, array $oldInput): string {
    return htmlspecialchars($oldInput[$field] ?? '', ENT_QUOTES, 'UTF-8');
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar — Lost & Found</title>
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
        body {
            min-height: 100vh;
            background: var(--bg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: -apple-system, BlinkMacSystemFont, "SF Pro Text", sans-serif;
            color: var(--text);
            padding: 40px 24px;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 48px 40px;
            width: 100%;
            max-width: 480px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.04);
            position: relative;
        }
        .nav-brand {
            font-family: -apple-system, 'SF Pro Display', sans-serif;
            font-size: 18px;
            font-weight: 700;
            letter-spacing: -0.03em;
            color: var(--text);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 32px;
            justify-content: center;
        }
        .nav-brand::before {
            content: '';
            width: 8px;
            height: 8px;
            background: var(--accent);
            border-radius: 50%;
        }
        h1 {
            font-family: -apple-system, 'SF Pro Display', sans-serif;
            font-size: 28px;
            font-weight: 600;
            letter-spacing: -0.02em;
            color: var(--text);
            text-align: center;
            margin-bottom: 8px;
        }
        .subtitle {
            font-size: 15px;
            color: var(--muted);
            text-align: center;
            margin-bottom: 32px;
        }
        .alert {
            border-radius: 12px;
            padding: 12px 16px;
            font-size: 14px;
            margin-bottom: 24px;
            line-height: 1.5;
        }
        .alert-error {
            background: var(--error-bg);
            color: var(--error-tx);
            border: 1px solid rgba(212, 80, 10, 0.1);
        }
        .alert ul { list-style: none; }
        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }
        .field { margin-bottom: 18px; }
        .full-width { grid-column: span 2; }
        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 8px;
            margin-left: 4px;
        }
        input {
            display: block;
            width: 100%;
            height: 48px;
            padding: 0 16px;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 12px;
            font-family: inherit;
            font-size: 15px;
            color: var(--text);
            outline: none;
            transition: all 0.2s ease;
        }
        input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 4px var(--accent-soft);
        }
        input.is-error {
            border-color: var(--accent);
            background: var(--error-bg);
        }
        .btn {
            display: block;
            width: 100%;
            height: 52px;
            margin-top: 12px;
            background: var(--accent);
            color: #fff;
            border: none;
            border-radius: 14px;
            font-family: -apple-system, 'SF Pro Display', sans-serif;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 8px 16px rgba(212, 80, 10, 0.15);
        }
        .btn:hover { background: var(--accent-h); transform: translateY(-1px); }
        .login-link {
            text-align: center;
            margin-top: 24px;
            font-size: 14px;
            color: var(--muted);
        }
        .login-link a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
        }
        .bg-blur {
            position: fixed;
            width: 500px;
            height: 500px;
            background: var(--accent);
            filter: blur(150px);
            opacity: 0.04;
            z-index: -1;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }
        @media (max-width: 480px) {
            .form-grid { grid-template-columns: 1fr; }
            .full-width { grid-column: span 1; }
            .card { padding: 32px 24px; }
        }
    </style>
</head>
<body>
<div class="bg-blur"></div>
<div class="card">
    <div class="nav-brand">lost & found</div>
    <h1>Buat akun baru</h1>
    <p class="subtitle">Temukan atau laporkan barang hilang.</p>
    <?php if (!empty($_SESSION['flash'])): ?>
        <div class="alert alert-<?= $_SESSION['flash']['type'] ?>">
            <?= htmlspecialchars($_SESSION['flash']['message'], ENT_QUOTES, 'UTF-8') ?>
        </div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error">
            <ul>
                <?php foreach ($errors as $e): ?>
                    <li><?= htmlspecialchars($e, ENT_QUOTES, 'UTF-8') ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <form action="<?= url("/auth/register") ?>" method="POST">
        <div class="form-grid">
            <div class="field">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" placeholder="johndoe" value="<?= old('username', $oldInput) ?>" class="<?= !empty($errors) ? 'is-error' : '' ?>">
            </div>
            <div class="field">
                <label for="phone">Nomor Telepon</label>
                <input type="text" name="phone" id="phone" placeholder="0812..." value="<?= old('phone', $oldInput) ?>" class="<?= !empty($errors) ? 'is-error' : '' ?>">
            </div>
            <div class="field full-width">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" placeholder="nama@email.com" value="<?= old('email', $oldInput) ?>" class="<?= !empty($errors) ? 'is-error' : '' ?>">
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" placeholder="••••••••">
            </div>
            <div class="field">
                <label for="confirm">Konfirmasi</label>
                <input type="password" name="confirm" id="confirm" placeholder="••••••••">
            </div>
        </div>
        <button type="submit" class="btn">Daftar Sekarang</button>
    </form>
    <p class="login-link">Sudah punya akun? <a href="<?= url("/auth/register") ?>">Masuk</a></p>
</div>
</body>
</html>