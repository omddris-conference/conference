<?php $page = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($conf['titre']); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/style.css?v=5">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark site-nav sticky-top shadow-sm py-3">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Conference <span class="text-accent">2027</span></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#main-menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="main-menu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link <?php if ($page == 'index.php') echo 'active'; ?>" href="index.php">Home</a></li>
                <li class="nav-item"><a class="nav-link <?php if ($page == 'programme.php') echo 'active'; ?>" href="programme.php">Programme</a></li>
                <li class="nav-item"><a class="nav-link <?php if ($page == 'speakers.php') echo 'active'; ?>" href="speakers.php">Speakers</a></li>
                <li class="nav-item"><a class="nav-link <?php if ($page == 'venue.php') echo 'active'; ?>" href="venue.php">Venue</a></li>
                <li class="nav-item"><a class="nav-link <?php if ($page == 'faq.php') echo 'active'; ?>" href="faq.php">FAQ</a></li>
                <li class="nav-item"><a class="nav-link <?php if ($page == 'gallery.php') echo 'active'; ?>" href="gallery.php">Gallery</a></li>
                <li class="nav-item"><a class="nav-link <?php if ($page == 'contact.php') echo 'active'; ?>" href="contact.php">Contact</a></li>
                <li class="nav-item ms-lg-3"><a class="btn btn-accent px-4" href="register.php">Register</a></li>
            </ul>
        </div>
    </div>
</nav>