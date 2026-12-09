<?php
declare(strict_types=1);
$host = 'localhost';
$db   = 'diamond_cloths_shop';
$user = 'root';
$pass = '';
$pdo = null;
try {
    $pdo = new PDO(
        "mysql:host={$host};dbname={$db};charset=utf8mb4",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
    );
} catch (PDOException $e) {
    // Pages remain viewable if the database has not been imported yet.
    error_log('Diamond Cloths Shop DB: ' . $e->getMessage());
}
function e(?string $value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function money($amount): string { return '₹' . number_format((float)$amount, 0); }
