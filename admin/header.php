<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Organizer space</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>

<header>
    <div class="container header-content">
        <a href="index.php" class="logo">Organizer space</a>
        <nav>
            <span style="color: white;">Hello, <?php echo htmlspecialchars($_SESSION['admin_name']); ?></span>
            <a href="../index.php" target="_blank">View site</a>
            <a href="logout.php" class="btn btn-red">Logout</a>
        </nav>
    </div>
</header>

<div class="admin-nav">
    <div class="container">
        <a href="index.php">Dashboard</a>
        <a href="registrations.php">Registrations</a>
        <a href="conference.php">Conference</a>
        <a href="team.php">Team</a>
        <a href="programme.php">Programme</a>
        <a href="speakers.php">Speakers</a>
        <a href="messages.php">Messages</a>
    </div>
</div>
