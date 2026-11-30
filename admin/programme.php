<?php
include '../db.php';
include 'check.php';

$errors = [];

if (isset($_GET['delete'])) {
    $stmt = $pdo->prepare('DELETE FROM programme WHERE id = ?');
    $stmt->execute([$_GET['delete']]);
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
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM programme WHERE id = ?');
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}

$sessions = $pdo->query('SELECT * FROM programme ORDER BY jour, heure_debut')->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<section class="container">
    <h1>Programme</h1>

    <?php foreach ($errors as $error) { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST" action="programme.php" class="form">
        <h2><?php echo $edit['id'] == '' ? 'Add a session' : 'Edit the session'; ?></h2>
        <input type="hidden" name="id" value="<?php echo $edit['id']; ?>">

        <label>Title *</label>
        <input type="text" name="titre" value="<?php echo htmlspecialchars($edit['titre']); ?>" required>

        <label>Speaker</label>
        <input type="text" name="intervenant" value="<?php echo htmlspecialchars($edit['intervenant']); ?>">

        <label>Room *</label>
        <input type="text" name="salle" value="<?php echo htmlspecialchars($edit['salle']); ?>" required>

        <label>Day *</label>
        <input type="date" name="jour" value="<?php echo $edit['jour']; ?>" required>

        <label>Start time *</label>
        <input type="time" name="heure_debut" value="<?php echo substr($edit['heure_debut'], 0, 5); ?>" required>

        <label>End time *</label>
        <input type="time" name="heure_fin" value="<?php echo substr($edit['heure_fin'], 0, 5); ?>" required>

        <button type="submit" class="btn">Save</button>
        <?php if ($edit['id'] != '') { ?>
            <a href="programme.php">Cancel</a>
        <?php } ?>
    </form>

    <h2>All sessions</h2>
    <table>
        <tr>
            <th>Day</th>
            <th>Time</th>
            <th>Title</th>
            <th>Speaker</th>
            <th>Room</th>
            <th>Actions</th>
        </tr>
        <?php foreach ($sessions as $s) { ?>
            <tr>
                <td><?php echo date('d/m/Y', strtotime($s['jour'])); ?></td>
                <td><?php echo substr($s['heure_debut'], 0, 5) . ' - ' . substr($s['heure_fin'], 0, 5); ?></td>
                <td><?php echo htmlspecialchars($s['titre']); ?></td>
                <td><?php echo htmlspecialchars($s['intervenant']); ?></td>
                <td><?php echo htmlspecialchars($s['salle']); ?></td>
                <td>
                    <a href="programme.php?edit=<?php echo $s['id']; ?>" class="btn">Edit</a>
                    <a href="programme.php?delete=<?php echo $s['id']; ?>" class="btn btn-red delete">Delete</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</section>

<?php include 'footer.php'; ?>
