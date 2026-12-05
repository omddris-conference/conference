<?php $page = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organizer space</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Poppins:wght@500;600;700&display=swap">
    <link rel="stylesheet" href="../css/bootstrap.min.css">
    <link rel="stylesheet" href="../css/style.css?v=5">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark site-nav shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">Organizer space</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#admin-menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="admin-menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link <?php if ($page == 'index.php') echo 'active'; ?>" href="index.php">Dashboard</a></li>
                <li class="nav-item"><a class="nav-link <?php if ($page == 'registrations.php' || $page == 'edit_registration.php') echo 'active'; ?>" href="registrations.php">Registrations</a></li>
                <li class="nav-item"><a class="nav-link <?php if ($page == 'conference.php') echo 'active'; ?>" href="conference.php">Conference</a></li>
                <li class="nav-item"><a class="nav-link <?php if ($page == 'team.php') echo 'active'; ?>" href="team.php">Team</a></li>
                <li class="nav-item"><a class="nav-link <?php if ($page == 'programme.php') echo 'active'; ?>" href="programme.php">Programme</a></li>
                <li class="nav-item"><a class="nav-link <?php if ($page == 'speakers.php') echo 'active'; ?>" href="speakers.php">Speakers</a></li>
                <li class="nav-item"><a class="nav-link <?php if ($page == 'messages.php') echo 'active'; ?>" href="messages.php">Messages</a></li>
            </ul>
            <a href="../index.php" target="_blank" class="btn btn-outline-light btn-sm text-nowrap me-2">View site</a>
            <a href="logout.php" class="btn btn-light btn-sm text-nowrap">Logout</a>
        </div>
    </div>
</nav>