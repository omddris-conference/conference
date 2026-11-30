<?php
include '../db.php';
include 'check.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare('UPDATE conference_info SET titre = ?, theme = ?, description = ?, contexte = ?, objectifs = ?, public_cible = ?, thematiques = ?, date_debut = ?, date_fin = ?, lieu = ?, adresse = ?, latitude = ?, longitude = ?, capacite = ? WHERE id = 1');
    $stmt->execute([
        clean($_POST['titre']),
        clean($_POST['theme']),
        clean($_POST['description']),
        clean($_POST['contexte']),
        clean($_POST['objectifs']),
        clean($_POST['public_cible']),
        clean($_POST['thematiques']),
        str_replace('T', ' ', $_POST['date_debut']),
        str_replace('T', ' ', $_POST['date_fin']),
        clean($_POST['lieu']),
        clean($_POST['adresse']),
        clean($_POST['latitude']),
        clean($_POST['longitude']),
        (int) $_POST['capacite']
    ]);
    $message = 'Information saved.';
    $conf = $pdo->query('SELECT * FROM conference_info WHERE id = 1')->fetch(PDO::FETCH_ASSOC);
}

include 'header.php';
?>

<section class="container">
    <h1>Conference information</h1>

    <?php if ($message != '') { ?>
        <div class="success"><?php echo $message; ?></div>
    <?php } ?>

    <form method="POST" action="conference.php" class="form">
        <label>Title</label>
        <input type="text" name="titre" value="<?php echo htmlspecialchars($conf['titre']); ?>" required>

        <label>Theme</label>
        <input type="text" name="theme" value="<?php echo htmlspecialchars($conf['theme']); ?>">

        <label>Description</label>
        <textarea name="description" rows="3"><?php echo htmlspecialchars($conf['description']); ?></textarea>

        <label>Context</label>
        <textarea name="contexte" rows="3"><?php echo htmlspecialchars($conf['contexte']); ?></textarea>

        <label>Objectives</label>
        <textarea name="objectifs" rows="3"><?php echo htmlspecialchars($conf['objectifs']); ?></textarea>

        <label>Target audience</label>
        <textarea name="public_cible" rows="3"><?php echo htmlspecialchars($conf['public_cible']); ?></textarea>

        <label>Topics</label>
        <textarea name="thematiques" rows="3"><?php echo htmlspecialchars($conf['thematiques']); ?></textarea>

        <label>Start date</label>
        <input type="datetime-local" name="date_debut" value="<?php echo date('Y-m-d\TH:i', strtotime($conf['date_debut'])); ?>" required>

        <label>End date</label>
        <input type="datetime-local" name="date_fin" value="<?php echo date('Y-m-d\TH:i', strtotime($conf['date_fin'])); ?>" required>

        <label>Venue name</label>
        <input type="text" name="lieu" value="<?php echo htmlspecialchars($conf['lieu']); ?>">

        <label>Address</label>
        <input type="text" name="adresse" value="<?php echo htmlspecialchars($conf['adresse']); ?>">

        <label>Latitude (map)</label>
        <input type="text" name="latitude" value="<?php echo htmlspecialchars($conf['latitude']); ?>">

        <label>Longitude (map)</label>
        <input type="text" name="longitude" value="<?php echo htmlspecialchars($conf['longitude']); ?>">

        <label>Capacity (maximum number of participants)</label>
        <input type="number" name="capacite" min="1" value="<?php echo $conf['capacite']; ?>" required>

        <button type="submit" class="btn">Save</button>
    </form>
</section>

<?php include 'footer.php'; ?>
