<?php
include 'db.php';

$taken = $pdo->query("SELECT COUNT(*) FROM inscriptions WHERE statut = 'Pending' OR statut = 'Confirmed'")->fetchColumn();
$remaining = $conf['capacite'] - $taken;

$team = $pdo->query('SELECT * FROM organisateurs')->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<section class="hero">
    <div class="container">
        <h1><?php echo htmlspecialchars($conf['titre']); ?></h1>
        <p class="theme"><?php echo htmlspecialchars($conf['theme']); ?></p>
        <p>
            From <?php echo date('d/m/Y', strtotime($conf['date_debut'])); ?>
            to <?php echo date('d/m/Y', strtotime($conf['date_fin'])); ?>
            - <?php echo htmlspecialchars($conf['lieu']); ?>
        </p>

        <div id="countdown" data-date="<?php echo date('Y-m-d\TH:i:s', strtotime($conf['date_debut'])); ?>">
            <div><span id="days">0</span>Days</div>
            <div><span id="hours">0</span>Hours</div>
            <div><span id="minutes">0</span>Minutes</div>
            <div><span id="seconds">0</span>Seconds</div>
        </div>

        <p>Remaining seats: <strong><?php echo max(0, $remaining); ?></strong> / <?php echo $conf['capacite']; ?></p>
        <a href="register.php" class="btn btn-big">Register now</a>
    </div>
</section>

<section class="container">
    <h2>About the conference</h2>
    <p><?php echo nl2br(htmlspecialchars($conf['description'])); ?></p>

    <div class="grid">
        <div class="card">
            <h3>Context</h3>
            <p><?php echo nl2br(htmlspecialchars($conf['contexte'])); ?></p>
        </div>
        <div class="card">
            <h3>Objectives</h3>
            <p><?php echo nl2br(htmlspecialchars($conf['objectifs'])); ?></p>
        </div>
        <div class="card">
            <h3>Target audience</h3>
            <p><?php echo nl2br(htmlspecialchars($conf['public_cible'])); ?></p>
        </div>
        <div class="card">
            <h3>Topics</h3>
            <p><?php echo nl2br(htmlspecialchars($conf['thematiques'])); ?></p>
        </div>
    </div>
</section>

<section class="container">
    <h2>Organizing team</h2>
    <div class="grid">
        <?php foreach ($team as $member) { ?>
            <div class="card center">
                <?php if ($member['photo'] != '') { ?>
                    <img src="<?php echo htmlspecialchars($member['photo']); ?>" class="photo" alt="">
                <?php } else { ?>
                    <img src="images/avatar.png" class="photo" alt="">
                <?php } ?>
                <h3><?php echo htmlspecialchars($member['prenom'] . ' ' . $member['nom']); ?></h3>
                <p><strong><?php echo htmlspecialchars($member['fonction']); ?></strong></p>
                <p><?php echo htmlspecialchars($member['etablissement']); ?></p>
            </div>
        <?php } ?>
    </div>
</section>

<?php include 'footer.php'; ?>
