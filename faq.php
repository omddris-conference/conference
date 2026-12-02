<?php
include 'db.php';
include 'header.php';
?>

<style>
    h1 {
        text-align: center;
        margin-bottom: 10px;
    }
    .subtitle {
        text-align: center;
        color: #666;
        margin-bottom: 30px;
    }

    /* Picture + intro text */
    .samadou {
        display: flex;
        justify-content: center;
        align-items: center;
        gap: 30px;
        margin-bottom: 30px;
        flex-wrap: wrap;
    }
    .samadou img {
        width: 300px;
        height: 400px;
        object-fit: cover;
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
        transition: transform 0.4s ease, box-shadow 0.4s ease;
        cursor: pointer;
    }
    .samadou img:hover {
        transform: scale(1.05) rotate(-1deg);
        box-shadow: 0 12px 28px rgba(0, 0, 0, 0.35);
    }
    .faq-intro {
        max-width: 500px;
        line-height: 1.7;
    }
    .faq-intro h2 {
        margin-top: 0;
        color: #1a4d8f;
    }
    .faq-intro ul {
        padding-left: 20px;
    }

    /* FAQ accordion */
    .faq {
        max-width: 800px;
        margin: 0 auto;
    }
    .faq-question {
        background: #f1f5fb;
        padding: 15px 20px;
        margin-top: 10px;
        border-radius: 8px;
        font-weight: bold;
        cursor: pointer;
        position: relative;
        transition: background 0.3s;
    }
    .faq-question:hover {
        background: #dde8f7;
    }
    .faq-question::after {
        content: "+";
        position: absolute;
        right: 20px;
        font-size: 20px;
    }
    .faq-question.active::after {
        content: "−";
    }
    .faq-answer {
        display: none;
        padding: 15px 20px;
        background: #fff;
        border-left: 4px solid #1a4d8f;
        border-radius: 0 0 8px 8px;
    }
    .faq-answer.show {
        display: block;
    }
</style>

<section class="container">
    <h1>Frequently Asked Questions</h1>
    <p class="subtitle">Everything you need to know before attending the conference</p>

    <div class="samadou">
        <img src="images/gallery/images.jfif" alt="Conference participants" id="faqImage">

        <div class="faq-intro">
            <h2>Welcome to the FAQ section</h2>
            <p>
                This section answers the questions participants ask most often about the conference.
                Click any question below to reveal its answer.
            </p>
            <p>You will find information about:</p>
            <ul>
                <li>Registration fees and cancellation</li>
                <li>Getting to the venue and meals</li>
                <li>Student certificates and participation certificates</li>
            </ul>
            <p>
                Can't find what you are looking for? Please contact us through the
                <a href="contact.php">Contact page</a> and we will be happy to help.
            </p>
        </div>
    </div>

    <div class="faq">
        <div class="faq-question">How much does registration cost?</div>
        <div class="faq-answer">Registration is free for students and costs 3000 DA for professionals and academics.</div>

        <div class="faq-question">Can I cancel my registration?</div>
        <div class="faq-answer">Yes. Send us a message from the Contact page at least one week before the conference.</div>

        <div class="faq-question">How do I get to the venue?</div>
        <div class="faq-answer">The university is served by the tramway and by bus. See the Venue page for the map.</div>

        <div class="faq-question">Are meals provided?</div>
        <div class="faq-answer">Yes, coffee breaks and lunch are provided for all registered participants.</div>

        <div class="faq-question">Why do students need to upload a certificate?</div>
        <div class="faq-answer">The free student rate requires a school certificate for this year (PDF or image).</div>

        <div class="faq-question">Will I get a certificate of participation?</div>
        <div class="faq-answer">Yes, every confirmed participant receives a certificate at the end of the conference.</div>
    </div>
</section>

<script>
    // New event: click a question to show/hide its answer
    document.querySelectorAll('.faq-question').forEach(function (question) {
        question.addEventListener('click', function () {
            var answer = question.nextElementSibling;
            var isOpen = answer.classList.contains('show');

            // close all others (remove these 3 lines to allow several open at once)
            document.querySelectorAll('.faq-answer').forEach(function (a) { a.classList.remove('show'); });
            document.querySelectorAll('.faq-question').forEach(function (q) { q.classList.remove('active'); });

            if (!isOpen) {
                answer.classList.add('show');
                question.classList.add('active');
            }
        });
    });
</script>

