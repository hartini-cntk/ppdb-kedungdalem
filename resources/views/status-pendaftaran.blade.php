<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#103765">
    <title>Status Pendaftaran - PPDB SDN Kedung Dalam 1</title>
    <style>
        :root {
            color-scheme: light;
            --navy: #103765;
            --blue: #1769c2;
            --blue-soft: #eaf4ff;
            --text: #183657;
            --muted: #64748b;
            --line: #e4edf7;
        }

        * { box-sizing: border-box; }
        body {
            min-height: 100vh;
            margin: 0;
            background: linear-gradient(135deg, #f1f7ff 0%, #fff 58%);
            color: var(--text);
            font-family: Arial, sans-serif;
        }
        .topbar {
            background: var(--navy);
            color: #fff;
            box-shadow: 0 3px 14px rgba(16, 55, 101, .14);
        }
        .topbar-inner {
            width: min(1100px, calc(100% - 40px));
            min-height: 76px;
            margin: auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }
        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
            color: #fff;
            text-decoration: none;
            font-size: 17px;
            font-weight: 700;
        }
        .brand img { width: 46px; height: 46px; object-fit: contain; }
        .back-link {
            border: 1px solid rgba(255,255,255,.55);
            border-radius: 9px;
            padding: 9px 14px;
            color: #fff;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            white-space: nowrap;
        }
        .back-link:hover { background: rgba(255,255,255,.12); }
        main { width: min(900px, calc(100% - 40px)); margin: 42px auto 60px; }
        .page-heading { margin-bottom: 24px; }
        .eyebrow {
            margin: 0 0 8px;
            color: var(--blue);
            font-size: 12px;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
        }
        h1 { margin: 0 0 8px; font-size: clamp(26px, 4vw, 34px); letter-spacing: -.03em; }
        .intro { margin: 0; color: var(--muted); line-height: 1.6; }
        .panel {
            margin-top: 18px;
            overflow: hidden;
            border: 1px solid var(--line);
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 8px 25px rgba(16, 55, 101, .06);
        }
        .panel-heading { padding: 20px 24px 15px; border-bottom: 1px solid var(--line); }
        h2 { margin: 0; font-size: 18px; }
        .panel-body { padding: 8px 24px; }
        .status-summary { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .status-label { color: var(--muted); font-size: 14px; }
        .badge {
            display: inline-flex;
            align-items: center;
            border-radius: 999px;
            padding: 7px 12px;
            font-size: 13px;
            font-weight: 700;
            white-space: nowrap;
        }
        .badge-blue { background: var(--blue-soft); color: #14569c; }
        .badge-green { background: #e8f6ee; color: #187344; }
        .badge-red { background: #fdecec; color: #b42318; }
        .file-row { display: flex; align-items: center; justify-content: space-between; gap: 18px; padding: 17px 0; border-bottom: 1px solid var(--line); }
        .file-row:last-child { border-bottom: 0; }
        .file-name { margin: 0 0 5px; font-weight: 700; }
        .file-original-name { color: var(--muted); font-size: 13px; overflow-wrap: anywhere; }
        .empty-state { padding: 20px 0; color: var(--muted); }
        @media (max-width: 600px) {
            .topbar-inner, main { width: calc(100% - 28px); }
            .topbar-inner { min-height: 66px; }
            .brand { font-size: 14px; gap: 8px; }
            .brand img { width: 38px; height: 38px; }
            .back-link { padding: 8px 10px; font-size: 12px; }
            main { margin-top: 30px; }
            .panel-heading { padding: 17px 18px 13px; }
            .panel-body { padding: 6px 18px; }
            .file-row { align-items: flex-start; gap: 10px; }
            .badge { font-size: 12px; padding: 6px 9px; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="/dashboard">
                <img src="{{ asset('images/logo-sekolah.png') }}" alt="">
                <span>PPDB SDN Kedung Dalam 1</span>
            </a>
            <a class="back-link" href="/dashboard">Kembali ke Dashboard</a>
        </div>
    </header>

    <main>
        <div class="page-heading">
            <p class="eyebrow">Informasi Pendaftaran</p>
            <h1>Status Pendaftaran</h1>
            <p class="intro">Pantau status pendaftaran dan pemeriksaan berkas kamu di sini.</p>
        </div>

        <section class="panel" aria-labelledby="status-title">
            <div class="panel-heading"><h2 id="status-title">Status Pendaftaran</h2></div>
            <div class="panel-body">
                <div class="status-summary">
                    <span class="status-label">Status saat ini</span>
                    <span class="badge @if (in_array($pendaftaran->status, ['Lulus', 'Terverifikasi'])) badge-green @elseif (in_array($pendaftaran->status, ['Tidak Lulus', 'Ditolak'])) badge-red @else badge-blue @endif">
                        {{ $pendaftaran->status }}
                    </span>
                </div>
            </div>
        </section>

        <section class="panel" aria-labelledby="berkas-title">
            <div class="panel-heading"><h2 id="berkas-title">Status Berkas</h2></div>
            <div class="panel-body">
                @forelse ($pendaftaran->berkas as $berkas)
                    <div class="file-row">
                        <div>
                            <p class="file-name">{{ $berkas->jenis_berkas }}</p>
                            <span class="file-original-name">{{ basename($berkas->nama_file) }}</span>
                        </div>
                        <span class="badge @if ($berkas->status === 'Diterima') badge-green @elseif ($berkas->status === 'Ditolak') badge-red @else badge-blue @endif">
                            {{ $berkas->status }}
                        </span>
                    </div>
                @empty
                    <p class="empty-state">Belum ada berkas yang diunggah.</p>
                @endforelse
            </div>
        </section>
    </main>
</body>
</html>