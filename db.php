<?php
session_start();

$host = 'localhost';
$dbname = 'conference_db';
$user = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $user, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die('Database connection error: ' . $e->getMessage());
}

$conf = $pdo->query('SELECT * FROM conference_info WHERE id = 1')->fetch(PDO::FETCH_ASSOC);

function clean($value)
{
    return trim(strip_tags($value));
}
