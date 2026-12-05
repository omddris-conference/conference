<?php
function takesSeat($statut) {
    return $statut == 'Pending' || $statut == 'Confirmed';
}

function statusChangeError($oldStatut, $newStatut, $remaining) {
    if ($oldStatut == $newStatut) {
        return '';
    }
    if (takesSeat($oldStatut) && $newStatut == 'Waiting') {
        return 'A registration that holds a seat cannot go back to the waiting list. Set it to Refused to free the seat.';
    }
    if (!takesSeat($oldStatut) && takesSeat($newStatut) && $remaining <= 0) {
        return 'No seats available. A seat must be freed before this registration can be set to ' . $newStatut . '.';
    }
    if ($oldStatut == 'Refused' && $newStatut == 'Waiting' && $remaining > 0) {
        return 'Seats are available, so set this registration to Pending instead of the waiting list.';
    }
    return '';
}

function promoteWaitingList($pdo) {
    $promoted = 0;
    while (remainingSeats($pdo) > 0) {
        $id = $pdo->query("SELECT id FROM inscriptions WHERE statut = 'Waiting' ORDER BY date_inscription, id LIMIT 1")->fetchColumn();
        if (!$id) {
            break;
        }
        $stmt = $pdo->prepare("UPDATE inscriptions SET statut = 'Pending' WHERE id = ?");
        $stmt->execute([$id]);
        $promoted++;
    }
    return $promoted;
}

function setFlash($type, $text) {
    $_SESSION['flash'] = ['type' => $type, 'text' => $text];
}

function showFlash() {
    if (isset($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . $flash['type'] . '">' . htmlspecialchars($flash['text']) . '</div>';
    }
}

function statusLabel($statut) {
    if ($statut == 'Waiting') {
        return 'Waiting list';
    }
    return $statut;
}

function statusBadge($statut) {
    if ($statut == 'Confirmed') {
        return '<span class="badge text-bg-success">Confirmed</span>';
    } elseif ($statut == 'Refused') {
        return '<span class="badge text-bg-danger">Refused</span>';
    } elseif ($statut == 'Waiting') {
        return '<span class="badge text-bg-secondary">Waiting list</span>';
    } else {
        return '<span class="badge text-bg-warning">Pending</span>';
    }
}
?>