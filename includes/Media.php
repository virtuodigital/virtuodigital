<?php

declare(strict_types=1);

/**
 * Streams a stored image after checking that it belongs to the requested site.
 */
final class Media
{
    public function __construct(
        private Database $db,
        private ImageProcessor $images,
        private string $site,
    ) {
    }

    public function serve(int $id, bool $thumb, bool $owner): void
    {
        $row = match ($this->site) {
            'jesus' => $this->db->one(
                'SELECT filename, thumb_filename, is_published FROM jesus_images WHERE id = :id',
                ['id' => $id]
            ),
            'joel' => $this->db->one(
                'SELECT filename, thumb_filename, is_published FROM joel_photos WHERE id = :id',
                ['id' => $id]
            ),
            default => null,
        };

        if ($row === null) {
            $this->missing();
        }

        if ((int) $row['is_published'] !== 1 && !$owner) {
            $this->missing();
        }

        $filename = $thumb ? (string) $row['thumb_filename'] : (string) $row['filename'];
        $path = $this->images->pathFor($filename);
        if ($path === null) {
            $this->missing();
        }

        send_security_headers();
        header('Content-Type: image/jpeg');
        header('Content-Length: ' . (string) filesize($path));
        header('Cache-Control: private, max-age=86400');
        header('X-Content-Type-Options: nosniff');
        readfile($path);
        exit;
    }

    private function missing(): never
    {
        http_response_code(404);
        header('Content-Type: text/plain; charset=UTF-8');
        exit('Imagen no encontrada');
    }
}
