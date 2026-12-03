<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Pratinjau Berkas - PPDB SDN Kedung Dalam 1</title>
    <style>
        body { background: #f6f7f9; color: #252b36; font-family: Segoe UI, Tahoma, system-ui, sans-serif; }
        .preview-navbar { background: #103765; color: white; padding: 14px 24px; }
        .preview-card { background: white; border: 0; border-radius: 12px; box-shadow: 0 4px 18px rgba(16,55,101,.1); }
        .file-preview { width: 100%; height: min(72vh, 850px); border: 0; background: #f1f3f5; }
        @media (max-width: 576px) { .preview-navbar { padding: 12px 16px; } .file-preview { height: 65vh; } }
    </style>
</head>
<body>
    <header class="preview-navbar">
        <div class="container d-flex justify-content-between align-items-center gap-3">
            <strong>Pratinjau Berkas Siswa</strong>
            <div class="d-flex gap-2">
                <a href="{{ $backUrl }}" class="btn btn-light btn-sm">Kembali</a>
                <a href="{{ $fileUrl }}" download="{{ basename($berkas->nama_file) }}" class="btn btn-success btn-sm">Simpan</a>
            </div>
        </div>
    </header>
    <main class="container py-4">
        <section class="preview-card p-3 p-md-4">
            <div class="mb-3">
                <h1 class="h5 mb-1">{{ $berkas->jenis_berkas }}</h1>
                <p class="text-secondary mb-0">{{ $berkas->pendaftaran->nama_lengkap ?? 'Nama Siswa' }}</p>
            </div>
            <iframe class="file-preview" src="{{ $fileUrl }}" title="{{ $berkas->jenis_berkas }}"></iframe>
        </section>
    </main>
</body>
</html>