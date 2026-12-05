<?php
$conf = $pdo->query('SELECT * FROM conference_info WHERE id = 1')->fetch(PDO::FETCH_ASSOC);

function clean($value) {
    return trim(strip_tags($value));
}

function takenSeats($pdo) {
    return $pdo->query("SELECT COUNT(*) FROM inscriptions WHERE statut = 'Pending' OR statut = 'Confirmed'")->fetchColumn();
}

function remainingSeats($pdo) {
    $capacity = $pdo->query('SELECT capacite FROM conference_info WHERE id = 1')->fetchColumn();
    if ($capacity == '') {
        return PHP_INT_MAX;
    }
    return $capacity - takenSeats($pdo);
}

function hasSeatLimit($conf) {
    if ($conf['capacite'] == '') {
        return false;
    }
    return true;
}

function lockSeats($pdo) {
    $locked = $pdo->query("SELECT GET_LOCK('conference_seats', 10)")->fetchColumn();
    if ($locked != 1) {
        die('The server is busy, please go back and try again.');
    }
}

function unlockSeats($pdo) {
    $pdo->query("SELECT RELEASE_LOCK('conference_seats')");
}
?>