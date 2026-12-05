<?php
include 'db.php';
include 'functions.php';

$sessions = $pdo->query('SELECT * FROM programme ORDER BY jour, heure_debut')->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<section class="page-title">
    <div class="container">
        <h1 class="fw-bold">Programme</h1>
        <p class="mb-0">Sessions organized by day and time.</p>
    </div>
</section>

<section class="container">
    <?php
    $currentDay = '';
    foreach ($sessions as $s) {
        if ($s['jour'] != $currentDay) {
            if ($currentDay != '') {
                echo '</tbody></table></div></div>';
            }
            $currentDay = $s['jour'];
            echo '<div class="card mb-4">';
            echo '<div class="card-header bg-primary text-white fw-bold">' . date('l d/m/Y', strtotime($s['jour'])) . '</div>';
            echo '<div class="table-responsive"><table class="table table-hover align-middle mb-0">';
            echo '<thead class="table-light"><tr><th>Time</th><th>Session</th><th>Speaker</th><th>Room</th></tr></thead><tbody>';
        }
    ?>
        <tr>
            <td class="text-nowrap fw-semibold"><?php echo substr($s['heure_debut'], 0, 5) . ' - ' . substr($s['heure_fin'], 0, 5); ?></td>
            <td><?php echo htmlspecialchars($s['titre']); ?></td>
            <td><?php echo htmlspecialchars($s['intervenant'] ?? ''); ?></td>
            <td><span class="badge text-bg-light border"><?php echo htmlspecialchars($s['salle']); ?></span></td>
        </tr>
    <?php
    }
    if ($currentDay != '') {
        echo '</tbody></table></div></div>';
    }
    ?>
</section>

<?php include 'footer.php'; ?>