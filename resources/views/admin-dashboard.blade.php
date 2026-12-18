<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Dashboard Admin - PPDB SDN Kedung Dalam 1</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            background: #f6f7f9;
            color: #252b36;
            font-family: Segoe UI, Tahoma, system-ui, sans-serif;
        }

        .navbar {
            background: #103765;
            padding: 12px 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            color: white;
            text-decoration: none;
            font-size: 18px;
            font-weight: bold;
        }

        .logo { width: 44px; height: 44px; object-fit: contain; }
        .navbar-actions { display:flex; align-items:center; gap:12px; }
        .theme-toggle { display:flex; align-items:center; gap:8px; min-height:40px; padding:0 13px; border:1px solid #ffffff40; border-radius:999px; background:#ffffff12; color:white; font:inherit; font-size:13px; font-weight:600; cursor:pointer; transition:background .2s,border-color .2s; }
        .theme-toggle:hover { background:#ffffff24; border-color:#ffffff70; }
        .theme-toggle-icon { font-size:17px; line-height:1; }

        .profile-menu { position: relative; }
.profile-trigger { background: transparent; border: 0; padding: 4px; cursor: pointer; }
.profile-trigger .profile-avatar { width: 42px; height: 42px; border: 2px solid rgba(255,255,255,.75); font-size: 16px; }
.profile-trigger:hover .profile-avatar { background: white; }
        .profile-avatar { width: 30px; height: 30px; border-radius: 50%; display: grid; place-items: center; background: #e7effa; color: #103765; font-weight: 700; }
        .profile-dropdown { display: none; position: absolute; z-index: 20; right: 0; top: calc(100% + 10px); width: 290px; padding: 12px; background: white; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 12px 30px rgba(16, 55, 101, .18); color: #252b36; }
        .profile-menu.open .profile-dropdown { display: block; }
        .profile-form { max-height: min(68vh, 620px); overflow-y: auto; padding: 16px 4px 4px; scrollbar-width: thin; scrollbar-color: #c7d3e2 transparent; }
        .profile-form[hidden] { display: none; }
        .profile-form-heading { margin-bottom: 16px; }
        .profile-form-heading strong { display:block; font-size:17px; color:#172033; }
        .profile-form-heading span, .profile-section-title { color:#697386; font-size:12px; }
        .profile-section-title { margin:18px 0 8px; padding-bottom:7px; border-bottom:1px solid #edf0f4; font-weight:700; }
.profile-form label { display:block; color:#475467; font-size:12px; font-weight:600; margin:12px 0 6px; }
.profile-form input { width:100%; min-height:44px; padding:10px 12px; border:1px solid #d0d5dd; border-radius:9px; font:inherit; transition:border-color .2s, box-shadow .2s; }
.profile-form input:focus { outline:2px solid #b2d4ff; border-color:#1769c2; }
.profile-summary { text-align: center; padding: 18px 12px; background: #f1f5fb; border-radius: 9px; }
        .profile-summary .profile-avatar { width: 54px; height: 54px; margin: 0 auto 10px; font-size: 20px; }
        .profile-email { color: #697386; font-size: 13px; overflow-wrap: anywhere; margin-top: 4px; }
        .profile-logout { width: 100%; margin-top: 10px; padding: 10px; background: white; border: 1px solid #e5e7eb; border-radius: 8px; color: #b42318; cursor: pointer; }
        .profile-edit-button, .profile-save-button { width:100%; border-radius:9px; padding:11px 12px; font-weight:600; cursor:pointer; transition:.2s ease; }
        .profile-edit-button { margin-top:10px; color:#1769c2; background:white; border:1px solid #d8e2ef; }
        .profile-edit-button:hover { background:#f4f8fe; border-color:#b8cdea; }
        .profile-save-button { margin-top:18px; color:white; background:#1769c2; border:1px solid #1769c2; box-shadow:0 4px 10px #1769c226; }
        .profile-save-button:hover { background:#103765; }
        .profile-modal-backdrop { position:fixed; inset:0; z-index:1000; display:grid; place-items:center; padding:24px; background:rgba(10,28,50,.58); backdrop-filter:blur(5px); }
        .profile-modal-backdrop[hidden] { display:none; }
        .profile-modal { width:min(100%, 560px); max-height:min(90vh, 760px); overflow:auto; background:white; border:1px solid #e7edf5; border-radius:20px; box-shadow:0 24px 80px #071b3440; animation:profile-modal-in .2s ease-out; }
        .profile-modal-header { display:flex; align-items:flex-start; justify-content:space-between; gap:16px; padding:24px 28px 20px; border-bottom:1px solid #edf0f4; }
        .profile-modal-kicker { margin:0 0 5px; color:#1769c2; font-size:11px; font-weight:800; letter-spacing:1.2px; text-transform:uppercase; }
        .profile-modal-header h2 { margin:0; color:#172033; font-size:23px; letter-spacing:-.5px; }
        .profile-modal-header p { margin:6px 0 0; color:#697386; font-size:13px; }
        .profile-modal-close { display:grid; place-items:center; width:36px; height:36px; flex:0 0 auto; border:1px solid #e4e9f0; border-radius:10px; background:white; color:#526174; font-size:22px; cursor:pointer; }
        .profile-modal-close:hover { background:#f4f7fb; }
        .profile-modal-body { padding:22px 28px 28px; }
        .profile-modal-user { display:flex; align-items:center; gap:13px; margin-bottom:22px; padding:14px 16px; border:1px solid #e8eef6; border-radius:13px; background:linear-gradient(110deg,#f2f7ff,#f8faff); }
        .profile-modal-user .profile-avatar { width:46px; height:46px; font-size:17px; background:#dceaff; }
        .profile-modal-user strong { display:block; color:#172033; font-size:14px; }
        .profile-modal-user span { display:block; margin-top:3px; color:#697386; font-size:12px; overflow-wrap:anywhere; }
        .profile-form { padding:0; }
        .profile-form-grid { display:grid; grid-template-columns:1fr 1fr; gap:0 16px; }
        .profile-form label { margin-top:0; }
        .profile-form input { min-height:46px; border-radius:10px; }
        .profile-form .profile-section-title { grid-column:1/-1; margin-top:8px; }
        .profile-form-note { grid-column:1/-1; margin:0 0 2px; color:#697386; font-size:12px; }
        .profile-save-button { width:auto; min-width:170px; margin:22px 0 0 auto; display:block; padding:12px 18px; }
        @keyframes profile-modal-in { from { opacity:0; transform:translateY(8px) scale(.99); } to { opacity:1; transform:translateY(0) scale(1); } }
        @media (max-width:576px) { .profile-modal-backdrop { padding:0; place-items:stretch; } .profile-modal { width:100%; max-height:100dvh; min-height:100dvh; border:0; border-radius:0; } .profile-modal-header { padding:22px 20px 18px; } .profile-modal-body { padding:18px 20px 28px; } .profile-form-grid { grid-template-columns:1fr; } .profile-form .profile-section-title,.profile-form-note { grid-column:auto; } .profile-save-button { width:100%; } }

        html[data-theme="dark"] body { background:#101722; color:#e7edf5; }
        html[data-theme="dark"] .sidebar { background:#171f2c; border-color:#293445; }
        html[data-theme="dark"] .sidebar-title, html[data-theme="dark"] .muted, html[data-theme="dark"] .stat-label, html[data-theme="dark"] .panel-description, html[data-theme="dark"] .small-muted, html[data-theme="dark"] .quota-foot, html[data-theme="dark"] .empty { color:#a6b2c2; }
        html[data-theme="dark"] .sidebar a { color:#c3cddd; }
        html[data-theme="dark"] .sidebar a:hover, html[data-theme="dark"] .sidebar a.active { background:#1769c2; color:white; }
        html[data-theme="dark"] .stat, html[data-theme="dark"] .panel { background:#171f2c; border-color:#293445; color:#e7edf5; box-shadow:0 4px 16px #00000018; }
        html[data-theme="dark"] .progress-track { background:#2a3545; }
        html[data-theme="dark"] .form-input { background:#111a26; color:#e7edf5; border-color:#3a475a; }
        html[data-theme="dark"] .form-input::placeholder { color:#8290a3; }
        html[data-theme="dark"] .panel table,
        html[data-theme="dark"] .panel thead,
        html[data-theme="dark"] .panel tbody,
        html[data-theme="dark"] .panel tr,
        html[data-theme="dark"] .panel td { background-color:#171f2c !important; color:#e7edf5 !important; }
        html[data-theme="dark"] .panel th { background-color:#202b3a !important; color:#c3cddd !important; }
        html[data-theme="dark"] .panel td { border-color:#293445 !important; }
        html[data-theme="dark"] .panel tbody tr:hover td { background-color:#1c2938 !important; }
        html[data-theme="dark"] .status { background:#2a3545; color:#d5deeb; }
        html[data-theme="dark"] .profile-dropdown, html[data-theme="dark"] .profile-modal { background:#171f2c; border-color:#303d4e; color:#e7edf5; }
        html[data-theme="dark"] .profile-summary { background:#202b3a; }
        html[data-theme="dark"] .profile-modal-header { border-color:#303d4e; }
        html[data-theme="dark"] .profile-modal-header h2, html[data-theme="dark"] .profile-modal-user strong, html[data-theme="dark"] .profile-form-heading strong { color:#f1f5fa; }
        html[data-theme="dark"] .profile-modal-header p, html[data-theme="dark"] .profile-modal-user span, html[data-theme="dark"] .profile-form-note, html[data-theme="dark"] .profile-section-title { color:#a6b2c2; }
        html[data-theme="dark"] .profile-modal-user { background:linear-gradient(110deg,#1b2b40,#202b3a); border-color:#34445a; }
        html[data-theme="dark"] .profile-form input { background:#111a26; color:#e7edf5; border-color:#3a475a; }
        html[data-theme="dark"] .profile-form label { color:#c3cddd; }
        html[data-theme="dark"] .profile-section-title { border-color:#303d4e; }
        html[data-theme="dark"] .profile-modal-close { background:#202b3a; color:#d5deeb; border-color:#3a475a; }
        html[data-theme="dark"] .profile-edit-button { background:#202b3a; border-color:#3a475a; color:#91c5ff; }
        html[data-theme="dark"] .profile-logout { background:#171f2c; border-color:#3a475a; }
        html[data-theme="dark"] .alert-success { background:#173326; color:#9fe0b1; }
        html[data-theme="dark"] .alert-error { background:#3a2025; color:#ffb4bc; }


        .layout { display: flex; min-height: calc(100vh - 68px); }

        .sidebar {
            position: sticky;
            top: 0;
            height: calc(100vh - 68px);
            overflow-y: auto;
            width: 240px;
            flex-shrink: 0;
            background: white;
            border-right: 1px solid #e5e7eb;
            padding: 30px 16px;
        }

        .sidebar-title {
            color: #969ba5;
            font-size: 11px;
            font-weight: bold;
            letter-spacing: 1px;
            margin: 0 12px 20px;
        }

        .sidebar a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 13px 15px;
            margin-bottom: 9px;
            border-radius: 8px;
            color: #555d6b;
            text-decoration: none;
            font-size: 14px;
        }

        .sidebar a::before {
            content: "";
            width: 8px;
            height: 8px;
            flex: 0 0 8px;
            border-radius: 50%;
            background: #b8c5d1;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #1769c2;
            color: white;
        }

        .sidebar a:hover::before,
        .sidebar a.active::before {
            background: white;
        }

        .main { flex: 1; min-width: 0; padding: 35px; }

        .page-header { margin-bottom: 28px; }

        .page-header h1 { margin: 0 0 8px; font-size: 29px; }

        .muted { color: #777f8d; font-size: 14px; line-height: 1.6; }

        .section-title { font-size: 19px; margin: 0 0 16px; }

        .stats {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat {
            background: white;
            border: 1px solid #e7e9ee;
            border-top: 4px solid #1769c2;
            border-radius: 12px;
            padding: 20px 16px;
            box-shadow: 0 2px 6px #17203308;
        }

        .stat-label {
            color: #777f8d;
            font-size: 12px;
            min-height: 32px;
            margin: 0 0 10px;
        }

        .stat-number { font-size: 28px; font-weight: bold; margin: 0; }

        .panel {
            background: white;
            border: 1px solid #e7e9ee;
            border-radius: 12px;
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: 0 2px 6px #17203308;
        }

        .panel-description {
            color: #777f8d;
            font-size: 13px;
            line-height: 1.6;
            margin: 0 0 20px;
        }

        .quota-summary {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            flex-wrap: wrap;
            gap: 10px;
        }

        .quota-number { font-size: 26px; font-weight: bold; margin-top: 5px; }
        .small-muted { color: #777f8d; font-size: 13px; }

        .progress-track {
            height: 12px;
            background: #eceef2;
            border-radius: 20px;
            overflow: hidden;
            margin: 14px 0;
        }

        .progress-fill { height: 100%; background: #1769c2; border-radius: 20px; }

        .quota-foot {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 8px;
            color: #777f8d;
            font-size: 12px;
        }

        .form-row {
            display: flex;
            align-items: flex-end;
            gap: 12px;
            flex-wrap: wrap;
        }

        .form-field { width: 100%; max-width: 300px; }

        .form-field.full-width {
            max-width: 100%;
            flex: 1 1 100%;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        .form-input {
            width: 100%;
            padding: 11px;
            border: 1px solid #d9dde5;
            border-radius: 7px;
            font-size: 14px;
            font-family: Segoe UI, Tahoma, system-ui, sans-serif;
        }

        textarea.form-input {
            min-height: 120px;
            resize: vertical;
            line-height: 1.6;
        }

        .primary-button {
            background: #1769c2;
            color: white;
            border: 0;
            border-radius: 7px;
            padding: 12px 18px;
            cursor: pointer;
            font-weight: bold;
        }

        .primary-button:hover { background: #103765; }

        .alert-success, .alert-error {
            padding: 12px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 15px;
        }

        .alert-success { background: #edf8f0; color: #24733a; }
        .alert-error { background: #fff0f0; color: #b42332; }

        .table-wrap { overflow-x: auto; }

        table { width: 100%; border-collapse: collapse; font-size: 13px; }

        th {
            text-align: left;
            background: #f8f9fb;
            color: #687080;
            padding: 13px 12px;
            white-space: nowrap;
        }

        td { padding: 15px 12px; border-bottom: 1px solid #edf0f4; }
        tbody tr:last-child td { border-bottom: 0; }

        .status {
            display: inline-block;
            background: #f0f1f4;
            color: #555d6b;
            padding: 6px 9px;
            border-radius: 20px;
            font-size: 11px;
            white-space: nowrap;
        }

        .empty { text-align: center; color: #818896; padding: 25px 10px; }

        @media (max-width: 1100px) {
            .stats { grid-template-columns: repeat(3, minmax(0, 1fr)); }
            .main { padding: 25px; }
        }

        @media (max-width: 768px) {
            .layout { display: block; }
            .sidebar {
                width: 100%;
                padding: 16px;
                border-right: 0;
                border-bottom: 1px solid #e5e7eb;
            }
            .sidebar-title { margin-bottom: 10px; }
            .sidebar a { margin-bottom: 5px; padding: 10px 12px; }
            .main { padding: 22px 15px; }
            .stats { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
            .stat { padding: 15px 12px; }
            .stat-number { font-size: 24px; }
            .panel { padding: 18px 14px; }
            .page-header h1 { font-size: 25px; }
        }
    </style>
</head>

<body>
    <nav class="navbar">
        <a href="/" class="brand">
            <img src="{{ asset('images/logo-sekolah.png') }}" alt="Logo sekolah" class="logo">
            <span>SDN Kedung Dalam 1</span>
        </a>

        <div class="navbar-actions">
        <button type="button" class="theme-toggle" id="themeToggle" aria-label="Ganti ke tema gelap" aria-pressed="false"><span class="theme-toggle-icon" id="themeToggleIcon"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20.2 15.4A8.6 8.6 0 0 1 8.6 3.8 8.7 8.7 0 1 0 20.2 15.4Z"/></svg></span><span id="themeToggleLabel">Gelap</span></button>
        <div class="profile-menu" id="profileMenu">
            <button type="button" class="profile-trigger" id="profileTrigger" aria-expanded="false">
                <span class="profile-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
            </button>
            <div class="profile-dropdown">
                <div class="profile-summary">
                    <div class="profile-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div>
                    <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
                    <div class="profile-email">{{ auth()->user()->email ?? '' }}</div>
                </div>
                <button type="button" class="profile-edit-button" id="editProfileTrigger">Edit Profil</button>
                <form method="POST" action="/logout">
                    @csrf
                    <button type="submit" class="profile-logout">Keluar</button>
                </form>
            </div>
        </div>
        </div>
    </nav>

    <div class="profile-modal-backdrop" id="profileModal" hidden>
        <section class="profile-modal" role="dialog" aria-modal="true" aria-labelledby="profileModalTitle">
            <header class="profile-modal-header"><div><p class="profile-modal-kicker">Pengaturan akun</p><h2 id="profileModalTitle">Edit profil</h2><p>Perbarui informasi akun admin kamu.</p></div><button type="button" class="profile-modal-close" id="closeProfileModal" aria-label="Tutup">&times;</button></header>
            <div class="profile-modal-body">
                <div class="profile-modal-user"><div class="profile-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</div><div><strong>{{ auth()->user()->name ?? 'Admin' }}</strong><span>{{ auth()->user()->email ?? '' }}</span></div></div>
                <form method="POST" action="/admin/profile" id="editProfileForm" class="profile-form">
                    @csrf
                    <div class="profile-form-grid">
                        <div class="profile-section-title">Informasi akun</div>
                        <div><label for="profileName">Nama admin</label><input id="profileName" name="name" value="{{ old('name', auth()->user()->name) }}" required maxlength="255"></div>
                        <div><label for="profileEmail">Email</label><input id="profileEmail" type="email" name="email" value="{{ old('email', auth()->user()->email) }}" required></div>
                        <div class="profile-section-title">Keamanan</div>
                        <p class="profile-form-note">Isi password hanya jika ingin mengubahnya.</p>
                        <div><label for="currentPassword">Password saat ini</label><input id="currentPassword" type="password" name="current_password" autocomplete="current-password"></div>
                        <div><label for="newPassword">Password baru (opsional)</label><input id="newPassword" type="password" name="new_password" autocomplete="new-password"></div>
                        <div><label for="confirmPassword">Ulangi password baru</label><input id="confirmPassword" type="password" name="new_password_confirmation" autocomplete="new-password"></div>
                    </div>
                    <button type="submit" class="profile-save-button">Simpan perubahan</button>
                </form>
            </div>
        </section>
    </div>

    <div class="layout">
        <aside class="sidebar">
            <p class="sidebar-title">MENU UTAMA</p>
            <a href="#ringkasan" class="admin-menu active" data-target="ringkasan">Dashboard</a>
            <a href="#kuota" class="admin-menu" data-target="kuota">Pengaturan Kuota</a>
            <a href="#jadwal" class="admin-menu" data-target="jadwal">Jadwal Pendaftaran</a>
            <a href="#daftar-ulang" class="admin-menu" data-target="daftar-ulang">Informasi Daftar Ulang</a>
            <a href="/admin/pendaftar">Data Pendaftar</a>
        </aside>

        <main class="main">
            <header class="page-header">
                <h1>Dashboard Admin</h1>
                <p class="muted">
                    Selamat datang, Admin. Pantau pendaftaran dan kelola data PPDB SDN Kedung Dalam 1 di sini.
                </p>
            </header>

            <h2 class="section-title">Ringkasan Pendaftaran</h2>

            <div class="stats" data-summary-stats>
                <div class="stat">
                    <p class="stat-label">Total Pendaftar</p>
                    <p class="stat-number">{{ $totalPendaftar }}</p>
                </div>
                <div class="stat">
                    <p class="stat-label">Menunggu Verifikasi</p>
                    <p class="stat-number">{{ $menungguVerifikasi }}</p>
                </div>
                <div class="stat">
                    <p class="stat-label">Terverifikasi</p>
                    <p class="stat-number">{{ $terverifikasi }}</p>
                </div>
                <div class="stat">
                    <p class="stat-label">Lulus</p>
                    <p class="stat-number">{{ $lulus }}</p>
                </div>
                <div class="stat">
                    <p class="stat-label">Ditolak</p>
                    <p class="stat-number">{{ $ditolak }}</p>
                </div>
            </div>

            <!-- PROGRES KUOTA -->
            <section class="panel menu-panel" id="progress-kuota" data-menu-panel="ringkasan kuota">
                <h2 class="section-title">Progres Kuota PPDB</h2>
                <p class="panel-description">
                    Pantau jumlah pendaftar dibandingkan dengan kuota maksimal yang ditentukan.
                </p>

                <div class="quota-summary">
                    <div>
                        <div class="small-muted">Pendaftar saat ini</div>
                        <div class="quota-number">
                            {{ $totalPendaftar }}
                            <span class="small-muted">/ {{ $kuota }}</span>
                        </div>
                    </div>
                    <div class="small-muted">{{ $persentaseKuota }}% terpakai</div>
                </div>

                <div class="progress-track" role="progressbar"
                    aria-valuenow="{{ $persentaseKuota }}"
                    aria-valuemin="0" aria-valuemax="100">
                    <div class="progress-fill" style="width: {{ $persentaseKuota }}%;"></div>
                </div>

                <div class="quota-foot">
                    <span>Sisa kuota: {{ $sisaKuota }} peserta</span>
                    <span>Kuota maksimal: {{ $kuota }} peserta</span>
                </div>
            </section>

            <!-- PENGATURAN KUOTA -->
            <section class="panel menu-panel" id="kuota" data-menu-panel="kuota">
                <h2 class="section-title">Pengaturan Kuota PPDB</h2>
                <p class="panel-description">
                    Atur jumlah maksimal peserta yang dapat mendaftar.
                </p>

                @if (session('success'))
                    <div class="alert-success">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert-error">{{ $errors->first() }}</div>
                @endif

                <form action="{{ url('/admin/pengaturan-kuota') }}" method="POST">
                    @csrf
                    <div class="form-row">
                        <div class="form-field">
                            <label for="kuota" class="form-label">Kuota Maksimal Pendaftar</label>
                            <input type="number" id="kuota" name="kuota"
                                min="1" value="{{ old('kuota', $kuota) }}"
                                class="form-input" required>
                        </div>
                        <button type="submit" class="primary-button">Simpan Kuota</button>
                    </div>
                </form>
            </section>

            <!-- PENGATURAN JADWAL -->
            <section class="panel menu-panel" id="jadwal" data-menu-panel="jadwal">
                <h2 class="section-title">Pengaturan Jadwal Pendaftaran</h2>

                <p class="panel-description">
                    Atur tanggal dan jam pembukaan serta penutupan pendaftaran PPDB.
                </p>

                @if (session('success_jadwal'))
                    <div class="alert-success">{{ session('success_jadwal') }}</div>
                @endif

                <form action="{{ url('/admin/pengaturan-jadwal') }}" method="POST">
                    @csrf

                    <div class="form-row">
                        <div class="form-field">
                            <label for="tanggal_buka" class="form-label">
                                Tanggal dan Jam Buka
                            </label>
                            <input type="datetime-local" id="tanggal_buka"
                                name="tanggal_buka"
                                value="{{ old('tanggal_buka', isset($pengaturan) && $pengaturan->tanggal_buka ? \Carbon\Carbon::parse($pengaturan->tanggal_buka)->format('Y-m-d\TH:i') : '') }}"
                                class="form-input">
                        </div>

                        <div class="form-field">
                            <label for="tanggal_tutup" class="form-label">
                                Tanggal dan Jam Tutup
                            </label>
                            <input type="datetime-local" id="tanggal_tutup"
                                name="tanggal_tutup"
                                value="{{ old('tanggal_tutup', isset($pengaturan) && $pengaturan->tanggal_tutup ? \Carbon\Carbon::parse($pengaturan->tanggal_tutup)->format('Y-m-d\TH:i') : '') }}"
                                class="form-input">
                        </div>
                    </div>

                    <p class="small-muted" style="margin: 14px 0;">
                        Kosongkan jadwal jika tanggal pendaftaran belum ditentukan.
                    </p>

                    <button type="submit" class="primary-button">Simpan Jadwal</button>
                </form>
            </section>

            <!-- PENGATURAN DAFTAR ULANG -->
            <section class="panel menu-panel" id="daftar-ulang" data-menu-panel="daftar-ulang">
                <h2 class="section-title">Informasi Daftar Ulang</h2>

                <p class="panel-description">
                    Isi informasi pelaksanaan daftar ulang bagi calon siswa yang dinyatakan lulus.
                    Informasi ini nantinya ditampilkan di dashboard siswa yang berstatus Lulus.
                </p>

                @if (session('success_daftar_ulang'))
                    <div class="alert-success">
                        {{ session('success_daftar_ulang') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert-error">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ url('/admin/pengaturan-daftar-ulang') }}" method="POST">
                    @csrf

                    <div class="form-row">
                        <div class="form-field">
                            <label for="tanggal_daftar_ulang" class="form-label">
                                Tanggal Daftar Ulang
                            </label>
                            <input
                                type="date"
                                id="tanggal_daftar_ulang"
                                name="tanggal_daftar_ulang"
                                value="{{ old('tanggal_daftar_ulang', isset($pengaturan) && $pengaturan->tanggal_daftar_ulang ? \Carbon\Carbon::parse($pengaturan->tanggal_daftar_ulang)->format('Y-m-d') : '') }}"
                                class="form-input"
                            >
                        </div>

                        <div class="form-field">
                            <label for="jam_daftar_ulang" class="form-label">
                                Jam Daftar Ulang
                            </label>
                            <input
                                type="text"
                                id="jam_daftar_ulang"
                                name="jam_daftar_ulang"
                                value="{{ old('jam_daftar_ulang', $pengaturan->jam_daftar_ulang ?? '') }}"
                                class="form-input"
                                placeholder="Contoh: 08.00 - 12.00 WIB"
                            >
                        </div>

                        <div class="form-field full-width">
                            <label for="lokasi_daftar_ulang" class="form-label">
                                Lokasi Daftar Ulang
                            </label>
                            <input
                                type="text"
                                id="lokasi_daftar_ulang"
                                name="lokasi_daftar_ulang"
                                value="{{ old('lokasi_daftar_ulang', $pengaturan->lokasi_daftar_ulang ?? '') }}"
                                class="form-input"
                                placeholder="Contoh: SDN Kedung Dalem 1"
                            >
                        </div>

                        <div class="form-field full-width">
                            <label for="persyaratan_daftar_ulang" class="form-label">
                                Persyaratan Daftar Ulang
                            </label>
                            <textarea
                                id="persyaratan_daftar_ulang"
                                name="persyaratan_daftar_ulang"
                                class="form-input"
                                placeholder="Tuliskan persyaratan daftar ulang. Pisahkan setiap persyaratan dengan baris baru."
                            >{{ old('persyaratan_daftar_ulang', $pengaturan->persyaratan_daftar_ulang ?? '') }}</textarea>
                        </div>
                    </div>

                    <p class="small-muted" style="margin: 14px 0;">
                        Informasi dapat dikosongkan jika jadwal daftar ulang belum ditentukan.
                    </p>

                    <button type="submit" class="primary-button">
                        Simpan Informasi Daftar Ulang
                    </button>
                </form>
            </section>

            <!-- PENDAFTAR TERBARU -->
            <section class="panel menu-panel" id="terbaru" data-menu-panel="ringkasan">
                <h2 class="section-title">Pendaftar Terbaru</h2>
                <p class="panel-description">
                    Lima pendaftaran terbaru yang tercatat di sistem.
                </p>

                <div class="table-wrap">
                    <table>
                        <thead>
                            <tr>
                                <th>No.</th>
                                <th>Nama Pendaftar</th>
                                <th>Tanggal Daftar</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($pendaftarTerbaru as $pendaftar)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $pendaftar->nama_lengkap ?? '-' }}</td>
                                    <td>
                                        {{ $pendaftar->created_at ? $pendaftar->created_at->format('d/m/Y') : '-' }}
                                    </td>
                                    <td>
                                        <span class="status">
                                            {{ $pendaftar->status ?? 'Belum ada status' }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty">
                                        Belum ada pendaftar yang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const profileMenu = document.getElementById('profileMenu');
            const profileTrigger = document.getElementById('profileTrigger');
            const editProfileTrigger = document.getElementById('editProfileTrigger');
            const profileModal = document.getElementById('profileModal');
            const closeProfileModal = document.getElementById('closeProfileModal');
            const openProfileModal = () => { profileModal.hidden = false; document.body.style.overflow = 'hidden'; document.getElementById('profileName')?.focus(); };
            const hideProfileModal = () => { profileModal.hidden = true; document.body.style.overflow = ''; editProfileTrigger?.focus(); };
            editProfileTrigger?.addEventListener('click', openProfileModal);
            closeProfileModal?.addEventListener('click', hideProfileModal);
            profileModal?.addEventListener('click', event => { if (event.target === profileModal) hideProfileModal(); });
            document.addEventListener('keydown', event => { if (event.key === 'Escape' && profileModal && !profileModal.hidden) hideProfileModal(); });
            profileTrigger?.addEventListener('click', () => {
                const isOpen = profileMenu.classList.toggle('open');
                profileTrigger.setAttribute('aria-expanded', String(isOpen));
            });
            document.addEventListener('click', event => {
                if (profileMenu && !profileMenu.contains(event.target)) {
                    profileMenu.classList.remove('open');
                    profileTrigger?.setAttribute('aria-expanded', 'false');
                }
            });

            const menus = document.querySelectorAll('.admin-menu');
            const panels = document.querySelectorAll('[data-menu-panel]');
            const summaryStats = document.querySelector('[data-summary-stats]');
            const showPanel = (target) => {
                panels.forEach(panel => panel.hidden = !panel.dataset.menuPanel.split(" ").includes(target));
                if (summaryStats) summaryStats.hidden = target !== 'ringkasan';
                menus.forEach(menu => menu.classList.toggle('active', menu.dataset.target === target));
            };
            menus.forEach(menu => menu.addEventListener('click', event => {
                event.preventDefault();
                const target = menu.dataset.target;
                showPanel(target);
                history.replaceState(null, '', `#${target}`);
            }));
            const initial = location.hash.slice(1);
            showPanel([...panels].some(panel => panel.dataset.menuPanel.split(' ').includes(initial)) ? initial : 'ringkasan');
        });
    </script>
</body>
</html>










