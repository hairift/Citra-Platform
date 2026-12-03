<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>CITRA | Daftar</title>
    <link rel="icon" type="image/png" href="{{ asset('img/favicon-citra.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        :root {
            --primary-orange: #E85A20;
            --bg-dark: #0D0D0D;
            --bg-card: #1A1A1A;
            --text-white: #FFFFFF;
            --text-gray: #A0A0A0;
            --error-red: #EF4444;
        }
        body {
            font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
            background: linear-gradient(135deg, var(--bg-dark) 0%, #1a0a05 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }
        :focus-visible { outline: 2px solid var(--primary-orange); outline-offset: 2px; }
        button { cursor: pointer; }
        .auth-container {
            width: 100%;
            max-width: 420px;
            background: var(--bg-card);
            border-radius: 24px;
            padding: 2.5rem;
            border: 1px solid rgba(255,255,255,0.06);
            box-shadow: 0 25px 50px rgba(0,0,0,0.5);
        }
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            font-weight: 700;
            font-size: 1.45rem;
            margin-bottom: 2rem;
            color: var(--text-white);
            text-decoration: none;
        }
        .logo-icon {
            width: 46px;
            height: 46px;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(232,90,32,0.45);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 4px;
        }
        .logo-icon img { width: 100%; height: 100%; object-fit: contain; display: block; }
        .auth-title {
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            color: var(--text-white);
        }
        .auth-subtitle {
            text-align: center;
            color: var(--text-gray);
            margin-bottom: 2rem;
            font-size: 0.9rem;
        }
        .form-group {
            margin-bottom: 1.25rem;
        }
        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: var(--text-white);
        }
        .form-input {
            width: 100%;
            padding: 0.875rem 1rem;
            background: rgba(255,255,255,0.05);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 10px;
            color: var(--text-white);
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }
        .form-input:focus {
            outline: none;
            border-color: var(--primary-orange);
            background: rgba(255,255,255,0.08);
        }
        .form-input::placeholder {
            color: var(--text-gray);
        }
        .btn {
            width: 100%;
            padding: 0.875rem;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-top: 0.5rem;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--primary-orange) 0%, #FF8C42 100%);
            color: white;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(232, 90, 32, 0.4);
        }
        .divider {
            display: flex;
            align-items: center;
            margin: 1.5rem 0;
            color: var(--text-gray);
            font-size: 0.8rem;
        }
        .divider::before, .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: rgba(255,255,255,0.1);
        }
        .divider span {
            padding: 0 1rem;
        }
        .auth-footer {
            text-align: center;
            margin-top: 1.5rem;
            color: var(--text-gray);
            font-size: 0.9rem;
        }
        .auth-footer a {
            color: var(--primary-orange);
            text-decoration: none;
            font-weight: 500;
        }
        .auth-footer a:hover {
            text-decoration: underline;
        }
        .error-message {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid var(--error-red);
            color: var(--error-red);
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            font-size: 0.85rem;
        }
        .terms-text {
            font-size: 0.8rem;
            color: var(--text-gray);
            text-align: center;
            margin-top: 1rem;
        }
        .terms-btn {
            background: none;
            border: none;
            color: var(--primary-orange);
            font-family: inherit;
            font-size: inherit;
            padding: 0;
        }
        .terms-btn:hover { text-decoration: underline; }
        .info-modal {
            position: fixed; inset: 0; z-index: 500;
            background: rgba(0,0,0,0.75);
            display: none; align-items: center; justify-content: center; padding: 1.5rem;
        }
        .info-modal.open { display: flex; }
        .info-card {
            background: var(--bg-card); border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px; max-width: 420px; width: 100%; padding: 1.5rem;
            color: var(--text-white);
        }
        .info-card h2 { font-size: 1.05rem; margin-bottom: 0.55rem; }
        .info-card p { font-size: 0.86rem; color: var(--text-gray); line-height: 1.6; margin-bottom: 1rem; }
    </style>
</head>
<body>
    <div class="auth-container">
        <a href="{{ url('/') }}" class="logo">
            <div class="logo-icon">
                <img src="{{ asset('img/logo-citra.png') }}" alt="Logo Topeng Panji CITRA" width="38" height="38">
            </div>
            <span>CITRA</span>
        </a>

        <h1 class="auth-title">Buat Akun Baru</h1>
        <p class="auth-subtitle">Mulai perjalanan belajar tari topeng Anda</p>

        @if ($errors->any())
            <div class="error-message">
                @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="regName">Nama Lengkap</label>
                <input id="regName" type="text" name="name" class="form-input" placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required autocomplete="name">
            </div>
            <div class="form-group">
                <label class="form-label" for="regEmail">Email</label>
                <input id="regEmail" type="email" name="email" class="form-input" placeholder="nama@email.com" value="{{ old('email') }}" required autocomplete="email">
            </div>
            <div class="form-group">
                <label class="form-label" for="regPassword">Password</label>
                <input id="regPassword" type="password" name="password" class="form-input" placeholder="Minimal 8 karakter" required autocomplete="new-password">
            </div>
            <div class="form-group">
                <label class="form-label" for="regPasswordConfirm">Konfirmasi Password</label>
                <input id="regPasswordConfirm" type="password" name="password_confirmation" class="form-input" placeholder="Ulangi password" required autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
        </form>

        <p class="terms-text">
            Dengan mendaftar, Anda menyetujui <button type="button" class="terms-btn" id="termsBtn">Syarat & Ketentuan</button> kami.
        </p>

        <div class="divider"><span>atau</span></div>

        <div class="auth-footer">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>
        </div>
    </div>

    <div class="info-modal" id="termsModal" role="dialog" aria-modal="true" aria-labelledby="termsTitle">
        <div class="info-card">
            <h2 id="termsTitle">Syarat & Privasi CITRA</h2>
            <p>Analisis gerakan kamera berjalan lokal di browser. Server hanya menyimpan koordinat titik sendi, skor latihan, dan profil pengguna untuk kebutuhan pembelajaran. Anda dapat mengunduh maupun menghapus riwayat latihan kapan saja dari halaman Pengaturan.</p>
            <div style="display:flex;gap:0.65rem;">
                <a href="{{ route('about') }}#privasi" class="btn" style="background:rgba(255,255,255,0.08);text-decoration:none;">Detail Privasi</a>
                <button type="button" class="btn btn-primary" id="termsClose">Tutup</button>
            </div>
        </div>
    </div>
    <script>
        (function () {
            const modal = document.getElementById('termsModal');
            document.getElementById('termsBtn')?.addEventListener('click', () => modal?.classList.add('open'));
            document.getElementById('termsClose')?.addEventListener('click', () => modal?.classList.remove('open'));
            modal?.addEventListener('click', (e) => { if (e.target === modal) modal.classList.remove('open'); });
            document.addEventListener('keydown', (e) => { if (e.key === 'Escape') modal?.classList.remove('open'); });
        })();
    </script>
</body>
</html>