<?php
include 'db.php';
include 'functions.php';
include 'header.php';
?>

<section class="page-title">
    <div class="container">
        <h1 class="fw-bold">Photo Gallery</h1>
        <p class="mb-0">Moments from previous editions.</p>
    </div>
</section>

<section class="container">
    <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-4">
        <div class="col">
            <figure class="card h-100 card-hover mb-0">
                <img src="images/gallery/photo1.jpg" class="card-img-top gallery-photo" alt="Opening keynote">
                <figcaption class="card-body text-center">Opening keynote</figcaption>
            </figure>
        </div>
        <div class="col">
            <figure class="card h-100 card-hover mb-0">
                <img src="images/gallery/photo2.jpg" class="card-img-top gallery-photo" alt="Network security workshop">
                <figcaption class="card-body text-center">Network security workshop</figcaption>
            </figure>
        </div>
        <div class="col">
            <figure class="card h-100 card-hover mb-0">
                <img src="images/gallery/photo3.jpg" class="card-img-top gallery-photo" alt="Panel discussion">
                <figcaption class="card-body text-center">Panel discussion</figcaption>
            </figure>
        </div>
        <div class="col">
            <figure class="card h-100 card-hover mb-0">
                <img src="images/gallery/photo4.jpg" class="card-img-top gallery-photo" alt="Poster session">
                <figcaption class="card-body text-center">Poster session</figcaption>
            </figure>
        </div>
        <div class="col">
            <figure class="card h-100 card-hover mb-0">
                <img src="images/gallery/photo5.jpg" class="card-img-top gallery-photo" alt="Security challenge">
                <figcaption class="card-body text-center">Security challenge</figcaption>
            </figure>
        </div>
        <div class="col">
            <figure class="card h-100 card-hover mb-0">
                <img src="images/gallery/photo6.jpg" class="card-img-top gallery-photo" alt="Coffee break">
                <figcaption class="card-body text-center">Coffee break</figcaption>
            </figure>
        </div>
        <div class="col">
            <figure class="card h-100 card-hover mb-0">
                <img src="images/gallery/photo7.jpg" class="card-img-top gallery-photo" alt="Awards ceremony">
                <figcaption class="card-body text-center">Awards ceremony</figcaption>
            </figure>
        </div>
        <div class="col">
            <figure class="card h-100 card-hover mb-0">
                <img src="images/gallery/photo8.jpg" class="card-img-top gallery-photo" alt="The organizing team">
                <figcaption class="card-body text-center">The organizing team</figcaption>
            </figure>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>