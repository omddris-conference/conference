<?php
include 'db.php';
include 'functions.php';
include 'header.php';
?>

<section class="page-title">
    <div class="container">
        <h1 class="fw-bold">Frequently Asked Questions</h1>
        <p class="mb-0">Fees, cancellation, access, catering and more.</p>
    </div>
</section>

<section class="container" style="max-width: 850px;">
    <div class="accordion shadow-sm">
        <div class="accordion-item">
            <h2 class="accordion-header"><button type="button" class="accordion-button collapsed faq-question">How much does registration cost?</button></h2>
            <div class="faq-answer"><div class="accordion-body">Registration is free for students and costs 3000 DA for professionals and academics.</div></div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header"><button type="button" class="accordion-button collapsed faq-question">Can I cancel my registration?</button></h2>
            <div class="faq-answer"><div class="accordion-body">Yes. Send us a message from the Contact page at least one week before the conference.</div></div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header"><button type="button" class="accordion-button collapsed faq-question">How do I get to the venue?</button></h2>
            <div class="faq-answer"><div class="accordion-body">The university is served by the tramway and by bus. See the Venue page for the map.</div></div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header"><button type="button" class="accordion-button collapsed faq-question">Are meals provided?</button></h2>
            <div class="faq-answer"><div class="accordion-body">Yes, coffee breaks and lunch are provided for all registered participants.</div></div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header"><button type="button" class="accordion-button collapsed faq-question">Why do students need to upload a certificate?</button></h2>
            <div class="faq-answer"><div class="accordion-body">The free student rate requires a school certificate for this year (PDF or image).</div></div>
        </div>
        <div class="accordion-item">
            <h2 class="accordion-header"><button type="button" class="accordion-button collapsed faq-question">Will I get a certificate of participation?</button></h2>
            <div class="faq-answer"><div class="accordion-body">Yes, every confirmed participant receives a certificate at the end of the conference.</div></div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>