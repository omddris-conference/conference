<?php
session_start();
include '../db.php';
include '../functions.php';
include 'admin_functions.php';
include 'check.php';

$statuses = ['Pending', 'Confirmed', 'Refused', 'Waiting'];
$categories = ['Student', 'Professional', 'Academic'];

$back = 'registrations.php';
if ($_SERVER['QUERY_STRING'] != '') {
    $back = $back . '?' . $_SERVER['QUERY_STRING'];
}

if (isset($_POST['change_status']) && isset($_POST['id']) && isset($_POST['statut'])) {
    $id = $_POST['id'];
    $newStatut = $_POST['statut'];

    if (!in_array($newStatut, $statuses)) {
        setFlash('danger', 'Please choose a valid status.');
        header('Location: ' . $back);
        exit;
    }

    lockSeats($pdo);

    $stmt = $pdo->prepare('SELECT statut FROM inscriptions WHERE id = ?');
    $stmt->execute([$id]);
    $oldStatut = $stmt->fetchColumn();

    $error = '';
    if ($oldStatut) {
        $error = statusChangeError($oldStatut, $newStatut, remainingSeats($pdo));
    }

    if (!$oldStatut) {
        setFlash('danger', 'Registration not found.');
    } elseif ($oldStatut == $newStatut) {
        setFlash('info', 'The status was not changed.');
    } elseif ($error != '') {
        setFlash('danger', $error);
    } else {
        $stmt = $pdo->prepare('UPDATE inscriptions SET statut = ? WHERE id = ?');
        $stmt->execute([$newStatut, $id]);
        $promoted = promoteWaitingList($pdo);
        $text = 'Status changed from ' . $oldStatut . ' to ' . $newStatut . '.';
        if ($promoted > 0) {
            $text = $text . ' ' . $promoted . ' registration(s) moved from the waiting list to Pending.';
        }
        setFlash('success', $text);
    }

    unlockSeats($pdo);
    header('Location: ' . $back);
    exit;
}

if (isset($_POST['delete'])) {
    lockSeats($pdo);

    $stmt = $pdo->prepare('SELECT attestation FROM inscriptions WHERE id = ?');
    $stmt->execute([$_POST['delete']]);
    $file = $stmt->fetchColumn();

    $stmt = $pdo->prepare('DELETE FROM inscriptions WHERE id = ?');
    $stmt->execute([$_POST['delete']]);
    $promoted = promoteWaitingList($pdo);
    unlockSeats($pdo);

    if ($file != '' && file_exists('../' . $file)) {
        unlink('../' . $file);
    }
    $text = 'Registration deleted.';
    if ($promoted > 0) {
        $text = $text . ' ' . $promoted . ' registration(s) moved from the waiting list to Pending.';
    }
    setFlash('success', $text);
    header('Location: ' . $back);
    exit;
}

$search = '';
$status = '';
$category = '';
if (isset($_GET['search'])) {
    $search = clean($_GET['search']);
}
if (isset($_GET['status'])) {
    $status = clean($_GET['status']);
}
if (isset($_GET['category'])) {
    $category = clean($_GET['category']);
}

$sql = 'SELECT * FROM inscriptions WHERE (nom LIKE ? OR prenom LIKE ? OR email LIKE ? OR organisation LIKE ?)';
$params = ["%$search%", "%$search%", "%$search%", "%$search%"];

if ($status != '') {
    $sql = $sql . ' AND statut = ?';
    $params[] = $status;
}
if ($category != '') {
    $sql = $sql . ' AND categorie = ?';
    $params[] = $category;
}
$sql = $sql . ' ORDER BY date_inscription DESC, id DESC';

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$registrations = $stmt->fetchAll(PDO::FETCH_ASSOC);
$remaining = remainingSeats($pdo);

include 'header.php';
?>

<div class="container-fluid px-lg-5 py-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <h1 class="fw-bold mb-0">Registrations</h1>
        <a href="export.php" class="btn btn-success">Export CSV</a>
    </div>

    <form method="GET" action="registrations.php" class="card card-body mb-4">
        <div class="row g-2">
            <div class="col-md-5">
                <input type="text" name="search" class="form-control" placeholder="Search name, email, organization" value="<?php echo htmlspecialchars($search); ?>">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">All statuses</option>
                    <option value="Pending" <?php if ($status == 'Pending') echo 'selected'; ?>>Pending</option>
                    <option value="Confirmed" <?php if ($status == 'Confirmed') echo 'selected'; ?>>Confirmed</option>
                    <option value="Refused" <?php if ($status == 'Refused') echo 'selected'; ?>>Refused</option>
                    <option value="Waiting" <?php if ($status == 'Waiting') echo 'selected'; ?>>Waiting list</option>
                </select>
            </div>
            <div class="col-md-2">
                <select name="category" class="form-select">
                    <option value="">All categories</option>
                    <?php foreach ($categories as $c) { ?>
                        <option value="<?php echo $c; ?>" <?php if ($category == $c) echo 'selected'; ?>><?php echo $c; ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary">Search</button>
            </div>
        </div>
    </form>

    <?php showFlash(); ?>

    <p class="text-muted">
        <?php echo count($registrations); ?> registration(s) -
        <?php if (hasSeatLimit($conf)) { ?>
            Remaining seats: <strong><?php echo max(0, $remaining); ?></strong> / <?php echo $conf['capacite']; ?>
        <?php } else { ?>
            Unlimited seats
        <?php } ?>
    </p>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Name</th>
                        <th>Contact</th>
                        <th>Organization</th>
                        <th>Category</th>
                        <th>Sessions</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registrations as $r) { ?>
                        <tr>
                            <td class="fw-semibold"><?php echo htmlspecialchars($r['prenom'] . ' ' . $r['nom']); ?></td>
                            <td class="small"><?php echo htmlspecialchars($r['email'] ?? ''); ?><br><?php echo htmlspecialchars($r['telephone'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($r['organisation']); ?></td>
                            <td>
                                <?php echo htmlspecialchars($r['categorie']); ?>
                                <?php if ($r['attestation'] != '') { ?>
                                    <br><a href="../<?php echo htmlspecialchars($r['attestation'] ?? ''); ?>" target="_blank" class="small">Certificate</a>
                                <?php } ?>
                            </td>
                            <td class="small"><?php echo htmlspecialchars($r['sessions'] ?? ''); ?></td>
                            <td>
                                <div class="mb-1"><?php echo statusBadge($r['statut']); ?></div>
                                <form method="POST" action="<?php echo htmlspecialchars($back); ?>" class="d-flex gap-1">
                                    <input type="hidden" name="id" value="<?php echo $r['id']; ?>">
                                    <select name="statut" class="form-select form-select-sm">
                                        <?php foreach ($statuses as $s) { ?>
                                            <option value="<?php echo $s; ?>"
                                                <?php if ($r['statut'] == $s) echo 'selected'; ?>
                                                <?php if (statusChangeError($r['statut'], $s, $remaining) != '') echo 'disabled'; ?>>
                                                <?php echo statusLabel($s); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                    <button type="submit" name="change_status" class="btn btn-sm btn-outline-primary">OK</button>
                                </form>
                            </td>
                            <td class="text-nowrap">
                                <a href="edit_registration.php?id=<?php echo $r['id']; ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form method="POST" action="<?php echo htmlspecialchars($back); ?>" class="d-inline">
                                    <input type="hidden" name="delete" value="<?php echo $r['id']; ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger delete">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>