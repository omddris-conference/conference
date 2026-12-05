<?php
session_start();
include '../db.php';
include '../functions.php';
include 'admin_functions.php';
include 'check.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    lockSeats($pdo);
    $taken = takenSeats($pdo);

    $capacite = null;
    if (trim($_POST['capacite']) != '') {
        $capacite = (int) $_POST['capacite'];
        if ($capacite < 1) {
            $error = 'The capacity must be at least 1, or empty for unlimited seats.';
        } elseif ($capacite < $taken) {
            $error = 'The capacity cannot be lower than the ' . $taken . ' seats already taken by Pending and Confirmed registrations. Refuse some registrations first.';
        }
    }

    if ($error != '') {
        unlockSeats($pdo);
        foreach ($_POST as $key => $value) {
            $conf[$key] = $value;
        }
        $conf['capacite'] = $capacite;
    } else {
        $stmt = $pdo->prepare('UPDATE conference_info SET titre = ?, theme = ?, description = ?, contexte = ?, objectifs = ?, public_cible = ?, thematiques = ?, date_debut = ?, date_fin = ?, lieu = ?, adresse = ?, latitude = ?, longitude = ?, capacite = ?, email = ?, telephone = ?, facebook = ?, linkedin = ?, instagram = ? WHERE id = 1');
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
            $capacite,
            clean($_POST['email']),
            clean($_POST['telephone']),
            clean($_POST['facebook']),
            clean($_POST['linkedin']),
            clean($_POST['instagram'])
        ]);
        promoteWaitingList($pdo);
        unlockSeats($pdo);
        setFlash('success', 'Information saved.');
        header('Location: conference.php');
        exit;
    }
}

$taken = takenSeats($pdo);

include 'header.php';
?>

<div class="container py-4" style="max-width: 900px;">
    <h1 class="fw-bold mb-4">Conference information</h1>

    <?php showFlash(); ?>
    <?php if ($error != '') { ?>
        <div class="alert alert-danger"><?php echo $error; ?></div>
    <?php } ?>

    <form method="POST" action="conference.php">
        <div class="card mb-4">
            <div class="card-header bg-white fw-bold">General</div>
            <div class="card-body row g-3">
                <div class="col-12">
                    <label class="form-label">Title</label>
                    <input type="text" name="titre" class="form-control" value="<?php echo htmlspecialchars($conf['titre']); ?>" required>
                </div>
                <div class="col-12">
                    <label class="form-label">Theme</label>
                    <input type="text" name="theme" class="form-control" value="<?php echo htmlspecialchars($conf['theme'] ?? ''); ?>">
                </div>
                <div class="col-12">
                    <label class="form-label">Description</label>
                    <textarea name="description" rows="3" class="form-control"><?php echo htmlspecialchars($conf['description'] ?? ''); ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Context</label>
                    <textarea name="contexte" rows="3" class="form-control"><?php echo htmlspecialchars($conf['contexte'] ?? ''); ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Objectives</label>
                    <textarea name="objectifs" rows="3" class="form-control"><?php echo htmlspecialchars($conf['objectifs'] ?? ''); ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Target audience</label>
                    <textarea name="public_cible" rows="2" class="form-control"><?php echo htmlspecialchars($conf['public_cible'] ?? ''); ?></textarea>
                </div>
                <div class="col-12">
                    <label class="form-label">Topics (separated by commas)</label>
                    <textarea name="thematiques" rows="2" class="form-control"><?php echo htmlspecialchars($conf['thematiques'] ?? ''); ?></textarea>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-white fw-bold">Dates and capacity</div>
            <div class="card-body row g-3">
                <div class="col-md-4">
                    <label class="form-label">Start date</label>
                    <input type="datetime-local" name="date_debut" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($conf['date_debut'])); ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">End date</label>
                    <input type="datetime-local" name="date_fin" class="form-control" value="<?php echo date('Y-m-d\TH:i', strtotime($conf['date_fin'])); ?>" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Capacity</label>
                    <input type="number" name="capacite" min="<?php echo max(1, $taken); ?>" class="form-control" value="<?php echo $conf['capacite']; ?>" placeholder="Unlimited">
                    <div class="form-text">Leave empty for unlimited seats. Minimum <?php echo max(1, $taken); ?>: <?php echo $taken; ?> seat(s) already taken.</div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-white fw-bold">Venue and map</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Venue name</label>
                    <input type="text" name="lieu" class="form-control" value="<?php echo htmlspecialchars($conf['lieu'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Address</label>
                    <input type="text" name="adresse" class="form-control" value="<?php echo htmlspecialchars($conf['adresse'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Latitude</label>
                    <input type="text" name="latitude" class="form-control" value="<?php echo htmlspecialchars($conf['latitude'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Longitude</label>
                    <input type="text" name="longitude" class="form-control" value="<?php echo htmlspecialchars($conf['longitude'] ?? ''); ?>">
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-white fw-bold">Contact and social networks</div>
            <div class="card-body row g-3">
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($conf['email'] ?? ''); ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="telephone" class="form-control" value="<?php echo htmlspecialchars($conf['telephone'] ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Facebook link</label>
                    <input type="url" name="facebook" class="form-control" value="<?php echo htmlspecialchars($conf['facebook'] ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">LinkedIn link</label>
                    <input type="url" name="linkedin" class="form-control" value="<?php echo htmlspecialchars($conf['linkedin'] ?? ''); ?>">
                </div>
                <div class="col-md-4">
                    <label class="form-label">Instagram link</label>
                    <input type="url" name="instagram" class="form-control" value="<?php echo htmlspecialchars($conf['instagram'] ?? ''); ?>">
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary btn-lg">Save</button>
    </form>
</div>

<?php include 'footer.php'; ?>