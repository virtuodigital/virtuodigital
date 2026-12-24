<?php

declare(strict_types=1);

/**
 * Password login for one landing-page owner. Jesus and Joel have separate sessions.
 */
final class Auth
{
    private const MAX_ATTEMPTS = 8;
    private const WINDOW_SECONDS = 900;

    public function __construct(
        private Database $db,
        private string $site,
    ) {
    }

    public function startSession(): void
    {
        if (session_status() === PHP_SESSION_ACTIVE) {
            return;
        }

        $this->ensureSessionSavePath();

        $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
        session_name('vd_' . $this->site);
        session_set_cookie_params([
            'lifetime' => 0,
            'path' => '/' . $this->site,
            'secure' => $secure,
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        session_start();
    }

    /**
     * Some hosts leave session.save_path empty or unwritable.
     * Keep owner sessions in the private data folder in that case.
     */
    private function ensureSessionSavePath(): void
    {
        $configured = session_save_path();
        $path = $configured;
        if (str_contains($configured, ';')) {
            $parts = explode(';', $configured);
            $path = (string) end($parts);
        }

        if ($path !== '' && is_dir($path) && is_writable($path)) {
            return;
        }

        $fallback = storage_dir() . '/sessions';
        if (!is_dir($fallback) && !mkdir($fallback, 0700, true) && !is_dir($fallback)) {
            throw new RuntimeException('No se pudo preparar el directorio de sesiones.');
        }
        chmod($fallback, 0700);
        session_save_path($fallback);
    }

    public function check(): bool
    {
        return isset($_SESSION['owner_site']) && $_SESSION['owner_site'] === $this->site;
    }

    public function requireOwner(): void
    {
        if (!$this->check()) {
            redirect('/' . $this->site . '/admin/login.php');
        }
    }

    public function hasPassword(): bool
    {
        $row = $this->db->one('SELECT password_hash FROM owners WHERE site = :site', ['site' => $this->site]);

        return $row !== null && is_string($row['password_hash']) && $row['password_hash'] !== '';
    }

    public function setPassword(string $password): void
    {
        if (strlen($password) < 10) {
            throw new InvalidArgumentException('La contraseña debe tener al menos 10 caracteres.');
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);
        $now = gmdate('c');
        $existing = $this->db->one('SELECT site FROM owners WHERE site = :site', ['site' => $this->site]);
        if ($existing === null) {
            $this->db->run(
                'INSERT INTO owners (site, password_hash, updated_at) VALUES (:site, :hash, :updated)',
                ['site' => $this->site, 'hash' => $hash, 'updated' => $now]
            );
            return;
        }

        $this->db->run(
            'UPDATE owners SET password_hash = :hash, updated_at = :updated WHERE site = :site',
            ['site' => $this->site, 'hash' => $hash, 'updated' => $now]
        );
    }

    public function attempt(string $password): bool
    {
        if ($this->tooManyAttempts()) {
            return false;
        }

        $row = $this->db->one('SELECT password_hash FROM owners WHERE site = :site', ['site' => $this->site]);
        $hash = is_array($row) ? (string) $row['password_hash'] : '';
        $ok = $hash !== '' && password_verify($password, $hash);

        $this->db->run(
            'INSERT INTO login_attempts (site, ip, attempted_at) VALUES (:site, :ip, :at)',
            ['site' => $this->site, 'ip' => client_ip(), 'at' => time()]
        );

        if (!$ok) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['owner_site'] = $this->site;
        $_SESSION['csrf'] = bin2hex(random_bytes(32));

        return true;
    }

    public function tooManyAttempts(): bool
    {
        $since = time() - self::WINDOW_SECONDS;
        $row = $this->db->one(
            'SELECT COUNT(*) AS total FROM login_attempts
             WHERE site = :site AND ip = :ip AND attempted_at >= :since',
            ['site' => $this->site, 'ip' => client_ip(), 'since' => $since]
        );

        return (int) ($row['total'] ?? 0) >= self::MAX_ATTEMPTS;
    }

    public function logout(): void
    {
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', [
                'expires' => time() - 42000,
                'path' => $params['path'],
                'secure' => (bool) $params['secure'],
                'httponly' => (bool) $params['httponly'],
                'samesite' => $params['samesite'] ?? 'Lax',
            ]);
        }
        session_destroy();
    }
}
