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
        $stmt = $pdo->prepare('INSERT INTO messages_contact (nom, email, objet, message) VALUES (?, ?, ?, ?)');
        $stmt->execute([$nom, $email, $objet, $message]);
        $success = true;
    }
}

include 'header.php';
?>

<section class="container">
    <h1>Contact us</h1>

    <?php if ($success) { ?>
        <div class="success">Thank you! Your message has been sent.</div>
    <?php } ?>

    <?php foreach ($errors as $error) { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>

    <form id="contact-form" method="POST" action="contact.php" class="form">
        <label>Name *</label>
        <input type="text" name="nom" id="nom" required>

        <label>Email *</label>
        <input type="email" name="email" id="email" required>

        <label>Subject *</label>
        <input type="text" name="objet" id="objet" required>

        <label>Message *</label>
        <textarea name="message" id="message" rows="6" required></textarea>

        <div id="js-errors"></div>

        <button type="submit" class="btn">Send</button>
    </form>

    <h2>Follow us</h2>
    <p>
        <a href="<?php echo htmlspecialchars($conf['facebook']); ?>" target="_blank">Facebook</a> |
        <a href="<?php echo htmlspecialchars($conf['linkedin']); ?>" target="_blank">LinkedIn</a> |
        <a href="<?php echo htmlspecialchars($conf['instagram']); ?>" target="_blank">Instagram</a>
    </p>
    <p>Email: <?php echo htmlspecialchars($conf['email']); ?> - Phone: <?php echo htmlspecialchars($conf['telephone']); ?></p>
</section>

<?php include 'footer.php'; ?>
