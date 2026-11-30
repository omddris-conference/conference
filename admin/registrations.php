<?php
include '../db.php';
include 'check.php';

if (isset($_POST['change_status']) && in_array($_POST['statut'], ['Pending', 'Confirmed', 'Refused'])) {
    $stmt = $pdo->prepare('UPDATE inscriptions SET statut = ? WHERE id = ?');
    $stmt->execute([$_POST['statut'], $_POST['id']]);
}

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('SELECT attestation FROM inscriptions WHERE id = ?');
    $stmt->execute([$_GET['delete']]);
    $file = $stmt->fetchColumn();
    if ($file != '' && file_exists('../' . $file)) {
        unlink('../' . $file);
    }

    $stmt = $pdo->prepare('DELETE FROM inscriptions WHERE id = ?');
    $stmt->execute([$_GET['delete']]);
    header('Location: registrations.php');
    exit;
}

$search = '';
$status = '';
if (isset($_GET['search'])) {
    $search = clean($_GET['search']);
}
if (isset($_GET['status'])) {
    $status = clean($_GET['status']);
}

$sql = 'SELECT * FROM inscriptions WHERE (nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR organisation LIKE ?)';
$params = ["%$search%", "%$search%", "%$search%", "%$search%"];

if ($status != '') {
    $sql = $sql . ' AND statut = ?';
    $params[] = $status;
}
$sql = $sql . ' ORDER BY date_inscription DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<section class="container">
    <h1>Registrations</h1>

    <form method="GET" action="registrations.php" class="search">
        <input type="text" name="search" placeholder="Search name, email, organization" value="<?php echo htmlspecialchars($search); ?>">
        <select name="status">
            <option value="">All statuses</option>
            <option value="Pending" <?php if ($status == 'Pending') echo 'selected'; ?>>Pending</option>
            <option value="Confirmed" <?php if ($status == 'Confirmed') echo 'selected'; ?>>Confirmed</option>
            <option value="Refused" <?php if ($status == 'Refused') echo 'selected'; ?>>Refused</option>
        </select>
        <button type="submit" class="btn">Search</button>
        <a href="export.php" class="btn">Export CSV</a>
    </form>

    <p><?php echo count($registrations); ?> registration(s)</p>

    <table>
        <tr>
            <th>Name</th>
            <th>Email / Phone</th>
            <th>Organization</th>
            <th>Category</th>
            <th>Sessions</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($registrations as $r) { ?>
            <tr>
                <td><?php echo htmlspecialchars($r['prenom'] . ' ' . $r['nom']); ?></td>
                <td><?php echo htmlspecialchars($r['email']); ?><br><?php echo htmlspecialchars($r['telephone']); ?></td>
                <td><?php echo htmlspecialchars($r['organisation']); ?></td>
                <td>
                    <?php echo htmlspecialchars($r['categorie']); ?>
                    <?php if ($r['attestation'] != '') { ?>
                        <br><a href="../<?php echo htmlspecialchars($r['attestation']); ?>" target="_blank">Certificate</a>
                    <?php } ?>
                </td>
                <td><?php echo htmlspecialchars($r['sessions']); ?></td>
                <td>
                    <span class="<?php echo $r['statut']; ?>"><?php echo $r['statut']; ?></span>
                    <form method="POST" action="registrations.php">
                        <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                        <select name="statut">
                            <option value="Pending" <?php if ($r['statut'] == 'Pending') echo 'selected'; ?>>Pending</option>
                            <option value="Confirmed" <?php if ($r['statut'] == 'Confirmed') echo 'selected'; ?>>Confirmed</option>
                            <option value="Refused" <?php if ($r['statut'] == 'Refused') echo 'selected'; ?>>Refused</option>
                        </select>
                        <button type="submit" name="change_status" class="btn">OK</button>
                    </form>
                </td>
                <td>
                    <a href="edit_registration.php?id=<?php echo $r['id']; ?>" class="btn">Edit</a>
                    <a href="registrations.php?delete=<?php echo $r['id']; ?>" class="btn btn-red delete">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</section>

<?php include 'footer.php'; ?>
