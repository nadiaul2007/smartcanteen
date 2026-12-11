<?php
declare(strict_types=1);
session_start();

$host = 'localhost';
$db   = 'smartcanteen';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$db;charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    http_response_code(500);
    exit('Koneksi database gagal. Periksa pengaturan config.php dan pastikan database sudah diimpor.');
}

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
function rupiah(int|float $value): string {
    return 'Rp' . number_format((float)$value, 0, ',', '.');
}
function redirect(string $path): never {
    header("Location: $path");
    exit;
}
function is_admin(): bool {
    return isset($_SESSION['admin_id']);
}
function require_admin(): void {
    if (!is_admin()) redirect('login.php');
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function verify_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(403);
        exit('Permintaan tidak valid. Silakan kembali dan coba lagi.');
    }
}
function cart_count(): int {
    return array_sum($_SESSION['cart'] ?? []);
}
function cart_total(PDO $pdo): int {
    $total = 0;
    foreach (($_SESSION['cart'] ?? []) as $id => $qty) {
        $stmt = $pdo->prepare('SELECT price FROM products WHERE id = ? AND is_available = 1');
        $stmt->execute([(int)$id]);
        $product = $stmt->fetch();
        if ($product) $total += (int)$product['price'] * (int)$qty;
    }
    return $total;
}
