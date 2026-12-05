<?php
session_start();
include '../db.php';
include '../functions.php';
include 'admin_functions.php';
include 'check.php';

$total = $pdo->query('SELECT COUNT(*) FROM inscriptions')->fetchColumn();
$confirmed = $pdo->query("SELECT COUNT(*) FROM inscriptions WHERE statut = 'Confirmed'")->fetchColumn();
$pending = $pdo->query("SELECT COUNT(*) FROM inscriptions WHERE statut = 'Pending'")->fetchColumn();
$refused = $pdo->query("SELECT COUNT(*) FROM inscriptions WHERE statut = 'Refused'")->fetchColumn();
$waiting = $pdo->query("SELECT COUNT(*) FROM inscriptions WHERE statut = 'Waiting'")->fetchColumn();
$remaining = remainingSeats($pdo);

$latest = $pdo->query('SELECT * FROM inscriptions ORDER BY date_inscription DESC, id DESC LIMIT 5')->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<div class="container py-4">
    <h1 class="fw-bold mb-1">Dashboard</h1>
    <p class="text-muted mb-4">Welcome, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></p>

    <div class="row row-cols-2 row-cols-md-3 row-cols-lg-6 g-3 mb-4">
        <div class="col"><div class="card card-hover text-center h-100"><div class="card-body"><div class="stat-number text-primary"><?php echo $total; ?></div>Total</div></div></div>
        <div class="col"><div class="card card-hover text-center h-100"><div class="card-body"><div class="stat-number text-success"><?php echo $confirmed; ?></div>Confirmed</div></div></div>
        <div class="col"><div class="card card-hover text-center h-100"><div class="card-body"><div class="stat-number text-warning"><?php echo $pending; ?></div>Pending</div></div></div>
        <div class="col"><div class="card card-hover text-center h-100"><div class="card-body"><div class="stat-number text-danger"><?php echo $refused; ?></div>Refused</div></div></div>
        <div class="col"><div class="card card-hover text-center h-100"><div class="card-body"><div class="stat-number text-secondary"><?php echo $waiting; ?></div>Waiting list</div></div></div>
        <?php if (hasSeatLimit($conf)) { ?>
            <div class="col"><div class="card card-hover text-center h-100"><div class="card-body"><div class="stat-number text-info"><?php echo max(0, $remaining); ?></div>Remaining seats</div></div></div>
        <?php } else { ?>
            <div class="col"><div class="card card-hover text-center h-100"><div class="card-body"><div class="stat-number text-info">&infin;</div>Unlimited seats</div></div></div>
        <?php } ?>
    </div>

    <div class="card">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Latest registrations</h5>
            <a href="registrations.php" class="btn btn-sm btn-outline-primary">See all</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Category</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($latest as $r) { ?>
                        <tr>
                            <td><?php echo htmlspecialchars($r['prenom'] . ' ' . $r['nom']); ?></td>
                            <td><?php echo htmlspecialchars($r['email'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($r['categorie']); ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($r['date_inscription'])); ?></td>
                            <td><?php echo statusBadge($r['statut']); ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>