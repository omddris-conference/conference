<?php
include 'db.php';
include 'functions.php';

$mapUrl = 'https://maps.google.com/maps?q=' . $conf['latitude'] . ',' . $conf['longitude'] . '&z=15&output=embed';

include 'header.php';
?>

<section class="page-title">
    <div class="container">
        <h1 class="fw-bold">Venue</h1>
        <p class="mb-0">Where the conference takes place.</p>
    </div>
</section>

<section class="container">
    <div class="row g-4">
        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body">
                    <h4 class="card-title text-primary"><?php echo htmlspecialchars($conf['lieu'] ?? ''); ?></h4>
                    <p class="card-text"><?php echo htmlspecialchars($conf['adresse'] ?? ''); ?></p>
                    <hr>
                    <p class="mb-1"><strong>From:</strong> <?php echo date('d/m/Y H:i', strtotime($conf['date_debut'])); ?></p>
                    <p><strong>To:</strong> <?php echo date('d/m/Y H:i', strtotime($conf['date_fin'])); ?></p>
                    <a href="https://www.google.com/maps/search/?api=1&query=<?php echo $conf['latitude'] . ',' . $conf['longitude']; ?>" target="_blank" class="btn btn-primary">Open in Google Maps</a>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <iframe class="map shadow-sm" src="<?php echo htmlspecialchars($mapUrl); ?>"></iframe>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>