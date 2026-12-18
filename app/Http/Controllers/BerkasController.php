<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Berkas;
use App\Models\Pendaftaran;

class BerkasController extends Controller
{
    // Status pendaftaran yang mengunci upload berkas
    private $statusTerkunci = [
        'Lulus',
        'Tidak Lulus',
        'Ditolak',
    ];

    // Upload dan penggantian berkas tetap dibuka sampai jadwal penutupan,
    // kecuali hasil seleksi siswa sudah ditetapkan.
    private function uploadTerkunci(Pendaftaran $pendaftaran): bool
    {
        if (in_array($pendaftaran->status, $this->statusTerkunci, true)) {
            return true;
        }

        $pengaturan = \App\Models\PengaturanPpdb::first();

        return $pengaturan
            && $pengaturan->tanggal_tutup
            && now()->gt($pengaturan->tanggal_tutup);
    }

    // Menampilkan halaman upload berkas siswa
    public function create()
    {
        $pendaftaran = Pendaftaran::where(
            'user_id',
            auth()->id()
        )->first();

        if (!$pendaftaran) {
            return redirect('/pendaftaran')->with(
                'error',
                'Silakan isi formulir pendaftaran terlebih dahulu sebelum upload berkas.'
            );
        }

        $berkas = Berkas::where(
            'id_pendaftaran',
            $pendaftaran->id
        )->get();

        $berkasTerkunci = $this->uploadTerkunci($pendaftaran);

        return view(
            'upload-berkas',
            compact('berkas', 'berkasTerkunci')
        );
    }

    // Menyimpan dan mengganti berkas siswa
    public function store(Request $request)
    {
        $pendaftaran = Pendaftaran::where(
            'user_id',
            auth()->id()
        )->firstOrFail();

        // Cegah upload setelah masa pendaftaran berakhir atau hasil seleksi final.
        if ($this->uploadTerkunci($pendaftaran)) {
            return redirect('/upload-berkas')->with(
                'error',
                'Upload dan penggantian berkas tidak dapat dilakukan karena masa pendaftaran sudah ditutup atau hasil seleksi sudah ditetapkan.'
            );
        }

        $daftarBerkas = [
            'kk' => [
                'jenis' => 'Kartu Keluarga',
                'wajib' => true,
            ],
            'akta' => [
                'jenis' => 'Akta Kelahiran',
                'wajib' => true,
            ],
            'ktp_ibu' => [
                'jenis' => 'KTP Ibu',
                'wajib' => true,
            ],
            'pkh' => [
                'jenis' => 'PKH',
                'wajib' => false,
            ],
            'dokumen_lain' => [
                'jenis' => 'Dokumen Pendukung',
                'wajib' => false,
            ],
        ];

        $aturan = [];

        foreach ($daftarBerkas as $input => $detail) {
            $sudahAda = Berkas::where(
                'id_pendaftaran',
                $pendaftaran->id
            )->where(
                'jenis_berkas',
                $detail['jenis']
            )->exists();

            if ($detail['wajib'] && !$sudahAda) {
                $aturan[$input] = 'required|file|mimes:jpg,jpeg,png,pdf|max:2048';
            } else {
                $aturan[$input] = 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048';
            }
        }

        $request->validate($aturan, [
            'required' => 'Dokumen wajib harus diupload.',
            'mimes' => 'Format dokumen harus JPG, JPEG, PNG, atau PDF.',
            'max' => 'Ukuran setiap dokumen maksimal 2 MB.',
        ]);

        foreach ($daftarBerkas as $input => $detail) {
            if (!$request->hasFile($input)) {
                continue;
            }

            $file = $request->file($input);

            $namaFile = $file->store(
                'berkas',
                'public'
            );

            $berkasLama = Berkas::where(
                'id_pendaftaran',
                $pendaftaran->id
            )->where(
                'jenis_berkas',
                $detail['jenis']
            )->first();

            if ($berkasLama) {
                // Hapus file lama
                Storage::disk('public')->delete(
                    $berkasLama->nama_file
                );

                // Ganti dengan file baru
                $berkasLama->update([
                    'nama_file' => $namaFile,
                    'status' => 'Menunggu Verifikasi',
                ]);
            } else {
                // Simpan dokumen baru
                Berkas::create([
                    'id_pendaftaran' => $pendaftaran->id,
                    'jenis_berkas' => $detail['jenis'],
                    'nama_file' => $namaFile,
                    'status' => 'Menunggu Verifikasi',
                ]);
            }
        }

        return redirect('/upload-berkas')->with(
            'success',
            'Berkas berhasil disimpan.'
        );
    }

    // Cegah perubahan berkas jika hasil seleksi sudah ditetapkan.
    private function hasilSeleksiFinal(Berkas $berkas): bool
    {
        return in_array(
            $berkas->pendaftaran->status,
            ['Lulus', 'Tidak Lulus'],
            true
        );
    }

    // Terima berkas
    public function terima($id)
    {
        $berkas = Berkas::findOrFail($id);

        if ($this->hasilSeleksiFinal($berkas)) {
            return back()->with('error', 'Hasil seleksi sudah ditetapkan. Status berkas tidak dapat diubah.');
        }

        $berkas->update(['status' => 'Diterima']);

        return back()->with('success', 'Berkas berhasil diterima.');
    }

    // Tolak berkas
    public function tolak($id)
    {
        $berkas = Berkas::findOrFail($id);

        if ($this->hasilSeleksiFinal($berkas)) {
            return back()->with('error', 'Hasil seleksi sudah ditetapkan. Status berkas tidak dapat diubah.');
        }

        $berkas->update(['status' => 'Ditolak']);

        return back()->with('success', 'Berkas berhasil ditolak.');
    }

    // Batalkan keputusan agar berkas kembali menunggu verifikasi.
    public function batalkanKeputusan($id)
    {
        $berkas = Berkas::findOrFail($id);

        if ($this->hasilSeleksiFinal($berkas)) {
            return back()->with('error', 'Hasil seleksi sudah ditetapkan. Status berkas tidak dapat diubah.');
        }

        if (!in_array($berkas->status, ['Diterima', 'Ditolak'], true)) {
            return back()->with('error', 'Berkas ini belum memiliki keputusan yang dapat dibatalkan.');
        }

        $berkas->update(['status' => 'Menunggu Verifikasi']);

        return back()->with('success', 'Keputusan dibatalkan. Berkas kembali menunggu verifikasi.');
    }
}
