<?php

declare(strict_types=1);

/**
 * Validates uploads and stores resized JPEG copies. Large images are scaled
 * down before they are written to disk.
 */
final class ImageProcessor
{
    public const MAX_EDGE = 2000;
    public const THUMB_EDGE = 900;
    public const MAX_BYTES = 12_000_000;

    /** @var list<string> */
    private const ALLOWED = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

    public function __construct(private string $uploadDir)
    {
        if (!is_dir($this->uploadDir) && !mkdir($this->uploadDir, 0700, true) && !is_dir($this->uploadDir)) {
            throw new RuntimeException('No se pudo crear la carpeta de imágenes.');
        }
    }

    /**
     * @param array<string, mixed> $file One entry from $_FILES
     * @return array{filename: string, thumb_filename: string, width: int, height: int, bytes: int, resized: bool}
     */
    public function storeUpload(array $file): array
    {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
        if ($error !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException($this->uploadError($error));
        }

        $tmp = (string) ($file['tmp_name'] ?? '');
        $size = (int) ($file['size'] ?? 0);
        if ($tmp === '' || !is_uploaded_file($tmp)) {
            throw new InvalidArgumentException('El archivo no llegó como una carga válida.');
        }
        if ($size <= 0 || $size > self::MAX_BYTES) {
            throw new InvalidArgumentException('La imagen debe pesar menos de 12 MB.');
        }

        return $this->storeFromPath($tmp, true);
    }

    /**
     * Store an image already on disk, used by setup and tests.
     *
     * @return array{filename: string, thumb_filename: string, width: int, height: int, bytes: int, resized: bool}
     */
    public function storeFromPath(string $path, bool $mustBeUpload = false): array
    {
        if ($mustBeUpload && !is_uploaded_file($path)) {
            throw new InvalidArgumentException('El archivo no llegó como una carga válida.');
        }
        if (!is_file($path)) {
            throw new InvalidArgumentException('No se encontró la imagen.');
        }

        $mime = $this->detectMime($path);
        if ($mime === null || !in_array($mime, self::ALLOWED, true)) {
            throw new InvalidArgumentException('Solo se aceptan imágenes JPEG, PNG, WebP o GIF.');
        }

        $image = $this->load($path, $mime);
        $width = imagesx($image);
        $height = imagesy($image);
        if ($width < 1 || $height < 1) {
            imagedestroy($image);
            throw new InvalidArgumentException('La imagen no tiene un tamaño válido.');
        }

        $resized = false;
        $longest = max($width, $height);
        if ($longest > self::MAX_EDGE) {
            $image = $this->scale($image, self::MAX_EDGE);
            $width = imagesx($image);
            $height = imagesy($image);
            $resized = true;
        }

        $token = bin2hex(random_bytes(8));
        $filename = $token . '.jpg';
        $thumbName = $token . '-thumb.jpg';
        $fullPath = $this->uploadDir . '/' . $filename;
        $thumbPath = $this->uploadDir . '/' . $thumbName;

        if (!imagejpeg($image, $fullPath, 82)) {
            imagedestroy($image);
            throw new RuntimeException('No se pudo guardar la imagen.');
        }

        $thumb = $this->scale($image, self::THUMB_EDGE);
        if (!imagejpeg($thumb, $thumbPath, 78)) {
            imagedestroy($image);
            imagedestroy($thumb);
            @unlink($fullPath);
            throw new RuntimeException('No se pudo guardar la miniatura.');
        }

        imagedestroy($image);
        imagedestroy($thumb);
        chmod($fullPath, 0600);
        chmod($thumbPath, 0600);

        return [
            'filename' => $filename,
            'thumb_filename' => $thumbName,
            'width' => $width,
            'height' => $height,
            'bytes' => (int) filesize($fullPath),
            'resized' => $resized,
        ];
    }

    public function delete(string $filename, string $thumbFilename): void
    {
        foreach ([$filename, $thumbFilename] as $name) {
            $safe = basename($name);
            $path = $this->uploadDir . '/' . $safe;
            if ($safe !== '' && is_file($path)) {
                unlink($path);
            }
        }
    }

    private function detectMime(string $path): ?string
    {
        if (class_exists('finfo')) {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($path);
            if (is_string($mime) && $mime !== '') {
                return $mime;
            }
        }

        $info = @getimagesize($path);
        if (!is_array($info) || !isset($info['mime']) || !is_string($info['mime'])) {
            return null;
        }

        return $info['mime'];
    }

    public function pathFor(string $filename): ?string
    {
        $safe = basename($filename);
        if ($safe === '' || $safe !== $filename || !preg_match('/^[a-f0-9]{16}(-thumb)?\.jpg$/', $safe)) {
            return null;
        }

        $path = $this->uploadDir . '/' . $safe;

        return is_file($path) ? $path : null;
    }

    /**
     * @return \GdImage
     */
    private function load(string $path, string $mime)
    {
        $image = match ($mime) {
            'image/jpeg' => @imagecreatefromjpeg($path),
            'image/png' => @imagecreatefrompng($path),
            'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false,
            'image/gif' => @imagecreatefromgif($path),
            default => false,
        };

        if ($image === false) {
            throw new InvalidArgumentException('No se pudo leer la imagen.');
        }

        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $image = $this->orientJpeg($image, $path);
        }

        $flat = imagecreatetruecolor(imagesx($image), imagesy($image));
        if ($flat === false) {
            imagedestroy($image);
            throw new RuntimeException('No se pudo preparar la imagen.');
        }
        $white = imagecolorallocate($flat, 255, 255, 255);
        imagefilledrectangle($flat, 0, 0, imagesx($image), imagesy($image), $white);
        imagecopy($flat, $image, 0, 0, 0, 0, imagesx($image), imagesy($image));
        imagedestroy($image);

        return $flat;
    }

    /**
     * @param \GdImage $image
     * @return \GdImage
     */
    private function orientJpeg($image, string $path)
    {
        $exif = @exif_read_data($path);
        $orientation = is_array($exif) ? (int) ($exif['Orientation'] ?? 1) : 1;
        $rotated = match ($orientation) {
            3 => imagerotate($image, 180, 0),
            6 => imagerotate($image, -90, 0),
            8 => imagerotate($image, 90, 0),
            default => $image,
        };

        if ($rotated === false) {
            return $image;
        }
        if ($rotated !== $image) {
            imagedestroy($image);
        }

        return $rotated;
    }

    /**
     * @param \GdImage $image
     * @return \GdImage
     */
    private function scale($image, int $maxEdge)
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $longest = max($width, $height);
        if ($longest <= $maxEdge) {
            $copy = imagecreatetruecolor($width, $height);
            if ($copy === false) {
                throw new RuntimeException('No se pudo copiar la imagen.');
            }
            imagecopy($copy, $image, 0, 0, 0, 0, $width, $height);

            return $copy;
        }

        $scale = $maxEdge / $longest;
        $newWidth = max(1, (int) round($width * $scale));
        $newHeight = max(1, (int) round($height * $scale));
        $scaled = imagecreatetruecolor($newWidth, $newHeight);
        if ($scaled === false) {
            throw new RuntimeException('No se pudo redimensionar la imagen.');
        }
        imagecopyresampled($scaled, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        return $scaled;
    }

    private function uploadError(int $error): string
    {
        return match ($error) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'La imagen supera el tamaño permitido.',
            UPLOAD_ERR_PARTIAL => 'La carga se interrumpió. Inténtalo de nuevo.',
            UPLOAD_ERR_NO_FILE => 'Elige una imagen para subir.',
            default => 'No se pudo recibir la imagen.',
        };
    }
}
