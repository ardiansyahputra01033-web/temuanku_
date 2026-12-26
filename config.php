<?php

declare(strict_types=1);
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
    session_start();
}
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$DB_HOST = 'localhost';
$DB_USER = 'root';
$DB_PASS = '';
$DB_NAME = 'temuanku';
try {
    $db = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
    $db->set_charset('utf8mb4');
} catch (Throwable $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa config.php dan pastikan database temuanku sudah diimpor. Detail: ' . htmlspecialchars($e->getMessage()));
}
function e($v): string
{
    return htmlspecialchars((string)($v ?? ''), ENT_QUOTES, 'UTF-8');
}
function go(string $url): never
{
    header('Location: ' . $url);
    exit;
}
function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_check(): void
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('Sesi formulir kedaluwarsa. Muat ulang halaman dan coba lagi.');
    }
}
function user(): ?array
{
    return $_SESSION['user'] ?? null;
}
function logged(): void
{
    if (!user()) go('login.php');
}
function admin_only(): void
{
    logged();
    if ((user()['role'] ?? '') !== 'admin') {
        http_response_code(403);
        exit('Akses khusus admin.');
    }
}
function flash(string $type, string $message): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}
function show_flash(): void
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="toast-msg ' . e($f['type']) . '">' . e($f['message']) . '</div>';
    }
}
function count_rows(mysqli $db, string $sql, string $types = '', array $params = []): int
{
    $st = $db->prepare($sql);
    if ($types) $st->bind_param($types, ...$params);
    $st->execute();
    $r = $st->get_result()->fetch_row();
    $st->close();
    return (int)($r[0] ?? 0);
}
