
<?php
include 'db.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nom = clean($_POST['nom']);
    $email = clean($_POST['email']);
    $objet = clean($_POST['objet']);
    $message = clean($_POST['message']);

    if ($nom == '') {
        $errors[] = 'Name is required.';
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Email is not valid.';
    }

    if ($objet == '') {
        $errors[] = 'Subject is required.';
    }

    if (strlen($message) < 10) {
        $errors[] = 'Message must have at least 10 characters.';
    }

    if (count($errors) == 0) {
        $stmt = $pdo->prepare(
            'INSERT INTO messages_contact (nom, email, objet, message)
             VALUES (?, ?, ?, ?)'
        );

        $stmt->execute([$nom, $email, $objet, $message]);
        $success = true;
    }
}

include 'header.php';
?>

<section class="contact-section">

    <div class="contact-heading">
        <span class="contact-tag">GET IN TOUCH</span>
        <h1>Contact <span>Us</span></h1>

        <p>
            Have a question, an idea, or want to participate in our conference?
            We would love to hear from you.
            Our team is ready to help you.
        </p>
    </div>

    <div class="contact-container">

        <!-- Contact Information -->

        <div class="contact-info">

            <h2>Let's Talk!</h2>

            <p class="info-description">
                Connect with our organizing team.
                We are here to answer your questions
                and provide all the information you need.
            </p>

            <div class="info-card">
                <div class="info-icon">📧</div>
                <div>
                    <h3>Email Address</h3>
                    <p><?php echo htmlspecialchars($conf['email']); ?></p>
                </div>
            </div>

            <div class="info-card">
                <div class="info-icon">📞</div>
                <div>
                    <h3>Phone Number</h3>
                    <p><?php echo htmlspecialchars($conf['telephone']); ?></p>
                </div>
            </div>

            <div class="info-card">
                <div class="info-icon">📍</div>
                <div>
                    <h3>Our Location</h3>
                    <p>Join us at our conference venue.</p>
                </div>
            </div>

            <div class="social-section">
                <h3>Follow Our Journey</h3>

                <div class="social-links">

                    <a href="<?php echo htmlspecialchars($conf['facebook']); ?>"
                       target="_blank">Facebook</a>

                    <a href="<?php echo htmlspecialchars($conf['linkedin']); ?>"
                       target="_blank">LinkedIn</a>

                    <a href="<?php echo htmlspecialchars($conf['instagram']); ?>"
                       target="_blank">Instagram</a>

                </div>
            </div>

        </div>


        <!-- Contact Form -->

        <div class="contact-form-box">

            <h2>Send Us a Message</h2>

            <p class="form-description">
                Fill out the form below and we will get back to you.
            </p>

            <?php if ($success) { ?>
                <div class="success">
                    ✓ Thank you! Your message has been sent successfully.
                </div>
            <?php } ?>

            <?php foreach ($errors as $error) { ?>
                <div class="error">
                    <?php echo htmlspecialchars($error); ?>
                </div>
            <?php } ?>

            <form id="contact-form" method="POST"
                  action="contact.php" class="form">

                <label for="nom">Full Name *</label>
                <input type="text" name="nom" id="nom"
                       placeholder="Enter your full name" required>

                <label for="email">Email Address *</label>
                <input type="email" name="email" id="email"
                       placeholder="example@email.com" required>

                <label for="objet">Subject *</label>
                <input type="text" name="objet" id="objet"
                       placeholder="What is your message about?" required>

                <label for="message">Your Message *</label>
                <textarea name="message" id="message"
                          rows="6"
                          placeholder="Write your message here..."
                          required></textarea>

                <div id="js-errors"></div>

                <button type="submit" class="btn send-btn">
                    Send Message →
                </button>

            </form>

        </div>

    </div>

    <div class="contact-bottom">
        <h2>We Look Forward to Hearing From You!</h2>
        <p>
            Your participation and feedback help us build
            a better scientific and technological community.
        </p>
    </div>

</section>

<style>

/* CONTACT PAGE */

.contact-section {
    padding: 80px 7%;
    background: #f5f8fc;
}

/* Heading */

.contact-heading {
    text-align: center;
    max-width: 750px;
    margin: 0 auto 55px;
    animation: fadeDown 0.8s ease;
}

.contact-tag {
    color: #2563eb;
    font-weight: bold;
    letter-spacing: 3px;
    font-size: 13px;
}

.contact-heading h1 {
    font-size: 45px;
    margin: 15px 0;
    color: #14213d;
}

.contact-heading h1 span {
    color: #2563eb;
}

.contact-heading p {
    color: #64748b;
    line-height: 1.8;
}

/* Main container */

.contact-container {
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    gap: 35px;
    max-width: 1150px;
    margin: auto;
}

/* Information side */

.contact-info {
    background: #14213d;
    color: white;
    padding: 40px;
    border-radius: 18px;
    animation: slideLeft 0.9s ease;
}

.contact-info h2 {
    font-size: 30px;
    margin-bottom: 15px;
}

.info-description {
    color: #cbd5e1;
    line-height: 1.8;
    margin-bottom: 35px;
}

.info-card {
    display: flex;
    align-items: center;
    gap: 18px;
    margin: 25px 0;
    transition: 0.3s;
}

.info-card:hover {
    transform: translateX(8px);
}

.info-icon {
    background: #2563eb;
    width: 50px;
    height: 50px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 23px;
}

.info-card h3 {
    font-size: 16px;
    margin-bottom: 5px;
}

.info-card p {
    color: #cbd5e1;
    overflow-wrap: anywhere;
}

/* Social links */

.social-section {
    margin-top: 40px;
}

.social-links {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 15px;
}

.social-links a {
    color: white;
    text-decoration: none;
    background: #263957;
    padding: 10px 15px;
    border-radius: 8px;
    transition: 0.3s;
}

.social-links a:hover {
    background: #2563eb;
    transform: translateY(-4px);
}

/* Form side */

.contact-form-box {
    background: white;
    padding: 40px;
    border-radius: 18px;
    box-shadow: 0 10px 40px rgba(0,0,0,0.06);
    animation: slideRight 0.9s ease;
}

.contact-form-box h2 {
    color: #14213d;
    font-size: 27px;
}

.form-description {
    color: #64748b;
    margin: 12px 0 25px;
}

.contact-form-box label {
    display: block;
    margin: 18px 0 8px;
    font-weight: 600;
    color: #334155;
}

.contact-form-box input,
.contact-form-box textarea {
    width: 100%;
    padding: 14px;
    border: 1px solid #dbe3ef;
    border-radius: 9px;
    font-size: 15px;
    outline: none;
    transition: 0.3s;
    font-family: inherit;
}

.contact-form-box input:focus,
.contact-form-box textarea:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 4px rgba(37,99,235,0.12);
}

.contact-form-box textarea {
    resize: vertical;
}

/* Send button */

.send-btn {
    width: 100%;
    margin-top: 25px;
    padding: 15px;
    border: none;
    border-radius: 9px;
    background: #2563eb;
    color: white;
    font-size: 16px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.send-btn:hover {
    background: #1d4ed8;
    transform: translateY(-3px);
    box-shadow: 0 8px 20px rgba(37,99,235,0.25);
}

/* Messages */

.success {
    background: #dcfce7;
    color: #166534;
    padding: 15px;
    border-radius: 8px;
    margin-bottom: 15px;
}

.error {
    background: #fee2e2;
    color: #991b1b;
    padding: 12px;
    border-radius: 8px;
    margin-bottom: 10px;
}

/* Bottom section */

.contact-bottom {
    text-align: center;
    margin: 70px auto 0;
    max-width: 700px;
}

.contact-bottom h2 {
    color: #14213d;
}

.contact-bottom p {
    color: #64748b;
    line-height: 1.8;
}

/* Animations */

@keyframes fadeDown {
    from {
        opacity: 0;
        transform: translateY(-30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes slideLeft {
    from {
        opacity: 0;
        transform: translateX(-40px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

@keyframes slideRight {
    from {
        opacity: 0;
        transform: translateX(40px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

/* Responsive */

@media (max-width: 850px) {
    .contact-container {
        grid-template-columns: 1fr;
    }

    .contact-heading h1 {
        font-size: 35px;
    }
}

@media (max-width: 500px) {
    .contact-section {
        padding: 50px 5%;
    }

    .contact-info,
    .contact-form-box {
        padding: 25px;
    }
}

/* Accessibility */

@media (prefers-reduced-motion: reduce) {
    .contact-heading,
    .contact-info,
    .contact-form-box {
        animation: none;
    }

    .info-card,
    .social-links a,
    .send-btn {
        transition: none;
    }
}

</style>

<?php include 'footer.php'; ?>
