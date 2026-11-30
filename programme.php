<?php
include 'db.php';

$sessions = $pdo->query('SELECT * FROM programme ORDER BY jour, heure_debut')->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<section class="container">
    <h1>Programme</h1>

    <?php
    $currentDay = '';
    foreach ($sessions as $s) {
        if ($s['jour'] != $currentDay) {
            if ($currentDay != '') {
                echo '</table>';
            }
            $currentDay = $s['jour'];
            echo '<h2>' . date('l d/m/Y', strtotime($s['jour'])) . '</h2>';
            echo '<table><tr><th>Time</th><th>Session</th><th>Speaker</th><th>Room</th></tr>';
        }
    ?>
        <tr>
            <td><?php echo substr($s['heure_debut'], 0, 5) . ' - ' . substr($s['heure_fin'], 0, 5); ?></td>
            <td><?php echo htmlspecialchars($s['titre']); ?></td>
            <td><?php echo htmlspecialchars($s['intervenant']); ?></td>
            <td><?php echo htmlspecialchars($s['salle']); ?></td>
        </tr>
    <?php
    }
    if ($currentDay != '') {
        echo '</table>';
    }
    ?>
</section>

<?php include 'footer.php'; ?>
