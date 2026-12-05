<?php
include 'db.php';
include 'functions.php';

$remaining = remainingSeats($pdo);
$team = $pdo->query('SELECT * FROM organisateurs')->fetchAll(PDO::FETCH_ASSOC);
$topics = explode(',', $conf['thematiques'] ?? '');

include 'header.php';
?>

<section class="hero text-center">
    <div class="container">
        <span class="hero-badge mb-4">International conference</span>
        <h1 class="display-4 fw-bold mb-3"><?php echo htmlspecialchars($conf['titre']); ?></h1>
        <p class="lead mb-4"><?php echo htmlspecialchars($conf['theme'] ?? ''); ?></p>
        <p>
            <span class="hero-info">
                <?php echo date('d/m/Y', strtotime($conf['date_debut'])); ?> - <?php echo date('d/m/Y', strtotime($conf['date_fin'])); ?>
            </span>
            <span class="hero-info"><?php echo htmlspecialchars($conf['lieu'] ?? ''); ?></span>
        </p>

        <div id="countdown" class="row justify-content-center g-2 g-md-3 my-5" data-date="<?php echo date('Y-m-d\TH:i:s', strtotime($conf['date_debut'])); ?>">
            <div class="col-3 col-md-2"><div class="countdown-box"><span id="days">0</span>Days</div></div>
            <div class="col-3 col-md-2"><div class="countdown-box"><span id="hours">0</span>Hours</div></div>
            <div class="col-3 col-md-2"><div class="countdown-box"><span id="minutes">0</span>Minutes</div></div>
            <div class="col-3 col-md-2"><div class="countdown-box"><span id="seconds">0</span>Seconds</div></div>
        </div>

        <?php if (hasSeatLimit($conf)) { ?>
            <p class="mb-4">Remaining seats: <strong class="text-accent fs-4"><?php echo max(0, $remaining); ?></strong> / <?php echo $conf['capacite']; ?></p>
        <?php } ?>
        <a href="register.php" class="btn btn-accent btn-lg px-5 py-3">Register now</a>
    </div>
</section>

<section class="container py-5">
    <h2 class="section-title text-center">About the conference</h2>
    <p class="lead text-center text-secondary mb-5 mx-auto" style="max-width: 750px;"><?php echo nl2br(htmlspecialchars($conf['description'] ?? '')); ?></p>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card card-accent h-100">
                <div class="card-body">
                    <h4 class="card-title">Context</h4>
                    <p class="card-text"><?php echo nl2br(htmlspecialchars($conf['contexte'] ?? '')); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-accent h-100">
                <div class="card-body">
                    <h4 class="card-title">Scientific and educational objectives</h4>
                    <p class="card-text"><?php echo nl2br(htmlspecialchars($conf['objectifs'] ?? '')); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-accent h-100">
                <div class="card-body">
                    <h4 class="card-title">Target audience</h4>
                    <p class="card-text"><?php echo nl2br(htmlspecialchars($conf['public_cible'] ?? '')); ?></p>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card card-accent h-100">
                <div class="card-body">
                    <h4 class="card-title">Topics</h4>
                    <?php foreach ($topics as $topic) { ?>
                        <span class="badge rounded-pill text-bg-primary fs-6 fw-normal me-1 mb-2"><?php echo htmlspecialchars(trim($topic)); ?></span>
                    <?php } ?>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="bg-white py-5">
    <div class="container">
        <h2 class="section-title text-center">Organizing team</h2>
        <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
            <?php foreach ($team as $member) { ?>
                <div class="col">
                    <div class="card h-100 text-center card-hover">
                        <div class="card-body">
                            <?php if ($member['photo'] != '') { ?>
                                <img src="<?php echo htmlspecialchars($member['photo'] ?? ''); ?>" class="photo mb-3" alt="">
                            <?php } else { ?>
                                <img src="images/avatar.png" class="photo mb-3" alt="">
                            <?php } ?>
                            <h5 class="card-title"><?php echo htmlspecialchars($member['prenom'] . ' ' . $member['nom']); ?></h5>
                            <p class="text-primary fw-semibold mb-1"><?php echo htmlspecialchars($member['fonction'] ?? ''); ?></p>
                            <p class="text-muted small"><?php echo htmlspecialchars($member['etablissement'] ?? ''); ?></p>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>