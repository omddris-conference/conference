<?php
include 'db.php';
include 'functions.php';

$speakers = $pdo->query('SELECT * FROM intervenants ORDER BY nom')->fetchAll(PDO::FETCH_ASSOC);

include 'header.php';
?>

<section class="page-title">
    <div class="container">
        <h1 class="fw-bold">Speakers</h1>
        <p class="mb-0">Researchers and professionals who will share their work with you.</p>
    </div>
</section>

<section class="container">
    <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
        <?php foreach ($speakers as $sp) { ?>
            <div class="col">
                <div class="card h-100 text-center card-hover">
                    <div class="card-body">
                        <?php if ($sp['photo'] != '') { ?>
                            <img src="<?php echo htmlspecialchars($sp['photo'] ?? ''); ?>" class="photo mb-3" alt="">
                        <?php } else { ?>
                            <img src="images/avatar.png" class="photo mb-3" alt="">
                        <?php } ?>
                        <h5 class="card-title"><?php echo htmlspecialchars($sp['nom']); ?></h5>
                        <p><span class="badge text-bg-primary"><?php echo htmlspecialchars($sp['sujet'] ?? ''); ?></span></p>
                        <p class="card-text text-muted"><?php echo nl2br(htmlspecialchars($sp['biographie'] ?? '')); ?></p>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>
</section>

<?php include 'footer.php'; ?>