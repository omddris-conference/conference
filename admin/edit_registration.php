<?php
session_start();
include '../db.php';
include '../functions.php';
include 'admin_functions.php';
include 'check.php';

if (!isset($_GET['id'])) {
    header('Location: registrations.php');
    exit;
}

$id = $_GET['id'];
$errors = [];

$stmt = $pdo->prepare('SELECT * FROM inscriptions WHERE id = ?');
$stmt->execute([$id]);
$r = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$r) {
    header('Location: registrations.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = clean($_POST['nom']);
    $prenom = clean($_POST['prenom']);
    $email = clean($_POST['email']);
    $telephone = clean($_POST['telephone']);
    $organisation = clean($_POST['organisation']);
    $categorie = clean($_POST['categorie']);
    $statut = clean($_POST['statut']);

    if ($nom == '' || $prenom == '' || $organisation == '') {
        $errors[] = 'Please fill in all the fields.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email is not valid.';
    }
    if (!preg_match('/^[0-9]{10}$/', $telephone)) {
        $errors[] = 'Phone must have 10 digits.';
    }
    if (!in_array($categorie, ['Student', 'Professional', 'Academic']) || !in_array($statut, ['Pending', 'Confirmed', 'Refused', 'Waiting'])) {
        $errors[] = 'Category or status is not valid.';
    }

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM inscriptions WHERE email = ? AND id != ?');
    $stmt->execute([$email, $id]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = 'This email is already used by another registration.';
    }

    if (count($errors) == 0) {
        lockSeats($pdo);

        $stmt = $pdo->prepare('SELECT statut FROM inscriptions WHERE id = ?');
        $stmt->execute([$id]);
        $oldStatut = $stmt->fetchColumn();

        if (!$oldStatut) {
            unlockSeats($pdo);
            setFlash('danger', 'Registration not found.');
            header('Location: registrations.php');
            exit;
        }

        $statusError = statusChangeError($oldStatut, $statut, remainingSeats($pdo));

        if ($statusError != '') {
            unlockSeats($pdo);
            $errors[] = $statusError;
        } else {
            $stmt = $pdo->prepare('UPDATE inscriptions SET nom = ?, prenom = ?, email = ?, telephone = ?, organisation = ?, categorie = ?, statut = ? WHERE id = ?');
            $stmt->execute([$nom, $prenom, $email, $telephone, $organisation, $categorie, $statut, $id]);
            $promoted = promoteWaitingList($pdo);
            unlockSeats($pdo);
            $text = 'Registration updated.';
            if ($promoted > 0) {
                $text = $text . ' ' . $promoted . ' registration(s) moved from the waiting list to Pending.';
            }
            setFlash('success', $text);
            header('Location: registrations.php');
            exit;
        }
    }

    $r['nom'] = $nom;
    $r['prenom'] = $prenom;
    $r['email'] = $email;
    $r['telephone'] = $telephone;
    $r['organisation'] = $organisation;
    if (in_array($categorie, ['Student', 'Professional', 'Academic'])) {
        $r['categorie'] = $categorie;
    }
}

$remaining = remainingSeats($pdo);

include 'header.php';
?>

<div class="container py-4" style="max-width: 800px;">
    <h1 class="fw-bold mb-4">Edit registration</h1>

    <?php if (count($errors) > 0) { ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error) { ?>
                <div><?php echo $error; ?></div>
            <?php } ?>
        </div>
    <?php } ?>

    <div class="card">
        <div class="card-body p-4">
            <form method="POST" action="edit_registration.php?id=<?php echo $r['id']; ?>">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Last name</label>
                        <input type="text" name="nom" class="form-control" value="<?php echo htmlspecialchars($r['nom']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">First name</label>
                        <input type="text" name="prenom" class="form-control" value="<?php echo htmlspecialchars($r['prenom']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($r['email'] ?? ''); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="tel" name="telephone" class="form-control" value="<?php echo htmlspecialchars($r['telephone'] ?? ''); ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Organization</label>
                        <input type="text" name="organisation" class="form-control" value="<?php echo htmlspecialchars($r['organisation']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Category</label>
                        <select name="categorie" class="form-select">
                            <option value="Student" <?php if ($r['categorie'] == 'Student') echo 'selected'; ?>>Student</option>
                            <option value="Professional" <?php if ($r['categorie'] == 'Professional') echo 'selected'; ?>>Professional</option>
                            <option value="Academic" <?php if ($r['categorie'] == 'Academic') echo 'selected'; ?>>Academic</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status</label>
                        <select name="statut" class="form-select">
                            <?php foreach (['Pending', 'Confirmed', 'Refused', 'Waiting'] as $s) { ?>
                                <option value="<?php echo $s; ?>"
                                    <?php if ($r['statut'] == $s) echo 'selected'; ?>
                                    <?php if (statusChangeError($r['statut'], $s, $remaining) != '') echo 'disabled'; ?>>
                                    <?php echo statusLabel($s); ?>
                                </option>
                            <?php } ?>
                        </select>
                        <div class="form-text">
                            <?php if (hasSeatLimit($conf)) { ?>
                                Remaining seats: <?php echo max(0, $remaining); ?> / <?php echo $conf['capacite']; ?>
                            <?php } else { ?>
                                Unlimited seats
                            <?php } ?>
                        </div>
                    </div>
                    <div class="col-12">
                        <p class="mb-0"><strong>Sessions:</strong> <?php echo htmlspecialchars($r['sessions'] ?? ''); ?></p>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="registrations.php" class="btn btn-outline-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>