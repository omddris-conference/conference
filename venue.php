
<?php
include 'db.php';
include 'header.php';

// Get university coordinates
$latitude = $conf['latitude'] ?? '';
$longitude = $conf['longitude'] ?? '';

$hasCoordinates = is_numeric($latitude) && is_numeric($longitude);

// Google Maps URLs
if ($hasCoordinates) {

    $coordinates = $latitude . ',' . $longitude;

    $mapUrl = 'https://maps.google.com/maps?q='
            . urlencode($coordinates)
            . '&z=16&output=embed';

    $directionsUrl = 'https://www.google.com/maps/dir/?api=1&destination='
                   . urlencode($coordinates);
}
?>

<!-- UNIVERSITY SECTION -->

<section class="university-section">

    <div class="university-content">

        <div class="university-gallery">

            <!-- Large university image -->
            <div class="main-image">
                <img src="images/gallery/jami3a.jpg"
                     alt="Abdelhamid Mehri University Constantine 2">
            </div>

            <!-- Small secondary image -->
            <div class="small-image">
                <img src="images/gallery/cat.jpg"
                     alt="University campus">
            </div>

        </div>

        <!-- University description -->
        <div class="university-info">

            <span class="university-label">
                OUR CONFERENCE VENUE
            </span>

            <h1>
                Abdelhamid Mehri University
                <span>Constantine 2</span>
            </h1>

            <p>
                Abdelhamid Mehri University Constantine 2
                is a public higher education institution located
                in Constantine, Algeria. It provides academic
                education, scientific research and an environment
                that encourages innovation, knowledge and
                collaboration between students and researchers.
            </p>

            <div class="university-address">
                <span>📍</span>

                <p>
                    <?php echo htmlspecialchars($conf['adresse'] ?? 'Constantine, Algeria'); ?>
                </p>
            </div>

            <?php if ($hasCoordinates): ?>

                <a href="<?php echo htmlspecialchars($directionsUrl); ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="direction-btn">

                    Get Directions ↗

                </a>

            <?php endif; ?>

        </div>

    </div>

</section>


<!-- MAP SECTION -->

<section class="venue-map-section">

    <div class="map-heading">

        <span>LOCATION</span>

        <h2>Find Us</h2>

        <p>
            Discover the conference location and plan your visit.
        </p>

    </div>

    <div class="map-container">

        <?php if ($hasCoordinates): ?>

            <iframe
                src="<?php echo htmlspecialchars($mapUrl, ENT_QUOTES, 'UTF-8'); ?>"
                title="Conference location on Google Maps"
                loading="lazy"
                allowfullscreen
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>

        <?php else: ?>

            <p class="map-error">
                Location coordinates are not available.
            </p>

        <?php endif; ?>

    </div>

</section>


<style>

/* UNIVERSITY SECTION */

.university-section {
    padding: 65px 25px;
    background: #f7f9fc;
}

.university-content {
    max-width: 1150px;
    margin: auto;

    display: grid;
    grid-template-columns: 1.1fr 0.9fr;
    align-items: center;
    gap: 55px;
}

/* IMAGE GALLERY */

.university-gallery {
    position: relative;
    padding: 0 35px 35px 0;
}

.main-image {
    width: 100%;
    height: 430px;
    overflow: hidden;
    border-radius: 15px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}

.main-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}

.small-image {
    position: absolute;
    width: 180px;
    height: 145px;

    right: 0;
    bottom: 0;

    border: 7px solid white;
    border-radius: 12px;
    overflow: hidden;

    box-shadow: 0 5px 20px rgba(0,0,0,0.15);
}

.small-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* UNIVERSITY INFORMATION */

.university-label {
    color: #3276b7;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 3px;
}

.university-info h1 {
    color: #18365c;
    font-size: 34px;
    line-height: 1.3;
    margin: 18px 0;
}

.university-info h1 span {
    display: block;
    color: #3276b7;
}

.university-info > p {
    color: #626f80;
    font-size: 15px;
    line-height: 1.9;
    text-align: justify;
}

.university-address {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 20px 0;
}

.university-address span {
    font-size: 25px;
}

.university-address p {
    color: #526176;
    font-size: 14px;
}

.direction-btn {
    display: inline-block;
    background: #214b7a;
    color: white;

    padding: 14px 25px;
    border-radius: 7px;

    text-decoration: none;
    transition: 0.3s;
}

.direction-btn:hover {
    background: #142f50;
    transform: translateY(-3px);
}

/* MAP SECTION */

.venue-map-section {
    max-width: 1150px;
    margin: 65px auto;
    padding: 0 25px;
}

.map-heading {
    margin-bottom: 25px;
}

.map-heading span {
    color: #3276b7;
    font-size: 12px;
    font-weight: bold;
    letter-spacing: 3px;
}

.map-heading h2 {
    color: #18365c;
    font-size: 32px;
    margin: 10px 0;
}

.map-heading p {
    color: #777;
    font-size: 15px;
}

.map-container {
    height: 420px;
    border-radius: 15px;
    overflow: hidden;

    box-shadow: 0 5px 25px rgba(0,0,0,0.10);
}

.map-container iframe {
    width: 100%;
    height: 100%;
    border: none;
    display: block;
}

.map-error {
    padding: 30px;
    text-align: center;
    color: #777;
}

/* RESPONSIVE DESIGN */

@media (max-width: 850px) {

    .university-content {
        grid-template-columns: 1fr;
        gap: 40px;
    }

    .main-image {
        height: 350px;
    }

    .university-info h1 {
        font-size: 29px;
    }

}

@media (max-width: 550px) {

    .university-section {
        padding: 40px 18px;
    }

    .university-gallery {
        padding-right: 20px;
        padding-bottom: 25px;
    }

    .main-image {
        height: 280px;
    }

    .small-image {
        width: 120px;
        height: 100px;
        border-width: 5px;
    }

    .university-info h1 {
        font-size: 25px;
    }

    .map-container {
        height: 300px;
    }

}

</style>

<?php include 'footer.php'; ?>
