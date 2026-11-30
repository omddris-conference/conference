<?php
include '../db.php';
include 'check.php';

$errors = [];

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM intervenants WHERE id = ?');
    $stmt->execute([$_GET['delete']]);
    header('Location: speakers.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = clean($_POST['nom']);
    $biographie = clean($_POST['biographie']);
    $sujet = clean($_POST['sujet']);
    $photo = $_POST['old_photo'];

    if ($nom == '' || $sujet == '') {
        $errors[] = 'Name and topic are required.';
    }

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $type = mime_content_type($_FILES['photo']['tmp_name']);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png'];

        if (!isset($allowed[$type])) {
            $errors[] = 'The photo must be a JPG or PNG image.';
        } elseif ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
            $errors[] = 'The photo must be smaller than 2 MB.';
        } elseif (count($errors) == 0) {
            $photo = 'uploads/photos/' . time() . '_' . rand(1000, 9999) . '.' . $allowed[$type];
            move_uploaded_file($_FILES['photo']['tmp_name'], '../' . $photo);
        }
    }

    if (count($errors) == 0) {
        if ($_POST['id'] == '') {
            $stmt = $pdo->prepare('INSERT INTO intervenants (nom, photo, biographie, sujet) VALUES (?, ?, ?, ?)');
            $stmt->execute([$nom, $photo, $biographie, $sujet]);
        } else {
            $stmt = $pdo->prepare('UPDATE intervenants SET nom = ?, photo = ?, biographie = ?, sujet = ? WHERE id = ?');
            $stmt->execute([$nom, $photo, $biographie, $sujet, $_POST['id']]);
        }
        header('Location: speakers.php');
        exit;
    }
}

$edit = ['id' => '', 'nom' => '', 'photo' => '', 'biographie' => '', 'sujet' => ''];
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM intervenants WHERE id = ?');
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

$speakers = $pdo->query('SELECT * FROM intervenants ORDER BY nom')->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<section class="container">
    <h1>Speakers</h1>

    <?php foreach ($errors as $error) { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST" action="speakers.php" enctype="multipart/form-data" class="form">
        <h2><?php echo $edit['id'] == '' ? 'Add a speaker' : 'Edit the speaker'; ?></h2>
        <input type="hidden" name="id" value="<?php echo $edit['id']; ?>">
        <input type="hidden" name="old_photo" value="<?php echo htmlspecialchars($edit['photo']); ?>">

        <label>Full name *</label>
        <input type="text" name="nom" value="<?php echo htmlspecialchars($edit['nom']); ?>" required>

        <label>Talk topic *</label>
        <input type="text" name="sujet" value="<?php echo htmlspecialchars($edit['sujet']); ?>" required>

        <label>Short biography</label>
        <textarea name="biographie" rows="4"><?php echo htmlspecialchars($edit['biographie']); ?></textarea>

        <label>Photo (JPG or PNG)</label>
        <input type="file" name="photo" accept=".jpg,.jpeg,.png">

        <button type="submit" class="btn">Save</button>
        <?php if ($edit['id'] != '') { ?>
            <a href="speakers.php">Cancel</a>
        <?php } ?>
    </form>

    <h2>All speakers</h2>
    <table>
        <tr>
            <th>Photo</th>
            <th>Name</th>
            <th>Topic</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($speakers as $sp) { ?>
            <tr>
                <td>
                    <?php if ($sp['photo'] != '') { ?>
                        <img src="../<?php echo htmlspecialchars($sp['photo']); ?>" class="small-photo" alt="">
                    <?php } ?>
                </td>
                <td><?php echo htmlspecialchars($sp['nom']); ?></td>
                <td><?php echo htmlspecialchars($sp['sujet']); ?></td>
                <td>
                    <a href="speakers.php?edit=<?php echo $sp['id']; ?>" class="btn">Edit</a>
                    <a href="speakers.php?delete=<?php echo $sp['id']; ?>" class="btn btn-red delete">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</section>

<?php include 'footer.php'; ?>
