<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class DokumenPendaftaran extends Model
{
    protected $table = 'dokumen_pendaftaran';

    protected $fillable = [
        'pendaftaran_id',
        'jenis',
        'path',
        'nama_file',
    ];

    // ─── Relasi ───────────────────────────────────────────────────
    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    // ─── Helpers ──────────────────────────────────────────────────
    public function getLabelAttribute(): string
    {
        return DokumenPeserta::JENIS[$this->jenis] ?? $this->jenis;
    }

    public function getUrlAttribute(): string
    {
        return asset('storage/' . $this->path);
    }

    public function getImageDataUriAttribute(): ?string
    {
        $image = $this->getImageFile();

        if ($image === null) {
            return null;
        }

        return 'data:' . $image['mime'] . ';base64,' . base64_encode($image['contents']);
    }

    public function getFotoKartuDataUriAttribute(): ?string
    {
        return $this->cropImageDataUri(2, 3, 600, 900);
    }

    public function getFotoKartu3x4DataUriAttribute(): ?string
    {
        return $this->cropImageDataUri(3, 4, 600, 800);
    }

    private function cropImageDataUri(int $ratioWidth, int $ratioHeight, int $targetWidth, int $targetHeight): ?string
    {
        $image = $this->getImageFile();

        if ($image === null) {
            return null;
        }

        $originalDataUri = 'data:' . $image['mime'] . ';base64,' . base64_encode($image['contents']);
        $dimensions = getimagesizefromstring($image['contents']);

        if ($dimensions === false || $dimensions[0] * $dimensions[1] > 12000000) {
            return $originalDataUri;
        }

        $source = imagecreatefromstring($image['contents']);
        if ($source === false) {
            return $originalDataUri;
        }

        $sourceWidth = imagesx($source);
        $sourceHeight = imagesy($source);
        $targetRatio = $ratioWidth / $ratioHeight;
        $sourceRatio = $sourceWidth / $sourceHeight;

        if ($sourceRatio > $targetRatio) {
            $cropWidth = (int) round($sourceHeight * $targetRatio);
            $cropX = (int) floor(($sourceWidth - $cropWidth) / 2);
            $cropY = 0;
            $cropHeight = $sourceHeight;
        } else {
            $cropWidth = $sourceWidth;
            $cropHeight = (int) round($sourceWidth / $targetRatio);
            $cropX = 0;
            $cropY = (int) floor(($sourceHeight - $cropHeight) / 2);
        }

        $cropped = imagecreatetruecolor($targetWidth, $targetHeight);
        if ($cropped === false) {
            imagedestroy($source);
            return $originalDataUri;
        }

        $white = imagecolorallocate($cropped, 255, 255, 255);
        imagefill($cropped, 0, 0, $white);
        $resampled = imagecopyresampled(
            $cropped,
            $source,
            0,
            0,
            $cropX,
            $cropY,
            $targetWidth,
            $targetHeight,
            $cropWidth,
            $cropHeight
        );

        imagedestroy($source);

        if (!$resampled) {
            imagedestroy($cropped);
            return $originalDataUri;
        }

        ob_start();
        $encoded = imagejpeg($cropped, null, 90);
        $croppedContents = ob_get_clean();
        imagedestroy($cropped);

        if (!$encoded || !is_string($croppedContents)) {
            return $originalDataUri;
        }

        return 'data:image/jpeg;base64,' . base64_encode($croppedContents);
    }

    private function getImageFile(): ?array
    {
        foreach (['local', 'public'] as $diskName) {
            $disk = Storage::disk($diskName);

            if (!$disk->exists($this->path)) {
                continue;
            }

            $mime = $disk->mimeType($this->path);
            if (!in_array($mime, ['image/jpeg', 'image/png'], true)) {
                return null;
            }

            return [
                'mime' => $mime,
                'contents' => $disk->get($this->path),
            ];
        }

        return null;
    }
}