<?php
session_start();
include '../db.php';
include '../functions.php';
include 'check.php';

$errors = [];

if (isset($_POST['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM intervenants WHERE id = ?');
    $stmt->execute([$_POST['delete']]);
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
    if (!$edit) {
        header('Location: speakers.php');
        exit;
    }
}

$speakers = $pdo->query('SELECT * FROM intervenants ORDER BY nom')->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<div class="container py-4">
    <h1 class="fw-bold mb-4">Speakers</h1>

    <?php if (count($errors) > 0) { ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error) { ?>
                <div><?php echo $error; ?></div>
            <?php } ?>
        </div>
    <?php } ?>

    <div class="card mb-4">
        <div class="card-header bg-white fw-bold">
            <?php if ($edit['id'] == '') { ?>
                Add a speaker
            <?php } else { ?>
                Edit the speaker
            <?php } ?>
        </div>
        <div class="card-body">
            <form method="POST" action="speakers.php" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?php echo $edit['id']; ?>">
                <input type="hidden" name="old_photo" value="<?php echo htmlspecialchars($edit['photo'] ?? ''); ?>">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full name *</label>
                        <input type="text" name="nom" class="form-control" value="<?php echo htmlspecialchars($edit['nom']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Talk topic *</label>
                        <input type="text" name="sujet" class="form-control" value="<?php echo htmlspecialchars($edit['sujet'] ?? ''); ?>" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Short biography</label>
                        <textarea name="biographie" rows="3" class="form-control"><?php echo htmlspecialchars($edit['biographie'] ?? ''); ?></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Photo (JPG or PNG)</label>
                        <input type="file" name="photo" class="form-control" accept=".jpg,.jpeg,.png">
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <?php if ($edit['id'] != '') { ?>
                        <a href="speakers.php" class="btn btn-outline-secondary">Cancel</a>
                    <?php } ?>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Photo</th>
                        <th>Name</th>
                        <th>Topic</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($speakers as $sp) { ?>
                        <tr>
                            <td>
                                <?php if ($sp['photo'] != '') { ?>
                                    <img src="../<?php echo htmlspecialchars($sp['photo'] ?? ''); ?>" class="small-photo" alt="">
                                <?php } else { ?>
                                    <img src="../images/avatar.png" class="small-photo" alt="">
                                <?php } ?>
                            </td>
                            <td class="fw-semibold"><?php echo htmlspecialchars($sp['nom']); ?></td>
                            <td><?php echo htmlspecialchars($sp['sujet'] ?? ''); ?></td>
                            <td class="text-nowrap">
                                <a href="speakers.php?edit=<?php echo $sp['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST" action="speakers.php" class="d-inline">
                                    <input type="hidden" name="delete" value="<?php echo $sp['id']; ?>">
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