<?php
$dotenv = parse_ini_file(__DIR__ . '/.env');

$host = 'mysql';
$db = $dotenv['MYSQL_DATABASE'];
$user = $dotenv['MYSQL_USER'];
$pass = $dotenv['MYSQL_PASSWORD'];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
