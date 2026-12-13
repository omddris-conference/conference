<?php
session_start();
include '../db.php';
include '../functions.php';
include 'check.php';

$errors = [];

$speakerNames = $pdo->query('SELECT nom FROM intervenants ORDER BY nom')->fetchAll(PDO::FETCH_COLUMN);

if (isset($_POST['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM programme WHERE id = ?');
    $stmt->execute([$_POST['delete']]);
    header('Location: programme.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titre = clean($_POST['titre']);
    $intervenant = clean($_POST['intervenant']);
    $salle = clean($_POST['salle']);
    $jour = $_POST['jour'];
    $heure_debut = $_POST['heure_debut'];
    $heure_fin = $_POST['heure_fin'];

    if ($titre == '' || $salle == '' || $jour == '' || $heure_debut == '' || $heure_fin == '') {
        $errors[] = 'Please fill in all the required fields.';
    }
    if ($heure_fin <= $heure_debut) {
        $errors[] = 'The end time must be after the start time.';
    }
    if ($intervenant != '' && !in_array($intervenant, $speakerNames)) {
        $errors[] = 'Please choose a speaker from the list.';
    }

    if (count($errors) == 0) {
        $id = 0;
        if ($_POST['id'] != '') {
            $id = $_POST['id'];
        }

        $stmt = $pdo->prepare('SELECT * FROM programme WHERE jour = ? AND id != ? AND heure_debut < ? AND heure_fin > ? AND salle = ? ORDER BY heure_debut');
        $stmt->execute([$jour, $id, $heure_fin, $heure_debut, $salle]);
        $roomClashes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($roomClashes as $s) {
            $time = substr($s['heure_debut'], 0, 5) . ' - ' . substr($s['heure_fin'], 0, 5);
            $day = date('d/m/Y', strtotime($s['jour']));
            $errors[] = 'The room "' . $s['salle'] . '" is already used by "' . $s['titre'] . '" (' . $time . ') on ' . $day . '.';
        }

        if ($intervenant != '') {
            $stmt = $pdo->prepare('SELECT * FROM programme WHERE jour = ? AND id != ? AND heure_debut < ? AND heure_fin > ? AND intervenant = ? ORDER BY heure_debut');
            $stmt->execute([$jour, $id, $heure_fin, $heure_debut, $intervenant]);
            $speakerClashes = $stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($speakerClashes as $s) {
                $time = substr($s['heure_debut'], 0, 5) . ' - ' . substr($s['heure_fin'], 0, 5);
                $day = date('d/m/Y', strtotime($s['jour']));
                $errors[] = 'The speaker "' . $s['intervenant'] . '" already presents "' . $s['titre'] . '" (' . $time . ', ' . $s['salle'] . ') on ' . $day . '.';
            }
        }
    }

    if (count($errors) == 0) {
        if ($_POST['id'] == '') {
            $stmt = $pdo->prepare('INSERT INTO programme (titre, intervenant, salle, jour, heure_debut, heure_fin) VALUES (?, ?, ?, ?, ?, ?)');
            $stmt->execute([$titre, $intervenant, $salle, $jour, $heure_debut, $heure_fin]);
        } else {
            $stmt = $pdo->prepare('UPDATE programme SET titre = ?, intervenant = ?, salle = ?, jour = ?, heure_debut = ?, heure_fin = ? WHERE id = ?');
            $stmt->execute([$titre, $intervenant, $salle, $jour, $heure_debut, $heure_fin, $_POST['id']]);
        }
        header('Location: programme.php');
        exit;
    }
}

$edit = ['id' => '', 'titre' => '', 'intervenant' => '', 'salle' => '', 'jour' => '', 'heure_debut' => '', 'heure_fin' => ''];
if (count($errors) > 0) {
    $edit = ['id' => $_POST['id'], 'titre' => $titre, 'intervenant' => $intervenant, 'salle' => $salle, 'jour' => $jour, 'heure_debut' => $heure_debut, 'heure_fin' => $heure_fin];
} elseif (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM programme WHERE id = ?');
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$edit) {
        header('Location: programme.php');
        exit;
    }
}

$sessions = $pdo->query('SELECT * FROM programme ORDER BY jour, heure_debut')->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<div class="container py-4">
    <h1 class="fw-bold mb-4">Programme</h1>

    <?php if (count($errors) > 0) { ?>
        <div class="alert alert-danger">
            <?php foreach ($errors as $error) { ?>
                <div><?php echo htmlspecialchars($error); ?></div>
            <?php } ?>
        </div>
    <?php } ?>

    <div class="card mb-4">
        <div class="card-header bg-white fw-bold">
            <?php if ($edit['id'] == '') { ?>
                Add a session
            <?php } else { ?>
                Edit the session
            <?php } ?>
        </div>
        <div class="card-body">
            <form method="POST" action="programme.php">
                <input type="hidden" name="id" value="<?php echo htmlspecialchars($edit['id']); ?>">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Title *</label>
                        <input type="text" name="titre" class="form-control" value="<?php echo htmlspecialchars($edit['titre']); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Speaker</label>
                        <?php $currentSpeaker = $edit['intervenant'] ?? ''; ?>
                        <select name="intervenant" class="form-select">
                            <option value="">No speaker</option>
                            <?php foreach ($speakerNames as $name) { ?>
                                <option value="<?php echo htmlspecialchars($name); ?>" <?php if ($name == $currentSpeaker) { echo 'selected'; } ?>><?php echo htmlspecialchars($name); ?></option>
                            <?php } ?>
                            <?php if ($currentSpeaker != '' && !in_array($currentSpeaker, $speakerNames)) { ?>
                                <option value="<?php echo htmlspecialchars($currentSpeaker); ?>" selected><?php echo htmlspecialchars($currentSpeaker); ?> (not in speakers list)</option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Room *</label>
                        <input type="text" name="salle" class="form-control" value="<?php echo htmlspecialchars($edit['salle']); ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Day *</label>
                        <input type="date" name="jour" class="form-control" value="<?php echo htmlspecialchars($edit['jour']); ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Start time *</label>
                        <input type="time" name="heure_debut" class="form-control" value="<?php echo htmlspecialchars(substr($edit['heure_debut'], 0, 5)); ?>" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">End time *</label>
                        <input type="time" name="heure_fin" class="form-control" value="<?php echo htmlspecialchars(substr($edit['heure_fin'], 0, 5)); ?>" required>
                    </div>
                </div>
                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">Save</button>
                    <?php if ($edit['id'] != '') { ?>
                        <a href="programme.php" class="btn btn-outline-secondary">Cancel</a>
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
                        <th>Day</th>
                        <th>Time</th>
                        <th>Title</th>
                        <th>Speaker</th>
                        <th>Room</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($sessions as $s) { ?>
                        <tr>
                            <td><?php echo date('d/m/Y', strtotime($s['jour'])); ?></td>
                            <td class="text-nowrap"><?php echo substr($s['heure_debut'], 0, 5) . ' - ' . substr($s['heure_fin'], 0, 5); ?></td>
                            <td><?php echo htmlspecialchars($s['titre']); ?></td>
                            <td><?php echo htmlspecialchars($s['intervenant'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($s['salle']); ?></td>
                            <td class="text-nowrap">
                                <a href="programme.php?edit=<?php echo $s['id']; ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                                <form method="POST" action="programme.php" class="d-inline">
                                    <input type="hidden" name="delete" value="<?php echo $s['id']; ?>">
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