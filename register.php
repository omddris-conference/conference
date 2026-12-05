<?php
include 'db.php';
include 'functions.php';

$sessions = $pdo->query('SELECT * FROM programme ORDER BY jour, heure_debut')->fetchAll(PDO::FETCH_ASSOC);

$errors = [];
$success = false;
$statut = 'Pending';
$nom = '';
$prenom = '';
$email = '';
$telephone = '';
$organisation = '';
$categorie = '';
$chosenIds = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = clean($_POST['nom']);
    $prenom = clean($_POST['prenom']);
    $email = clean($_POST['email']);
    $telephone = clean($_POST['telephone']);
    $organisation = clean($_POST['organisation']);
    $categorie = clean($_POST['categorie']);

    if ($nom == '' || $prenom == '') {
        $errors[] = 'Last name and first name are required.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email is not valid.';
    }
    if (!preg_match('/^[0-9]{10}$/', $telephone)) {
        $errors[] = 'Phone must have 10 digits.';
    }
    if ($organisation == '') {
        $errors[] = 'Organization is required.';
    }
    if ($categorie != 'Student' && $categorie != 'Professional' && $categorie != 'Academic') {
        $errors[] = 'Please choose a category.';
    }
    if (!isset($_POST['conditions'])) {
        $errors[] = 'You must accept the terms of use.';
    }

    $chosenSessions = [];
    if (isset($_POST['sessions'])) {
        foreach ($_POST['sessions'] as $id) {
            $stmt = $pdo->prepare('SELECT titre FROM programme WHERE id = ?');
            $stmt->execute([$id]);
            $title = $stmt->fetchColumn();
            if ($title) {
                $chosenSessions[] = $title;
                $chosenIds[] = $id;
            }
        }
    }
    if (count($chosenSessions) == 0) {
        $errors[] = 'Please choose at least one session.';
    }

    $stmt = $pdo->prepare('SELECT COUNT(*) FROM inscriptions WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetchColumn() > 0) {
        $errors[] = 'This email is already registered.';
    }

    $attestation = '';
    if ($categorie == 'Student') {
        if (!isset($_FILES['attestation']) || $_FILES['attestation']['error'] == 4) {
            $errors[] = 'Students must upload a school certificate.';
        } elseif ($_FILES['attestation']['error'] != 0) {
            $errors[] = 'The certificate could not be uploaded (maximum 2 MB).';
        } else {
            $type = mime_content_type($_FILES['attestation']['tmp_name']);
            $allowed = ['application/pdf' => 'pdf', 'image/jpeg' => 'jpg', 'image/png' => 'png'];

            if (!isset($allowed[$type])) {
                $errors[] = 'The certificate must be a PDF, JPG or PNG file.';
            } elseif ($_FILES['attestation']['size'] > 2 * 1024 * 1024) {
                $errors[] = 'The certificate must be smaller than 2 MB.';
            } elseif (count($errors) == 0) {
                $attestation = 'uploads/attestations/' . time() . '_' . rand(1000, 9999) . '.' . $allowed[$type];
                move_uploaded_file($_FILES['attestation']['tmp_name'], $attestation);
            }
        }
    }

    if (count($errors) == 0) {
        lockSeats($pdo);
        if (remainingSeats($pdo) <= 0) {
            $statut = 'Waiting';
        }
        $stmt = $pdo->prepare('INSERT INTO inscriptions (nom, prenom, email, telephone, organisation, categorie, sessions, attestation, statut) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$nom, $prenom, $email, $telephone, $organisation, $categorie, implode(', ', $chosenSessions), $attestation, $statut]);
        unlockSeats($pdo);
        $success = true;
    }
}

$remaining = remainingSeats($pdo);

include 'header.php';
?>

<section class="page-title">
    <div class="container">
        <h1 class="fw-bold">Registration</h1>
        <?php if (hasSeatLimit($conf)) { ?>
            <p class="mb-0">Remaining seats: <span class="badge bg-info text-dark fs-6"><?php echo max(0, $remaining); ?> / <?php echo $conf['capacite']; ?></span></p>
        <?php } ?>
    </div>
</section>

<section class="container" style="max-width: 850px;">
    <?php if ($success) { ?>
        <div class="card text-center">
            <div class="card-body p-5">
                <div class="display-4 text-success mb-3">&#10004;</div>
                <h2>Thank you, <?php echo htmlspecialchars($prenom); ?>!</h2>
                <?php if ($statut == 'Waiting') { ?>
                    <p class="lead">The conference is full, so you are on the <strong>waiting list</strong>. You will get a seat automatically if someone cancels.</p>
                <?php } else { ?>
                    <p class="lead">Your registration has been received. It is <strong>pending</strong> until the organizers confirm it.</p>
                <?php } ?>
                <a href="programme.php" class="btn btn-primary">See the programme</a>
                <a href="index.php" class="btn btn-outline-secondary">Back to home</a>
            </div>
        </div>
    <?php } else { ?>

        <?php if ($remaining <= 0) { ?>
            <div class="alert alert-warning">The conference is full. You can still register: you will be added to the <strong>waiting list</strong> and get a seat automatically if someone cancels.</div>
        <?php } ?>

        <?php if (count($errors) > 0) { ?>
            <div class="alert alert-danger">
                <?php foreach ($errors as $error) { ?>
                    <div><?php echo $error; ?></div>
                <?php } ?>
            </div>
        <?php } ?>

        <div class="card">
            <div class="card-body p-4">
                <form id="register-form" method="POST" action="register.php" enctype="multipart/form-data">
                    <h5 class="text-primary mb-3">Your details</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nom" class="form-label">Last name *</label>
                            <input type="text" name="nom" id="nom" class="form-control" value="<?php echo htmlspecialchars($nom); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="prenom" class="form-label">First name *</label>
                            <input type="text" name="prenom" id="prenom" class="form-control" value="<?php echo htmlspecialchars($prenom); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="telephone" class="form-label">Phone *</label>
                            <input type="tel" name="telephone" id="telephone" class="form-control" placeholder="0550123456" value="<?php echo htmlspecialchars($telephone); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="organisation" class="form-label">Organization / institution *</label>
                            <input type="text" name="organisation" id="organisation" class="form-control" value="<?php echo htmlspecialchars($organisation); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="categorie" class="form-label">Category *</label>
                            <select name="categorie" id="categorie" class="form-select" required>
                                <option value="">-- Choose --</option>
                                <option value="Student" <?php if ($categorie == 'Student') echo 'selected'; ?>>Student</option>
                                <option value="Professional" <?php if ($categorie == 'Professional') echo 'selected'; ?>>Professional</option>
                                <option value="Academic" <?php if ($categorie == 'Academic') echo 'selected'; ?>>Academic</option>
                            </select>
                        </div>
                        <div class="col-12" id="attestation-box">
                            <div class="p-3 rounded border border-warning bg-warning-subtle">
                                <label for="attestation" class="form-label">School certificate (PDF or image, max 2 MB) *</label>
                                <input type="file" name="attestation" id="attestation" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                            </div>
                        </div>
                    </div>

                    <h5 class="text-primary mt-4 mb-3">Sessions you want to attend *</h5>
                    <div class="border rounded p-3">
                        <?php
                        $currentDay = '';
                        foreach ($sessions as $s) {
                            if ($s['jour'] != $currentDay) {
                                $currentDay = $s['jour'];
                                echo '<p class="fw-bold mt-2 mb-1">' . date('l d/m/Y', strtotime($s['jour'])) . '</p>';
                            }
                        ?>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="sessions[]" value="<?php echo $s['id']; ?>" id="session<?php echo $s['id']; ?>" <?php if (in_array($s['id'], $chosenIds)) echo 'checked'; ?>>
                                <label class="form-check-label" for="session<?php echo $s['id']; ?>">
                                    <?php echo substr($s['heure_debut'], 0, 5) . ' - ' . htmlspecialchars($s['titre']); ?>
                                    <small class="text-muted">(<?php echo htmlspecialchars($s['salle']); ?>)</small>
                                </label>
                            </div>
                        <?php } ?>
                    </div>

                    <div class="form-check mt-4">
                        <input class="form-check-input" type="checkbox" name="conditions" id="conditions" required>
                        <label class="form-check-label" for="conditions">I accept the terms of use *</label>
                    </div>

                    <div id="js-errors" class="mt-3"></div>

                    <button type="submit" class="btn btn-primary btn-lg mt-2 px-5">Register</button>
                </form>
            </div>
        </div>
    <?php } ?>
</section>

<?php include 'footer.php'; ?>