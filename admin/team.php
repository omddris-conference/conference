<?php
include '../db.php';
include 'check.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $fonction = clean($_POST['fonction']);
    $etablissement = clean($_POST['etablissement']);

    $stmt = $pdo->prepare('UPDATE organisateurs SET fonction = ?, etablissement = ? WHERE id = ?');
    $stmt->execute([$fonction, $etablissement, $id]);

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $type = mime_content_type($_FILES['photo']['tmp_name']);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png'];

        if (!isset($allowed[$type])) {
            $errors[] = 'The photo must be a JPG or PNG image.';
        } elseif ($_FILES['photo']['size'] > 2 * 1024 * 1024) {
            $errors[] = 'The photo must be smaller than 2 MB.';
        } else {
            $photo = 'uploads/photos/' . time() . '_' . rand(1000, 9999) . '.' . $allowed[$type];
            move_uploaded_file($_FILES['photo']['tmp_name'], '../' . $photo);
            $stmt = $pdo->prepare('UPDATE organisateurs SET photo = ? WHERE id = ?');
            $stmt->execute([$photo, $id]);
        }
    }

    if (count($errors) == 0) {
        header('Location: team.php');
        exit;
    }
}

$team = $pdo->query('SELECT * FROM organisateurs')->fetchAll(PDO::FETCH_ASSOC);

$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM organisateurs WHERE id = ?');
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

include 'header.php';
?>

<section class="container">
    <h1>Organizing team</h1>

    <?php foreach ($errors as $error) { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <?php if ($edit) { ?>
        <form method="POST" action="team.php" enctype="multipart/form-data" class="form">
            <h2><?php echo htmlspecialchars($edit['prenom'] . ' ' . $edit['nom']); ?></h2>
            <input type="hidden" name="id" value="<?php echo $edit['id']; ?>">

            <label>Role</label>
            <input type="text" name="fonction" value="<?php echo htmlspecialchars($edit['fonction']); ?>" required>

            <label>Institution</label>
            <input type="text" name="etablissement" value="<?php echo htmlspecialchars($edit['etablissement']); ?>" required>

            <label>Photo (JPG or PNG)</label>
            <input type="file" name="photo" accept=".jpg,.jpeg,.png">

            <button type="submit" class="btn">Save</button>
            <a href="team.php">Cancel</a>
        </form>
    <?php } ?>

    <table>
        <tr>
            <th>Photo</th>
            <th>Name</th>
            <th>Role</th>
            <th>Institution</th>
            <th>Action</th>
        </tr>
        <?php foreach ($team as $m) { ?>
            <tr>
                <td>
                    <?php if ($m['photo'] != '') { ?>
                        <img src="../<?php echo htmlspecialchars($m['photo']); ?>" class="small-photo" alt="">
                    <?php } ?>
                </td>
                <td><?php echo htmlspecialchars($m['prenom'] . ' ' . $m['nom']); ?></td>
                <td><?php echo htmlspecialchars($m['fonction']); ?></td>
                <td><?php echo htmlspecialchars($m['etablissement']); ?></td>
                <td><a href="team.php?edit=<?php echo $m['id']; ?>" class="btn">Edit</a></td>
            </tr>
        <?php } ?>
    </table>
</section>

<?php include 'footer.php'; ?>
