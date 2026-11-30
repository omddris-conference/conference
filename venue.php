<?php
include 'db.php';
include 'header.php';

$mapUrl = 'https://maps.google.com/maps?q=' . $conf['latitude'] . ',' . $conf['longitude'] . '&z=15&output=embed';
?>

<section class="container">
    <h1>Venue</h1>

    <div class="card">
        <h2><?php echo htmlspecialchars($conf['lieu']); ?></h2>
        <p><?php echo htmlspecialchars($conf['adresse']); ?></p>
    </div>

    <iframe class="map" src="<?php echo htmlspecialchars($mapUrl); ?>"></iframe>
</section>

<?php include 'footer.php'; ?>
