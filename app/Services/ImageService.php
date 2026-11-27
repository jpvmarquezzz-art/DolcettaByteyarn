<?php

namespace App\Services;

use CodeIgniter\HTTP\Files\UploadedFile;
use RuntimeException;

class ImageService
{
    public const MAX_BYTES = 2 * 1024 * 1024;

    public const PRODUCT_SIZE = 800;
    public const AVATAR_SIZE  = 256;

    private const ALLOWED_MIMES = [
        'image/jpeg' => IMAGETYPE_JPEG,
        'image/png'  => IMAGETYPE_PNG,
        'image/webp' => IMAGETYPE_WEBP,
    ];

    public function getSupportedMimes(): array
    {
        if (! extension_loaded('gd') || ! function_exists('gd_info')) {
            throw new RuntimeException('Image processing is unavailable because the PHP GD extension is not enabled.');
        }

        $info      = gd_info();
        $supported = [];

        if (! empty($info['JPEG Support'])) {
            $supported[] = 'image/jpeg';
        }
        if (! empty($info['PNG Support'])) {
            $supported[] = 'image/png';
        }
        if (! empty($info['WebP Support'])) {
            $supported[] = 'image/webp';
        }

        if ($supported === []) {
            throw new RuntimeException('PHP GD is loaded, but JPEG, PNG, and WebP codecs are unavailable.');
        }

        return $supported;
    }

    public function storeProductImage(UploadedFile $file): string
    {
        return $this->processUpload($file, 'uploads/products', self::PRODUCT_SIZE);
    }

    public function storeAvatarImage(UploadedFile $file): string
    {
        return $this->processUpload($file, 'uploads/avatars', self::AVATAR_SIZE);
    }

    public function prepareSquareJpegFromFile(string $sourcePath, string $destinationPath, int $targetSize): void
    {
        $this->getSupportedMimes();

        if (! is_file($sourcePath)) {
            throw new RuntimeException('Source image file not found: ' . $sourcePath);
        }

        $imageInfo = @getimagesize($sourcePath);
        if ($imageInfo === false || empty($imageInfo[0]) || empty($imageInfo[1])) {
            throw new RuntimeException('Source file is not a valid image.');
        }

        $sourceImage = $this->createGdImage($sourcePath, (int) $imageInfo[2]);

        try {
            $this->saveSquareJpeg($sourceImage, (int) $imageInfo[0], (int) $imageInfo[1], $destinationPath, $targetSize);
        } finally {
            imagedestroy($sourceImage);
        }
    }

    public function deleteOwnedUpload(?string $relativePath): void
    {
        if ($relativePath === null) {
            return;
        }

        $normalized = ltrim(str_replace('\\', '/', trim($relativePath)), '/');
        if (
            ! str_starts_with($normalized, 'uploads/products/')
            && ! str_starts_with($normalized, 'uploads/avatars/')
        ) {
            return;
        }

        if (str_contains($normalized, '..')) {
            return;
        }

        $fullPath = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $normalized);
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    private function processUpload(UploadedFile $file, string $relativeDir, int $targetSize): string
    {
        $supportedMimes = $this->getSupportedMimes();

        if (! $file->isValid()) {
            throw new RuntimeException('The uploaded image could not be received: ' . $file->getErrorString());
        }

        if ($file->hasMoved()) {
            throw new RuntimeException('The uploaded image was already moved.');
        }

        if ($file->getSize() <= 0 || $file->getSize() > self::MAX_BYTES) {
            throw new RuntimeException('Image must be 2 MB or smaller.');
        }

        $tempPath = $file->getTempName();
        if ($tempPath === '' || ! is_file($tempPath)) {
            throw new RuntimeException('Temporary upload file is missing.');
        }

        $detectedMime = $this->detectMime($tempPath);
        if ($detectedMime === null || ! isset(self::ALLOWED_MIMES[$detectedMime]) || ! in_array($detectedMime, $supportedMimes, true)) {
            throw new RuntimeException('Unsupported image format. Please upload a valid JPEG, PNG, or WebP image.');
        }

        $imageInfo = @getimagesize($tempPath);
        if ($imageInfo === false || empty($imageInfo[0]) || empty($imageInfo[1])) {
            throw new RuntimeException('The uploaded file could not be decoded as an image.');
        }

        $imageType = (int) $imageInfo[2];
        if ($imageType !== self::ALLOWED_MIMES[$detectedMime]) {
            throw new RuntimeException('The image content does not match a supported JPEG, PNG, or WebP format.');
        }

        $targetDir = FCPATH . str_replace('/', DIRECTORY_SEPARATOR, $relativeDir);
        if (! is_dir($targetDir) && ! mkdir($targetDir, 0755, true) && ! is_dir($targetDir)) {
            throw new RuntimeException('Could not prepare the image upload directory.');
        }

        $filename        = bin2hex(random_bytes(16)) . '.jpg';
        $relativePath    = $relativeDir . '/' . $filename;
        $destinationPath = $targetDir . DIRECTORY_SEPARATOR . $filename;

        $sourceImage = $this->createGdImage($tempPath, $imageType);

        try {
            $this->saveSquareJpeg($sourceImage, (int) $imageInfo[0], (int) $imageInfo[1], $destinationPath, $targetSize);
        } catch (\Throwable $e) {
            if (is_file($destinationPath)) {
                @unlink($destinationPath);
            }
            throw $e;
        } finally {
            imagedestroy($sourceImage);
        }

        return $relativePath;
    }

    private function detectMime(string $filePath): ?string
    {
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo !== false) {
                $mime = finfo_file($finfo, $filePath);
                finfo_close($finfo);

                return is_string($mime) ? strtolower($mime) : null;
            }
        }

        $mime = mime_content_type($filePath);

        return is_string($mime) ? strtolower($mime) : null;
    }

    private function createGdImage(string $path, int $imageType)
    {
        $img = match ($imageType) {
            IMAGETYPE_JPEG => @imagecreatefromjpeg($path),
            IMAGETYPE_PNG  => @imagecreatefrompng($path),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            default        => false,
        };

        if ($img === false) {
            throw new RuntimeException('The uploaded image appears corrupted or cannot be decoded.');
        }

        return $img;
    }

    private function saveSquareJpeg($source, int $srcW, int $srcH, string $destinationPath, int $targetSize): void
    {
        $dir = dirname($destinationPath);
        if (! is_dir($dir) && ! mkdir($dir, 0755, true) && ! is_dir($dir)) {
            throw new RuntimeException('Could not create target directory for image.');
        }

        $cropSize = min($srcW, $srcH);
        $srcX     = (int) floor(($srcW - $cropSize) / 2);
        $srcY     = (int) floor(($srcH - $cropSize) / 2);

        $canvas = imagecreatetruecolor($targetSize, $targetSize);
        if ($canvas === false) {
            throw new RuntimeException('Could not allocate image canvas.');
        }

        try {

            $bg = imagecolorallocate($canvas, 255, 253, 246);
            imagefill($canvas, 0, 0, $bg);
            imagealphablending($canvas, true);

            $ok = imagecopyresampled(
                $canvas,
                $source,
                0,
                0,
                $srcX,
                $srcY,
                $targetSize,
                $targetSize,
                $cropSize,
                $cropSize
            );

            if (! $ok || ! imagejpeg($canvas, $destinationPath, 90)) {
                throw new RuntimeException('Failed to encode processed image.');
            }
        } finally {
            imagedestroy($canvas);
        }
    }
}
