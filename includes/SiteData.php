<?php

declare(strict_types=1);

/**
 * Read and write helpers for the two family pages.
 */
final class SiteData
{
    public function __construct(private Database $db)
    {
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function jesusCategories(): array
    {
        return $this->db->all('SELECT * FROM jesus_categories ORDER BY sort_order, id');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function jesusImages(?int $categoryId = null, bool $publishedOnly = true): array
    {
        $sql = 'SELECT jesus_images.*, jesus_categories.name AS category_name, jesus_categories.slug AS category_slug
                FROM jesus_images
                LEFT JOIN jesus_categories ON jesus_categories.id = jesus_images.category_id
                WHERE 1 = 1';
        $params = [];
        if ($publishedOnly) {
            $sql .= ' AND jesus_images.is_published = 1';
        }
        if ($categoryId !== null) {
            $sql .= ' AND jesus_images.category_id = :category_id';
            $params['category_id'] = $categoryId;
        }
        $sql .= ' ORDER BY jesus_images.sort_order, jesus_images.id';

        return $this->db->all($sql, $params);
    }

    public function nextSort(string $table): int
    {
        $allowed = ['jesus_images', 'jesus_categories', 'joel_photos', 'joel_shoots', 'joel_experience'];
        if (!in_array($table, $allowed, true)) {
            throw new InvalidArgumentException('Tabla no permitida.');
        }
        $row = $this->db->one('SELECT COALESCE(MAX(sort_order), 0) AS max_sort FROM ' . $table);

        return (int) ($row['max_sort'] ?? 0) + 1;
    }

    /**
     * @param list<int> $ids
     */
    public function reorder(string $table, array $ids): void
    {
        $allowed = ['jesus_images', 'jesus_categories', 'joel_photos', 'joel_shoots', 'joel_experience'];
        if (!in_array($table, $allowed, true)) {
            throw new InvalidArgumentException('Tabla no permitida.');
        }

        $order = 1;
        foreach ($ids as $id) {
            if ($id < 1) {
                continue;
            }
            $this->db->run(
                'UPDATE ' . $table . ' SET sort_order = :sort_order WHERE id = :id',
                ['sort_order' => $order, 'id' => $id]
            );
            $order++;
        }
    }

    public function move(string $table, int $id, string $direction): void
    {
        $allowed = ['jesus_images', 'jesus_categories', 'joel_photos', 'joel_shoots', 'joel_experience'];
        if (!in_array($table, $allowed, true) || !in_array($direction, ['up', 'down'], true)) {
            throw new InvalidArgumentException('Movimiento no permitido.');
        }

        $rows = $this->db->all('SELECT id FROM ' . $table . ' ORDER BY sort_order, id');
        $ids = array_map(static fn (array $row): int => (int) $row['id'], $rows);
        $index = array_search($id, $ids, true);
        if ($index === false) {
            return;
        }

        $swapWith = $direction === 'up' ? $index - 1 : $index + 1;
        if (!isset($ids[$swapWith])) {
            return;
        }

        [$ids[$index], $ids[$swapWith]] = [$ids[$swapWith], $ids[$index]];
        $this->reorder($table, $ids);
    }

    public function joelSetting(string $key, string $default = ''): string
    {
        $row = $this->db->one('SELECT value FROM joel_settings WHERE key = :key', ['key' => $key]);

        return $row === null ? $default : (string) $row['value'];
    }

    /**
     * @return array<string, string>
     */
    public function joelSettings(): array
    {
        $rows = $this->db->all('SELECT key, value FROM joel_settings');
        $settings = [];
        foreach ($rows as $row) {
            $settings[(string) $row['key']] = (string) $row['value'];
        }

        return $settings;
    }

    public function saveJoelSetting(string $key, string $value): void
    {
        // Live SQLite is 3.7.17, which does not support UPSERT.
        $existing = $this->db->one(
            'SELECT key FROM joel_settings WHERE key = :key',
            ['key' => $key]
        );
        if ($existing === null) {
            $this->db->run(
                'INSERT INTO joel_settings (key, value) VALUES (:key, :value)',
                ['key' => $key, 'value' => $value]
            );
            return;
        }

        $this->db->run(
            'UPDATE joel_settings SET value = :value WHERE key = :key',
            ['key' => $key, 'value' => $value]
        );
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function joelShoots(bool $publishedOnly = true): array
    {
        $sql = 'SELECT * FROM joel_shoots';
        if ($publishedOnly) {
            $sql .= ' WHERE is_published = 1';
        }
        $sql .= ' ORDER BY sort_order, id';

        return $this->db->all($sql);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function joelPhotos(?int $shootId = null, bool $publishedOnly = true): array
    {
        $sql = 'SELECT joel_photos.*, joel_shoots.title AS shoot_title
                FROM joel_photos
                LEFT JOIN joel_shoots ON joel_shoots.id = joel_photos.shoot_id
                WHERE 1 = 1';
        $params = [];
        if ($publishedOnly) {
            $sql .= ' AND joel_photos.is_published = 1';
        }
        if ($shootId !== null) {
            $sql .= ' AND joel_photos.shoot_id = :shoot_id';
            $params['shoot_id'] = $shootId;
        }
        $sql .= ' ORDER BY joel_photos.sort_order, joel_photos.id';

        return $this->db->all($sql, $params);
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function joelExperience(bool $publishedOnly = true): array
    {
        $sql = 'SELECT * FROM joel_experience';
        if ($publishedOnly) {
            $sql .= ' WHERE is_published = 1';
        }
        $sql .= ' ORDER BY sort_order, id';

        return $this->db->all($sql);
    }
}
