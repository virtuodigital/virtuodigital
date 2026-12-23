<?php

declare(strict_types=1);

/**
 * Focused checks for image resizing, schema, and password hashing.
 * Uses an in-memory-style temporary SQLite file.
 */

require_once dirname(__DIR__) . '/includes/bootstrap.php';

$failures = 0;

function expect(bool $condition, string $message): void
{
    global $failures;
    if ($condition) {
        echo "ok  {$message}\n";
        return;
    }
    $failures++;
    echo "FAIL  {$message}\n";
}

$tmp = sys_get_temp_dir() . '/vd-test-' . bin2hex(random_bytes(4));
mkdir($tmp, 0700, true);
$uploadDir = $tmp . '/uploads';
mkdir($uploadDir, 0700, true);

$source = $tmp . '/large.jpg';
$image = imagecreatetruecolor(2400, 1200);
$color = imagecolorallocate($image, 40, 90, 140);
imagefilledrectangle($image, 0, 0, 2399, 1199, $color);
imagejpeg($image, $source, 90);
imagedestroy($image);

$processor = new ImageProcessor($uploadDir);
$stored = $processor->storeFromPath($source);
expect($stored['resized'] === true, 'large image is marked as resized');
expect(max($stored['width'], $stored['height']) === 2000, 'longest edge is reduced to 2000 px');
expect($stored['width'] === 2000 && $stored['height'] === 1000, 'aspect ratio is preserved');
expect(is_file($uploadDir . '/' . $stored['filename']), 'resized jpeg is stored');
expect(is_file($uploadDir . '/' . $stored['thumb_filename']), 'thumbnail is stored');

$small = $tmp . '/small.jpg';
$image = imagecreatetruecolor(640, 480);
imagejpeg($image, $small, 90);
imagedestroy($image);
$smallStored = $processor->storeFromPath($small);
expect($smallStored['resized'] === false, 'small image is not upscaled or marked resized');
expect($smallStored['width'] === 640 && $smallStored['height'] === 480, 'small image keeps its size');

$text = $tmp . '/note.txt';
file_put_contents($text, 'no es una imagen');
$rejected = false;
try {
    $processor->storeFromPath($text);
} catch (InvalidArgumentException) {
    $rejected = true;
}
expect($rejected, 'non-image uploads are rejected');

$dbPath = $tmp . '/test.sqlite';
$db = Database::connect($dbPath);
$db->migrate(dirname(__DIR__) . '/db/schema.sql');
$auth = new Auth($db, 'jesus');
$auth->setPassword('clave-segura-1');
$row = $db->one('SELECT password_hash FROM owners WHERE site = :site', ['site' => 'jesus']);
expect(is_array($row) && password_verify('clave-segura-1', (string) $row['password_hash']), 'owner password is stored with password_hash');
expect(is_array($row) && !str_contains((string) $row['password_hash'], 'clave-segura-1'), 'plain password is not stored');

$data = new SiteData($db);
$data->saveJoelSetting('hero_role', 'Modelo y actor');
$data->saveJoelSetting('hero_role', 'Actor');
expect($data->joelSetting('hero_role') === 'Actor', 'joel settings update without UPSERT');

clearstatcache(true, $dbPath);
$perms = fileperms($dbPath) & 0777;
expect($perms === 0600, 'sqlite file permissions are 0600');

echo $failures === 0 ? "All checks passed.\n" : "{$failures} checks failed.\n";
exit($failures === 0 ? 0 : 1);
