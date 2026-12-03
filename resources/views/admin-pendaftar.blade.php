
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>Data Pendaftar - PPDB SDN Kedung Dalam 1</title>

    <style>
        body {
            background: #f7f8fa;
            color: #172033;
        }

        .page-header {
            background: #1769c2;
            color: white;
            padding: 18px 0;
        }

        .page-title {
            font-size: 30px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .applicant-card {
            background: white;
            border: 1px solid #eceef1;
            border-radius: 12px;
            box-shadow: 0 4px 14px rgba(0, 0, 0, .04);
        }

        .filter-control {
            min-height: 43px;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 9px 12px;
            width: 100%;
            background: white;
        }

        .table thead th {
            background: #eaf4ff;
            color: #103765;
            font-size: 13px;
            white-space: nowrap;
            padding: 14px 12px;
            border-bottom: 1px solid #d7e7f8;
        }

        .table tbody td {
            padding: 14px 12px;
            font-size: 14px;
        }

        .table tbody tr:hover {
            background: #f4f9ff;
        }

        .status-badge {
            display: inline-block;
            border-radius: 20px;
            padding: 5px 10px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .status-lulus {
            background: #d1e7dd;
            color: #146c43;
        }

        .status-ditolak {
            background: #f8d7da;
            color: #103765;
        }

        .status-terverifikasi {
            background: #cfe2ff;
            color: #084298;
        }

        .status-menunggu {
            background: #fff3cd;
            color: #856404;
        }

        .detail-button {
            background: #1769c2;
            color: white;
            border-radius: 7px;
            padding: 7px 12px;
            font-size: 13px;
            text-decoration: none;
            white-space: nowrap;
        }

        .detail-button:hover {
            background: #103765;
            color: white;
        }

        @media (max-width: 576px) {
            .page-title {
                font-size: 24px;
            }

            .applicant-card {
                padding: 14px !important;
            }
        }

        .navbar { background: #103765; padding: 12px 28px; display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .brand { display: flex; align-items: center; gap: 10px; color: white; text-decoration: none; font-size: 18px; font-weight: bold; }
        .logo { width: 44px; height: 44px; object-fit: contain; }
        .profile-menu { position: relative; }
        .profile-trigger { background: transparent; border: 0; padding: 4px; cursor: pointer; }
        .profile-trigger .profile-avatar { width: 42px; height: 42px; border: 2px solid rgba(255,255,255,.75); font-size: 16px; }
        .profile-trigger:hover .profile-avatar { background: white; }
        .profile-avatar { width: 30px; height: 30px; border-radius: 50%; display: grid; place-items: center; background: #e7effa; color: #103765; font-weight: 700; }
        .profile-dropdown { display: none; position: absolute; z-index: 20; right: 0; top: calc(100% + 10px); width: 290px; padding: 12px; background: white; border: 1px solid #e5e7eb; border-radius: 12px; box-shadow: 0 12px 30px rgba(16,55,101,.18); color: #252b36; }
        .profile-menu.open .profile-dropdown { display: block; }
        .profile-form { max-height: min(68vh, 620px); overflow-y: auto; padding: 16px 4px 4px; scrollbar-width: thin; scrollbar-color: #c7d3e2 transparent; }
        .profile-form[hidden] { display: none; }
        .profile-form-heading { margin-bottom: 16px; }
        .profile-form-heading strong { display: block; font-size: 17px; color: #172033; }
        .profile-form-heading span, .profile-section-title { color: #697386; font-size: 12px; }
        .profile-section-title { margin: 18px 0 8px; padding-bottom: 7px; border-bottom: 1px solid #edf0f4; font-weight: 700; }
        .profile-form label { display: block; color: #475467; font-size: 12px; font-weight: 600; margin: 12px 0 6px; }
        .profile-form input { width: 100%; min-height: 44px; padding: 10px 12px; border: 1px solid #d0d5dd; border-radius: 9px; font: inherit; transition: border-color .2s, box-shadow .2s; }
        .profile-form input:focus { outline: 2px solid #b2d4ff; border-color: #1769c2; }
        .profile-summary { text-align: center; padding: 18px 12px; background: #f1f5fb; border-radius: 9px; }
        .profile-summary .profile-avatar { width: 54px; height: 54px; margin: 0 auto 10px; font-size: 20px; }
        .profile-email { color: #697386; font-size: 13px; overflow-wrap: anywhere; margin-top: 4px; }
        .profile-logout { width: 100%; margin-top: 10px; padding: 10px; background: white; border: 1px solid #e5e7eb; border-radius: 8px; color: #b42318; cursor: pointer; }
        .profile-edit-button, .profile-save-button { width: 100%; border-radius: 9px; padding: 11px 12px; font-weight: 600; cursor: pointer; transition: .2s ease; }
        .profile-edit-button { margin-top: 10px; color: #1769c2; background: white; border: 1px solid #d8e2ef; }
        .profile-edit-button:hover { background: #f4f8fe; border-color: #b8cdea; }
        .profile-save-button { margin-top: 18px; color: white; background: #1769c2; border: 1px solid #1769c2; box-shadow: 0 4px 10px #1769c226; }
        .profile-save-button:hover { background: #103765; }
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
        .admin-layout { display: flex; min-height: calc(100vh - 68px); }
        .admin-sidebar {
            position: sticky; top: 0; align-self: flex-start;
            width: 240px; height: calc(100vh - 68px); overflow-y: auto;
            flex-shrink: 0; padding: 30px 16px; background: white;
            border-right: 1px solid #e5e7eb;
        }
        .admin-sidebar-title { margin: 0 12px 20px; color: #969ba5; font-size: 11px; font-weight: 700; letter-spacing: 1px; }
        .admin-sidebar a { display: block; padding: 13px 15px; margin-bottom: 9px; border-radius: 8px; color: #555d6b; text-decoration: none; font-size: 14px; }
        .admin-sidebar a:hover, .admin-sidebar a.active { background: #1769c2; color: white; }
        .admin-content { flex: 1; min-width: 0; }
        @media (max-width: 768px) {
            .admin-layout { display: block; }
            .admin-sidebar { position: sticky; z-index: 5; width: 100%; height: auto; padding: 14px 16px; border-right: 0; border-bottom: 1px solid #e5e7eb; }
            .admin-sidebar-title { margin-bottom: 8px; }
            .admin-sidebar a { display: inline-block; margin: 0 4px 4px 0; padding: 9px 12px; }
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

    <div class="admin-layout">
        <aside class="admin-sidebar">
            <p class="admin-sidebar-title">MENU UTAMA</p>
            <a href="/admin/dashboard#ringkasan">Dashboard</a>
            <a href="/admin/dashboard#kuota">Pengaturan Kuota</a>
            <a href="/admin/dashboard#jadwal">Jadwal Pendaftaran</a>
            <a href="/admin/dashboard#daftar-ulang">Informasi Daftar Ulang</a>
            <a href="/admin/pendaftar" class="active">Data Pendaftar</a>
        </aside>

    <main class="container py-5 admin-content">
        <div class="mb-4">
            <h1 class="page-title mb-2">Data Pendaftar</h1>
            <p class="text-secondary mb-0">
                Kelola dan pantau data calon siswa yang mendaftar PPDB.
            </p>
        </div>

        <section class="applicant-card p-4">
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-7">
                    <label for="searchApplicant" class="form-label fw-semibold">
                        Cari Pendaftar
                    </label>
                    <input
                        type="search"
                        id="searchApplicant"
                        class="filter-control"
                        placeholder="Cari nama atau asal sekolah..."
                    >
                </div>

                <div class="col-12 col-md-5">
                    <label for="statusFilter" class="form-label fw-semibold">
                        Filter Status
                    </label>
                    <select id="statusFilter" class="filter-control">
                        <option value="">Semua Status</option>
                        <option value="menunggu">Menunggu Verifikasi</option>
                        <option value="terverifikasi">Terverifikasi</option>
                        <option value="lulus">Lulus</option>
                        <option value="ditolak">Ditolak</option>
                    </select>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No.</th>
                            <th>Nama Lengkap</th>
                            <th>Asal Sekolah</th>
                            <th>Tanggal Daftar</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="applicantTable">
                        @forelse ($pendaftarans as $pendaftaran)
                            @php
                                $status = strtolower($pendaftaran->status ?? '');
                                $statusClass = match ($status) {
                                    'lulus' => 'status-lulus',
                                    'ditolak' => 'status-ditolak',
                                    'terverifikasi' => 'status-terverifikasi',
                                    default => 'status-menunggu',
                                };
                            @endphp

                            <tr
                                data-search="{{ strtolower($pendaftaran->nama_lengkap . ' ' . $pendaftaran->asal_sekolah) }}"
                                data-status="{{ in_array($status, ['lulus', 'ditolak', 'terverifikasi']) ? $status : 'menunggu' }}"
                            >
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-semibold">
                                    {{ $pendaftaran->nama_lengkap }}
                                </td>
                                <td>{{ $pendaftaran->asal_sekolah ?: '-' }}</td>
                                <td>
                                    {{ $pendaftaran->created_at->format('d M Y, H:i') }}
                                </td>
                                <td>
                                    <span class="status-badge {{ $statusClass }}">
                                        {{ $pendaftaran->status ?: 'Menunggu Verifikasi' }}
                                    </span>
                                </td>
                                <td>
                                    <a
                                        href="/admin/pendaftar/{{ $pendaftaran->id }}"
                                        class="detail-button"
                                    >
                                        Lihat Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr id="emptyData">
                                <td colspan="6" class="text-center py-5 text-secondary">
                                    Belum ada data pendaftar.
                                </td>
                            </tr>
                        @endforelse

                        <tr id="noResults" style="display: none;">
                            <td colspan="6" class="text-center py-5 text-secondary">
                                Pendaftar tidak ditemukan.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center mt-3">
                <small class="text-secondary" id="resultCount">
                    Total pendaftar: {{ $pendaftarans->count() }}
                </small>

                <button type="button" class="btn btn-outline-primary btn-sm"
                        id="resetFilter">
                    Reset Filter
                </button>
            </div>
        </section>
    </main>
    </div>

    <script>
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

        const searchInput = document.getElementById('searchApplicant');
        const statusFilter = document.getElementById('statusFilter');
        const resetButton = document.getElementById('resetFilter');
        const rows = [...document.querySelectorAll('#applicantTable tr[data-search]')];
        const noResults = document.getElementById('noResults');
        const resultCount = document.getElementById('resultCount');

        function filterApplicants() {
            const query = searchInput.value.trim().toLowerCase();
            const status = statusFilter.value;
            let visibleCount = 0;

            rows.forEach(row => {
                const matchesSearch = row.dataset.search.includes(query);
                const matchesStatus = !status || row.dataset.status === status;
                const visible = matchesSearch && matchesStatus;

                row.style.display = visible ? '' : 'none';

                if (visible) visibleCount++;
            });

            noResults.style.display =
                rows.length > 0 && visibleCount === 0 ? '' : 'none';

            resultCount.textContent =
                `Menampilkan ${visibleCount} dari ${rows.length} pendaftar`;
        }

        searchInput.addEventListener('input', filterApplicants);
        statusFilter.addEventListener('change', filterApplicants);

        resetButton.addEventListener('click', () => {
            searchInput.value = '';
            statusFilter.value = '';
            filterApplicants();
        });
    </script>
</body>
</html>
