<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Rekrutmen;
use App\Models\Pendaftaran;
use App\Models\DokumenPeserta;
use App\Models\Pengaturan;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DokumenController extends Controller
{
    private const JENIS_LIST = [
        'foto_4x6', 'sertifikat', 'surat_sehat', 'surat_izin_ortu', 'surat_rekomendasi',
    ];

    private const ALLOWED_MIMES = ['jpg', 'jpeg', 'png', 'pdf'];

    public function index()
    {
        $user             = auth()->user();
        $rekrutmenAktif   = Rekrutmen::where('is_aktif', true)->latest()->first();
        $pendaftaranAktif = $rekrutmenAktif
            ? Pendaftaran::where('user_id', $user->id)
                         ->where('rekrutmen_id', $rekrutmenAktif->id)
                         ->exists()
            : false;

        $dokumen = DokumenPeserta::where('user_id', $user->id)
                                 ->get()
                                 ->keyBy('jenis');
        $sertifikatAktif = $this->sertifikatAktif();

        return view('peserta.dokumen.index', compact('dokumen', 'pendaftaranAktif', 'sertifikatAktif'));
    }

    public function uploadSemua(Request $request)
    {
        $user = auth()->user();

        $rekrutmenAktif = Rekrutmen::where('is_aktif', true)->latest()->first();
        if ($rekrutmenAktif) {
            $sudahDaftar = Pendaftaran::where('user_id', $user->id)
                ->where('rekrutmen_id', $rekrutmenAktif->id)->exists();
            if ($sudahDaftar) {
                return back()->with('error', 'Dokumen tidak bisa diubah setelah mendaftar.');
            }
        }

        $sertifikatAktif = $this->sertifikatAktif();
        if (!$sertifikatAktif && $request->hasFile('dokumen.sertifikat')) {
            return back()->with('error', 'Upload sertifikat prestasi sedang dinonaktifkan.');
        }

        $jenisAktif = $this->jenisAktif($sertifikatAktif);
        $rules = [];
        foreach ($jenisAktif as $jenis) {
            $rules["dokumen.$jenis"] = ['nullable', 'file', 'max:2048'];
        }
        $request->validate($rules, [
            'dokumen.*.max'   => 'Ukuran :attribute maksimal 2MB.',
        ], collect($jenisAktif)->mapWithKeys(
            fn (string $jenis) => ["dokumen.$jenis" => DokumenPeserta::JENIS[$jenis]]
        )->all());

        $count = 0;
        $failed = [];

        foreach ($jenisAktif as $jenis) {
            if (!$request->hasFile("dokumen.$jenis")) continue;
            $file = $request->file("dokumen.$jenis");

            if ($this->formatTidakDiizinkan($file)) {
                $failed[] = DokumenPeserta::JENIS[$jenis] . ' (MP4/MP3 tidak diizinkan)';
                continue;
            }

            if ($this->simpanDokumen($file, $user->id, $user->name, $jenis)) {
                $count++;
            } else {
                $failed[] = DokumenPeserta::JENIS[$jenis] . ' (gagal disimpan)';
            }
        }

        $response = back();
        if ($count > 0) {
            $response->with('success', $count . ' dokumen berhasil disimpan.');
        }
        if ($failed) {
            $response->with('error', 'Dokumen tidak diproses: ' . implode(', ', $failed) . '.');
        } elseif ($count === 0) {
            $response->with('error', 'Tidak ada file yang dipilih.');
        }

        return $response;
    }

    public function upload(Request $request)
    {
        $jenisAktif = $this->jenisAktif($this->sertifikatAktif());
        $request->validate([
            'jenis' => ['required', 'in:' . implode(',', $jenisAktif)],
            'file'  => ['required', 'file', 'max:2048'],
        ]);

        $user  = auth()->user();
        $jenis = $request->jenis;

        $rekrutmenAktif = Rekrutmen::where('is_aktif', true)->latest()->first();
        if ($rekrutmenAktif) {
            $sudahDaftar = Pendaftaran::where('user_id', $user->id)
                ->where('rekrutmen_id', $rekrutmenAktif->id)->exists();
            if ($sudahDaftar) return back()->with('error', 'Dokumen tidak bisa diubah setelah mendaftar.');
        }

        if ($this->formatTidakDiizinkan($request->file('file'))) {
            return back()->with('error', 'Format MP4 dan MP3 tidak diizinkan.');
        }

        if (!$this->simpanDokumen($request->file('file'), $user->id, $user->name, $jenis)) {
            return back()->with('error', 'Dokumen gagal disimpan. Silakan coba unggah ulang.');
        }

        return back()->with('success', 'Dokumen berhasil diupload.');
    }

    private function formatTidakDiizinkan(UploadedFile $file): bool
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $mime = strtolower((string) $file->getMimeType());

        return in_array($extension, ['mp4', 'mp3'], true)
            || in_array($mime, ['video/mp4', 'audio/mp4', 'audio/mpeg', 'audio/mp3', 'audio/x-mp3'], true);
    }

    private function simpanDokumen(UploadedFile $file, int $userId, string $userName, string $jenis): bool
    {
        $extension = strtolower($file->getClientOriginalExtension());
        $folder = 'dokumen/' . $userId . '_' . Str::slug($userName);
        $path = $file->storeAs($folder, $jenis . '_' . Str::uuid() . '.' . $extension, 'local');

        if ($path === false) {
            return false;
        }

        $dokumenLama = DokumenPeserta::where('user_id', $userId)->where('jenis', $jenis)->first();
        $pathLama = $dokumenLama?->path;
        $data = [
            'path' => $path,
            'nama_file' => $file->getClientOriginalName(),
        ];

        if ($dokumenLama) {
            $dokumenLama->update($data);
        } else {
            DokumenPeserta::create($data + [
                'user_id' => $userId,
                'jenis' => $jenis,
            ]);
        }

        if ($pathLama) {
            $this->deleteFile($pathLama);
        }

        return true;
    }

    public function lihat(string $jenis)
    {
        abort_unless(in_array($jenis, self::JENIS_LIST), 422);
        $dok = DokumenPeserta::where('user_id', auth()->id())->where('jenis', $jenis)->firstOrFail();
        [$content, $mime] = $this->readFile($dok->path);
        return response($content, 200)
            ->header('Content-Type', $mime)
            ->header('Content-Disposition', 'inline; filename="' . $dok->nama_file . '"');
    }

    public function lihatAdmin(DokumenPeserta $dokumenPeserta)
    {
        abort_unless(auth()->user()->isAdmin() || auth()->user()->isPanitia(), 403);
        [$content, $mime] = $this->readFile($dokumenPeserta->path);
        return response($content, 200)
            ->header('Content-Type', $mime)
            ->header('Content-Disposition', 'inline; filename="' . $dokumenPeserta->nama_file . '"');
    }

    public function hapus(Request $request, string $jenis)
    {
        abort_unless(in_array($jenis, self::JENIS_LIST), 422);
        $user = auth()->user();

        $rekrutmenAktif = Rekrutmen::where('is_aktif', true)->latest()->first();
        if ($rekrutmenAktif) {
            $sudahDaftar = Pendaftaran::where('user_id', $user->id)
                ->where('rekrutmen_id', $rekrutmenAktif->id)->exists();
            if ($sudahDaftar) return back()->with('error', 'Dokumen tidak bisa dihapus setelah mendaftar.');
        }

        $dok = DokumenPeserta::where('user_id', $user->id)->where('jenis', $jenis)->first();
        if ($dok) {
            $this->deleteFile($dok->path);
            $dok->delete();
            return back()->with('success', 'Dokumen berhasil dihapus.');
        }

        return back()->with('error', 'Dokumen tidak ditemukan.');
    }

    private function jenisAktif(bool $sertifikatAktif): array
    {
        return array_values(array_filter(
            self::JENIS_LIST,
            fn (string $jenis) => $jenis !== 'sertifikat' || $sertifikatAktif
        ));
    }

    private function sertifikatAktif(): bool
    {
        return (bool) (Pengaturan::ambil()->sertifikat_aktif ?? true);
    }

    // ── Helper: baca file — cek storage/app/private dulu ─────────────
    private function readFile(string $path): array
    {
        // Laravel 11: local disk → storage/app/private
        $privateFull = storage_path('app/private/' . $path);
        if (file_exists($privateFull)) {
            return [file_get_contents($privateFull), mime_content_type($privateFull)];
        }

        // Fallback: storage/app
        if (Storage::disk('local')->exists($path)) {
            return [Storage::disk('local')->get($path), Storage::disk('local')->mimeType($path)];
        }

        // Fallback: storage/app/public
        if (Storage::disk('public')->exists($path)) {
            return [Storage::disk('public')->get($path), Storage::disk('public')->mimeType($path)];
        }

        abort(404, 'File dokumen tidak ditemukan.');
    }

    // ── Helper: hapus file — cek storage/app/private dulu ────────────
    private function deleteFile(string $path): void
    {
        $privateFull = storage_path('app/private/' . $path);
        if (file_exists($privateFull)) { unlink($privateFull); return; }
        if (Storage::disk('local')->exists($path)) { Storage::disk('local')->delete($path); return; }
        if (Storage::disk('public')->exists($path)) { Storage::disk('public')->delete($path); }
    }
}