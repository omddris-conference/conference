<?php
session_start();
include '../db.php';
include '../functions.php';
include 'check.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $fonction = clean($_POST['fonction']);
    $etablissement = clean($_POST['etablissement']);
    $photo = '';

    if ($fonction == '' || $etablissement == '') {
        $errors[] = 'Role and institution are required.';
    }

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] != 4) {
        if ($_FILES['photo']['error'] != 0) {
            $errors[] = 'The photo could not be uploaded (maximum 2 MB).';
        } else {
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
    }

    if (count($errors) == 0) {
        $stmt = $pdo->prepare('UPDATE organisateurs SET fonction = ?, etablissement = ? WHERE id = ?');
        $stmt->execute([$fonction, $etablissement, $id]);
        if ($photo != '') {
            $stmt = $pdo->prepare('UPDATE organisateurs SET photo = ? WHERE id = ?');
            $stmt->execute([$photo, $id]);
        }
        header('Location: team.php');
        exit;
    }
}

$team = $pdo->query('SELECT * FROM organisateurs')->fetchAll(PDO::FETCH_ASSOC);

$edit = null;
$editId = '';
if (isset($_GET['edit'])) {
    $editId = $_GET['edit'];
} elseif (isset($_POST['id'])) {
    $editId = $_POST['id'];
}

if ($editId != '') {
    $stmt = $pdo->prepare('SELECT * FROM organisateurs WHERE id = ?');
    $stmt->execute([$editId]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($edit && count($errors) > 0) {
        $edit['fonction'] = $fonction;
        $edit['etablissement'] = $etablissement;
    }
}

include 'header.php';
?>

<div class="container py-4">
    <h1 class="fw-bold mb-4">Organizing team</h1>

    <?php if (count($errors) > 0) { ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error) { ?>
                <div><?php echo $error; ?></div>
            <?php } ?>
        </div>
    <?php } ?>

    <?php if ($edit) { ?>
        <div class="card mb-4" style="max-width: 700px;">
            <div class="card-header bg-white fw-bold">Edit: <?php echo htmlspecialchars($edit['prenom'] . ' ' . $edit['nom']); ?></div>
            <div class="card-body">
                <form method="POST" action="team.php" enctype="multipart/form-data">
                    <input type="hidden" name="id" value="<?php echo $edit['id']; ?>">
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <input type="text" name="fonction" class="form-control" value="<?php echo htmlspecialchars($edit['fonction'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Institution</label>
                        <input type="text" name="etablissement" class="form-control" value="<?php echo htmlspecialchars($edit['etablissement'] ?? ''); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Photo (JPG or PNG)</label>
                        <input type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png">
                    </div>
                    <button type="submit" class="btn btn-primary">Save</button>
                    <a href="team.php" class="btn btn-outline-secondary">Cancel</a>
                </form>
            </div>
        </div>
    <?php } ?>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Role</th>
                        <th>Institution</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($team as $m) { ?>
                        <tr>
                            <td>
                                <?php if ($m['photo'] != '') { ?>
                                    <img src="../<?php echo htmlspecialchars($m['photo'] ?? ''); ?>" class="small-photo" alt="">
                                <?php } else { ?>
                                    <img src="../images/avatar.png" class="small-photo" alt="">
                                <?php } ?>
                            </td>
                            <td class="fw-semibold"><?php echo htmlspecialchars($m['prenom'] . ' ' . $m['nom']); ?></td>
                            <td><?php echo htmlspecialchars($m['fonction'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($m['etablissement'] ?? ''); ?></td>
                            <td><a href="team.php?edit=<?php echo $m['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>