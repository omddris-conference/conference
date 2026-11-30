<?php
include 'db.php';

$speakers = $pdo->query('SELECT * FROM intervenants ORDER BY nom')->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<section class="container">
    <h1>Speakers</h1>

    <div class="grid">
        <?php foreach ($speakers as $sp) { ?>
            <div class="card center">
                <?php if ($sp['photo'] != '') { ?>
                    <img src="<?php echo htmlspecialchars($sp['photo']); ?>" class="photo" alt="">
                <?php } else { ?>
                    <img src="images/avatar.png" class="photo" alt="">
                <?php } ?>
                <h3><?php echo htmlspecialchars($sp['nom']); ?></h3>
                <p><strong>Topic:</strong> <?php echo htmlspecialchars($sp['sujet']); ?></p>
                <p><?php echo nl2br(htmlspecialchars($sp['biographie'])); ?></p>
            </div>
        <?php } ?>
    </div>
</section>

<?php include 'footer.php'; ?>
