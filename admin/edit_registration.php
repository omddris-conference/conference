<?php
include '../db.php';
include 'check.php';

$id = $_GET['id'];
$errors = [];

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
    if (!in_array($categorie, ['Student', 'Professional', 'Academic']) || !in_array($statut, ['Pending', 'Confirmed', 'Refused'])) {
        $errors[] = 'Category or status is not valid.';
    }

    if (count($errors) == 0) {
        $stmt = $pdo->prepare('UPDATE inscriptions SET nom = ?, prenom = ?, email = ?, telephone = ?, organisation = ?, categorie = ?, statut = ? WHERE id = ?');
        $stmt->execute([$nom, $prenom, $email, $telephone, $organisation, $categorie, $statut, $id]);
        header('Location: registrations.php');
        exit;
    }
}

$stmt = $pdo->prepare('SELECT * FROM inscriptions WHERE id = ?');
$stmt->execute([$id]);
$r = $stmt->fetch(PDO::FETCH_ASSOC);

include 'header.php';
?>

<section class="container">
    <h1>Edit registration</h1>

    <?php foreach ($errors as $error) { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST" action="edit_registration.php?id=<?php echo $r['id']; ?>" class="form">
        <label>Last name</label>
        <input type="text" name="nom" value="<?php echo htmlspecialchars($r['nom']); ?>" required>

        <label>First name</label>
        <input type="text" name="prenom" value="<?php echo htmlspecialchars($r['prenom']); ?>" required>

        <label>Email</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($r['email']); ?>" required>

        <label>Phone</label>
        <input type="tel" name="telephone" value="<?php echo htmlspecialchars($r['telephone']); ?>" required>

        <label>Organization</label>
        <input type="text" name="organisation" value="<?php echo htmlspecialchars($r['organisation']); ?>" required>

        <label>Category</label>
        <select name="categorie">
            <option value="Student" <?php if ($r['categorie'] == 'Student') echo 'selected'; ?>>Student</option>
            <option value="Professional" <?php if ($r['categorie'] == 'Professional') echo 'selected'; ?>>Professional</option>
            <option value="Academic" <?php if ($r['categorie'] == 'Academic') echo 'selected'; ?>>Academic</option>
        </select>

        <label>Status</label>
        <select name="statut">
            <option value="Pending" <?php if ($r['statut'] == 'Pending') echo 'selected'; ?>>Pending</option>
            <option value="Confirmed" <?php if ($r['statut'] == 'Confirmed') echo 'selected'; ?>>Confirmed</option>
            <option value="Refused" <?php if ($r['statut'] == 'Refused') echo 'selected'; ?>>Refused</option>
        </select>

        <p><strong>Sessions:</strong> <?php echo htmlspecialchars($r['sessions']); ?></p>

        <button type="submit" class="btn">Save</button>
        <a href="registrations.php">Cancel</a>
    </form>
</section>

<?php include 'footer.php'; ?>
