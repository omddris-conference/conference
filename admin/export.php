<?php
session_start();
include '../db.php';
include '../functions.php';
include 'check.php';

$registrations = $pdo->query('SELECT * FROM inscriptions ORDER BY date_inscription')->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="registrations.csv"');

$file = fopen('php://output', 'w');
fwrite($file, "\xEF\xBB\xBF");
fputcsv($file, ['Last name', 'First name', 'Email', 'Phone', 'Organization', 'Category', 'Sessions', 'Status', 'Date'], ';', '"', '');

foreach ($registrations as $r) {
    fputcsv($file, [$r['nom'], $r['prenom'], $r['email'], $r['telephone'], $r['organisation'], $r['categorie'], $r['sessions'], $r['statut'], $r['date_inscription']], ';', '"', '');
}

fclose($file);
?>