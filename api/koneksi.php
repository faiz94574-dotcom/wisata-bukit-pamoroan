<?php
// Koneksi Database Supabase (PostgreSQL) menggunakan PDO
$host = getenv('SUPABASE_DB_HOST') ?: 'db.djsxmmuvbdzfztwapyun.supabase.co';
$db   = getenv('SUPABASE_DB_NAME') ?: 'postgres';
$user = getenv('SUPABASE_DB_USER') ?: 'postgres';
$pass = getenv('SUPABASE_DB_PASSWORD') ?: '';
$port = getenv('SUPABASE_DB_PORT') ?: '5432';

// Jika menggunakan Supabase Connection String (DATABASE_URL)
$database_url = getenv('DATABASE_URL');
if ($database_url) {
    $dbopts = parse_url($database_url);
    $host = $dbopts["host"] ?? $host;
    $port = $dbopts["port"] ?? $port;
    $db   = ltrim($dbopts["path"] ?? $db, '/');
    $user = $dbopts["user"] ?? $user;
    $pass = $dbopts["pass"] ?? $pass;
}

try {
    $dsn = "pgsql:host=$host;port=$port;dbname=$db;sslmode=require";
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Koneksi Database Gagal: " . $e->getMessage());
}
?>
