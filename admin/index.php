<?php
include '../db.php';
include 'check.php';

$total = $pdo->query('SELECT COUNT(*) FROM inscriptions')->fetchColumn();
$confirmed = $pdo->query("SELECT COUNT(*) FROM inscriptions WHERE statut = 'Confirmed'")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM inscriptions WHERE statut = 'Pending'")->fetchColumn();
$refused = $pdo->query("SELECT COUNT(*) FROM inscriptions WHERE statut = 'Refused'")->fetchColumn();
$remaining = $conf['capacite'] - ($confirmed + $pending);

$latest = $pdo->query('SELECT * FROM inscriptions ORDER BY date_inscription DESC LIMIT 5')->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<section class="container">
    <h1>Dashboard</h1>

    <div class="stats">
        <div class="card"><div class="number"><?php echo $total; ?></div>Total registrations</div>
        <div class="card"><div class="number"><?php echo $confirmed; ?></div>Confirmed</div>
        <div class="card"><div class="number"><?php echo $pending; ?></div>Pending</div>
        <div class="card"><div class="number"><?php echo $refused; ?></div>Refused</div>
        <div class="card"><div class="number"><?php echo max(0, $remaining); ?></div>Remaining seats</div>
    </div>

    <h2>Latest registrations</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Category</th>
            <th>Date</th>
            <th>Status</th>
        </tr>
        <?php foreach ($latest as $r) { ?>
            <tr>
                <td><?php echo htmlspecialchars($r['prenom'] . ' ' . $r['nom']); ?></td>
                <td><?php echo htmlspecialchars($r['email']); ?></td>
                <td><?php echo htmlspecialchars($r['categorie']); ?></td>
                <td><?php echo date('d/m/Y H:i', strtotime($r['date_inscription'])); ?></td>
                <td class="<?php echo $r['statut']; ?>"><?php echo $r['statut']; ?></td>
            </tr>
        <?php } ?>
    </table>
</section>

<?php include 'footer.php'; ?>
