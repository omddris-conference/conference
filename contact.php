<?php
include 'db.php';
include 'functions.php';

$errors = [];
$success = false;
$nom = '';
$email = '';
$objet = '';
$message = '';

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
        $nom = '';
        $email = '';
        $objet = '';
        $message = '';
    }
}

include 'header.php';
?>

<section class="page-title">
    <div class="container">
        <h1 class="fw-bold">Contact us</h1>
        <p class="mb-0">A question about the conference? Send us a message.</p>
    </div>
</section>

<section class="container">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-body p-4">
                    <?php if ($success) { ?>
                        <div class="alert alert-success">Thank you! Your message has been sent.</div>
                    <?php } ?>

                    <?php if (count($errors) > 0) { ?>
                        <div class="alert alert-danger">
                            <?php foreach ($errors as $error) { ?>
                                <div><?php echo $error; ?></div>
                            <?php } ?>
                        </div>
                    <?php } ?>

                    <form id="contact-form" method="POST" action="contact.php">
                        <div class="mb-3">
                            <label for="nom" class="form-label">Name *</label>
                            <input type="text" name="nom" id="nom" class="form-control" value="<?php echo htmlspecialchars($nom); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" name="email" id="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="objet" class="form-label">Subject *</label>
                            <input type="text" name="objet" id="objet" class="form-control" value="<?php echo htmlspecialchars($objet); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label for="message" class="form-label">Message *</label>
                            <textarea name="message" id="message" rows="6" class="form-control" required><?php echo htmlspecialchars($message); ?></textarea>
                        </div>

                        <div id="js-errors"></div>

                        <button type="submit" class="btn btn-primary px-4">Send</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card h-100">
                <div class="card-body p-4">
                    <h4 class="card-title text-primary">Contact information</h4>
                    <p class="mb-1"><strong>Email:</strong> <?php echo htmlspecialchars($conf['email'] ?? ''); ?></p>
                    <p class="mb-1"><strong>Phone:</strong> <?php echo htmlspecialchars($conf['telephone'] ?? ''); ?></p>
                    <p><strong>Address:</strong> <?php echo htmlspecialchars($conf['adresse'] ?? ''); ?></p>
                    <hr>
                    <h5>Follow us</h5>
                    <a href="<?php echo htmlspecialchars($conf['facebook'] ?? ''); ?>" target="_blank" class="btn btn-outline-primary mb-2">Facebook</a>
                    <a href="<?php echo htmlspecialchars($conf['linkedin'] ?? ''); ?>" target="_blank" class="btn btn-outline-primary mb-2">LinkedIn</a>
                    <a href="<?php echo htmlspecialchars($conf['instagram'] ?? ''); ?>" target="_blank" class="btn btn-outline-primary mb-2">Instagram</a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>