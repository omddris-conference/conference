<?php
include 'db.php';

$taken = $pdo->query("SELECT COUNT(*) FROM inscriptions WHERE statut = 'Pending' OR statut = 'Confirmed'")->fetchColumn();
$remaining = $conf['capacite'] - $taken;

$sessions = $pdo->query('SELECT * FROM programme ORDER BY jour, heure_debut')->fetchAll(PDO::FETCH_ASSOC);

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST' && $remaining > 0) {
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
        $stmt = $pdo->prepare('INSERT INTO inscriptions (nom, prenom, email, telephone, organisation, categorie, sessions, attestation, statut) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)');
        $stmt->execute([$nom, $prenom, $email, $telephone, $organisation, $categorie, implode(', ', $chosenSessions), $attestation, 'Pending']);
        $success = true;
        $remaining = $remaining - 1;
    }
}

include 'header.php';
?>

<section class="container">
    <h1>Registration</h1>

    <p class="seats">Remaining seats: <strong><?php echo max(0, $remaining); ?></strong> / <?php echo $conf['capacite']; ?></p>

    <?php if ($success) { ?>
        <div class="success">
            <h2>Thank you, your registration has been received!</h2>
            <p>Your registration is pending. The organizers will confirm it soon.</p>
        </div>
    <?php } elseif ($remaining <= 0) { ?>
        <div class="error">Sorry, the conference is full. Registration is closed.</div>
    <?php } else { ?>

        <?php foreach ($errors as $error) { ?>
            <div class="error"><?php echo $error; ?></div>
        <?php } ?>

        <form id="register-form" method="POST" action="register.php" enctype="multipart/form-data" class="form">
            <label>Last name *</label>
            <input type="text" name="nom" id="nom" required>

            <label>First name *</label>
            <input type="text" name="prenom" id="prenom" required>

            <label>Email *</label>
            <input type="email" name="email" id="email" required>

            <label>Phone *</label>
            <input type="tel" name="telephone" id="telephone" placeholder="0550123456" required>

            <label>Organization / institution *</label>
            <input type="text" name="organisation" id="organisation" required>

            <label>Category *</label>
            <select name="categorie" id="categorie" required>
                <option value="">-- Choose --</option>
                <option value="Student">Student</option>
                <option value="Professional">Professional</option>
                <option value="Academic">Academic</option>
            </select>

            <div id="attestation-box">
                <label>School certificate (PDF or image, max 2 MB) *</label>
                <input type="file" name="attestation" id="attestation" accept=".pdf,.jpg,.jpeg,.png">
            </div>

            <label>Sessions you want to attend *</label>
            <div class="sessions">
                <?php foreach ($sessions as $s) { ?>
                    <label class="check">
                        <input type="checkbox" name="sessions[]" value="<?php echo $s['id']; ?>">
                        <?php echo date('d/m', strtotime($s['jour'])) . ' ' . substr($s['heure_debut'], 0, 5) . ' - ' . htmlspecialchars($s['titre']); ?>
                    </label>
                <?php } ?>
            </div>

            <label class="check">
                <input type="checkbox" name="conditions" id="conditions" required>
                I accept the terms of use *
            </label>

            <div id="js-errors"></div>

            <button type="submit" class="btn">Register</button>
        </form>
    <?php } ?>
</section>

<?php include 'footer.php'; ?>
