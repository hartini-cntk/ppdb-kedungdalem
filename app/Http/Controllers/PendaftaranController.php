<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pendaftaran;
use App\Models\PengaturanPpdb;

class PendaftaranController extends Controller
{
    // Status yang tidak boleh mengubah formulir
    private $statusTerkunci = [
        'Terverifikasi',
        'Lulus',
        'Tidak Lulus',
        'Ditolak',
    ];

    public function create()
    {
        $pendaftaran = Pendaftaran::where(
            'user_id',
            auth()->id()
        )->first();

        $pengaturan = PengaturanPpdb::first();

        if (!$pengaturan) {
            $pengaturan = PengaturanPpdb::create([
                'kuota' => 100,
            ]);
        }

        $totalPendaftar = Pendaftaran::count();
        $waktuSekarang = now();

        $belumDibuka = $pengaturan->tanggal_buka
            && $waktuSekarang->lt($pengaturan->tanggal_buka);

        $sudahDitutup = $pengaturan->tanggal_tutup
            && $waktuSekarang->gt($pengaturan->tanggal_tutup);

        $kuotaPenuh = $totalPendaftar >= $pengaturan->kuota;

        $pendaftaranDitutup =
            $belumDibuka || $sudahDitutup || $kuotaPenuh;

        $formulirTerkunci = $pendaftaran
            && in_array(
                trim($pendaftaran->status ?? ''),
                $this->statusTerkunci
            );

        return view(
            'pendaftaran',
            compact(
                'pendaftaran',
                'pendaftaranDitutup',
                'pengaturan',
                'formulirTerkunci'
            )
        );
    }

    public function store(Request $request)
    {
        $userId = auth()->id();

        // Pemeriksaan awal status pendaftaran
        $pendaftaranAwal = Pendaftaran::where(
            'user_id',
            $userId
        )->first();

        if (
            $pendaftaranAwal &&
            in_array(
                trim($pendaftaranAwal->status ?? ''),
                $this->statusTerkunci
            )
        ) {
            return redirect('/dashboard')->with(
                'error',
                'Formulir tidak dapat diubah karena sudah masuk tahap verifikasi atau pengumuman.'
            );
        }

        // Validasi data formulir
        $validated = $request->validate([
            // Data calon siswa
            'nama_lengkap' => 'required|string',
            'nik' => ['required', 'regex:/^[0-9]{16}$/'],
            'nisn' => ['required', 'regex:/^[0-9]{10}$/'],
            'jenis_kelamin' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required',
            'agama' => 'required',
            'anak_ke' => 'nullable',
            'jumlah_saudara' => 'nullable',

            // Alamat
            'alamat' => 'required',
            'rt' => 'required',
            'rw' => 'required',
            'desa' => 'required',
            'kecamatan' => 'required',
            'kabupaten' => 'required',
            'provinsi' => 'required',
            'asal_sekolah' => 'required',

            // Data ayah
            'nama_ayah' => 'required',
            'nik_ayah' => 'required',
            'pendidikan_ayah' => 'required',
            'pekerjaan_ayah' => 'required',
            'penghasilan_ayah' => 'required',

            // Data ibu
            'nama_ibu' => 'required',
            'nik_ibu' => 'required',
            'pendidikan_ibu' => 'required',
            'pekerjaan_ibu' => 'required',
            'penghasilan_ibu' => 'required',

            // Kontak
            'no_hp' => 'required',
            'email_orang_tua' => [
                'required',
                'email',
                'max:255',
            ],
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.regex' => 'NIK harus terdiri dari tepat 16 digit angka.',
            'nisn.required' => 'NISN wajib diisi.',
            'nisn.regex' => 'NISN harus terdiri dari tepat 10 digit angka.',
            'email_orang_tua.required' => 'Email orang tua wajib diisi.',
            'email_orang_tua.email' => 'Format email orang tua tidak valid.',
        ]);

        // Proses penyimpanan dengan transaksi database
        $hasil = DB::transaction(function () use ($validated, $userId) {

            // Kunci baris pengaturan agar pengecekan kuota
            // berjalan secara bergantian
            $pengaturan = PengaturanPpdb::query()
                ->lockForUpdate()
                ->first();

            if (!$pengaturan) {
                return [
                    'error' => 'Pengaturan PPDB belum tersedia. Silakan hubungi admin sekolah.',
                ];
            }

            // Periksa kembali data siswa di dalam transaksi
            $pendaftaranSiswa = Pendaftaran::where(
                'user_id',
                $userId
            )->lockForUpdate()->first();

            // Pastikan status belum terkunci
            if (
                $pendaftaranSiswa &&
                in_array(
                    trim($pendaftaranSiswa->status ?? ''),
                    $this->statusTerkunci
                )
            ) {
                return [
                    'error' => 'Formulir tidak dapat diubah karena sudah masuk tahap verifikasi atau pengumuman.',
                ];
            }

            // Jika sudah memiliki pendaftaran, lakukan pembaruan
            if ($pendaftaranSiswa) {
                $pendaftaranSiswa->update($validated);

                return [
                    'success' => 'Data formulir pendaftaran berhasil diperbarui.',
                ];
            }

            // Periksa jadwal PPDB untuk pendaftaran baru
            $waktuSekarang = now();

            $belumDibuka = $pengaturan->tanggal_buka
                && $waktuSekarang->lt($pengaturan->tanggal_buka);

            $sudahDitutup = $pengaturan->tanggal_tutup
                && $waktuSekarang->gt($pengaturan->tanggal_tutup);

            if ($belumDibuka) {
                return [
                    'error' => 'Pendaftaran PPDB belum dibuka.',
                ];
            }

            if ($sudahDitutup) {
                return [
                    'error' => 'Mohon maaf, pendaftaran PPDB sudah ditutup.',
                ];
            }

            // Hitung ulang kuota setelah mendapatkan kunci
            $totalPendaftar = Pendaftaran::count();

            if ($totalPendaftar >= $pengaturan->kuota) {
                return [
                    'error' => 'Mohon maaf, kuota pendaftaran PPDB sudah terpenuhi.',
                ];
            }

            // Simpan pendaftaran baru
            $validated['user_id'] = $userId;

            Pendaftaran::create($validated);

            return [
                'success' => 'Data pendaftaran berhasil disimpan.',
            ];
        }, 5);

        // Tampilkan pesan sesuai hasil proses
        if (isset($hasil['error'])) {
            return redirect('/pendaftaran')->with(
                'error',
                $hasil['error']
            );
        }

        return redirect('/dashboard')->with(
            'success',
            $hasil['success']
        );
    }
}