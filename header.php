<?php $current_page = basename($_SERVER['PHP_SELF']); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($conf['titre']); ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<header>
    <div class="container header-content">
        <a href="index.php" class="logo">Conference 2027</a>

        <!-- Menu button for phones (works without JavaScript) -->
        <input type="checkbox" id="menu-toggle" class="menu-toggle">
        <label for="menu-toggle" class="menu-button" aria-label="Open the menu">&#9776;</label>

        <nav>
            <a href="index.php"<?php if ($current_page == 'index.php') echo ' class="active"'; ?>>Home</a>
            <a href="programme.php"<?php if ($current_page == 'programme.php') echo ' class="active"'; ?>>Programme</a>
            <a href="speakers.php"<?php if ($current_page == 'speakers.php') echo ' class="active"'; ?>>Speakers</a>
            <a href="venue.php"<?php if ($current_page == 'venue.php') echo ' class="active"'; ?>>Venue</a>
            <a href="faq.php"<?php if ($current_page == 'faq.php') echo ' class="active"'; ?>>FAQ</a>
            <a href="gallery.php"<?php if ($current_page == 'gallery.php') echo ' class="active"'; ?>>Gallery</a>
            <a href="contact.php"<?php if ($current_page == 'contact.php') echo ' class="active"'; ?>>Contact</a>
            <a href="register.php" class="btn">Register</a>
        </nav>
    </div>
</header>
